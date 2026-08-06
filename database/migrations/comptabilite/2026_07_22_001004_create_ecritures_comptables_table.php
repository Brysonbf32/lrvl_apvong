<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ecritures_comptables', function (Blueprint $table) {
            $table->engine('InnoDB');
            $table->charset('utf8mb4');

            $table->id();
            $table->string('numero_ecriture', 30)->unique();
            $table->foreignId('journal_id')->constrained('journaux')->restrictOnDelete();
            $table->foreignId('exercice_id')->constrained('exercices_comptables')->restrictOnDelete();
            $table->date('date_ecriture');
            $table->string('libelle', 255)->nullable();
            $table->string('reference_piece', 100)->nullable();
            $table->string('statut', 20)->default('BROUILLON');
            $table->foreignId('cree_par')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('valide_par')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('date_validation')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ecritures_comptables');
    }
};
