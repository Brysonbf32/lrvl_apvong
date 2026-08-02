<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('previsions_tresorerie', function (Blueprint $table) {
            $table->id();
            $table->foreignId('entite_id')->constrained('entites');
            $table->string('periode', 20);
            $table->string('categorie', 100)->nullable();
            $table->decimal('montant_prevu', 18, 2)->nullable();
            $table->decimal('montant_reel', 18, 2)->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('previsions_tresorerie');
    }
};
