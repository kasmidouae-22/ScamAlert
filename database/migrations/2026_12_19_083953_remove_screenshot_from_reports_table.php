<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Vérifier si la colonne existe avant de la supprimer.
        if (Schema::hasColumn('reports', 'screenshot')) {
            Schema::table('reports', function (Blueprint $table) {
                $table->dropColumn('screenshot');
            });
        }
    }

    public function down(): void
    {
        // Restaurer la colonne uniquement si elle n'existe pas.
        if (!Schema::hasColumn('reports', 'screenshot')) {
            Schema::table('reports', function (Blueprint $table) {
                $table->string('screenshot')->nullable();
            });
        }
    }
};
