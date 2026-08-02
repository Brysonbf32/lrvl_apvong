<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kpis', function (Blueprint $table) {
            $table->id();
            $table->string('nom', 150);
            $table->text('description')->nullable();
            $table->string('module', 50)->nullable();
            $table->string('formule_calcul', 255)->nullable();
            $table->decimal('valeur_cible', 18, 2)->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kpis');
    }
};
