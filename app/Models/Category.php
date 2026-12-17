<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Category extends Model
{
    // Définition des champs autorisés pour la création d'une catégorie.
    protected $fillable = [
        'name',
        'description',
    ];

    // Relation : une catégorie peut contenir plusieurs signalements.
    public function reports(): HasMany
    {
        return $this->hasMany(Report::class);
    }
}
