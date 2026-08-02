<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('caisses', function (Blueprint $table) {
            $table->id();
            $table->foreignId('entite_id')->constrained('entites');
            $table->string('nom', 100);
            $table->foreignId('responsable_id')->nullable()->constrained('employes');
            $table->foreignId('devise_id')->nullable()->constrained('devises');
            $table->decimal('solde_actuel', 18, 2)->default(0);
            $table->string('statut', 20)->default('ACTIVE');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('caisses');
    }
};
