<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('financements', function (Blueprint $table) {
            $table->id();
            $table->foreignId('entite_id')->constrained('entites');
            $table->foreignId('bailleur_id')->constrained('bailleurs');
            $table->string('reference_contrat', 100)->nullable();
            $table->string('intitule', 255);
            $table->decimal('montant_accorde', 18, 2);
            $table->foreignId('devise_id')->nullable()->constrained('devises');
            $table->date('date_debut')->nullable();
            $table->date('date_fin')->nullable();
            $table->string('statut', 20)->default('ACTIF');
            $table->foreignId('document_id')->nullable()->constrained('documents');
            $table->foreignId('cree_par')->nullable()->constrained('users');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('financements');
    }
};
