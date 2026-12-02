<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class WorkLog extends Model
{
    public const WORK_FILTERS = [
        'Produksi 1',
        'Produksi 2',
    ];

    protected $fillable = [
        'user_id',
        'division_id',
        'type',
        'spk_code',
        'item_name',
        'quantity',
        'work_filter',
        'status',
        'started_at',
        'finished_at',
    ];

    protected function casts(): array
    {
        return [
            'quantity'    => 'integer',
            'started_at'  => 'datetime',
            'finished_at' => 'datetime',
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

    public function segments(): HasMany
    {
        return $this->hasMany(WorkLogSegment::class);
    }
}