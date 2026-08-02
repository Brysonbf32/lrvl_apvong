<?php

use App\Models\User;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('sauvegardes_bd', function (Blueprint $table) {
            $table->id();
            $table->foreignIdFor(User::class, 'declenchee_par')->nullable()->constrained('users')->onDelete('set null');
            $table->string('type_sauvegarde', 20)->default('MANUELLE');
            $table->string('chemin_fichier', 500)->nullable();
            $table->string('statut', 20)->default('EN_COURS');
            $table->timestamp('created_at')->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sauvegardes_bd');
    }
};
