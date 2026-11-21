<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Division extends Model
{
    protected $fillable = [
        'name',
        'has_container_number',
        'can_do_picking',  
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'has_container_number' => 'boolean',
            'can_do_picking' => 'boolean',
            'is_active' => 'boolean',
        ];
    }

    public function groups(): HasMany
    {
        return $this->hasMany(Group::class);
    }
    
}