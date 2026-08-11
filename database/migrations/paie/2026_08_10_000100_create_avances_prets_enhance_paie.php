<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('avances_prets', function (Blueprint $table) {
            $table->id();
            $table->foreignId('employe_id')->constrained('employes')->cascadeOnDelete();
            $table->string('type', 10)->default('AVANCE');
            $table->decimal('montant', 18, 2);
            $table->decimal('montant_retenu', 18, 2)->default(0);
            $table->decimal('solde_restant', 18, 2);
            $table->string('motif', 255)->nullable();
            $table->date('date_demande')->nullable();
            $table->date('date_debut_retenue')->nullable();
            $table->unsignedSmallInteger('nb_echeances')->default(1);
            $table->decimal('echeance_montant', 18, 2)->nullable();
            $table->string('statut', 20)->default('EN_ATTENTE');
            $table->foreignId('valide_par')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('date_validation')->nullable();
            $table->foreignId('cree_par')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();

            $table->index(['employe_id', 'statut']);
        });

        Schema::table('bulletins_paie', function (Blueprint $table) {
            $table->json('repartition_data')->nullable()->after('charges_patronales');
            $table->json('anomalies')->nullable()->after('repartition_data');
            $table->decimal('nb_absences', 5, 2)->nullable()->after('anomalies');
            $table->decimal('nb_heures_sup', 5, 2)->nullable()->after('nb_absences');
            $table->decimal('jours_conge_non_paye', 5, 2)->nullable()->after('nb_heures_sup');
            $table->decimal('retenues_avances', 18, 2)->nullable()->after('jours_conge_non_paye');
            $table->foreignId('cree_par')->nullable()->after('document_id')->constrained('users')->nullOnDelete();
        });

        Schema::table('paiements_salaires', function (Blueprint $table) {
            $table->decimal('montant', 18, 2)->nullable()->after('reference');
            $table->foreignId('financial_account_id')->nullable()->after('montant')->constrained('financial_accounts')->nullOnDelete();
            $table->foreignId('mouvement_id')->nullable()->after('financial_account_id')->constrained('mouvements_tresorerie')->nullOnDelete();
            $table->foreignId('employe_id')->nullable()->after('bulletin_id')->constrained('employes')->nullOnDelete();
            $table->string('periode', 20)->nullable()->after('employe_id');
            $table->foreignId('project_id')->nullable()->after('periode')->constrained('financements')->nullOnDelete();
            $table->foreignId('cree_par')->nullable()->after('project_id')->constrained('users')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('paiements_salaires', function (Blueprint $table) {
            $table->dropConstrainedForeignId('cree_par');
            $table->dropConstrainedForeignId('project_id');
            $table->dropConstrainedForeignId('mouvement_id');
            $table->dropConstrainedForeignId('financial_account_id');
            $table->dropColumn(['montant', 'employe_id', 'periode']);
        });

        Schema::table('bulletins_paie', function (Blueprint $table) {
            $table->dropConstrainedForeignId('cree_par');
            $table->dropColumn([
                'repartition_data',
                'anomalies',
                'nb_absences',
                'nb_heures_sup',
                'jours_conge_non_paye',
                'retenues_avances',
            ]);
        });

        Schema::dropIfExists('avances_prets');
    }
};
