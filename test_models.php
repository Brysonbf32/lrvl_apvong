<?php
require __DIR__ . '/vendor/autoload.php';

$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

echo "=== Test des modèles après corrections ===\n\n";

$modelsToTest = [
    \App\Domain\Tresorerie\Models\MouvementTresorerie::class,
    \App\Domain\Comptabilite\Models\ExerciceComptable::class,
    \App\Domain\Comptabilite\Models\EcritureComptable::class,
    \App\Domain\Comptabilite\Models\Journal::class,
    \App\Domain\Tresorerie\Models\Caisse::class,
    \App\Domain\Tresorerie\Models\Banque::class,
    \App\Domain\RH\Models\Employe::class,
    \App\Domain\Core\Models\Entite::class,
];

foreach ($modelsToTest as $modelClass) {
    try {
        $modelName = basename(str_replace('\\', '/', $modelClass));
        
        echo "Test: " . $modelName . "\n";
        
        // Test 1: Vérifier que le modèle peut être instancié
        $model = new $modelClass();
        echo "  ✓ Instanciation OK\n";
        
        // Test 2: Vérifier les timestamps
        echo "  ✓ Timestamps: " . ($model->timestamps ? "true" : "false") . "\n";
        
        // Test 3: Tenter une requête simple
        $count = $modelClass::count();
        echo "  ✓ Count: " . $count . "\n";
        
        // Test 4: Tenter une requête avec latest()
        try {
            $latest = $modelClass::latest()->take(1)->get();
            echo "  ✓ latest() OK\n";
        } catch (Exception $e) {
            echo "  ✗ latest() échoué: " . $e->getMessage() . "\n";
        }
        
        echo "\n";
        
    } catch (Exception $e) {
        echo "✗ Erreur avec " . $modelName . ": " . $e->getMessage() . "\n\n";
    }
}

// Test spécifique du Dashboard
echo "\n=== Test spécifique du Dashboard ===\n";
try {
    $dashboard = new \App\Http\Livewire\Core\Dashboard();
    $dashboard->mount();
    echo "✓ Dashboard::mount() exécuté avec succès\n";
    
    if (!empty($dashboard->recentTransactions)) {
        echo "✓ Recent transactions: " . count($dashboard->recentTransactions) . " éléments\n";
    } else {
        echo "✓ Recent transactions: tableau vide (pas d'erreur)\n";
    }
    
} catch (Exception $e) {
    echo "✗ Erreur Dashboard: " . $e->getMessage() . "\n";
    if (strpos($e->getMessage(), 'created_at') !== false) {
        echo "  → Problème avec created_at détecté\n";
    }
}

// Test spécifique du formulaire d'écriture comptable
echo "\n=== Test du formulaire d'écriture comptable ===\n";
try {
    $form = new \App\Http\Livewire\Comptabilite\EcritureComptableForm();
    $exercices = \App\Domain\Comptabilite\Models\ExerciceComptable::orderBy('annee', 'desc')->get();
    echo "✓ Exercices disponibles: " . $exercices->count() . "\n";
    
    if ($exercices->count() > 0) {
        foreach ($exercices as $ex) {
            echo "  - " . $ex->annee . " (" . $ex->statut . ")\n";
        }
    }
    
} catch (Exception $e) {
    echo "✗ Erreur: " . $e->getMessage() . "\n";
}

echo "\n=== Test terminé ===\n";