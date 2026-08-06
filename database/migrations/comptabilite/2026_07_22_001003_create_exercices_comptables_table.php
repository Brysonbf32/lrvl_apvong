<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('exercices_comptables', function (Blueprint $table) {
            $table->engine('InnoDB');
            $table->charset('utf8mb4');

            $table->id();
            $table->foreignId('entite_id')->constrained('entites')->restrictOnDelete();
            $table->integer('annee');
            $table->date('date_debut');
            $table->date('date_fin');
            $table->string('statut', 20)->default('OUVERT');
            $table->foreignId('cloture_par')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('date_cloture')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('exercices_comptables');
    }
};
