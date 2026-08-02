<?php
require __DIR__ . '/vendor/autoload.php';

$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

echo "=== Vérification des tables sans created_at ===\n\n";

$tables = [
    'activites_agr', 'alertes', 'amortissements', 'anomalies', 'assurances',
    'bailleurs', 'banques', 'budgets', 'bulletins_paie', 'caisses', 'candidats',
    'categories_immobilisations', 'cessions', 'clotures_paie', 'conges', 'contrats',
    'controles', 'declarations_tva', 'deductions', 'departements', 'devises',
    'documents_rh', 'ecritures_comptables', 'employes', 'entites', 'entretiens',
    'evaluations', 'exercices_comptables', 'financements', 'formations',
    'immobilisations', 'journaux', 'lignes_bulletin', 'lignes_ecritures',
    'lignes_rapprochement', 'maintenances', 'missions_audit', 'mouvements_tresorerie',
    'paiements_salaires', 'participations_formations', 'plan_comptable', 'postes',
    'presences', 'previsions_tresorerie', 'primes', 'rapprochements_bancaires',
    'recommandations', 'recrutements', 'risques', 'rubriques_paie',
    'soldes_conges', 'taux_tva', 'tranches_financement', 'transactions_agr',
    'types_conges', 'users',
];

foreach ($tables as $table) {
    if (Schema::hasTable($table)) {
        $hasCreatedAt = Schema::hasColumn($table, 'created_at');
        $hasUpdatedAt = Schema::hasColumn($table, 'updated_at');
        
        if (!$hasCreatedAt || !$hasUpdatedAt) {
            echo "Table: " . $table . "\n";
            echo "  created_at: " . ($hasCreatedAt ? "OUI" : "NON") . "\n";
            echo "  updated_at: " . ($hasUpdatedAt ? "OUI" : "NON") . "\n";
            
            if (!$hasCreatedAt || !$hasUpdatedAt) {
                echo "  → Problème détecté!\n";
            }
            echo "\n";
        }
    } else {
        echo "Table: " . $table . " (N'EXISTE PAS)\n\n";
    }
}

// Vérifier spécifiquement les modèles qui pourraient causer des problèmes
echo "\n=== Vérification des modèles problématiques ===\n\n";

$problemModels = [
    'MouvementTresorerie',
    'ExerciceComptable',
    // Ajouter d'autres modèles au besoin
];

foreach ($problemModels as $modelName) {
    try {
        $fullClass = '';
        if ($modelName === 'MouvementTresorerie') {
            $fullClass = \App\Domain\Tresorerie\Models\MouvementTresorerie::class;
        } elseif ($modelName === 'ExerciceComptable') {
            $fullClass = \App\Domain\Comptabilite\Models\ExerciceComptable::class;
        }
        
        if ($fullClass) {
            $model = new $fullClass();
            echo "Modèle: " . $modelName . "\n";
            echo "  table: " . $model->getTable() . "\n";
            echo "  timestamps: " . ($model->timestamps ? "true" : "false") . "\n\n";
        }
    } catch (Exception $e) {
        echo "Erreur avec modèle " . $modelName . ": " . $e->getMessage() . "\n\n";
    }
}