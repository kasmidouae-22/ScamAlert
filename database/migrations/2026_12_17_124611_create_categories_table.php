<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Création de la table categories.
     * Cette table permet de stocker les différents types d'arnaques.
     */
    public function up(): void
    {
        Schema::create('categories', function (Blueprint $table) {

            // Création de la clé primaire auto-incrémentée.
            $table->id();

            // Enregistrement du nom de la catégorie.
            // Chaque catégorie doit avoir un nom unique.
            $table->string('name')->unique();

            // Description facultative de la catégorie.
            $table->text('description')->nullable();

            // Création des colonnes created_at et updated_at.
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('categories');
    }
};

