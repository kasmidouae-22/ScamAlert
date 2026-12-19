<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ReportScreenshot extends Model
{
    protected $fillable = [
        'report_id',
        'image_path',
    ];

    // Relation : une capture d'écran appartient à un signalement.
    public function report(): BelongsTo
    {
        return $this->belongsTo(Report::class);
    }
}
