<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Tip extends Model
{
    // Définition des champs autorisés pour la création d'un conseil.
    protected $fillable = [
        'category_id',
        'title',
        'content',
    ];

    // Relation : un conseil peut appartenir à une catégorie.
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }
}


