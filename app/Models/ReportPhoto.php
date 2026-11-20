<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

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
}