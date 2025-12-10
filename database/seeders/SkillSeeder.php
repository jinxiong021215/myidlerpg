<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Skill;

class SkillSeeder extends Seeder
{
    public function run(): void
    {
        $skills = [
            // ===== 玩家技能 =====
            [
                'name' => '重击',
                'type' => 'attack',
                'description' => '每回合有概率触发，消耗体力造成额外伤害',
                'trigger_rate' => 20,
                'trigger_timing' => 'each_turn',
                'effect_value' => 60, // 额外伤害百分比
                'stamina_cost' => 4,
                'price' => 150,
            ],
            [
                'name' => '士气',
                'type' => 'buff',
                'description' => '战斗开始时触发，提升攻击力',
                'trigger_rate' => 100,
                'trigger_timing' => 'start_battle',
                'effect_value' => 15, // 攻击力提升百分比（降低以平衡）
                'stamina_cost' => 0,
                'price' => 200,
            ],
            [
                'name' => '恢复魔法',
                'type' => 'heal',
                'description' => '每回合当生命值未满时，消耗MP恢复生命值',
                'trigger_rate' => 100,
                'trigger_timing' => 'each_turn',
                'effect_value' => 12, // 恢复最大生命值的百分比
                'stamina_cost' => 0,
                'mp_cost' => 5,
                'price' => 180,
            ],
            [
                'name' => '狂战士之怒',
                'type' => 'buff',
                'description' => '战斗开始时触发，提升攻击力但降低防御力（风险回报型）',
                'trigger_rate' => 100,
                'trigger_timing' => 'start_battle',
                'effect_value' => 25, // 攻击力提升25%（同时降低15%防御）
                'stamina_cost' => 0,
                'price' => 400,
            ],
            [
                'name' => '铁壁',
                'type' => 'shield',
                'description' => '战斗开始时触发，获得护盾保护',
                'trigger_rate' => 100,
                'trigger_timing' => 'start_battle',
                'effect_value' => 25, // 护盾值为最大生命值的25%（降低以平衡）
                'stamina_cost' => 0,
                'price' => 350,
            ],
            [
                'name' => '极速斩',
                'type' => 'attack',
                'description' => '每回合有较高概率触发，快速造成少量额外伤害',
                'trigger_rate' => 30,
                'trigger_timing' => 'each_turn',
                'effect_value' => 30, // 额外伤害30%（高频低伤）
                'stamina_cost' => 3,
                'price' => 250,
            ],
            [
                'name' => '破甲击',
                'type' => 'attack',
                'description' => '每回合有概率触发，造成高额额外伤害（针对高防御敌人）',
                'trigger_rate' => 18,
                'trigger_timing' => 'each_turn',
                'effect_value' => 70, // 额外伤害70%
                'stamina_cost' => 3,
                'mp_cost' => 3,
                'price' => 320,
            ],
            [
                'name' => '生命之泉',
                'type' => 'heal',
                'description' => '每回合自动恢复生命值，不消耗体力',
                'trigger_rate' => 100,
                'trigger_timing' => 'each_turn',
                'effect_value' => 6, // 恢复6%最大生命值
                'stamina_cost' => 0,
                'price' => 350,
            ],
            [
                'name' => '强效治疗',
                'type' => 'heal',
                'description' => '每回合恢复生命值并解除负面状态，消耗大量MP',
                'trigger_rate' => 100,
                'trigger_timing' => 'each_turn',
                'effect_value' => 15, // 恢复15%最大生命值（并解除负面状态）
                'stamina_cost' => 0,
                'mp_cost' => 10,
                'price' => 380,
            ],
            [
                'name' => '致命打击',
                'type' => 'attack',
                'description' => '每回合有概率触发必定暴击，造成巨额伤害',
                'trigger_rate' => 15,
                'trigger_timing' => 'each_turn',
                'effect_value' => 110, // 额外伤害110%（必定暴击）
                'stamina_cost' => 4,
                'mp_cost' => 5,
                'price' => 500,
            ],
            [
                'name' => '战神祝福',
                'type' => 'buff',
                'description' => '战斗开始时触发，提升攻击力并每回合恢复生命（综合型）',
                'trigger_rate' => 100,
                'trigger_timing' => 'start_battle',
                'effect_value' => 20, // 攻击力提升20%（附带每回合5%生命恢复）
                'stamina_cost' => 0,
                'price' => 600,
            ],
            [
                'name' => '连环斩',
                'type' => 'combo',
                'description' => '每回合有概率触发连续2次政击',
                'trigger_rate' => 18,
                'trigger_timing' => 'each_turn',
                'effect_value' => 60, // 每段60%伤害（总计120%）
                'stamina_cost' => 3,
                'mp_cost' => 4,
                'price' => 450,
            ],
            [
                'name' => '完美闪避',
                'type' => 'buff',
                'description' => '战斗开始时触发，大幅提升闪避率（防御/敏捷型）',
                'trigger_rate' => 100,
                'trigger_timing' => 'start_battle',
                'effect_value' => 15, // 闪避率提升15%
                'stamina_cost' => 0,
                'price' => 420,
            ],
            [
                'name' => '暴击强化',
                'type' => 'buff',
                'description' => '战斗开始时触发，提升暴击率和暴击伤害',
                'trigger_rate' => 100,
                'trigger_timing' => 'start_battle',
                'effect_value' => 10, // 暴击率+10%，暴击伤害+20%
                'stamina_cost' => 0,
                'price' => 480,
            ],
            [
                'name' => '反击之刃',
                'type' => 'counter',
                'description' => '受到攻击时有概率反击敌人',
                'trigger_rate' => 30,
                'trigger_timing' => 'on_hit',
                'effect_value' => 80, // 反击伤害80%
                'stamina_cost' => 0,
                'price' => 350,
            ],
            [
                'name' => '吸血',
                'type' => 'lifesteal',
                'description' => '攻击时恢复造成伤害的一定比例生命值',
                'trigger_rate' => 100,
                'trigger_timing' => 'each_turn',
                'effect_value' => 20, // 吸血20%（降低以平衡）
                'stamina_cost' => 0,
                'price' => 550,
            ],
            [
                'name' => '战斗意志',
                'type' => 'berserk',
                'description' => '生命值低于30%时触发，攻击力大幅提升',
                'trigger_rate' => 100,
                'trigger_timing' => 'low_hp',
                'effect_value' => 50, // 攻击力+50%
                'stamina_cost' => 0,
                'price' => 520,
            ],
            [
                'name' => '终结技',
                'type' => 'execute',
                'description' => '对生命值低于20%的敌人造成额外伤害',
                'trigger_rate' => 100,
                'trigger_timing' => 'each_turn',
                'effect_value' => 100, // 额外伤害100%（降低以平衡）
                'stamina_cost' => 0,
                'price' => 580,
            ],
            
            // ===== 敌人专属技能 =====
            [
                'name' => '毒液喷射',
                'type' => 'dot',
                'description' => '攻击时附加毒素，每回合造成持续伤害（3回合）',
                'trigger_rate' => 25,
                'trigger_timing' => 'each_turn',
                'effect_value' => 4, // 每回合伤害4%（基于攻击力）
                'stamina_cost' => 0,
                'price' => 0,
            ],
            [
                'name' => '狂暴',
                'type' => 'berserk',
                'description' => '生命值低于30%时触发，攻击力大幅提升但防御降低',
                'trigger_rate' => 100,
                'trigger_timing' => 'low_hp',
                'effect_value' => 70, // 攻击力提升70%，防御降低50%
                'stamina_cost' => 0,
                'price' => 0,
            ],
            [
                'name' => '吸血',
                'type' => 'lifesteal',
                'description' => '攻击时恢复造成伤害的一定百分比生命值',
                'trigger_rate' => 100,
                'trigger_timing' => 'each_turn',
                'effect_value' => 25, // 吸血25%
                'stamina_cost' => 0,
                'price' => 0,
            ],
            [
                'name' => '反击',
                'type' => 'counter',
                'description' => '受到攻击时有概率进行反击',
                'trigger_rate' => 28,
                'trigger_timing' => 'on_hit',
                'effect_value' => 70, // 反击伤害为攻击力的70%
                'stamina_cost' => 0,
                'price' => 0,
            ],
            [
                'name' => '石肤',
                'type' => 'shield',
                'description' => '战斗开始时获得护盾，吸收伤害',
                'trigger_rate' => 100,
                'trigger_timing' => 'start_battle',
                'effect_value' => 20, // 护盾值为最大生命值的20%
                'stamina_cost' => 0,
                'price' => 0,
            ],
            [
                'name' => '龙息',
                'type' => 'aoe',
                'description' => '喷射烈焰，造成巨额伤害',
                'trigger_rate' => 12,
                'trigger_timing' => 'each_turn',
                'effect_value' => 110, // 额外110%伤害
                'stamina_cost' => 0,
                'price' => 0,
            ],
            [
                'name' => '暗影突袭',
                'type' => 'combo',
                'description' => '快速连续攻击2次',
                'trigger_rate' => 22,
                'trigger_timing' => 'each_turn',
                'effect_value' => 55, // 每次攻击为正常伤害的55%（总计110%）
                'stamina_cost' => 0,
                'price' => 0,
            ],
            [
                'name' => '魔法护盾',
                'type' => 'shield_regen',
                'description' => '每回合恢复护盾值',
                'trigger_rate' => 100,
                'trigger_timing' => 'each_turn',
                'effect_value' => 8, // 每回合恢复最大生命值8%的护盾
                'stamina_cost' => 0,
                'price' => 0,
            ],
            [
                'name' => '嘲讽',
                'type' => 'debuff',
                'description' => '降低对手攻击力',
                'trigger_rate' => 35,
                'trigger_timing' => 'start_battle',
                'effect_value' => 12, // 降低12%攻击力（3回合）
                'stamina_cost' => 0,
                'price' => 0,
            ],
            [
                'name' => '致命一击',
                'type' => 'execute',
                'description' => '对生命值低于20%的目标造成额外伤害',
                'trigger_rate' => 100,
                'trigger_timing' => 'each_turn',
                'effect_value' => 130, // 额外130%伤害
                'stamina_cost' => 0,
                'price' => 0,
            ],
            
            // 特级咒灵·真人技能
            [
                'name' => '无为转变',
                'type' => 'debuff',
                'description' => '攻击无法闪避，20%概率施加恐惧状态降低目标20%攻击力',
                'trigger_rate' => 20,
                'trigger_timing' => 'on_hit',
                'effect_value' => 20,
                'stamina_cost' => 0,
                'price' => 0,
            ],
            [
                'name' => '自闭圆顿裹',
                'type' => 'attack',
                'description' => '对所有目标造成150%魔法伤害，忽略50%防御',
                'trigger_rate' => 100,
                'trigger_timing' => 'each_turn',
                'effect_value' => 150,
                'stamina_cost' => 0,
                'price' => 0,
            ],
            [
                'name' => '身体改造',
                'type' => 'heal',
                'description' => '生命值低于50%时恢复30%生命并获得暴击率提升',
                'trigger_rate' => 100,
                'trigger_timing' => 'low_hp',
                'effect_value' => 30,
                'stamina_cost' => 0,
                'price' => 0,
            ],
            
            // 特级咒灵·漏瑚技能
            [
                'name' => '火焰术式',
                'type' => 'dot',
                'description' => '每次攻击30%概率施加灼烧状态',
                'trigger_rate' => 30,
                'trigger_timing' => 'on_hit',
                'effect_value' => 5,
                'stamina_cost' => 0,
                'price' => 0,
            ],
            [
                'name' => '火砾',
                'type' => 'attack',
                'description' => '造成180%魔法伤害，30%概率晕眩1回合',
                'trigger_rate' => 100,
                'trigger_timing' => 'each_turn',
                'effect_value' => 180,
                'stamina_cost' => 0,
                'price' => 0,
            ],
            [
                'name' => '盖棺铁围山',
                'type' => 'attack',
                'description' => '领域展开：对所有目标造成基于最大生命值10%的真实伤害',
                'trigger_rate' => 100,
                'trigger_timing' => 'each_turn',
                'effect_value' => 10,
                'stamina_cost' => 0,
                'price' => 0,
            ],
            [
                'name' => '火山口',
                'type' => 'counter',
                'description' => '受到攻击时25%概率反击造成50%伤害',
                'trigger_rate' => 25,
                'trigger_timing' => 'on_hit',
                'effect_value' => 50,
                'stamina_cost' => 0,
                'price' => 0,
            ],
            
            // 夏油杰技能
            [
                'name' => '虹龙',
                'type' => 'debuff',
                'description' => '造成160%伤害并沉默目标2回合',
                'trigger_rate' => 100,
                'trigger_timing' => 'each_turn',
                'effect_value' => 160,
                'stamina_cost' => 0,
                'price' => 0,
            ],
            [
                'name' => '百鬼夜行',
                'type' => 'attack',
                'description' => '对所有目标造成120%混合伤害',
                'trigger_rate' => 100,
                'trigger_timing' => 'each_turn',
                'effect_value' => 120,
                'stamina_cost' => 0,
                'price' => 0,
            ],
            [
                'name' => '星之理念',
                'type' => 'buff',
                'description' => '战斗开始时获得MP恢复增益',
                'trigger_rate' => 100,
                'trigger_timing' => 'start_battle',
                'effect_value' => 8,
                'stamina_cost' => 0,
                'price' => 0,
            ],
            
            // 特级咒灵·花御技能
            [
                'name' => '树干重击',
                'type' => 'attack',
                'description' => '造成基于目标最大生命值15%的额外伤害，35%概率流血',
                'trigger_rate' => 100,
                'trigger_timing' => 'each_turn',
                'effect_value' => 15,
                'stamina_cost' => 0,
                'price' => 0,
            ],
            [
                'name' => '树根生长',
                'type' => 'debuff',
                'description' => '降低所有目标20%速度和15%防御',
                'trigger_rate' => 100,
                'trigger_timing' => 'each_turn',
                'effect_value' => 20,
                'stamina_cost' => 0,
                'price' => 0,
            ],
            [
                'name' => '堪景之独服处',
                'type' => 'attack',
                'description' => '领域展开：必中攻击造成200%伤害',
                'trigger_rate' => 100,
                'trigger_timing' => 'each_turn',
                'effect_value' => 200,
                'stamina_cost' => 0,
                'price' => 0,
            ],
            
            // 两面宿傩技能
            [
                'name' => '解',
                'type' => 'attack',
                'description' => '造成180-220%物理伤害，忽略护盾',
                'trigger_rate' => 100,
                'trigger_timing' => 'each_turn',
                'effect_value' => 180,
                'stamina_cost' => 0,
                'price' => 0,
            ],
            [
                'name' => '捌',
                'type' => 'attack',
                'description' => '造成150-190%物理伤害，对高血量目标额外伤害',
                'trigger_rate' => 100,
                'trigger_timing' => 'each_turn',
                'effect_value' => 150,
                'stamina_cost' => 0,
                'price' => 0,
            ],
            [
                'name' => '伏魔御厨子',
                'type' => 'attack',
                'description' => '领域展开：锁定目标造成巨额伤害',
                'trigger_rate' => 100,
                'trigger_timing' => 'each_turn',
                'effect_value' => 300,
                'stamina_cost' => 0,
                'price' => 0,
            ],
            [
                'name' => '开',
                'type' => 'attack',
                'description' => '火属性终结技，造成250%混合真实伤害',
                'trigger_rate' => 100,
                'trigger_timing' => 'each_turn',
                'effect_value' => 250,
                'stamina_cost' => 0,
                'price' => 0,
            ],
            [
                'name' => '御厨子的支配',
                'type' => 'buff',
                'description' => '所有攻击必定暴击，每回合恢复60体力',
                'trigger_rate' => 100,
                'trigger_timing' => 'start_battle',
                'effect_value' => 60,
                'stamina_cost' => 0,
                'price' => 0,
            ],
            [
                'name' => '王之威压',
                'type' => 'debuff',
                'description' => '战斗开始降低所有玩家15%速度和10%暴击率',
                'trigger_rate' => 100,
                'trigger_timing' => 'start_battle',
                'effect_value' => 15,
                'stamina_cost' => 0,
                'price' => 0,
            ],
        ];

        foreach ($skills as $skill) {
            Skill::updateOrCreate(
                ['name' => $skill['name']],
                $skill
            );
        }
    }
}
