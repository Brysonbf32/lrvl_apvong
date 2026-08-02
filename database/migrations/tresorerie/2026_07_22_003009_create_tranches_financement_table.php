<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tranches_financement', function (Blueprint $table) {
            $table->id();
            $table->foreignId('financement_id')->constrained('financements')->cascadeOnDelete();
            $table->integer('numero_tranche');
            $table->decimal('montant_prevu', 18, 2);
            $table->date('date_prevue')->nullable();
            $table->decimal('montant_recu', 18, 2)->nullable();
            $table->date('date_reception')->nullable();
            $table->foreignId('mouvement_id')->nullable()->constrained('mouvements_tresorerie');
            $table->string('statut', 20)->default('ATTENDUE');
            $table->index('financement_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tranches_financement');
    }
};
