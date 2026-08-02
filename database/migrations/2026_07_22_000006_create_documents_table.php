<?php

use App\Models\User;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('documents', function (Blueprint $table) {
            $table->id();
            $table->string('table_cible', 100);
            $table->bigInteger('enregistrement_id');
            $table->string('nom_fichier', 255);
            $table->string('chemin_stockage', 500);
            $table->string('type_mime', 100)->nullable();
            $table->bigInteger('taille_octets')->nullable();
            $table->foreignIdFor(User::class, 'uploaded_by')->nullable()->constrained('users')->onDelete('set null');
            $table->timestamp('created_at')->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('documents');
    }
};
