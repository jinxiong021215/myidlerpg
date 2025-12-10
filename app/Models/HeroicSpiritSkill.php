<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class HeroicSpiritSkill extends Model
{
    protected $fillable = [
        'heroic_spirit_id',
        'name',
        'type',
        'description',
        'trigger_rate',
        'trigger_timing',
        'effect_value',
        'stamina_cost',
        'mp_cost',
    ];

    public function heroicSpirit(): BelongsTo
    {
        return $this->belongsTo(HeroicSpirit::class);
    }
}
