<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('recommandations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('mission_id')->constrained('missions_audit');
            $table->foreignId('anomalie_id')->nullable()->constrained('anomalies');
            $table->text('description');
            $table->foreignId('responsable_id')->nullable()->constrained('users');
            $table->date('delai_echeance')->nullable();
            $table->string('statut', 20)->default('A_TRAITER');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('recommandations');
    }
};
