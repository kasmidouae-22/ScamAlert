
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Création de la table report_reviews.
     */
    public function up(): void
    {
        Schema::create('report_reviews', function (Blueprint $table) {

            // Identifiant unique de la révision.
            $table->id();

            // Identifiant du signalement concerné.
            $table->foreignId('report_id')
                  ->constrained('reports')
                  ->cascadeOnDelete();

            // Identifiant de l'administrateur qui effectue la révision.
            $table->foreignId('admin_id')
                  ->constrained('users')
                  ->restrictOnDelete();

            // Commentaire ajouté par l'administrateur.
            $table->text('comment');

            // Décision prise par l'administrateur.
            $table->string('decision');

            // Dates de création et de modification.
            $table->timestamps();
        });
    }

    /**
     * Suppression de la table en cas de rollback.
     */
    public function down(): void
    {
        Schema::dropIfExists('report_reviews');
    }
};



