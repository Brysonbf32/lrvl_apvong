<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('lignes_ecritures', function (Blueprint $table) {
            $table->engine('InnoDB');
            $table->charset('utf8mb4');

            $table->id();
            $table->foreignId('ecriture_id')->constrained('ecritures_comptables')->restrictOnDelete();
            $table->foreignId('compte_id')->constrained('plan_comptable')->restrictOnDelete();
            $table->string('libelle', 255)->nullable();
            $table->decimal('debit', 18, 2)->default(0);
            $table->decimal('credit', 18, 2)->default(0);
            $table->foreignId('devise_id')->nullable()->constrained('devises')->nullOnDelete();
            $table->decimal('taux_change', 18, 6)->default(1);
            $table->integer('ordre')->default(0);

            $table->index('compte_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('lignes_ecritures');
    }
};
