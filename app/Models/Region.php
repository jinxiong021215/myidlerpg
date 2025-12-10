<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Region extends Model
{
    protected $fillable = [
        'name',
        'description',
        'recommended_level',
        'image',
        'order',
    ];

    public function enemies(): HasMany
    {
        return $this->hasMany(Enemy::class);
    }
}
