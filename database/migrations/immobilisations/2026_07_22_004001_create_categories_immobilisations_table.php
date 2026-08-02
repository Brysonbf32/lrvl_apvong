<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('categories_immobilisations', function (Blueprint $table) {
            $table->id();
            $table->string('nom', 100);
            $table->integer('duree_amortissement_annees')->nullable();
            $table->string('methode_amortissement', 20)->default('LINEAIRE');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('categories_immobilisations');
    }
};
