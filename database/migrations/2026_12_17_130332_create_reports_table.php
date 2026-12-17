<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{

public function up(): void
{
    // Création de la table des signalements.
    Schema::create('reports', function (Blueprint $table) {

        // Identifiant unique du signalement.
        $table->id();

        // Identifiant de l'utilisateur qui a créé le signalement.
        $table->foreignId('user_id')
              ->constrained('users')
              ->cascadeOnDelete();

        // Identifiant de la catégorie de l'arnaque.
        $table->foreignId('category_id')
              ->constrained('categories')
              ->restrictOnDelete();

        // Titre du signalement.
        $table->string('title');

        // Description détaillée de l'arnaque.
        $table->text('description');

        // Informations suspectes facultatives.
        $table->string('suspicious_url')->nullable();
        $table->string('suspicious_phone')->nullable();
        $table->string('suspicious_email')->nullable();

        // Chemin de la capture d'écran.
        $table->string('screenshot')->nullable();

        // Score de risque calculé par le système.
        $table->unsignedTinyInteger('risk_score')->default(0);

        // Niveau de risque : low, medium ou high.
        $table->string('risk_level')->default('low');

        // État du signalement.
        $table->string('status')->default('pending');

        // Dates de création et de modification.
        $table->timestamps();
    });
}
    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('reports');
    }
};
