<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('declarations_tva', function (Blueprint $table) {
            $table->engine('InnoDB');
            $table->charset('utf8mb4');

            $table->id();
            $table->foreignId('entite_id')->constrained('entites')->restrictOnDelete();
            $table->string('periode', 20);
            $table->decimal('montant_collectee', 18, 2)->default(0);
            $table->decimal('montant_deductible', 18, 2)->default(0);
            $table->decimal('montant_du', 18, 2)->default(0);
            $table->string('statut', 20)->default('BROUILLON');
            $table->date('date_declaration')->nullable();
            $table->foreignId('valide_par')->nullable()->constrained('users')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('declarations_tva');
    }
};
