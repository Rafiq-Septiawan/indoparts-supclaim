<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Builder;

class Placement extends Model
{
    protected $fillable = [
        'user_id',
        'division_id',
        'group_id',
        'position',
        'start_date',
        'end_date',
    ];

    public const POSITIONS = [
        'user'  => 'User',
        'kapok' => 'Kapok',
    ];
    
    protected function casts(): array
    {
        return [
            'start_date' => 'date',
            'end_date' => 'date',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function division(): BelongsTo
    {
        return $this->belongsTo(Division::class);
    }

    public function group(): BelongsTo
    {
        return $this->belongsTo(Group::class);
    }

        public function scopeActive(Builder $query, $date = null): Builder
    {
        $date = $date ?? today();

        return $query->whereDate('start_date', '<=', $date)
            ->where(function ($q) use ($date) {
                $q->whereNull('end_date')
                  ->orWhereDate('end_date', '>=', $date);
            });
    }
}