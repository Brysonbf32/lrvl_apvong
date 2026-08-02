<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('recrutements', function (Blueprint $table) {
            $table->id();
            $table->foreignId('poste_id')->constrained('postes')->onDelete('cascade');
            $table->string('titre_offre', 200);
            $table->text('description')->nullable();
            $table->date('date_publication')->nullable();
            $table->date('date_cloture')->nullable();
            $table->string('statut', 20)->default('OUVERT');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('recrutements');
    }
};
