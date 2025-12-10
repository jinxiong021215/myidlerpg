<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Item extends Model
{
    protected $fillable = [
        'name',
        'type',
        'rarity',
        'attack_bonus',
        'defense_bonus',
        'hp_bonus',
        'level_requirement',
        'description',
    ];

    public function characters(): BelongsToMany
    {
        return $this->belongsToMany(Character::class, 'character_items')
            ->withPivot('is_equipped', 'slot')
            ->withTimestamps();
    }
}
