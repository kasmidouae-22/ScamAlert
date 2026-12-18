<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ReportReview extends Model
{
    // Définition des champs autorisés pour la création d'une révision.
    protected $fillable = [
        'report_id',
        'admin_id',
        'comment',
        'decision',
    ];

    // Relation : une révision appartient à un signalement.
    public function report(): BelongsTo
    {
        return $this->belongsTo(Report::class);
    }

    // Relation : une révision est effectuée par un administrateur.
    public function admin(): BelongsTo
    {
        return $this->belongsTo(User::class, 'admin_id');
    }
}


