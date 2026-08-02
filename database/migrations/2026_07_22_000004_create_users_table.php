<?php

use App\Models\User;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('entite_id')->nullable();
            $table->string('matricule', 30)->unique()->nullable();
            $table->string('nom', 100);
            $table->string('prenom', 100);
            $table->string('email', 150)->unique();
            $table->string('telephone', 30)->nullable();
            $table->string('password', 255);
            $table->rememberToken();
            $table->boolean('mfa_active')->default(false);
            $table->string('statut', 20)->default('ACTIF');
            $table->timestamp('derniere_connexion')->nullable();
            $table->timestamps();

            $table->foreign('entite_id')
                ->references('id')
                ->on('entites')
                ->onDelete('set null');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('users');
    }
};
