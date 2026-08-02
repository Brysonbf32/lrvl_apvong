<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('controles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('mission_id')->constrained('missions_audit');
            $table->text('description')->nullable();
            $table->date('date_controle')->nullable();
            $table->string('resultat', 20)->nullable();
            $table->foreignId('controleur_id')->nullable()->constrained('users');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('controles');
    }
};
