<?php
require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Support\Facades\DB;

$user = \App\Models\User::where('email', 'admin@apvong.org')->first() ?? \App\Models\User::first();
auth()->guard()->setUser($user);

$entite = \App\Domain\Core\Models\Entite::first();
$devise = \App\Domain\Core\Models\Devise::first();
$bailleur = \App\Domain\Tresorerie\Models\Bailleur::first() ?? \App\Domain\Tresorerie\Models\Bailleur::create([
    'code' => 'BAI-E2E', 'nom' => 'Bailleur E2E', 'type_bailleur' => 'BANQUE_MONDIALE', 'is_active' => true,
]);

try {
    DB::beginTransaction();
    $fin = \App\Domain\Tresorerie\Models\Financement::create([
        'entite_id' => $entite->id,
        'bailleur_id' => $bailleur->id,
        'reference_contrat' => 'CT-E2E-001',
        'intitule' => 'Financement E2E',
        'montant_accorde' => 100000,
        'devise_id' => $devise?->id,
        'date_debut' => now()->toDateString(),
        'statut' => 'ACTIF',
    ]);
    echo "Financement: id={$fin->id}\n";

    foreach ([1, 2] as $i) {
        $tr = \App\Domain\Tresorerie\Models\TrancheFinancement::create([
            'financement_id' => $fin->id,
            'montant_prevu' => 25000,
            'date_prevue' => now()->toDateString(),
            'statut' => 'prevu',
        ]);
        echo "Tranche $i: id={$tr->id} numero_tranche='{$tr->numero_tranche}' (type=" . gettype($tr->numero_tranche) . ")\n";
    }

    $fin2 = \App\Domain\Tresorerie\Models\Financement::create([
        'entite_id' => $entite->id,
        'bailleur_id' => $bailleur->id,
        'reference_contrat' => 'CT-E2E-002',
        'intitule' => 'Financement E2E 2',
        'montant_accorde' => 50000,
        'devise_id' => $devise?->id,
        'statut' => 'ACTIF',
    ]);
    $tr3 = \App\Domain\Tresorerie\Models\TrancheFinancement::create([
        'financement_id' => $fin2->id,
        'montant_prevu' => 10000,
        'date_prevue' => now()->toDateString(),
    ]);
    echo "Tranche autre financement: numero_tranche='{$tr3->numero_tranche}' (devrait être T01)\n";

    DB::rollBack();
    echo "ROLLBACK OK\n";
} catch (\Throwable $e) {
    DB::rollBack();
    echo "THREW: " . $e->getMessage() . " @ " . $e->getFile() . ":" . $e->getLine() . "\n";
}
