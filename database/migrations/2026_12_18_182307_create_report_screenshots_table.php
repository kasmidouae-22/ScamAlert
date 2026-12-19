<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Création de la table des captures d'écran.
        Schema::create('report_screenshots', function (Blueprint $table) {

            // Identifiant unique de la capture d'écran.
            $table->id();

            // Référence vers le signalement concerné.
            $table->foreignId('report_id')
                ->constrained('reports')
                ->cascadeOnDelete();

            // Chemin de stockage de l'image.
            $table->string('image_path');

            // Dates de création et de modification.
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('report_screenshots');
    }
};
