<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('assurances', function (Blueprint $table) {
            $table->id();
            $table->foreignId('immobilisation_id')->constrained('immobilisations');
            $table->string('compagnie', 150)->nullable();
            $table->string('numero_police', 100)->nullable();
            $table->date('date_debut')->nullable();
            $table->date('date_fin')->nullable();
            $table->decimal('montant_prime', 18, 2)->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('assurances');
    }
};
