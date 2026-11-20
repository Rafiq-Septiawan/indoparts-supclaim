<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ErrorReport extends Model
{
    protected $fillable = [
        'user_id',
        'division_id',
        'group_id',
        'supplier_id',
        'report_date',
        'container_number',
        'quantity',
        'unit',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'report_date' => 'date',
            'quantity' => 'integer',
        ];
    }

    // Pelapor
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    // Divisi asal pelapor saat laporan dibuat
    public function division(): BelongsTo
    {
        return $this->belongsTo(Division::class);
    }

    // Kelompok tempat melapor
    public function group(): BelongsTo
    {
        return $this->belongsTo(Group::class);
    }

    public function supplier(): BelongsTo
    {
        return $this->belongsTo(Supplier::class);
    }

    public function photos(): HasMany
    {
        return $this->hasMany(ReportPhoto::class);
    }
}