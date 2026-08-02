<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('alertes', function (Blueprint $table) {
            $table->id();
            $table->string('type_alerte', 50)->nullable();
            $table->string('condition_regle', 255)->nullable();
            $table->foreignId('destinataire_id')->nullable()->constrained('users');
            $table->string('statut', 20)->default('ACTIVE');
            $table->timestamp('date_declenchement')->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('alertes');
    }
};
