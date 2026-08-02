<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('lignes_rapprochement', function (Blueprint $table) {
            $table->id();
            $table->foreignId('rapprochement_id')->constrained('rapprochements_bancaires')->cascadeOnDelete();
            $table->foreignId('mouvement_id')->constrained('mouvements_tresorerie');
            $table->boolean('est_pointe')->default(false);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('lignes_rapprochement');
    }
};
