<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('immobilisations', function (Blueprint $table) {
            $table->id();
            $table->string('code_qr', 100)->unique();
            $table->string('designation', 200);
            $table->foreignId('categorie_id')->nullable()->constrained('categories_immobilisations');
            $table->date('date_acquisition');
            $table->decimal('valeur_acquisition', 18, 2);
            $table->string('fournisseur', 150)->nullable();
            $table->string('localisation', 150)->nullable();
            $table->foreignId('responsable_id')->nullable()->constrained('employes');
            $table->string('statut', 20)->default('EN_SERVICE');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('immobilisations');
    }
};
