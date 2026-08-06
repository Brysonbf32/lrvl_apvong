<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('journaux', function (Blueprint $table) {
            $table->engine('InnoDB');
            $table->charset('utf8mb4');

            $table->id();
            $table->foreignId('entite_id')->constrained('entites')->restrictOnDelete();
            $table->string('code', 10);
            $table->string('libelle', 100);
            $table->string('type_journal', 30);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('journaux');
    }
};
