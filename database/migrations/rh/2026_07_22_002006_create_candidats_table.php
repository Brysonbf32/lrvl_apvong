<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('candidats', function (Blueprint $table) {
            $table->id();
            $table->foreignId('recrutement_id')->constrained('recrutements')->onDelete('cascade');
            $table->string('nom', 100);
            $table->string('prenom', 100);
            $table->string('email', 150);
            $table->string('telephone', 30)->nullable();
            $table->foreignId('cv_document_id')->nullable()->constrained('documents')->nullOnDelete();
            $table->string('statut', 30)->default('RECU');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('candidats');
    }
};
