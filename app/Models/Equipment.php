<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Equipment extends Model
{
    protected $table = 'equipment';
    
    protected $fillable = [
        'name',
        'description',
        'type',
        'price',
        'attack_bonus',
        'defense_bonus',
        'hp_bonus',
        'crit_rate_bonus',
        'crit_damage_bonus',
        'dodge_rate_bonus',
        'skill_name',
        'skill_description',
        'skill_trigger_rate',
        'skill_effect_type',
        'skill_effect_value',
    ];

    /**
     * 装备此装备的角色
     */
    public function characters(): HasMany
    {
        return $this->hasMany(Character::class);
    }
}
