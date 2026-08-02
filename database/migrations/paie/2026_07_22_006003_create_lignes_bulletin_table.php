<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('lignes_bulletin', function (Blueprint $table) {
            $table->id();
            $table->foreignId('bulletin_id')->constrained('bulletins_paie')->cascadeOnDelete();
            $table->foreignId('rubrique_id')->constrained('rubriques_paie');
            $table->decimal('montant', 18, 2);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('lignes_bulletin');
    }
};
