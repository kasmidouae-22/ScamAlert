<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Comment extends Model
{
    // Définition des champs autorisés pour la création d'un commentaire.
    protected $fillable = [
        'report_id',
        'user_id',
        'content',
    ];

    // Relation : un commentaire appartient à un signalement.
    public function report(): BelongsTo
    {
        return $this->belongsTo(Report::class);
    }

    // Relation : un commentaire appartient à un utilisateur.
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}


