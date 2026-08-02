<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kpi_valeurs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('kpi_id')->constrained('kpis');
            $table->string('periode', 20)->nullable();
            $table->decimal('valeur', 18, 2)->nullable();
            $table->timestamp('date_calcul')->useCurrent();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kpi_valeurs');
    }
};
