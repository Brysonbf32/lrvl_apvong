<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('contrats', function (Blueprint $table) {
            $table->decimal('temps_travail', 5, 2)->nullable()->after('salaire');
        });

        Schema::table('presences', function (Blueprint $table) {
            $table->decimal('heures_sup', 5, 2)->nullable()->after('heure_depart');
        });

        Schema::create('employe_repartitions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('employe_id')->constrained('employes')->onDelete('cascade');
            $table->foreignId('financement_id')->constrained('financements')->onDelete('cascade');
            $table->decimal('pourcentage', 5, 2);
            $table->date('date_debut');
            $table->date('date_fin')->nullable();
            $table->foreignId('cree_par')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();

            $table->index(['employe_id', 'date_debut', 'date_fin']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('employe_repartitions');

        Schema::table('presences', function (Blueprint $table) {
            $table->dropColumn('heures_sup');
        });

        Schema::table('contrats', function (Blueprint $table) {
            $table->dropColumn('temps_travail');
        });
    }
};
