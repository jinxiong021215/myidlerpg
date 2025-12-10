<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Skill extends Model
{
    protected $fillable = [
        'name',
        'type',
        'description',
        'trigger_rate',
        'trigger_timing',
        'effect_value',
        'stamina_cost',
        'price',
    ];

    public function characters(): BelongsToMany
    {
        return $this->belongsToMany(Character::class, 'character_skills')
            ->withPivot('is_equipped')
            ->withTimestamps();
    }
}
