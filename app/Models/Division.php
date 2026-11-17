<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Division extends Model
{
    protected $fillable = [
        'name',
        'has_container_number',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'has_container_number' => 'boolean',
            'is_active' => 'boolean',
        ];
    }
}