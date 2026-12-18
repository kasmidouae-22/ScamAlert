
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Création de la table comments.
     */
    public function up(): void
    {
        Schema::create('comments', function (Blueprint $table) {

            // Identifiant unique du commentaire.
            $table->id();

            // Identifiant du signalement concerné.
            $table->foreignId('report_id')
                  ->constrained('reports')
                  ->cascadeOnDelete();

            // Identifiant de l'utilisateur qui a écrit le commentaire.
            $table->foreignId('user_id')
                  ->constrained('users')
                  ->cascadeOnDelete();

            // Contenu du commentaire.
            $table->text('content');

            // Dates de création et de modification.
            $table->timestamps();
        });
    }

    /**
     * Suppression de la table en cas de rollback.
     */
    public function down(): void
    {
        Schema::dropIfExists('comments');
    }
};



