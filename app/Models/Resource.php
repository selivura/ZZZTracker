<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Resource extends Model
{
    use HasFactory;

    public function user(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'user_resources');
    }

    public function heroesUsingResourceA(): HasMany
    {
        return $this->hasMany(Hero::class, 'core_skill_resource_A_id');
    }

    public function heroesUsingResourceS(): HasMany
    {
        return $this->hasMany(Hero::class, 'core_skill_resource_S_id');
    }
}
