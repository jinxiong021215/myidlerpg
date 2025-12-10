<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Character extends Model
{
    protected $fillable = [
        'user_id',
        'name',
        'level',
        'str',
        'int',
        'dex',
        'con',
        'vit',
        'base_hit',
        'base_evasion',
        'experience',
        'experience_to_next_level',
        'attack',
        'defense',
        'max_hp',
        'current_hp',
        'stamina',
        'max_stamina',
        'max_mp',
        'current_mp',
        'crit_rate',
        'crit_damage',
        'dodge_rate',
        'is_auto_battle',
        'auto_battle_target_level',
        'last_battle_at',
        'last_quick_stamina_restore_at',
        'quick_stamina_restore_count',
        'total_battles',
        'total_wins',
        'total_losses',
        'weapon_id',
        'armor_id',
        'accessory_id',
        'gold',
    ];

    protected $casts = [
        'is_auto_battle' => 'boolean',
        'last_battle_at' => 'datetime',
        'last_quick_stamina_restore_at' => 'datetime',
    ];

    /**
     * 确保体力不会变成负数
     */
    public function setStaminaAttribute($value): void
    {
        $this->attributes['stamina'] = max(100, (int) $value);
    }

    /**
     * 安全地消耗体力
     */
    public function consumeStamina(int $amount): bool
    {
        if ($this->stamina < $amount) {
            return false; // 体力不足
        }
        
        $this->stamina = max(0, $this->stamina - $amount);
        return true;
    }

    /**
     * 安全地恢复体力
     */
    public function restoreStamina(int $amount): void
    {
        $this->stamina = min($this->max_stamina, $this->stamina + $amount);
    }

    /**
     * 检查是否有足够的体力
     */
    public function hasStamina(int $amount = 0): bool
    {
        return $this->stamina >= $amount;
    }

    /**
     * 检查是否可以快速恢复体力
     */
    public function canQuickRestoreStamina(): bool
    {
        // 如果体力已满，不需要恢复
        if ($this->stamina >= $this->max_stamina) {
            return false;
        }

        // 检查冷却时间：每小时可以快速恢复一次
        if ($this->last_quick_stamina_restore_at) {
            $hoursSinceLastRestore = now()->diffInHours($this->last_quick_stamina_restore_at);
            if ($hoursSinceLastRestore < 1) {
                return false; // 还在冷却中
            }
        }

        return true;
    }

    /**
     * 获取快速恢复体力的剩余冷却时间（秒）
     */
    public function getQuickRestoreCooldownSeconds(): int
    {
        if (!$this->last_quick_stamina_restore_at) {
            return 0;
        }

        $secondsSinceLastRestore = now()->diffInSeconds($this->last_quick_stamina_restore_at);
        $cooldownSeconds = 3600; // 1小时 = 3600秒
        
        if ($secondsSinceLastRestore >= $cooldownSeconds) {
            return 0;
        }

        return $cooldownSeconds - $secondsSinceLastRestore;
    }

    /**
     * 快速恢复体力（恢复50%或全部，取较小值）
     */
    public function quickRestoreStamina(): bool
    {
        if (!$this->canQuickRestoreStamina()) {
            return false;
        }

        // 恢复50%体力或恢复到满，取较小值
        $restoreAmount = min(
            (int) ($this->max_stamina * 0.5),
            $this->max_stamina - $this->stamina
        );

        $this->restoreStamina($restoreAmount);
        $this->last_quick_stamina_restore_at = now();
        $this->quick_stamina_restore_count += 1;
        $this->save();

        return true;
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function battles(): HasMany
    {
        return $this->hasMany(Battle::class);
    }

    public function weapon(): BelongsTo
    {
        return $this->belongsTo(Equipment::class, 'weapon_id');
    }

    public function armor(): BelongsTo
    {
        return $this->belongsTo(Equipment::class, 'armor_id');
    }

    public function accessory(): BelongsTo
    {
        return $this->belongsTo(Equipment::class, 'accessory_id');
    }

    public function inventory(): BelongsToMany
    {
        return $this->belongsToMany(Equipment::class, 'character_equipment')
            ->withPivot('is_equipped')
            ->withTimestamps();
    }

    public function equippedEquipment(): BelongsToMany
    {
        return $this->inventory()->wherePivot('is_equipped', true);
    }

    public function skills(): BelongsToMany
    {
        return $this->belongsToMany(Skill::class, 'character_skills')
            ->withPivot('is_equipped')
            ->withTimestamps();
    }

    public function equippedSkills(): BelongsToMany
    {
        return $this->skills()->wherePivot('is_equipped', true);
    }

    public function heroicSpirits(): BelongsToMany
    {
        return $this->belongsToMany(HeroicSpirit::class, 'character_heroic_spirit')
            ->withPivot('is_active')
            ->withTimestamps();
    }

    public function activeHeroicSpirit()
    {
        return $this->heroicSpirits()->wherePivot('is_active', true)->first();
    }

    public function items(): BelongsToMany
    {
        return $this->belongsToMany(Item::class, 'character_items')
            ->withPivot('is_equipped', 'slot')
            ->withTimestamps();
    }

    public function equippedItems(): BelongsToMany
    {
        return $this->items()->wherePivot('is_equipped', true);
    }

    /**
     * 获取总攻击力（基于属性计算）
     */
    public function getTotalAttackAttribute(): float
    {
        $activeSpirit = $this->activeHeroicSpirit();
        $baseAttack = $activeSpirit ? $activeSpirit->base_attack : $this->attack;
        $weaponAttack = $this->weapon ? $this->weapon->attack_bonus : 0;
        $armorAttack = $this->armor ? $this->armor->attack_bonus : 0;
        $accessoryAttack = $this->accessory ? $this->accessory->attack_bonus : 0;
        $spiritBonus = $activeSpirit ? $activeSpirit->attack_bonus : 0;

        return \App\Services\AttributeCalculator::calculateFinalAttack(
            $baseAttack,
            $weaponAttack + $armorAttack + $accessoryAttack,
            $this->str ?? 5,
            $spiritBonus
        );
    }

    /**
     * 获取总防御力（基于属性计算）
     */
    public function getTotalDefenseAttribute(): float
    {
        $activeSpirit = $this->activeHeroicSpirit();
        $baseDefense = $activeSpirit ? $activeSpirit->base_defense : $this->defense;
        $weaponDefense = $this->weapon ? $this->weapon->defense_bonus : 0;
        $armorDefense = $this->armor ? $this->armor->defense_bonus : 0;
        $accessoryDefense = $this->accessory ? $this->accessory->defense_bonus : 0;
        $spiritBonus = $activeSpirit ? $activeSpirit->defense_bonus : 0;

        return \App\Services\AttributeCalculator::calculateFinalDefense(
            $baseDefense,
            $weaponDefense + $armorDefense + $accessoryDefense,
            $this->vit ?? 5,
            $spiritBonus
        );
    }

    /**
     * 获取总生命值（基于属性计算）
     */
    public function getTotalMaxHpAttribute(): float
    {
        $activeSpirit = $this->activeHeroicSpirit();
        $baseHP = $activeSpirit ? $activeSpirit->base_hp : $this->max_hp;
        $spiritBonus = $activeSpirit ? $activeSpirit->hp_bonus : 0;

        return \App\Services\AttributeCalculator::calculateFinalHP(
            $baseHP,
            $this->con ?? 5,
            $spiritBonus
        );
    }

    /**
     * 获取总体力（基于属性计算）
     */
    public function getTotalMaxStaminaAttribute(): float
    {
        $activeSpirit = $this->activeHeroicSpirit();
        $baseStamina = $this->max_stamina;
        $equipmentBonus = 0; // 未来可添加装备加成
        $spiritBonus = $activeSpirit ? $activeSpirit->stamina_bonus : 0;

        return \App\Services\AttributeCalculator::calculateFinalStamina(
            $baseStamina,
            $equipmentBonus,
            $this->con ?? 5,
            $spiritBonus
        );
    }

    /**
     * 获取总魔力（基于属性计算）
     */
    public function getTotalMaxMpAttribute(): float
    {
        $activeSpirit = $this->activeHeroicSpirit();
        $baseMP = $activeSpirit ? $activeSpirit->base_mp : ($this->max_mp ?? 100);
        $equipmentBonus = 0; // 未来可添加装备加成
        $spiritBonus = $activeSpirit ? $activeSpirit->mp_bonus : 0;

        return \App\Services\AttributeCalculator::calculateFinalMP(
            $baseMP,
            $equipmentBonus,
            $this->int ?? 5,
            $spiritBonus
        );
    }

    /**
     * 获取最终命中值（基于属性计算）
     */
    public function getFinalHitAttribute(): float
    {
        $activeSpirit = $this->activeHeroicSpirit();
        $baseHit = $this->base_hit ?? 100;
        $equipmentBonus = 0; // 未来可添加装备加成
        $spiritBonus = $activeSpirit ? ($activeSpirit->hit_bonus ?? 0) : 0;

        return \App\Services\AttributeCalculator::calculateFinalHit(
            $baseHit,
            $equipmentBonus,
            $this->dex ?? 5,
            $spiritBonus
        );
    }

    /**
     * 获取最终回避值（基于属性计算）
     */
    public function getFinalEvasionAttribute(): float
    {
        $activeSpirit = $this->activeHeroicSpirit();
        $baseEvasion = $this->base_evasion ?? 100;
        $equipmentBonus = 0; // 未来可添加装备加成
        $spiritBonus = $activeSpirit ? ($activeSpirit->evasion_bonus ?? 0) : 0;

        return \App\Services\AttributeCalculator::calculateFinalEvasion(
            $baseEvasion,
            $equipmentBonus,
            $this->dex ?? 5,
            $spiritBonus
        );
    }

    /**
     * 获取基础暴击率（基于属性计算）
     */
    public function getFinalBaseCritRateAttribute(): float
    {
        $activeSpirit = $this->activeHeroicSpirit();
        $baseCritRate = $activeSpirit ? ($activeSpirit->base_crit_rate ?? 0.05) : ($this->crit_rate ?? 5) / 100;
        $equipmentBonus = 0; // 未来可添加装备暴击加成
        $spiritBonus = $activeSpirit ? ($activeSpirit->crit_rate_bonus ?? 0) : 0;

        return \App\Services\AttributeCalculator::calculateFinalBaseCritRate(
            $baseCritRate,
            $equipmentBonus,
            $this->dex ?? 5,
            $spiritBonus
        );
    }

    public function getTotalCritRateAttribute(): float
    {
        $activeSpirit = $this->activeHeroicSpirit();
        $baseCritRate = $activeSpirit ? ($activeSpirit->base_crit_rate * 100) : ($this->crit_rate ?? 5);
        $weaponBonus = $this->weapon ? $this->weapon->crit_rate_bonus : 0;
        $armorBonus = $this->armor ? $this->armor->crit_rate_bonus : 0;
        $accessoryBonus = $this->accessory ? $this->accessory->crit_rate_bonus : 0;
        return $baseCritRate + $weaponBonus + $armorBonus + $accessoryBonus;
    }

    public function getTotalCritDamageAttribute(): float
    {
        $activeSpirit = $this->activeHeroicSpirit();
        $baseCritDamage = $activeSpirit ? ($activeSpirit->base_crit_damage * 100) : ($this->crit_damage ?? 150);
        $weaponBonus = $this->weapon ? $this->weapon->crit_damage_bonus : 0;
        $armorBonus = $this->armor ? $this->armor->crit_damage_bonus : 0;
        $accessoryBonus = $this->accessory ? $this->accessory->crit_damage_bonus : 0;
        return $baseCritDamage + $weaponBonus + $armorBonus + $accessoryBonus;
    }

    public function getTotalDodgeRateAttribute(): float
    {
        $activeSpirit = $this->activeHeroicSpirit();
        $baseDodgeRate = $activeSpirit ? ($activeSpirit->base_dodge_rate * 100) : ($this->dodge_rate ?? 5);
        $weaponBonus = $this->weapon ? $this->weapon->dodge_rate_bonus : 0;
        $armorBonus = $this->armor ? $this->armor->dodge_rate_bonus : 0;
        $accessoryBonus = $this->accessory ? $this->accessory->dodge_rate_bonus : 0;
        return $baseDodgeRate + $weaponBonus + $armorBonus + $accessoryBonus;
    }

    public function addExperience(int $amount): void
    {
        $this->experience += $amount;
        
        while ($this->experience >= $this->experience_to_next_level) {
            $this->levelUp();
        }
        
        $this->save();
    }

    protected function levelUp(): void
    {
        $this->experience -= $this->experience_to_next_level;
        $this->level += 1;
        
        // 动态属性成长：前期成长快，后期成长慢
        $levelFactor = 1.0;
        if ($this->level <= 10) {
            $levelFactor = 1.2; // 前10级成长快
        } elseif ($this->level <= 30) {
            $levelFactor = 1.0; // 中期正常
        } else {
            $levelFactor = 0.8; // 后期成长慢
        }
        
        // 每级增加属性（带成长因子）
        $this->attack += (int) (5 * $levelFactor);
        $this->defense += (int) (3 * $levelFactor);
        $this->max_hp += (int) (20 * $levelFactor);
        $this->current_hp = $this->max_hp; // 升级时恢复满血
        
        // 每10级增加体力上限
        if ($this->level % 10 == 0) {
            $this->max_stamina += 10;
            $this->stamina = $this->max_stamina; // 升级时恢复满体力
            // 确保体力不为负数
            $this->stamina = max(0, $this->stamina);
        }
        
        // 计算下一级所需经验（更平滑的曲线）
        $baseExp = 100;
        $expMultiplier = 1.0 + ($this->level * 0.05); // 每级增加5%经验需求
        $this->experience_to_next_level = (int) ($baseExp * pow(1.4, $this->level - 1));
    }

    /**
     * 获取当前激活的英灵（访问器，方便视图使用）
     */
    public function getActiveSpiritAttribute()
    {
        return $this->activeHeroicSpirit();
    }
}
