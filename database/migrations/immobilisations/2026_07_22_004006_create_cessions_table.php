<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('cessions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('immobilisation_id')->constrained('immobilisations');
            $table->date('date_cession')->nullable();
            $table->decimal('valeur_cession', 18, 2)->nullable();
            $table->string('motif', 255)->nullable();
            $table->string('acquereur', 150)->nullable();
            $table->foreignId('valide_par')->nullable()->constrained('users');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('cessions');
    }
};
