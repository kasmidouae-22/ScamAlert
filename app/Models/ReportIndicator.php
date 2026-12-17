<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ReportIndicator extends Model
{
    // Définition des champs autorisés pour l'enregistrement.
    protected $fillable = [
        'report_id',
        'indicator_name',
        'points',
    ];

    // Relation : un indicateur appartient à un signalement.
    public function report(): BelongsTo
    {
        return $this->belongsTo(Report::class);
    }
}
