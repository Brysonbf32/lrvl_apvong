<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Ajoute les index manquants identifiés par l'audit de performance.
     * Idempotent : chaque index n'est créé que s'il n'existe pas déjà.
     */
    public function up(): void
    {
        $indexes = [
            ['mouvements_tresorerie', ['date_mouvement', 'statut', 'type_mouvement']],
            ['mouvements_tresorerie', ['caisse_id', 'date_mouvement']],
            ['mouvements_tresorerie', ['banque_id', 'date_mouvement']],
            ['mouvements_tresorerie', ['project_id', 'date_mouvement']],
            ['financial_postings', ['date_operation']],
            ['financial_postings', ['module', 'statut', 'date_operation']],
            ['demandes_paiement', ['date_demande']],
            ['demandes_paiement', ['statut', 'date_demande']],
            ['transferts', ['date_transfert']],
            ['transferts', ['statut']],
            ['ecritures_comptables', ['statut']],
            ['ecritures_comptables', ['date_ecriture']],
            ['bulletins_paie', ['statut']],
            ['bulletins_paie', ['periode']],
            ['paiements_salaires', ['statut']],
            ['paiements_salaires', ['mode_paiement']],
            ['budgets', ['departement_id']],
            ['budgets', ['exercice_id', 'periode']],
            ['employes', ['statut']],
            ['presences', ['date_jour']],
            ['presences', ['statut']],
            ['conges', ['statut']],
            ['evaluations', ['periode']],
            ['immobilisations', ['statut']],
            ['financements', ['statut']],
            ['financements', ['date_debut']],
            ['tranches_financement', ['statut']],
            ['transactions_agr', ['activite_agr_id', 'statut']],
            ['activites_agr', ['type_agr', 'statut']],
            ['missions_audit', ['statut']],
            ['missions_audit', ['date_debut']],
            ['controles', ['date_controle']],
            ['anomalies', ['statut']],
            ['anomalies', ['gravite']],
            ['recommandations', ['statut']],
            ['audit_trail', ['table_cible', 'enregistrement_id']],
        ];

        foreach ($indexes as [$table, $columns]) {
            if (! Schema::hasTable($table)) {
                continue;
            }

            $existing = array_column(Schema::getIndexes($table), 'columns');
            $alreadyExists = collect($existing)->contains(fn ($cols) => $cols === $columns);

            if ($alreadyExists) {
                continue;
            }

            try {
                Schema::table($table, function (Blueprint $blueprint) use ($columns) {
                    $blueprint->index($columns);
                });
            } catch (\Throwable $e) {
                // Ignore (index race, colonne manquante, etc.) : la migration ne doit pas bloquer
                report($e);
            }
        }
    }

    public function down(): void
    {
        // Les index ne sont pas retirés en rollback pour éviter toute perte de performance.
    }
};
