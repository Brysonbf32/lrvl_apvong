<?php

use App\Domain\Comptabilite\Models\EcritureComptable;
use App\Domain\Comptabilite\Models\Journal;
use App\Models\User;
use App\Services\AccountingService;

$app = require __DIR__ . '/vendor/autoload.php';
$app = require __DIR__ . '/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

$user = User::find(4);
$service = app(AccountingService::class);

echo "=== TEST 1: Journal auto par module (FINANCEMENTS) ===\n";
try {
    $ecr = $service->createEntry([
        'module_source' => 'FINANCEMENTS',
        'libelle' => 'Test journal auto financement',
        'lignes' => [
            ['compte_code' => '111', 'libelle' => 'Banque', 'debit' => 1000],
            ['compte_code' => '401', 'libelle' => 'Fonds reçus', 'credit' => 1000],
        ],
        'statut' => 'BROUILLON',
        'user' => $user,
    ]);
    echo "OK => ref={$ecr->numero_ecriture} journal=" . $ecr->journal->code . " module={$ecr->module_source} date_comptable=" . $ecr->date_comptable . " montant_total={$ecr->montant_total} updated_by={$ecr->updated_by}\n";
} catch (\Throwable $e) {
    echo "ECHEC => " . $e->getMessage() . "\n";
}

echo "=== TEST 2: Journal auto par module (VENTES) ===\n";
try {
    $ecr = $service->createEntry([
        'module_source' => 'VENTES',
        'libelle' => 'Test journal auto ventes',
        'lignes' => [
            ['compte_code' => '111', 'libelle' => 'Banque', 'debit' => 500],
            ['compte_code' => '41', 'libelle' => 'Ventes', 'credit' => 500],
        ],
        'statut' => 'BROUILLON',
        'user' => $user,
    ]);
    echo "OK => ref={$ecr->numero_ecriture} journal=" . $ecr->journal->code . " module={$ecr->module_source}\n";
} catch (\Throwable $e) {
    echo "ECHEC => " . $e->getMessage() . "\n";
}

echo "=== TEST 3: Validation montant négatif ===\n";
try {
    $service->createEntry([
        'module_source' => 'OD',
        'libelle' => 'Test négatif',
        'lignes' => [
            ['compte_code' => '111', 'debit' => -50],
            ['compte_code' => '41', 'credit' => 50],
        ],
        'user' => $user,
    ]);
    echo "ECHEC (devrait rejeter)\n";
} catch (\Throwable $e) {
    echo "OK rejeté => " . $e->getMessage() . "\n";
}

echo "=== TEST 4: Validation déséquilibre ===\n";
try {
    $service->createEntry([
        'module_source' => 'OD',
        'libelle' => 'Test déséquilibre',
        'lignes' => [
            ['compte_code' => '111', 'debit' => 100],
            ['compte_code' => '41', 'credit' => 90],
        ],
        'user' => $user,
    ]);
    echo "ECHEC (devrait rejeter)\n";
} catch (\Throwable $e) {
    echo "OK rejeté => " . $e->getMessage() . "\n";
}

echo "=== TEST 5: Journal auto par module (STOCKS -> journal inexistant? ) ===\n";
try {
    $ecr = $service->createEntry([
        'module_source' => 'STOCKS',
        'libelle' => 'Test stocks',
        'lignes' => [
            ['compte_code' => '131', 'debit' => 200],
            ['compte_code' => '401', 'credit' => 200],
        ],
        'user' => $user,
    ]);
    echo "OK => ref={$ecr->numero_ecriture} journal=" . $ecr->journal->code . "\n";
} catch (\Throwable $e) {
    echo "ECHEC => " . $e->getMessage() . "\n";
}

echo "=== TEST 6: Référence ECR + compteur ===\n";
$last = EcritureComptable::orderBy('id', 'desc')->first();
echo "Dernière écriture: " . $last->numero_ecriture . " (module {$last->module_source})\n";

echo "\nDONE\n";
