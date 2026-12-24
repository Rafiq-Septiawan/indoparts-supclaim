<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Division extends Model
{
    protected $fillable = [
        'name',
        'can_do_picking',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'can_do_picking' => 'boolean',
            'is_active' => 'boolean',
        ];
    }

    public function isReceiving(): bool
    {
        return mb_strtolower(trim((string) $this->name)) === 'receiving';
    }
}