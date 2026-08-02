<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('paiements_salaires', function (Blueprint $table) {
            $table->id();
            $table->foreignId('bulletin_id')->constrained('bulletins_paie');
            $table->date('date_paiement')->nullable();
            $table->string('mode_paiement', 30)->nullable();
            $table->string('reference', 100)->nullable();
            $table->string('statut', 20)->default('EN_ATTENTE');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('paiements_salaires');
    }
};
