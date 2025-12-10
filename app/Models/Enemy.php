<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Enemy extends Model
{
    protected $fillable = [
        'name',
        'level',
        'str',
        'int',
        'dex',
        'con',
        'vit',
        'base_hit',
        'base_evasion',
        'attack',
        'defense',
        'hp',
        'max_stamina',
        'experience_reward',
        'gold_drop_min',
        'gold_drop_max',
        'crit_rate',
        'crit_damage',
        'dodge_rate',
        'image',
        'region_id',
    ];

    public function battles(): HasMany
    {
        return $this->hasMany(Battle::class);
    }

    public function skills(): BelongsToMany
    {
        return $this->belongsToMany(Skill::class);
    }

    public function region(): BelongsTo
    {
        return $this->belongsTo(Region::class);
    }

    /**
     * 获取总攻击力（基于属性计算）
     */
    public function getTotalAttackAttribute(): float
    {
        return \App\Services\AttributeCalculator::calculateFinalAttack(
            $this->attack,
            0, // 敌人没有装备加成
            $this->str ?? 5,
            0  // 敌人没有英灵加成
        );
    }

    /**
     * 获取总防御力（基于属性计算）
     */
    public function getTotalDefenseAttribute(): float
    {
        return \App\Services\AttributeCalculator::calculateFinalDefense(
            $this->defense,
            0,
            $this->vit ?? 5,
            0
        );
    }

    /**
     * 获取总生命值（基于属性计算）
     */
    public function getTotalMaxHpAttribute(): float
    {
        return \App\Services\AttributeCalculator::calculateFinalHP(
            $this->hp,
            $this->con ?? 5,
            0
        );
    }

    /**
     * 获取最终命中值（基于属性计算）
     */
    public function getFinalHitAttribute(): float
    {
        return \App\Services\AttributeCalculator::calculateFinalHit(
            $this->base_hit ?? 100,
            0,
            $this->dex ?? 5,
            0
        );
    }

    /**
     * 获取最终回避值（基于属性计算）
     */
    public function getFinalEvasionAttribute(): float
    {
        return \App\Services\AttributeCalculator::calculateFinalEvasion(
            $this->base_evasion ?? 100,
            0,
            $this->dex ?? 5,
            0
        );
    }

    /**
     * 获取基础暴击率（基于属性计算）
     */
    public function getFinalBaseCritRateAttribute(): float
    {
        return \App\Services\AttributeCalculator::calculateFinalBaseCritRate(
            ($this->crit_rate ?? 5) / 100,
            0,
            $this->dex ?? 5,
            0
        );
    }
}
