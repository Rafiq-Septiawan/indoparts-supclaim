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
        'supplier_id',
        'custom_supplier_name',
        'custom_supplier_type',
        'report_date',
        'container_number',
        'item_name',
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

    // Divisi pelapor saat laporan dibuat
    public function division(): BelongsTo
    {
        return $this->belongsTo(Division::class);
    }

    public function supplier(): BelongsTo
    {
        return $this->belongsTo(Supplier::class);
    }

    public function supplierDisplayName(): string
    {
        return $this->supplier?->name ?? $this->custom_supplier_name ?? '-';
    }

    public function supplierDisplayType(): string
    {
        return (string) ($this->supplier?->type ?? $this->custom_supplier_type ?? '');
    }

    public function photos(): HasMany
    {
        return $this->hasMany(ReportPhoto::class);
    }
}