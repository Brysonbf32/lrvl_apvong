<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('banques', function (Blueprint $table) {
            $table->id();
            $table->foreignId('entite_id')->constrained('entites');
            $table->string('nom_banque', 150);
            $table->string('numero_compte', 50)->nullable();
            $table->string('iban', 50)->nullable();
            $table->string('swift', 20)->nullable();
            $table->foreignId('devise_id')->nullable()->constrained('devises');
            $table->decimal('solde_actuel', 18, 2)->default(0);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('banques');
    }
};
