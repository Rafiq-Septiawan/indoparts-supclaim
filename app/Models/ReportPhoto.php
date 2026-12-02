<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

class ReportPhoto extends Model
{
    protected $fillable = [
        'error_report_id',
        'path',
    ];

    public function errorReport(): BelongsTo
    {
        return $this->belongsTo(ErrorReport::class);
    }

    public function fileExists(): bool
    {
        return ! empty($this->path) && Storage::disk('public')->exists($this->path);
    }
}