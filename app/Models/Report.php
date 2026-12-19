<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Report extends Model
{
    // Définition des champs autorisés pour la création d'un signalement.
    protected $fillable = [
        'user_id',
        'category_id',
        'title',
        'description',
        'suspicious_url',
        'suspicious_phone',
        'suspicious_email',
    ];

    // Relation : un signalement appartient à un utilisateur.
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    // Relation : un signalement appartient à une catégorie.
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    // Relation : un signalement possède plusieurs indicateurs.
    public function indicators(): HasMany
    {
        return $this->hasMany(ReportIndicator::class);
    }
    // Relation : un signalement peut avoir plusieurs captures d'écran.
    public function screenshots(): HasMany
    {
        return $this->hasMany(ReportScreenshot::class);
    }
}
