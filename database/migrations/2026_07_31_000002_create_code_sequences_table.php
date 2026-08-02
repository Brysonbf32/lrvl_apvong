<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('code_sequences', function (Blueprint $table) {
            $table->id();
            $table->string('entity')->unique()->comment('Entité métier : employe, client, facture, encaissement, ...');
            $table->string('prefix', 20)->comment('Préfixe de la référence, ex : EMP, CLI, FAC');
            $table->string('separator', 5)->default('-');
            $table->unsignedTinyInteger('pad_length')->default(6);
            $table->unsignedTinyInteger('year_digits')->default(4)->comment('4 = 2026, 2 = 26');
            $table->boolean('include_month')->default(false);
            $table->enum('reset_period', ['none', 'yearly', 'monthly'])->default('yearly');
            $table->unsignedBigInteger('current_value')->default(0);
            $table->timestamp('last_reset_at')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('code_sequences');
    }
};
