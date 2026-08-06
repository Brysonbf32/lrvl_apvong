<?php

use App\Http\Livewire\Core\Dashboard;
use Illuminate\Support\Facades\Route;

Route::get('/', App\Http\Controllers\HomeController::class);

Route::middleware(['auth'])->group(function () {
    Route::get('dashboard', Dashboard::class)->name('dashboard');
    Route::view('profile', 'profile')->name('profile');

    // Comptabilité
    Route::prefix('comptabilite')->name('comptabilite.')->group(function () {
        Route::view('plan-comptable', 'livewire.comptabilite.plan-comptable')->middleware('permission:compabilite.plan-comptable.lister')->name('plan-comptable');
        Route::view('journaux', 'livewire.comptabilite.journaux')->middleware('permission:compabilite.journal.lister')->name('journaux');
        Route::view('ecritures', 'livewire.comptabilite.ecritures')->middleware('permission:compabilite.ecriture.lister')->name('ecritures');
        Route::get('ecritures/impression', \App\Http\Controllers\Comptabilite\EcritureImpressionController::class)->middleware(['permission:compabilite.ecriture.lister', 'permission:compabilite.ecriture.imprimer'])->name('ecritures.impression');
        Route::view('exercices', 'livewire.comptabilite.exercices')->middleware('permission:compabilite.exercice.lister')->name('exercices');
        Route::view('grand-livre', 'livewire.comptabilite.grand-livre')->middleware('permission:compabilite.etat.grand-livre')->name('grand-livre');
        Route::view('balance', 'livewire.comptabilite.balance')->middleware('permission:compabilite.etat.balance')->name('balance');
        Route::view('balance-auxiliaire', 'livewire.comptabilite.balance-auxiliaire')->middleware('permission:compabilite.etat.balance')->name('balance-auxiliaire');
        Route::view('tva', 'livewire.comptabilite.tva')->middleware('permission:compabilite.tva.lister')->name('tva');
        Route::view('budgets', 'livewire.comptabilite.budgets')->middleware('permission:compabilite.budget.lister')->name('budgets');
    });

    // Trésorerie
    Route::prefix('tresorerie')->name('tresorerie.')->middleware('permission:tresorerie.caisse.lister')->group(function () {
        Route::redirect('caisses', '/tresorerie/comptes/liste')->name('caisses');
        Route::redirect('banques', '/tresorerie/comptes/liste')->name('banques');
        Route::get('comptes', \App\Http\Livewire\Tresorerie\ComptesFinanciers::class)->name('comptes');
        Route::get('comptes/liste', \App\Http\Livewire\Tresorerie\CompteFinancierList::class)->name('comptes.liste');
        Route::get('comptes/{compte}', \App\Http\Livewire\Tresorerie\CompteFinancierDetail::class)->name('comptes.show');
        Route::view('journal', 'livewire.tresorerie.mouvements')->name('journal');
        Route::view('encaissements', 'livewire.tresorerie.encaissements')->name('encaissements');
        Route::view('decaissements', 'livewire.tresorerie.decaissements')->name('decaissements');
        Route::view('transferts', 'livewire.tresorerie.transferts')->name('transferts');
        Route::view('rapprochements', 'livewire.tresorerie.rapprochements')->name('rapprochements');
        Route::view('bailleurs', 'livewire.tresorerie.bailleurs')->name('bailleurs');
        Route::view('financements', 'livewire.tresorerie.financements')->name('financements');
        Route::view('agr', 'livewire.tresorerie.agr')->name('agr');
        Route::view('demandes-paiement', 'livewire.tresorerie.demandes-paiement')->name('demandes-paiement');
        // Documents PDF (reçus & bons)
        Route::get('mouvements/{id}/pdf', [\App\Http\Controllers\Tresorerie\DocumentTresorerieController::class, 'mouvement'])->middleware('permission:tresorerie.caisse.lister')->name('mouvements.pdf');
        // Backward compatibility
        Route::view('mouvements', 'livewire.tresorerie.mouvements')->name('mouvements');
    });

    // RH
    Route::prefix('rh')->name('rh.')->middleware('permission:rh.employe.lister')->group(function () {
        Route::view('employes', 'livewire.rh.employes')->name('employes');
        Route::view('departements', 'livewire.rh.departements')->name('departements');
        Route::view('presences', 'livewire.rh.presences')->name('presences');
        Route::view('conges', 'livewire.rh.conges')->name('conges');
        Route::view('evaluations', 'livewire.rh.evaluations')->name('evaluations');
        Route::view('recrutements', 'livewire.rh.recrutements')->name('recrutements');
        Route::view('formations', 'livewire.rh.formations')->name('formations');
    });

    // Immobilisations
    Route::prefix('immobilisations')->name('immobilisations.')->middleware('permission:immobilisation.lister')->group(function () {
        Route::view('/', 'livewire.immobilisations.index')->name('index');
        Route::view('amortissements', 'livewire.immobilisations.amortissements')->name('amortissements');
        Route::view('maintenances', 'livewire.immobilisations.maintenances')->name('maintenances');
        Route::view('cessions', 'livewire.immobilisations.cessions')->name('cessions');
    });

    // Paie
    Route::prefix('paie')->name('paie.')->middleware('permission:paie.rubrique.lister')->group(function () {
        Route::view('rubriques', 'livewire.paie.rubriques')->name('rubriques');
        Route::view('bulletins', 'livewire.paie.bulletins')->name('bulletins');
        Route::view('primes', 'livewire.paie.primes')->name('primes');
        Route::view('paiements', 'livewire.paie.paiements')->name('paiements');
        Route::view('clotures', 'livewire.paie.clotures')->name('clotures');
    });

    // Audit
    Route::prefix('audit')->name('audit.')->middleware('permission:audit.mission.lister')->group(function () {
        Route::view('missions', 'livewire.audit.missions')->name('missions');
        Route::view('controles', 'livewire.audit.controles')->name('controles');
        Route::view('anomalies', 'livewire.audit.anomalies')->name('anomalies');
        Route::view('recommandations', 'livewire.audit.recommandations')->name('recommandations');
    });

    // Rapports
    Route::prefix('rapports')->name('rapports.')->middleware('permission:compabilite.etat.bilan')->group(function () {
        Route::view('etats', 'livewire.rapports.etats')->name('etats');
        Route::view('kpis', 'livewire.rapports.kpis')->name('kpis');
        Route::view('pdf', 'livewire.rapports.pdf')->name('pdf');
        Route::view('excel', 'livewire.rapports.excel')->name('excel');
    });

    // Paramètres
    Route::view('parametres', 'livewire.core.parametres')->name('parametres')->middleware('permission:parametres.utilisateur.lister');
});

require __DIR__ . '/auth.php';
