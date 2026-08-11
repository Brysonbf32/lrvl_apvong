<?php

use App\Http\Controllers\Comptabilite\EcritureImpressionController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\Immobilisations\ImmobilisationExportController;
use App\Http\Controllers\Paie\PaieExportController;
use App\Http\Controllers\RH\RhExportController;
use App\Http\Controllers\Tresorerie\AgrExportController;
use App\Http\Controllers\Tresorerie\CompteFinancierExportController;
use App\Http\Controllers\Tresorerie\DemandePaiementExportController;
use App\Http\Controllers\Tresorerie\DocumentTresorerieController;
use App\Http\Controllers\Tresorerie\FinancementExportController;
use App\Http\Controllers\Tresorerie\MouvementExportController;
use App\Http\Livewire\Core\Dashboard;
use App\Http\Livewire\Immobilisations\ImmobilisationDetail;
use App\Http\Livewire\RH\CongeDetail;
use App\Http\Livewire\RH\EmployeDetail;
use App\Http\Livewire\Tresorerie\ActiviteAgrDetail;
use App\Http\Livewire\Tresorerie\CompteFinancierDetail;
use App\Http\Livewire\Tresorerie\CompteFinancierList;
use App\Http\Livewire\Tresorerie\ComptesFinanciers;
use App\Http\Livewire\Tresorerie\DemandePaiementDetail;
use App\Http\Livewire\Tresorerie\FinancementDetail;
use App\Http\Livewire\Tresorerie\MouvementTresorerieList;
use Illuminate\Support\Facades\Route;

Route::get('/', HomeController::class);

Route::middleware(['auth'])->group(function () {
    Route::get('dashboard', Dashboard::class)->name('dashboard');
    Route::view('profile', 'profile')->name('profile');

    // Comptabilité
    Route::prefix('comptabilite')->name('comptabilite.')->group(function () {
        Route::view('dashboard', 'livewire.comptabilite.dashboard')->middleware('permission:compabilite.etat.resultat')->name('dashboard');
        Route::view('plan-comptable', 'livewire.comptabilite.plan-comptable')->middleware('permission:compabilite.plan-comptable.lister')->name('plan-comptable');
        Route::view('journaux', 'livewire.comptabilite.journaux')->middleware('permission:compabilite.journal.lister')->name('journaux');
        Route::view('ecritures', 'livewire.comptabilite.ecritures')->middleware('permission:compabilite.ecriture.lister')->name('ecritures');
        Route::get('ecritures/impression', EcritureImpressionController::class)->middleware(['permission:compabilite.ecriture.lister', 'permission:compabilite.ecriture.imprimer'])->name('ecritures.impression');
        Route::view('exercices', 'livewire.comptabilite.exercices')->middleware('permission:compabilite.exercice.lister')->name('exercices');
        Route::view('grand-livre', 'livewire.comptabilite.grand-livre')->middleware('permission:compabilite.etat.grand-livre')->name('grand-livre');
        Route::view('balance', 'livewire.comptabilite.balance')->middleware('permission:compabilite.etat.balance')->name('balance');
        Route::view('balance-auxiliaire', 'livewire.comptabilite.balance-auxiliaire')->middleware('permission:compabilite.etat.balance')->name('balance-auxiliaire');
        Route::view('tva', 'livewire.comptabilite.tva')->middleware('permission:compabilite.tva.lister')->name('tva');
        Route::view('budgets', 'livewire.comptabilite.budgets')->middleware('permission:compabilite.budget.lister')->name('budgets');
    });

    // Trésorerie
    Route::prefix('tresorerie')->name('tresorerie.')->middleware('permission:tresorerie.caisse.lister')->group(function () {
        Route::redirect('caisses', '/tresorerie/comptes/liste/caisses')->name('caisses');
        Route::redirect('banques', '/tresorerie/comptes/liste/banques')->name('banques');
        Route::get('comptes', ComptesFinanciers::class)->name('comptes');
        Route::get('comptes/liste/{type?}', CompteFinancierList::class)->whereIn('type', ['caisses', 'banques'])->name('comptes.liste');
        Route::view('dashboard', 'livewire.tresorerie.dashboard')->name('dashboard');
        // Relevé de compte + exports de la liste
        Route::get('comptes/releve/{compte}', [CompteFinancierExportController::class, 'releve'])->name('comptes.releve');
        Route::get('comptes/export/pdf', [CompteFinancierExportController::class, 'exportPdf'])->name('comptes.export-pdf');
        Route::get('comptes/export/excel', [CompteFinancierExportController::class, 'exportExcel'])->name('comptes.export-excel');
        Route::get('comptes/{compte}', CompteFinancierDetail::class)->name('comptes.show');
        Route::view('journal', 'livewire.tresorerie.mouvements')->name('journal');
        Route::redirect('encaissements', '/tresorerie/mouvements?selectedType=ENCASHMENT')->name('encaissements');
        Route::redirect('decaissements', '/tresorerie/mouvements?selectedType=DISBURSEMENT')->name('decaissements');
        Route::redirect('transferts', '/tresorerie/mouvements?selectedType=TRANSFER')->name('transferts');
        Route::view('bailleurs', 'livewire.tresorerie.bailleurs')->name('bailleurs');
        Route::view('financements', 'livewire.tresorerie.financements')->name('financements');
        // Financements : exports + fiche + détail
        Route::get('financements/export/pdf', [FinancementExportController::class, 'exportPdf'])->name('financements.export-pdf');
        Route::get('financements/export/excel', [FinancementExportController::class, 'exportExcel'])->name('financements.export-excel');
        Route::get('financements/fiche/{id}', [FinancementExportController::class, 'fiche'])->name('financements.fiche');
        Route::get('financements/{financement}', FinancementDetail::class)->name('financements.show');
        Route::view('agr', 'livewire.tresorerie.agr')->name('agr');
        // AGR : exports + fiche + détail
        Route::get('agr/export/pdf', [AgrExportController::class, 'exportPdf'])->name('agr.export-pdf');
        Route::get('agr/export/excel', [AgrExportController::class, 'exportExcel'])->name('agr.export-excel');
        Route::get('agr/fiche/{id}', [AgrExportController::class, 'fiche'])->name('agr.fiche');
        Route::get('agr/{activite}', ActiviteAgrDetail::class)->name('agr.show');
        Route::view('demandes-paiement', 'livewire.tresorerie.demandes-paiement')->name('demandes-paiement');
        // Demande de paiement : exports + fiche + détail
        Route::get('demandes-paiement/export/pdf', [DemandePaiementExportController::class, 'exportPdf'])->name('demandes-paiement.export-pdf');
        Route::get('demandes-paiement/export/excel', [DemandePaiementExportController::class, 'exportExcel'])->name('demandes-paiement.export-excel');
        Route::get('demandes-paiement/fiche/{id}', [DemandePaiementExportController::class, 'fiche'])->name('demandes-paiement.fiche');
        Route::get('demandes-paiement/{demande}', DemandePaiementDetail::class)->name('demandes-paiement.show');
        // Bulletin individuel (impression / PDF)
        Route::get('mouvements/bulletin/{id}', [MouvementExportController::class, 'bulletin'])->middleware('permission:tresorerie.mouvement.lister')->name('mouvements.bulletin');
        // Exports de la liste (filtrée ou sélection)
        Route::get('mouvements/export/pdf', [MouvementExportController::class, 'exportPdf'])->middleware('permission:tresorerie.mouvement.lister')->name('mouvements.export-pdf');
        Route::get('mouvements/export/excel', [MouvementExportController::class, 'exportExcel'])->middleware('permission:tresorerie.mouvement.lister')->name('mouvements.export-excel');
        // Documents PDF (reçus & bons)
        Route::get('mouvements/{id}/pdf', [DocumentTresorerieController::class, 'mouvement'])->middleware('permission:tresorerie.caisse.lister')->name('mouvements.pdf');
        // Page unifiée (encaisse / décaissements / transferts)
        Route::get('mouvements', MouvementTresorerieList::class)->middleware('permission:tresorerie.mouvement.lister')->name('mouvements');
    });

    // RH
    Route::prefix('rh')->name('rh.')->middleware('permission:rh.employe.lister')->group(function () {
        Route::view('dashboard', 'livewire.rh.dashboard')->name('dashboard');
        Route::view('employes', 'livewire.rh.employes')->name('employes');
        Route::view('departements', 'livewire.rh.departements')->name('departements');
        Route::view('postes', 'livewire.rh.postes')->name('postes');
        Route::view('presences', 'livewire.rh.presences')->name('presences');
        Route::view('conges', 'livewire.rh.conges')->name('conges');
        Route::view('evaluations', 'livewire.rh.evaluations')->name('evaluations');
        Route::view('repartitions', 'livewire.rh.repartitions')->name('repartitions');
        // Exports (avant les routes avec paramètre)
        Route::get('export/employes/pdf', [RhExportController::class, 'employesPdf'])->name('employes.export-pdf');
        Route::get('export/employes/excel', [RhExportController::class, 'employesExcel'])->name('employes.export-excel');
        Route::get('export/conges/pdf', [RhExportController::class, 'congesPdf'])->name('conges.export-pdf');
        Route::get('export/conges/excel', [RhExportController::class, 'congesExcel'])->name('conges.export-excel');
        Route::get('export/evaluations/pdf', [RhExportController::class, 'evaluationsPdf'])->name('evaluations.export-pdf');
        Route::get('export/evaluations/excel', [RhExportController::class, 'evaluationsExcel'])->name('evaluations.export-excel');
        Route::get('export/rapport/pdf', [RhExportController::class, 'rapportPdf'])->name('rapports.export-pdf');
        Route::get('export/rapport/excel', [RhExportController::class, 'rapportExcel'])->name('rapports.export-excel');
        // Fiches PDF
        Route::get('employes/{id}/fiche', [RhExportController::class, 'employeFichePdf'])->name('employes.fiche');
        Route::get('conges/{id}/fiche', [RhExportController::class, 'congeFichePdf'])->name('conges.fiche');
        // Dossier / workflow d'un congé
        Route::get('conges/{conge}', CongeDetail::class)->name('conges.show');
        // Dossier complet d'un employé
        Route::get('employes/{employe}', EmployeDetail::class)->name('employes.detail');
    });

    // Contrats
    Route::prefix('rh')->name('rh.')->middleware('permission:rh.contrat.lister')->group(function () {
        Route::view('contrats', 'livewire.rh.contrats')->name('contrats');
    });

    // Documents RH
    Route::prefix('rh')->name('rh.')->middleware('permission:rh.document.lister')->group(function () {
        Route::view('documents-rh', 'livewire.rh.documents-rh')->name('documents-rh');
    });

    // Rapports RH
    Route::prefix('rh')->name('rh.')->middleware('permission:rh.rapport.lister')->group(function () {
        Route::view('rapports-rh', 'livewire.rh.rapports-rh')->name('rapports-rh');
    });

    // Immobilisations
    Route::prefix('immobilisations')->name('immobilisations.')->group(function () {
        Route::view('/', 'livewire.immobilisations.index')->name('index')->middleware('permission:immobilisation.lister');
        Route::view('liste', 'livewire.immobilisations.index')->name('liste')->middleware('permission:immobilisation.lister');
        Route::view('dashboard', 'livewire.immobilisations.dashboard')->name('dashboard')->middleware('permission:immobilisation.lister');
        Route::view('amortissements', 'livewire.immobilisations.amortissements')->name('amortissements')->middleware('permission:immobilisation.lister');
        Route::view('maintenances', 'livewire.immobilisations.maintenances')->name('maintenances')->middleware('permission:immobilisation.lister');
        Route::view('cessions', 'livewire.immobilisations.cessions')->name('cessions')->middleware('permission:immobilisation.lister');

        Route::get('{immobilisation}', ImmobilisationDetail::class)
            ->name('detail')
            ->middleware('permission:immobilisation.lister');

        Route::prefix('export')->name('export.')->middleware('permission:immobilisation.export')->group(function () {
            Route::get('liste/pdf', [ImmobilisationExportController::class, 'listePdf'])->name('liste.pdf');
            Route::get('liste/excel', [ImmobilisationExportController::class, 'listeExcel'])->name('liste.excel');
            Route::get('reparations/pdf', [ImmobilisationExportController::class, 'reparationsPdf'])->name('reparations.pdf');
            Route::get('cessions/pdf', [ImmobilisationExportController::class, 'cessionsPdf'])->name('cessions.pdf');
            Route::get('inventaire/pdf', [ImmobilisationExportController::class, 'inventairePdf'])->name('inventaire.pdf');
        });

        Route::get('{immobilisation}/pdf', [ImmobilisationExportController::class, 'fichePdf'])
            ->name('fiche.pdf')
            ->middleware('permission:immobilisation.export');

        Route::get('{immobilisation}/documents/{document}/telecharger', [ImmobilisationExportController::class, 'telechargerDocument'])
            ->name('document.telecharger')
            ->middleware('permission:immobilisation.document');
    });

    // Paie
    Route::prefix('paie')->name('paie.')->middleware('permission:paie.bulletin.lister')->group(function () {
        Route::view('dashboard', 'livewire.paie.dashboard')->name('dashboard');
        Route::view('bulletins', 'livewire.paie.bulletins')->name('bulletins');
        Route::view('periodes', 'livewire.paie.periodes')->name('periodes');
        Route::view('primes', 'livewire.paie.primes')->name('primes');
        Route::view('avances-prets', 'livewire.paie.avances-prets')->name('avances-prets');
        Route::view('clotures', 'livewire.paie.clotures')->name('clotures');
        Route::view('parametres', 'livewire.paie.parametres')->name('parametres');

        Route::prefix('export')->name('export.')->middleware('permission:paie.export')->group(function () {
            Route::get('bulletins/pdf', [PaieExportController::class, 'listePdf'])->name('bulletins.pdf');
            Route::get('bulletins/excel', [PaieExportController::class, 'listeExcel'])->name('bulletins.excel');
            Route::get('paiements/pdf', [PaieExportController::class, 'paiementsPdf'])->name('paiements.pdf');
            Route::get('paiements/excel', [PaieExportController::class, 'paiementsExcel'])->name('paiements.excel');
            Route::get('bulletin/{id}/pdf', [PaieExportController::class, 'bulletinPdf'])->name('bulletin.pdf');
        });
    });

    // Audit
    Route::prefix('audit')->name('audit.')->middleware('permission:audit.mission.lister')->group(function () {
        Route::view('dashboard', 'livewire.audit.dashboard')->name('dashboard');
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

require __DIR__.'/auth.php';
