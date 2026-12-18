
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Création de la table tips.
     */
    public function up(): void
    {
        Schema::create('tips', function (Blueprint $table) {

            // Identifiant unique du conseil.
            $table->id();

            // Identifiant de la catégorie associée au conseil.
            // Cette colonne est facultative.
            $table->foreignId('category_id')
                  ->nullable()
                  ->constrained('categories')
                  ->nullOnDelete();

            // Titre du conseil de prévention.
            $table->string('title');

            // Contenu détaillé du conseil.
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
        Schema::dropIfExists('tips');
    }
};


