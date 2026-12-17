<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{

public function up(): void
{
    // Création de la table des indicateurs de risque.
    Schema::create('report_indicators', function (Blueprint $table) {

        // Identifiant unique de l'indicateur.
        $table->id();

        // Référence vers le signalement concerné.
        $table->foreignId('report_id')
              ->constrained('reports')
              ->cascadeOnDelete();

        // Nom de l'indicateur détecté.
        $table->string('indicator_name');

        // Nombre de points attribués à l'indicateur.
        $table->unsignedTinyInteger('points');

        // Dates de création et de modification.
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('report_indicators');
    }
};
