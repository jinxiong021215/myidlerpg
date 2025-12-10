<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Battle extends Model
{
    protected $fillable = [
        'character_id',
        'enemy_id',
        'is_victory',
        'damage_dealt',
        'damage_taken',
        'experience_gained',
        'winner_remaining_hp',
        'battle_log',
        'battled_at',
    ];

    protected $casts = [
        'is_victory' => 'boolean',
        'battled_at' => 'datetime',
    ];

    public function character(): BelongsTo
    {
        return $this->belongsTo(Character::class);
    }

    public function enemy(): BelongsTo
    {
        return $this->belongsTo(Enemy::class);
    }
}
