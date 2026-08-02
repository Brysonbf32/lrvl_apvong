<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('missions_audit', function (Blueprint $table) {
            $table->id();
            $table->string('titre', 200);
            $table->string('type_mission', 30)->nullable();
            $table->text('perimetre')->nullable();
            $table->date('date_debut')->nullable();
            $table->date('date_fin')->nullable();
            $table->foreignId('auditeur_id')->nullable()->constrained('users');
            $table->string('statut', 20)->default('PLANIFIEE');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('missions_audit');
    }
};
