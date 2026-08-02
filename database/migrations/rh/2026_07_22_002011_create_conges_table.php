<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('conges', function (Blueprint $table) {
            $table->id();
            $table->foreignId('employe_id')->constrained('employes')->onDelete('cascade');
            $table->foreignId('type_conge_id')->constrained('types_conges')->onDelete('cascade');
            $table->date('date_debut');
            $table->date('date_fin');
            $table->decimal('nb_jours', 6, 2)->nullable();
            $table->string('statut', 20)->default('EN_ATTENTE');
            $table->foreignId('valide_par')->nullable()->constrained('employes')->nullOnDelete();
            $table->timestamp('date_validation')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('conges');
    }
};
