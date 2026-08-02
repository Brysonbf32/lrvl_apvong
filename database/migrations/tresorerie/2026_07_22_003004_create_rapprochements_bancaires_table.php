<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('rapprochements_bancaires', function (Blueprint $table) {
            $table->id();
            $table->foreignId('banque_id')->constrained('banques');
            $table->string('periode', 20);
            $table->decimal('solde_bancaire', 18, 2)->nullable();
            $table->decimal('solde_comptable', 18, 2)->nullable();
            $table->string('statut', 20)->default('EN_COURS');
            $table->foreignId('effectue_par')->nullable()->constrained('users');
            $table->timestamp('date_rapprochement')->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('rapprochements_bancaires');
    }
};
