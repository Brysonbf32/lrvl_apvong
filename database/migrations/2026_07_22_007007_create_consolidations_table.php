<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('consolidations', function (Blueprint $table) {
            $table->id();
            $table->integer('exercice_annee');
            $table->foreignId('entite_id')->constrained('entites');
            $table->unsignedBigInteger('compte_id');

            $table->decimal('montant_consolide', 18, 2)->nullable();
            $table->timestamp('date_generation')->useCurrent();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('consolidations');
    }
};
