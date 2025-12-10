<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class HeroicSpirit extends Model
{
    protected $fillable = [
        'name',
        'title',
        'description',
        'avatar',
        'base_attack',
        'base_defense',
        'base_max_hp',
        'base_max_stamina',
        'base_max_mp',
        'base_crit_rate',
        'base_crit_damage',
        'base_dodge_rate',
        'rarity',
        'price',
    ];

    protected $casts = [
        'base_crit_rate' => 'decimal:2',
        'base_crit_damage' => 'decimal:2',
        'base_dodge_rate' => 'decimal:2',
    ];

    public function characters(): BelongsToMany
    {
        return $this->belongsToMany(Character::class, 'character_heroic_spirit')
            ->withPivot('is_active')
            ->withTimestamps();
    }

    public function skills(): HasMany
    {
        return $this->hasMany(HeroicSpiritSkill::class);
    }
}
