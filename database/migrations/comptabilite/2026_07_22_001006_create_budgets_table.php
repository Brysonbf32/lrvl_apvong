<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('budgets', function (Blueprint $table) {
            $table->engine('InnoDB');
            $table->charset('utf8mb4');

            $table->id();
            $table->foreignId('exercice_id')->constrained('exercices_comptables')->restrictOnDelete();
            $table->foreignId('compte_id')->constrained('plan_comptable')->restrictOnDelete();
            $table->unsignedBigInteger('departement_id')->nullable();
            $table->string('periode', 20)->nullable();
            $table->decimal('montant_prevu', 18, 2);
            $table->decimal('montant_engage', 18, 2)->default(0);
            $table->decimal('montant_realise', 18, 2)->default(0);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('budgets');
    }
};
