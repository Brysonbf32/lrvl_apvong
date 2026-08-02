<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('risques', function (Blueprint $table) {
            $table->id();
            $table->foreignId('mission_id')->constrained('missions_audit');
            $table->text('description')->nullable();
            $table->string('categorie_risque', 50)->nullable();
            $table->string('probabilite', 20)->nullable();
            $table->string('impact', 20)->nullable();
            $table->string('niveau_global', 20)->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('risques');
    }
};
