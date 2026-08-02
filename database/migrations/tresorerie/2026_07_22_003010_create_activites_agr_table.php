<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('activites_agr', function (Blueprint $table) {
            $table->id();
            $table->foreignId('entite_id')->constrained('entites');
            $table->string('nom', 150);
            $table->string('type_agr', 30);
            $table->text('description')->nullable();
            $table->foreignId('responsable_id')->nullable()->constrained('employes');
            $table->string('statut', 20)->default('ACTIVE');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('activites_agr');
    }
};
