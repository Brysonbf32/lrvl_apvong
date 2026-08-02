<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('mouvements_tresorerie', function (Blueprint $table) {
            $table->id();
            $table->string('type_mouvement', 15);
            $table->foreignId('caisse_id')->nullable()->constrained('caisses');
            $table->foreignId('banque_id')->nullable()->constrained('banques');
            $table->date('date_mouvement');
            $table->decimal('montant', 18, 2);
            $table->string('tiers', 200)->nullable();
            $table->string('categorie', 100)->nullable();
            $table->string('motif', 255)->nullable();
            $table->string('reference', 100)->nullable();
            $table->foreignId('ecriture_id')->nullable()->constrained('ecritures_comptables');
            $table->foreignId('cree_par')->nullable()->constrained('users');
            $table->foreignId('valide_par')->nullable()->constrained('users');
            $table->string('statut', 20)->default('EN_ATTENTE');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('mouvements_tresorerie');
    }
};
