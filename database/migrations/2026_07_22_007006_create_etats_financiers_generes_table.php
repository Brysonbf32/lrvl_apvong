<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('etats_financiers_generes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('entite_id')->constrained('entites');
            $table->string('type_etat', 30);
            $table->unsignedBigInteger('exercice_id')->nullable();
            $table->foreignId('genere_par')->nullable()->constrained('users');
            $table->foreignId('document_id')->nullable()->constrained('documents');
            $table->timestamp('date_generation')->useCurrent();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('etats_financiers_generes');
    }
};
