<?php

namespace App\Services;

use App\Models\Character;
use App\Models\Enemy;
use App\Models\Battle;
use Illuminate\Support\Facades\Log;
use App\Services\AttributeCalculator;

class BattleService
{
    public function performBattle(Character $character, Enemy $enemy): Battle
    {
        // 检查是否附体英灵
        $activeSpirit = $character->activeHeroicSpirit();
        
        // 如果附体了英灵，使用英灵的技能；否则使用角色装备的技能
        if ($activeSpirit) {
            $equippedSkills = $activeSpirit->skills()->get();
        } else {
            $equippedSkills = $character->equippedSkills()->get();
        }
        
        // 加载敌人的技能
        $enemySkills = $enemy->skills()->get();
        
        // 初始化体力和MP（战斗开始时都是满值）
        // 如果附体了英灵，使用英灵的体力和MP上限
        $characterStamina = $activeSpirit ? $activeSpirit->base_max_stamina : $character->max_stamina;
        $characterMp = $activeSpirit ? $activeSpirit->base_max_mp : $character->max_mp;
        $enemyStamina = $enemy->max_stamina; // 敌人也有独立的体力值
        
        // 战斗开始时HP也是满值
        $characterHp = $character->total_max_hp;
        $enemyHp = $enemy->hp;
        
        $baseCharacterAttack = $character->total_attack;
        $baseCharacterDefense = $character->total_defense;
        $baseEnemyAttack = $enemy->attack;
        $baseEnemyDefense = $enemy->defense;
        
        // 初始化战斗日志
        $battleLog = [];
        $round = 1;
        
        // 状态效果追踪
        $characterPoison = 0; // 中毒剩余回合
        $characterPoisonDamage = 0; // 中毒伤害
        $enemyPoison = 0;
        $enemyPoisonDamage = 0;
        $characterDebuff = 0; // 减益剩余回合
        $characterDebuffAmount = 0; // 攻击力降低量
        $enemyBerserk = false; // 狂暴状态
        $characterShield = 0; // 角色护盾值
        $enemyShield = 0; // 敌人护盾值
        
        // 战斗中显示的角色名称（如果附体英灵则显示为"角色名[英灵名]"）
        $characterDisplayName = $activeSpirit 
            ? "{$character->name}<span class='text-purple-600 font-bold'>[{$activeSpirit->name}]</span>"
            : $character->name;
        
        // 英灵开场白
        if ($activeSpirit) {
            if ($activeSpirit->name === '伏黑甚尔') {
                $tojiQuotes = [
                    "别担心，我没咒力。只是个连术师都算不上的'猴子'。",
                    "啰嗦。快点结束吧，我可没时间陪你们玩过家家。",
                    "（舔嘴唇）没有咒力的人，才是狩猎咒术师的专家。",
                    "术式？那种东西碍事。我只需要这个袋子，和一堆工具。"
                ];
                $randomQuote = $tojiQuotes[array_rand($tojiQuotes)];
                $battleLog[] = "💀 <span class='font-bold'>{$characterDisplayName}</span>：<span class='italic text-gray-600'>\"{$randomQuote}\"</span>";
            } elseif ($activeSpirit->name === '五条悟') {
                $gojoQuotes = [
                    "放心吧，我可是最强的。",
                    "（摘下眼罩）让你见识一下六眼的力量。",
                    "无下限术式，你们根本碰不到我。",
                    "领域展开？还不到时候呢。"
                ];
                $randomQuote = $gojoQuotes[array_rand($gojoQuotes)];
                $battleLog[] = "🕶️ <span class='font-bold'>{$characterDisplayName}</span>：<span class='italic text-blue-600'>\"{$randomQuote}\"</span>";
            }
        }
        
        // 士气技能（开局触发）- 角色
        $moraleBuff = 1.0;
        foreach ($equippedSkills as $skill) {
            if ($skill->type === 'buff' && $skill->trigger_timing === 'start_battle') {
                $moraleBuff = 1 + ($skill->effect_value / 100);
                $buffAmount = (int)($baseCharacterAttack * ($skill->effect_value / 100));
                $battleLog[] = "{$characterDisplayName}使出了技能【{$skill->name}】！士气高涨，攻击力提升{$buffAmount}点（+{$skill->effect_value}%）";
                break;
            }
        }
        $baseCharacterAttack = (int)($baseCharacterAttack * $moraleBuff);
        
        // 士气技能（开局触发）- 敌人
        $enemyMoraleBuff = 1.0;
        foreach ($enemySkills as $skill) {
            if ($skill->type === 'buff' && $skill->trigger_timing === 'start_battle') {
                $enemyMoraleBuff = 1 + ($skill->effect_value / 100);
                $buffAmount = (int)($baseEnemyAttack * ($skill->effect_value / 100));
                $battleLog[] = "{$enemy->name}使出了技能【{$skill->name}】！士气高涨，攻击力提升{$buffAmount}点（+{$skill->effect_value}%）";
                break;
            }
        }
        $baseEnemyAttack = (int)($baseEnemyAttack * $enemyMoraleBuff);
        
        // 护盾技能（开局触发）- 角色
        foreach ($equippedSkills as $skill) {
            if ($skill->type === 'shield' && $skill->trigger_timing === 'start_battle') {
                $characterShield = (int)($character->total_max_hp * ($skill->effect_value / 100));
                $battleLog[] = "✨ {$characterDisplayName}使出了技能【{$skill->name}】！获得{$characterShield}点护盾";
                break;
            }
        }
        
        // 护盾技能（开局触发）- 敌人
        foreach ($enemySkills as $skill) {
            if ($skill->type === 'shield' && $skill->trigger_timing === 'start_battle') {
                $enemyShield = (int)($enemy->hp * ($skill->effect_value / 100));
                $battleLog[] = "✨ {$enemy->name}使出了技能【{$skill->name}】！获得{$enemyShield}点护盾";
                break;
            }
        }
        
        // 嘲讽技能（开局触发）
        foreach ($enemySkills as $skill) {
            if ($skill->type === 'debuff' && $skill->trigger_timing === 'start_battle') {
                if (rand(1, 100) <= $skill->trigger_rate) {
                    $characterDebuff = 3; // 持续3回合
                    $characterDebuffAmount = (int)($baseCharacterAttack * ($skill->effect_value / 100));
                    $battleLog[] = "✨ {$enemy->name}使出了技能【{$skill->name}】！{$characterDisplayName}攻击力降低{$characterDebuffAmount}点，持续{$characterDebuff}回合";
                }
                break;
            }
        }
        
        // 获取角色和敌人的战斗属性
        $characterHit = $character->final_hit;
        $characterEvasion = $character->final_evasion;
        $characterBaseCritRate = $character->final_base_crit_rate;
        
        $enemyHit = $enemy->final_hit;
        $enemyEvasion = $enemy->final_evasion;
        $enemyBaseCritRate = $enemy->final_base_crit_rate;
        
        $damageDealt = 0;
        $damageTaken = 0;
        
        // 战斗循环
        while ($characterHp > 0 && $enemyHp > 0 && $round <= 50) {
            // ==== 角色攻击 ====
            // 计算角色疲劳状态和属性衰减
            $characterFatigue = $this->getFatigueStatus($characterStamina, $character->max_stamina, $characterDisplayName);
            $characterAttack = (int)($baseCharacterAttack * $characterFatigue['multiplier']);
            $characterDefense = (int)($baseCharacterDefense * $characterFatigue['multiplier']);
            
            // 应用减益效果
            if ($characterDebuff > 0) {
                $characterAttack = max(1, $characterAttack - $characterDebuffAmount);
            }
            
            if ($characterFatigue['message']) {
                $battleLog[] = $characterFatigue['message'];
            }
            
            // 消耗角色体力
            $characterStamina = max(0, $characterStamina - 1);
            
            // 护盾再生技能（每回合触发）
            foreach ($equippedSkills as $skill) {
                if ($skill->type === 'shield_regen' && $skill->trigger_timing === 'each_turn') {
                    $shieldRegen = (int)($character->total_max_hp * ($skill->effect_value / 100));
                    $characterShield += $shieldRegen;
                    $battleLog[] = "🛡️ {$characterDisplayName}使出了技能【{$skill->name}】！护盾恢复{$shieldRegen}点";
                    break;
                }
            }
            
            // 恢复技能（每回合生命未满时触发）
            foreach ($equippedSkills as $skill) {
                if ($skill->type === 'heal' && $skill->trigger_timing === 'each_turn') {
                    $hasStamina = $characterStamina >= $skill->stamina_cost;
                    $hasMp = $characterMp >= $skill->mp_cost;
                    
                    if ($characterHp < $character->total_max_hp && $hasStamina && $hasMp) {
                        $healAmount = (int)($character->total_max_hp * ($skill->effect_value / 100));
                        $oldHp = $characterHp;
                        $characterHp = min($character->total_max_hp, $characterHp + $healAmount);
                        $actualHeal = $characterHp - $oldHp;
                        $characterStamina -= $skill->stamina_cost;
                        $characterMp -= $skill->mp_cost;
                        
                        $costInfo = [];
                        if ($skill->stamina_cost > 0) $costInfo[] = "{$skill->stamina_cost}体力";
                        if ($skill->mp_cost > 0) $costInfo[] = "{$skill->mp_cost}MP";
                        $costText = !empty($costInfo) ? "（消耗" . implode('、', $costInfo) . "）" : "";
                        
                        $battleLog[] = "✨ {$characterDisplayName}使出了技能【{$skill->name}】！恢复{$actualHeal}点生命值{$costText}";
                    }
                    break;
                }
            }
            
            // 判断角色攻击是否命中（使用动态命中概率）
            $hitProbability = AttributeCalculator::calculateHitProbability($characterHit, $enemyEvasion);
            $isHit = AttributeCalculator::rollHit($characterHit, $enemyEvasion);
            
            // 添加回合标记（在第2回合开始添加空行）
            if ($round > 1) {
                $battleLog[] = "";
            }
            $battleLog[] = "⚔️ 第 {$round} 回合";
            
            // 角色中毒效果
            if ($characterPoison > 0) {
                $poisonDmg = $characterPoisonDamage;
                if ($characterShield > 0) {
                    $shieldDmg = min($characterShield, $poisonDmg);
                    $characterShield -= $shieldDmg;
                    $poisonDmg -= $shieldDmg;
                    if ($shieldDmg > 0) {
                        $battleLog[] = "🛡️ {$characterDisplayName}的护盾吸收了{$shieldDmg}点毒素伤害";
                    }
                }
                if ($poisonDmg > 0) {
                    $characterHp -= $poisonDmg;
                    $battleLog[] = "☠️ {$characterDisplayName}受到毒素伤害{$poisonDmg}点";
                }
                $characterPoison--;
            }
            
            // 敌人中毒效果
            if ($enemyPoison > 0) {
                $poisonDmg = $enemyPoisonDamage;
                if ($enemyShield > 0) {
                    $shieldDmg = min($enemyShield, $poisonDmg);
                    $enemyShield -= $shieldDmg;
                    $poisonDmg -= $shieldDmg;
                    if ($shieldDmg > 0) {
                        $battleLog[] = "🛡️ {$enemy->name}的护盾吸收了{$shieldDmg}点毒素伤害";
                    }
                }
                if ($poisonDmg > 0) {
                    $enemyHp -= $poisonDmg;
                    $battleLog[] = "☠️ {$enemy->name}受到毒素伤害{$poisonDmg}点";
                }
                $enemyPoison--;
            }
            
            if (!$isHit) {
                $hitChance = (int)($hitProbability * 100);
                $battleLog[] = "{$enemy->name} 闪避了 {$characterDisplayName} 的攻击! (命中率: {$hitChance}%)";
            } else {
                // 计算伤害
                $baseDamage = max(1, $characterAttack - $baseEnemyDefense);
                $charDamage = max(1, $baseDamage);
                
                // 斩杀技能（对生命值低于20%的目标造成额外伤害）
                if (($enemyHp / $enemy->hp) <= 0.2) {
                    foreach ($equippedSkills as $skill) {
                        if ($skill->type === 'execute') {
                            $executeDamage = (int)($charDamage * ($skill->effect_value / 100));
                            $charDamage += $executeDamage;
                            $battleLog[] = "💀 {$characterDisplayName}使出了技能【{$skill->name}】！对残血目标造成额外{$executeDamage}点伤害";
                            break;
                        }
                    }
                }
                
                // 判断暴击（使用动态暴击概率）
                $critProbability = AttributeCalculator::calculateCritProbability(
                    $characterBaseCritRate, 
                    $characterHit, 
                    $enemyEvasion
                );
                $isCrit = AttributeCalculator::rollCrit($characterBaseCritRate, $characterHit, $enemyEvasion);
                
                if ($isCrit) {
                    $charDamage = (int)($charDamage * 2); // 暴击2倍伤害
                    $critChance = (int)($critProbability * 100);
                    $battleLog[] = "{$characterDisplayName} 暴击! 对 {$enemy->name} 造成 {$charDamage} 点伤害 (暴击率: {$critChance}%)";
                } else {
                    $battleLog[] = "{$characterDisplayName} 对 {$enemy->name} 造成 {$charDamage} 点伤害";
                }
                
                // 重击技能（攻击后触发）
                foreach ($equippedSkills as $skill) {
                    if ($skill->type === 'attack' && $skill->trigger_timing === 'each_turn') {
                        $hasStamina = $characterStamina >= $skill->stamina_cost;
                        $hasMp = $characterMp >= $skill->mp_cost;
                        
                        if (rand(1, 100) <= $skill->trigger_rate && $hasStamina && $hasMp) {
                            $extraDamage = (int)($charDamage * ($skill->effect_value / 100));
                            $charDamage += $extraDamage;
                            $characterStamina -= $skill->stamina_cost;
                            $characterMp -= $skill->mp_cost;
                            
                            $costInfo = [];
                            if ($skill->stamina_cost > 0) $costInfo[] = "{$skill->stamina_cost}体力";
                            if ($skill->mp_cost > 0) $costInfo[] = "{$skill->mp_cost}MP";
                            $costText = !empty($costInfo) ? "（消耗" . implode('、', $costInfo) . "）" : "";
                            
                            $battleLog[] = "✨ {$characterDisplayName}使出了技能【{$skill->name}】！全力一击造成额外{$extraDamage}点伤害{$costText}";
                        }
                        break;
                    }
                }
                
                // 角色连击技能
                foreach ($equippedSkills as $skill) {
                    if ($skill->type === 'combo' && $skill->trigger_timing === 'each_turn') {
                        $hasStamina = $characterStamina >= $skill->stamina_cost;
                        $hasMp = $characterMp >= $skill->mp_cost;
                        
                        if (rand(1, 100) <= $skill->trigger_rate && $hasStamina && $hasMp) {
                            $comboHit1 = (int)($charDamage * ($skill->effect_value / 100));
                            $comboHit2 = (int)($charDamage * ($skill->effect_value / 100));
                            $characterStamina -= $skill->stamina_cost;
                            $characterMp -= $skill->mp_cost;
                            
                            // 第一次攻击
                            $combo1Damage = $comboHit1;
                            if ($enemyShield > 0) {
                                $shieldDmg = min($enemyShield, $combo1Damage);
                                $enemyShield -= $shieldDmg;
                                $combo1Damage -= $shieldDmg;
                            }
                            if ($combo1Damage > 0) {
                                $enemyHp -= $combo1Damage;
                                $damageDealt += $combo1Damage;
                            }
                            
                            // 第二次攻击
                            if ($enemyHp > 0) {
                                $combo2Damage = $comboHit2;
                                if ($enemyShield > 0) {
                                    $shieldDmg = min($enemyShield, $combo2Damage);
                                    $enemyShield -= $shieldDmg;
                                    $combo2Damage -= $shieldDmg;
                                }
                                if ($combo2Damage > 0) {
                                    $enemyHp -= $combo2Damage;
                                    $damageDealt += $combo2Damage;
                                }
                            }
                            
                            $costInfo = [];
                            if ($skill->stamina_cost > 0) $costInfo[] = "{$skill->stamina_cost}体力";
                            if ($skill->mp_cost > 0) $costInfo[] = "{$skill->mp_cost}MP";
                            $costText = !empty($costInfo) ? "（消耗" . implode('、', $costInfo) . "）" : "";
                            
                            $battleLog[] = "✨ {$characterDisplayName}使出了技能【{$skill->name}】！连续2次攻击造成{$comboHit1}+{$comboHit2}点伤害{$costText}";
                        }
                        break;
                    }
                }
                
                // 应用伤害到护盾和生命值
                $finalDamage = $charDamage;
                if ($enemyShield > 0) {
                    $shieldDamage = min($enemyShield, $finalDamage);
                    $enemyShield -= $shieldDamage;
                    $finalDamage -= $shieldDamage;
                    if ($shieldDamage > 0) {
                        $battleLog[] = "🛡️ {$enemy->name}的护盾吸收了{$shieldDamage}点伤害";
                    }
                    if ($enemyShield <= 0) {
                        $battleLog[] = "💔 {$enemy->name}的护盾被击破了！";
                    }
                }
                if ($finalDamage > 0) {
                    $enemyHp -= $finalDamage;
                    $damageDealt += $finalDamage;
                    
                    // 角色吸血技能
                    foreach ($equippedSkills as $skill) {
                        if ($skill->type === 'lifesteal') {
                            $lifestealAmount = (int)($finalDamage * ($skill->effect_value / 100));
                            if ($lifestealAmount > 0 && $characterHp < $character->total_max_hp) {
                                $oldHp = $characterHp;
                                $characterHp = min($character->total_max_hp, $characterHp + $lifestealAmount);
                                $actualHeal = $characterHp - $oldHp;
                                if ($actualHeal > 0) {
                                    $battleLog[] = "🩸 {$characterDisplayName}使出了技能【{$skill->name}】！吸取生命恢复{$actualHeal}点生命值";
                                }
                            }
                            break;
                        }
                    }
                }
                
                // 敌人反击技能
                foreach ($enemySkills as $skill) {
                    if ($skill->type === 'counter' && rand(1, 100) <= $skill->trigger_rate) {
                        $counterDamage = (int)($baseEnemyAttack * ($skill->effect_value / 100));
                        $counterDamage = max(1, $counterDamage);
                        $counterFinalDamage = $counterDamage;
                        
                        if ($characterShield > 0) {
                            $shieldDmg = min($characterShield, $counterFinalDamage);
                            $characterShield -= $shieldDmg;
                            $counterFinalDamage -= $shieldDmg;
                            if ($shieldDmg > 0) {
                                $battleLog[] = "🛡️ {$characterDisplayName}的护盾吸收了{$shieldDmg}点反击伤害";
                            }
                        }
                        if ($counterFinalDamage > 0) {
                            $characterHp -= $counterFinalDamage;
                            $damageTaken += $counterFinalDamage;
                            $battleLog[] = "⚡ {$enemy->name}使出了技能【{$skill->name}】！反击造成{$counterFinalDamage}点伤害";
                        }
                        break;
                    }
                }
            }
            
            if ($enemyHp <= 0) {
                $battleLog[] = "";
                $battleLog[] = "💥 {$enemy->name} 倒下了！";
                break;
            }
            
            // ==== 敌人攻击 ====
            // 角色狂暴技能检测（生命值低于30%时触发）
            static $characterBerserk = false;
            if (!$characterBerserk && ($characterHp / $character->total_max_hp) <= 0.3) {
                foreach ($equippedSkills as $skill) {
                    if ($skill->type === 'berserk') {
                        $characterBerserk = true;
                        $berserkAttackBonus = (int)($baseCharacterAttack * ($skill->effect_value / 100));
                        $baseCharacterAttack += $berserkAttackBonus;
                        $characterAttack += $berserkAttackBonus;
                        $battleLog[] = "🔥 {$characterDisplayName}使出了技能【{$skill->name}】！进入狂暴状态，攻击力大幅提升！";
                        break;
                    }
                }
            }
            
            // 敌人狂暴技能检测（生命值低于30%时触发）
            if (!$enemyBerserk && ($enemyHp / $enemy->hp) <= 0.3) {
                foreach ($enemySkills as $skill) {
                    if ($skill->type === 'berserk') {
                        $enemyBerserk = true;
                        $berserkAttackBonus = (int)($baseEnemyAttack * ($skill->effect_value / 100));
                        $baseEnemyAttack += $berserkAttackBonus;
                        $baseEnemyDefense = (int)($baseEnemyDefense * 0.5); // 防御降低50%
                        $battleLog[] = "🔥 {$enemy->name}使出了技能【{$skill->name}】！进入狂暴状态，攻击力大幅提升，但防御力降低！";
                        break;
                    }
                }
            }
            
            // 计算敌人疲劳状态和属性衰减
            $enemyFatigue = $this->getFatigueStatus($enemyStamina, $enemy->max_stamina, $enemy->name);
            $enemyAttack = (int)($baseEnemyAttack * $enemyFatigue['multiplier']);
            $enemyDefense = (int)($baseEnemyDefense * $enemyFatigue['multiplier']);
            
            if ($enemyFatigue['message']) {
                $battleLog[] = $enemyFatigue['message'];
            }
            
            // 消耗敌人体力
            $enemyStamina = max(0, $enemyStamina - 1);
            
            // 护盾再生技能
            foreach ($enemySkills as $skill) {
                if ($skill->type === 'shield_regen' && $skill->trigger_timing === 'each_turn') {
                    $shieldRegen = (int)($enemy->hp * ($skill->effect_value / 100));
                    $enemyShield += $shieldRegen;
                    $battleLog[] = "🛡️ {$enemy->name}使出了技能【{$skill->name}】！护盾恢复{$shieldRegen}点";
                    break;
                }
            }
            
            // 敌人恢复技能（每回合生命未满时触发）
            foreach ($enemySkills as $skill) {
                if ($skill->type === 'heal' && $skill->trigger_timing === 'each_turn') {
                    if ($enemyHp < $enemy->hp && $enemyStamina >= $skill->stamina_cost) {
                        $healAmount = (int)($enemy->hp * ($skill->effect_value / 100));
                        $oldHp = $enemyHp;
                        $enemyHp = min($enemy->hp, $enemyHp + $healAmount);
                        $actualHeal = $enemyHp - $oldHp;
                        $enemyStamina -= $skill->stamina_cost;
                        $battleLog[] = "✨ {$enemy->name}使出了技能【{$skill->name}】！恢复{$actualHeal}点生命值（消耗{$skill->stamina_cost}体力）";
                    }
                    break;
                }
            }
            
            // 判断敌人攻击是否命中（使用动态命中概率）
            $enemyHitProbability = AttributeCalculator::calculateHitProbability($enemyHit, $characterEvasion);
            $isEnemyHit = AttributeCalculator::rollHit($enemyHit, $characterEvasion);
            
            if (!$isEnemyHit) {
                $enemyHitChance = (int)($enemyHitProbability * 100);
                $battleLog[] = "{$characterDisplayName} 闪避了 {$enemy->name} 的攻击! (敌方命中率: {$enemyHitChance}%)";
            } else {
                // 计算伤害
                $baseEnemyDamage = max(1, $enemyAttack - $characterDefense);
                $enemyDamage = max(1, $baseEnemyDamage);
                
                // 斩杀技能（对生命值低于20%的目标造成额外伤害）
                if (($characterHp / $character->total_max_hp) <= 0.2) {
                    foreach ($enemySkills as $skill) {
                        if ($skill->type === 'execute') {
                            $executeDamage = (int)($enemyDamage * ($skill->effect_value / 100));
                            $enemyDamage += $executeDamage;
                            $battleLog[] = "💀 {$enemy->name}使出了技能【{$skill->name}】！对残血目标造成额外{$executeDamage}点伤害";
                            break;
                        }
                    }
                }
                
                // 判断暴击（使用动态暴击概率）
                $enemyCritProbability = AttributeCalculator::calculateCritProbability(
                    $enemyBaseCritRate, 
                    $enemyHit, 
                    $characterEvasion
                );
                $enemyIsCrit = AttributeCalculator::rollCrit($enemyBaseCritRate, $enemyHit, $characterEvasion);
                
                if ($enemyIsCrit) {
                    $enemyDamage = (int)($enemyDamage * 2); // 暴击2倍伤害
                    $enemyCritChance = (int)($enemyCritProbability * 100);
                    $battleLog[] = "{$enemy->name} 暴击! 对 {$characterDisplayName} 造成 {$enemyDamage} 点伤害 (暴击率: {$enemyCritChance}%)";
                } else {
                    $battleLog[] = "{$enemy->name} 对 {$characterDisplayName} 造成 {$enemyDamage} 点伤害";
                }
                
                // 角色反击技能（被击中时触发）
                foreach ($equippedSkills as $skill) {
                    if ($skill->type === 'counter' && $skill->trigger_timing === 'on_hit' && rand(1, 100) <= $skill->trigger_rate) {
                        $counterDamage = (int)($baseCharacterAttack * ($skill->effect_value / 100));
                        $counterDamage = max(1, $counterDamage);
                        $counterFinalDamage = $counterDamage;
                        
                        if ($enemyShield > 0) {
                            $shieldDmg = min($enemyShield, $counterFinalDamage);
                            $enemyShield -= $shieldDmg;
                            $counterFinalDamage -= $shieldDmg;
                            if ($shieldDmg > 0) {
                                $battleLog[] = "🛡️ {$enemy->name}的护盾吸收了{$shieldDmg}点反击伤害";
                            }
                        }
                        if ($counterFinalDamage > 0) {
                            $enemyHp -= $counterFinalDamage;
                            $damageDealt += $counterFinalDamage;
                            $battleLog[] = "⚡ {$characterDisplayName}使出了技能【{$skill->name}】！反击造成{$counterFinalDamage}点伤害";
                        }
                        break;
                    }
                }
                
                // 敌人重击技能（攻击后触发）
                foreach ($enemySkills as $skill) {
                    if ($skill->type === 'attack' && $skill->trigger_timing === 'each_turn') {
                        if (rand(1, 100) <= $skill->trigger_rate && $enemyStamina >= $skill->stamina_cost) {
                            $extraDamage = (int)($enemyDamage * ($skill->effect_value / 100));
                            $enemyDamage += $extraDamage;
                            $enemyStamina -= $skill->stamina_cost;
                            $battleLog[] = "✨ {$enemy->name}使出了技能【{$skill->name}】！全力一击造成额外{$extraDamage}点伤害（消耗{$skill->stamina_cost}体力）";
                        }
                        break;
                    }
                }
                
                // 龙息技能（AOE/强力伤害）
                foreach ($enemySkills as $skill) {
                    if ($skill->type === 'aoe' && $skill->trigger_timing === 'each_turn') {
                        if (rand(1, 100) <= $skill->trigger_rate) {
                            $aoeDamage = (int)($enemyDamage * ($skill->effect_value / 100));
                            $enemyDamage += $aoeDamage;
                            $battleLog[] = "🔥 {$enemy->name}使出了技能【{$skill->name}】！喷射烈焰造成额外{$aoeDamage}点伤害";
                            
                            // 附加灼烧DOT效果
                            $characterPoison = 2;
                            $characterPoisonDamage = (int)($baseEnemyAttack * 0.1);
                            $battleLog[] = "🔥 {$characterDisplayName}被灼烧了！每回合受到{$characterPoisonDamage}点持续伤害";
                        }
                        break;
                    }
                }
                
                // 毒液喷射技能（DOT）
                foreach ($enemySkills as $skill) {
                    if ($skill->type === 'dot' && $skill->trigger_timing === 'each_turn') {
                        if (rand(1, 100) <= $skill->trigger_rate) {
                            $characterPoison = 3; // 持续3回合
                            $characterPoisonDamage = (int)($baseEnemyAttack * ($skill->effect_value / 100));
                            $battleLog[] = "☠️ {$enemy->name}使出了技能【{$skill->name}】！{$characterDisplayName}中毒了！每回合受到{$characterPoisonDamage}点毒素伤害";
                        }
                        break;
                    }
                }
                
                // 连击技能（Combo）
                $comboExecuted = false;
                foreach ($enemySkills as $skill) {
                    if ($skill->type === 'combo' && $skill->trigger_timing === 'each_turn') {
                        if (rand(1, 100) <= $skill->trigger_rate) {
                            $comboExecuted = true;
                            $comboDamage = (int)($baseEnemyDamage * ($skill->effect_value / 100));
                            $comboDamage = max(1, $comboDamage);
                            $battleLog[] = "⚡ {$enemy->name}使出了技能【{$skill->name}】！发动连击";
                            
                            // 第一击
                            $combo1FinalDmg = $comboDamage;
                            if ($characterShield > 0) {
                                $shieldDmg = min($characterShield, $combo1FinalDmg);
                                $characterShield -= $shieldDmg;
                                $combo1FinalDmg -= $shieldDmg;
                            }
                            if ($combo1FinalDmg > 0) {
                                $characterHp -= $combo1FinalDmg;
                                $damageTaken += $combo1FinalDmg;
                            }
                            $battleLog[] = "  第一击造成{$comboDamage}点伤害";
                            
                            // 第二击
                            $combo2FinalDmg = $comboDamage;
                            if ($characterShield > 0) {
                                $shieldDmg = min($characterShield, $combo2FinalDmg);
                                $characterShield -= $shieldDmg;
                                $combo2FinalDmg -= $shieldDmg;
                            }
                            if ($combo2FinalDmg > 0) {
                                $characterHp -= $combo2FinalDmg;
                                $damageTaken += $combo2FinalDmg;
                            }
                            $battleLog[] = "  第二击造成{$comboDamage}点伤害";
                        }
                        break;
                    }
                }
                
                // 如果没有执行连击，则应用正常伤害
                if (!$comboExecuted) {
                    // 应用伤害到护盾和生命值
                    $finalEnemyDamage = $enemyDamage;
                    if ($characterShield > 0) {
                        $shieldDamage = min($characterShield, $finalEnemyDamage);
                        $characterShield -= $shieldDamage;
                        $finalEnemyDamage -= $shieldDamage;
                        if ($shieldDamage > 0) {
                            $battleLog[] = "🛡️ {$characterDisplayName}的护盾吸收了{$shieldDamage}点伤害";
                        }
                        if ($characterShield <= 0) {
                            $battleLog[] = "💔 {$characterDisplayName}的护盾被击破了！";
                        }
                    }
                    if ($finalEnemyDamage > 0) {
                        $characterHp -= $finalEnemyDamage;
                        $damageTaken += $finalEnemyDamage;
                    }
                    
                    // 吸血技能
                    foreach ($enemySkills as $skill) {
                        if ($skill->type === 'lifesteal') {
                            $lifestealAmount = (int)($finalEnemyDamage * ($skill->effect_value / 100));
                            if ($lifestealAmount > 0 && $enemyHp < $enemy->hp) {
                                $oldHp = $enemyHp;
                                $enemyHp = min($enemy->hp, $enemyHp + $lifestealAmount);
                                $actualHeal = $enemyHp - $oldHp;
                                if ($actualHeal > 0) {
                                    $battleLog[] = "🩸 {$enemy->name}使出了技能【{$skill->name}】！吸取生命恢复{$actualHeal}点生命值";
                                }
                            }
                            break;
                        }
                    }
                }
            }
            
            // 减益效果计时
            if ($characterDebuff > 0) {
                $characterDebuff--;
                if ($characterDebuff == 0) {
                    $battleLog[] = "✨ {$characterDisplayName}的减益效果消失了";
                }
            }
            
            if ($characterHp <= 0) {
                $battleLog[] = "";
                $battleLog[] = "💥 {$characterDisplayName} 倒下了！";
                break;
            }
            
            $round++;
        }
        
        $isVictory = $characterHp > 0;
        $winnerRemainingHp = $isVictory ? $characterHp : $enemyHp;
        
        // 计算经验奖励和金币掉落
        $experienceGained = $this->calculateExperienceReward($character, $enemy, $isVictory);
        $goldGained = 0;
        
        // 添加战斗结果
        $battleLog[] = "";
        if ($isVictory) {
            $battleLog[] = "🏆 === 胜利 ===";
            // 计算金币掉落
            $goldGained = rand($enemy->gold_drop_min, $enemy->gold_drop_max);
            $battleLog[] = "💰 获得 {$goldGained} 金币";
            $battleLog[] = "⭐ 获得 {$experienceGained} 经验";
        } else {
            $battleLog[] = "☠️ === 败北 ===";
            // 失败也有少量经验
            $failExp = (int)($experienceGained * 0.1);
            if ($failExp > 0) {
                $battleLog[] = "⭐ 获得 {$failExp} 经验（失败奖励）";
            }
        }
        
        // 更新角色状态 - 战斗后恢复体力和生命
        $character->stamina = $character->max_stamina; // 战斗后体力恢复满
        $character->total_battles += 1;
        
        if ($isVictory) {
            $character->total_wins += 1;
            $character->addExperience($experienceGained);
            $character->gold += $goldGained;
            // 胜利后保持战斗结束时的HP
            $character->current_hp = max(1, $characterHp);
        } else {
            $character->total_losses += 1;
            // 失败也有少量经验（10%）
            if ($experienceGained > 0) {
                $character->addExperience((int)($experienceGained * 0.1));
            }
            // 战败后HP恢复到最大值的50%
            $character->current_hp = (int)($character->total_max_hp * 0.5);
        }
        
        $character->current_mp = max(0, $characterMp); // 保存剩余MP
        $character->last_battle_at = now();
        $character->save();
        
        // 创建战斗记录
        $battle = Battle::create([
            'character_id' => $character->id,
            'enemy_id' => $enemy->id,
            'is_victory' => $isVictory,
            'damage_dealt' => $damageDealt,
            'damage_taken' => $damageTaken,
            'experience_gained' => $experienceGained,
            'winner_remaining_hp' => $winnerRemainingHp,
            'battle_log' => implode("\n", $battleLog),
            'battled_at' => now(),
        ]);
        
        return $battle;
    }
    
    /**
     * 获取疲劳状态和属性衰减倍数
     */
    protected function getFatigueStatus(int $currentStamina, int $maxStamina, string $name): array
    {
        $staminaPercent = ($currentStamina / $maxStamina) * 100;
        
        if ($staminaPercent <= 0) {
            return [
                'multiplier' => 0.01, // 99%衰减 = 保留1%
                'message' => null, // 第一次达到0%时已经显示过消息
            ];
        } elseif ($staminaPercent <= 20) {
            static $shown20 = [];
            $key = spl_object_id((object)['s' => $currentStamina, 'm' => $maxStamina]);
            $message = null;
            if (!isset($shown20[$key])) {
                $message = "{$name}快没力气了! 全属性降低50%";
                $shown20[$key] = true;
            }
            return [
                'multiplier' => 0.50, // 50%衰减
                'message' => $message,
            ];
        } elseif ($staminaPercent <= 50) {
            static $shown50 = [];
            $key = spl_object_id((object)['s' => $currentStamina, 'm' => $maxStamina]);
            $message = null;
            if (!isset($shown50[$key])) {
                $message = "{$name}感到疲惫! 全属性降低20%";
                $shown50[$key] = true;
            }
            return [
                'multiplier' => 0.80, // 20%衰减
                'message' => $message,
            ];
        }
        
        return [
            'multiplier' => 1.0, // 无衰减
            'message' => null,
        ];
    }
    
    /**
     * 计算经验奖励
     */
    protected function calculateExperienceReward(Character $character, Enemy $enemy, bool $isVictory): int
    {
        if (!$isVictory) {
            return 0;
        }
        
        $baseExp = $enemy->experience_reward;
        $levelDiff = $enemy->level - $character->level;
        
        // 越级挑战加成：每高1级增加20%经验，最多200%
        $levelBonus = 1.0;
        if ($levelDiff > 0) {
            $levelBonus = 1.0 + ($levelDiff * 0.2);
            $levelBonus = min(3.0, $levelBonus); // 最多3倍
        } elseif ($levelDiff < 0) {
            // 打低级敌人经验减少
            $levelBonus = max(0.3, 1.0 + ($levelDiff * 0.1));
        }
        
        $finalExp = (int)($baseExp * $levelBonus);
        
        return max(1, $finalExp);
    }
}


