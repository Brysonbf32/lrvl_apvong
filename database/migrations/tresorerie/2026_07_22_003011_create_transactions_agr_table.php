<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('transactions_agr', function (Blueprint $table) {
            $table->id();
            $table->foreignId('activite_agr_id')->constrained('activites_agr');
            $table->date('date_transaction');
            $table->decimal('montant', 18, 2);
            $table->string('tiers', 200)->nullable();
            $table->string('mode_paiement', 30)->nullable();
            $table->foreignId('mouvement_id')->nullable()->constrained('mouvements_tresorerie');
            $table->string('statut', 20)->default('ENREGISTREE');
            $table->index('activite_agr_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('transactions_agr');
    }
};
