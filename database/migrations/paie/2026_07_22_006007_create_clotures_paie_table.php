<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('clotures_paie', function (Blueprint $table) {
            $table->id();
            $table->string('periode', 20)->unique();
            $table->string('statut', 20)->default('OUVERTE');
            $table->foreignId('cloture_par')->nullable()->constrained('users');
            $table->timestamp('date_cloture')->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('clotures_paie');
    }
};
