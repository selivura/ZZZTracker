<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Hero extends Model
{
    use HasFactory;
    protected $fillable = [
        'name',
        'rarity',
        'element',
        'specialty',
        'core_skill_resource_A_id',
        'core_skill_resource_S_id'
    ];
    public function coreSkillResourceA(): BelongsTo
    {
        return $this->belongsTo(Resource::class, 'core_skill_resource_A_id');
    }

    public function coreSkillResourceS(): BelongsTo
    {
        return $this->belongsTo(Resource::class, 'core_skill_resource_S_id');
    }
}
