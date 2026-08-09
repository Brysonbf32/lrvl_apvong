<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    private array $tables = [
        'activites_agr', 'alertes', 'amortissements', 'anomalies', 'assurances',
        'bailleurs', 'banques', 'budgets', 'bulletins_paie', 'caisses', 'candidats',
        'categories_immobilisations', 'cessions', 'clotures_paie', 'conges', 'contrats',
        'controles', 'declarations_tva', 'deductions', 'departements', 'devises',
        'documents_rh', 'ecritures_comptables', 'employes', 'entites', 'entretiens',
        'evaluations', 'exercices_comptables', 'financements', 'formations',
        'immobilisations', 'journaux', 'lignes_bulletin', 'lignes_ecritures',
        'maintenances', 'missions_audit', 'mouvements_tresorerie',
        'paiements_salaires', 'participations_formations', 'plan_comptable', 'postes',
        'presences', 'previsions_tresorerie', 'primes',
        'recommandations', 'recrutements', 'risques', 'rubriques_paie',
        'soldes_conges', 'taux_tva', 'tranches_financement', 'transactions_agr',
        'types_conges', 'users',
    ];

    public function up(): void
    {
        foreach ($this->tables as $table) {
            if (!Schema::hasTable($table)) {
                continue;
            }

            Schema::table($table, function (Blueprint $blueprint) use ($table) {
                if (!Schema::hasColumn($table, 'created_at')) {
                    $blueprint->timestamp('created_at')->nullable();
                }
                if (!Schema::hasColumn($table, 'updated_at')) {
                    $blueprint->timestamp('updated_at')->nullable();
                }
            });
        }
    }

    public function down(): void
    {
        foreach ($this->tables as $table) {
            if (!Schema::hasTable($table)) {
                continue;
            }

            Schema::table($table, function (Blueprint $blueprint) use ($table) {
                if (Schema::hasColumn($table, 'created_at') && Schema::hasColumn($table, 'updated_at')) {
                    $blueprint->dropTimestamps();
                }
            });
        }
    }
};
