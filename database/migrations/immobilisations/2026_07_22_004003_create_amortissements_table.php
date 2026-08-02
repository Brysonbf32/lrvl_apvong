<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('amortissements', function (Blueprint $table) {
            $table->id();
            $table->foreignId('immobilisation_id')->constrained('immobilisations');
            $table->foreignId('exercice_id')->nullable()->constrained('exercices_comptables');
            $table->decimal('annuite', 18, 2)->nullable();
            $table->decimal('valeur_nette_comptable', 18, 2)->nullable();
            $table->date('date_calcul')->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('amortissements');
    }
};
