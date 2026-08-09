<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('immobilisations', function (Blueprint $table) {
            $table->text('description')->nullable()->after('designation');
            $table->string('marque', 100)->nullable()->after('description');
            $table->string('modele', 100)->nullable()->after('marque');
            $table->string('numero_serie', 100)->nullable()->after('modele');
            $table->unsignedInteger('quantite')->default(1)->after('numero_serie');
            $table->decimal('valeur_residuelle', 18, 2)->default(0)->after('valeur_acquisition');
            $table->string('reference_facture', 100)->nullable()->after('valeur_residuelle');
            $table->date('date_mise_en_service')->nullable()->after('date_acquisition');
            $table->unsignedInteger('duree_utilisation_annees')->nullable()->after('date_mise_en_service');
            $table->foreignId('departement_id')->nullable()->after('responsable_id')->constrained('departements')->nullOnDelete();
            $table->foreignId('chef_departement_id')->nullable()->after('departement_id')->constrained('employes')->nullOnDelete();
            $table->foreignId('employe_affecte_id')->nullable()->after('chef_departement_id')->constrained('employes')->nullOnDelete();
            $table->foreignId('projet_id')->nullable()->after('employe_affecte_id')->constrained('financements')->nullOnDelete();
            $table->foreignId('bailleur_id')->nullable()->after('projet_id')->constrained('bailleurs')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('immobilisations', function (Blueprint $table) {
            $table->dropConstrainedForeignId('bailleur_id');
            $table->dropConstrainedForeignId('projet_id');
            $table->dropConstrainedForeignId('employe_affecte_id');
            $table->dropConstrainedForeignId('chef_departement_id');
            $table->dropConstrainedForeignId('departement_id');
            $table->dropColumn([
                'description', 'marque', 'modele', 'numero_serie', 'quantite',
                'valeur_residuelle', 'reference_facture', 'date_mise_en_service',
                'duree_utilisation_annees',
            ]);
        });
    }
};
