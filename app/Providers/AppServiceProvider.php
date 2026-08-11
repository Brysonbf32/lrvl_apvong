<?php

namespace App\Providers;

use App\Domain\RH\Models\Poste;
use App\Events\AGRSaleCompleted;
use App\Events\AssetAcquired;
use App\Events\AssetDepreciated;
use App\Events\AssetDisposed;
use App\Events\CashPaid;
use App\Events\CashReceived;
use App\Events\GrantReceived;
use App\Events\PayrollProcessed;
use App\Http\Livewire\Audit\AnomalieForm;
use App\Http\Livewire\Audit\AnomalieList;
use App\Http\Livewire\Audit\ControleForm;
use App\Http\Livewire\Audit\ControleList;
use App\Http\Livewire\Audit\MissionAuditForm;
use App\Http\Livewire\Audit\MissionAuditList;
use App\Http\Livewire\Audit\RecommandationForm;
use App\Http\Livewire\Audit\RecommandationList;
use App\Http\Livewire\Audit\AuditDashboard;
use App\Http\Livewire\Comptabilite\BalanceAuxiliaireList;
use App\Http\Livewire\Comptabilite\BalanceList;
use App\Http\Livewire\Comptabilite\BudgetForm;
use App\Http\Livewire\Comptabilite\BudgetList;
use App\Http\Livewire\Comptabilite\ComptabiliteDashboard;
use App\Http\Livewire\Comptabilite\DeclarationTvaForm;
use App\Http\Livewire\Comptabilite\DeclarationTvaList;
use App\Http\Livewire\Comptabilite\EcritureComptableForm;
use App\Http\Livewire\Comptabilite\EcritureComptableList;
use App\Http\Livewire\Comptabilite\ExerciceComptableForm;
use App\Http\Livewire\Comptabilite\ExerciceComptableList;
use App\Http\Livewire\Comptabilite\GrandLivreList;
use App\Http\Livewire\Comptabilite\JournalForm;
use App\Http\Livewire\Comptabilite\JournalList;
use App\Http\Livewire\Comptabilite\PlanComptableForm;
use App\Http\Livewire\Comptabilite\PlanComptableList;
use App\Http\Livewire\Comptabilite\TauxTvaForm;
use App\Http\Livewire\Comptabilite\TauxTvaList;
use App\Http\Livewire\Core\Dashboard;
use App\Http\Livewire\Core\DeviseForm;
use App\Http\Livewire\Core\DeviseList;
use App\Http\Livewire\Core\EntiteForm;
use App\Http\Livewire\Core\EntiteList;
use App\Http\Livewire\Core\UserForm;
use App\Http\Livewire\Core\UserList;
use App\Http\Livewire\Immobilisations\AffectationForm;
use App\Http\Livewire\Immobilisations\AmortissementList;
use App\Http\Livewire\Immobilisations\CessionForm;
use App\Http\Livewire\Immobilisations\CessionList;
use App\Http\Livewire\Immobilisations\ImmobilisationDashboard;
use App\Http\Livewire\Immobilisations\ImmobilisationDetail;
use App\Http\Livewire\Immobilisations\ImmobilisationForm;
use App\Http\Livewire\Immobilisations\ImmobilisationList;
use App\Http\Livewire\Immobilisations\MaintenanceList;
use App\Http\Livewire\Immobilisations\ReparationForm;
use App\Http\Livewire\Paie\BulletinPaieList;
use App\Http\Livewire\Paie\BulletinPaieTabs;
use App\Http\Livewire\Paie\CalculPaieWorkspace;
use App\Http\Livewire\Paie\CloturePaieForm;
use App\Http\Livewire\Paie\CloturePaieList;
use App\Http\Livewire\Paie\PaieDashboard;
use App\Http\Livewire\Paie\PaiementSalaireForm;
use App\Http\Livewire\Paie\PaiementSalaireList;
use App\Http\Livewire\Paie\ParametrePaieList;
use App\Http\Livewire\Paie\PeriodePaieForm;
use App\Http\Livewire\Paie\PeriodePaieList;
use App\Http\Livewire\Paie\PrimeForm;
use App\Http\Livewire\Paie\PrimeList;
use App\Http\Livewire\Paie\AvancePretForm;
use App\Http\Livewire\Paie\AvancePretList;
use App\Http\Livewire\Rapports\EtatFinancierList;
use App\Http\Livewire\Rapports\ExportExcel;
use App\Http\Livewire\Rapports\ExportPdf;
use App\Http\Livewire\Rapports\KpiForm;
use App\Http\Livewire\Rapports\KpiList;
use App\Http\Livewire\RH\CongeDetail;
use App\Http\Livewire\RH\CongeForm;
use App\Http\Livewire\RH\CongeList;
use App\Http\Livewire\RH\ContratForm;
use App\Http\Livewire\RH\ContratList;
use App\Http\Livewire\RH\DepartementForm;
use App\Http\Livewire\RH\DepartementList;
use App\Http\Livewire\RH\EmployeDetail;
use App\Http\Livewire\RH\EmployeForm;
use App\Http\Livewire\RH\EmployeList;
use App\Http\Livewire\RH\EvaluationForm;
use App\Http\Livewire\RH\EvaluationList;
use App\Http\Livewire\RH\PosteForm;
use App\Http\Livewire\RH\PosteList;
use App\Http\Livewire\RH\PresenceForm;
use App\Http\Livewire\RH\PresenceList;
use App\Http\Livewire\RH\RepartitionForm;
use App\Http\Livewire\RH\RepartitionList;
use App\Http\Livewire\RH\RhDocumentList;
use App\Http\Livewire\RH\RhRapportList;
use App\Http\Livewire\RH\RhDashboard;
use App\Http\Livewire\Tresorerie\ActiviteAgrForm;
use App\Http\Livewire\Tresorerie\ActiviteAgrList;
use App\Http\Livewire\Tresorerie\BailleurForm;
use App\Http\Livewire\Tresorerie\BailleurList;
use App\Http\Livewire\Tresorerie\BanqueForm;
use App\Http\Livewire\Tresorerie\BanqueList;
use App\Http\Livewire\Tresorerie\CaisseForm;
use App\Http\Livewire\Tresorerie\CaisseList;
use App\Http\Livewire\Tresorerie\CompteFinancierDetail;
use App\Http\Livewire\Tresorerie\CompteFinancierList;
use App\Http\Livewire\Tresorerie\ComptesFinanciers;
use App\Http\Livewire\Tresorerie\DecaissementForm;
use App\Http\Livewire\Tresorerie\DemandePaiementForm;
use App\Http\Livewire\Tresorerie\DemandePaiementList;
use App\Http\Livewire\Tresorerie\EncaissementForm;
use App\Http\Livewire\Tresorerie\FinancementForm;
use App\Http\Livewire\Tresorerie\FinancementList;
use App\Http\Livewire\Tresorerie\FinancialAccountForm;
use App\Http\Livewire\Tresorerie\MouvementTresorerieForm;
use App\Http\Livewire\Tresorerie\MouvementTresorerieList;
use App\Http\Livewire\Tresorerie\TrancheFinancementForm;
use App\Http\Livewire\Tresorerie\TransactionAgrForm;
use App\Http\Livewire\Tresorerie\TresorerieDashboard;
use App\Http\Livewire\Tresorerie\TransfertForm;
use App\Http\Livewire\Tresorerie\TransfertList;
use App\Listeners\HandleAGRSaleCompleted;
use App\Listeners\HandleAssetAcquired;
use App\Listeners\HandleAssetDepreciated;
use App\Listeners\HandleAssetDisposed;
use App\Listeners\HandleCashPaid;
use App\Listeners\HandleCashReceived;
use App\Listeners\HandleGrantReceived;
use App\Listeners\HandlePayrollProcessed;
use App\Models\AuditTrail;
use App\Observers\AuditObserver;
use App\Services\AccountingService;
use App\Services\ApprovalService;
use App\Services\AuditService;
use App\Services\BudgetService;
use App\Services\DashboardService;
use App\Services\DepreciationService;
use App\Services\DocumentPdfService;
use App\Services\FinancialPostingEngine;
use App\Services\LedgerService;
use App\Services\ReferenceGeneratorService;
use App\Services\ReportingService;
use App\Services\TreasuryService;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\ServiceProvider;
use Livewire\Livewire;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->singleton(LedgerService::class);
        $this->app->singleton(AccountingService::class);
        $this->app->singleton(ReportingService::class);
        $this->app->singleton(AuditService::class);
        $this->app->singleton(TreasuryService::class);
        $this->app->singleton(BudgetService::class);
        $this->app->singleton(DashboardService::class);
        $this->app->singleton(ApprovalService::class);
        $this->app->singleton(FinancialPostingEngine::class);
        $this->app->singleton(ReferenceGeneratorService::class);
        $this->app->singleton(DocumentPdfService::class);
        $this->app->singleton(DepreciationService::class);
    }

    private function registerMigrationPaths(): void
    {
        $migrator = $this->app['migrator'];

        foreach ([
            'audit',
            'comptabilite',
            'immobilisations',
            'paie',
            'rh',
            'tresorerie',
        ] as $module) {
            $migrator->path(database_path("migrations/{$module}"));
        }
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        $this->registerMigrationPaths();

        $events = $this->app->make('events');
        $events->listen(CashReceived::class, HandleCashReceived::class);
        $events->listen(CashPaid::class, HandleCashPaid::class);
        $events->listen(GrantReceived::class, HandleGrantReceived::class);
        $events->listen(PayrollProcessed::class, HandlePayrollProcessed::class);
        $events->listen(AssetAcquired::class, HandleAssetAcquired::class);
        $events->listen(AssetDepreciated::class, HandleAssetDepreciated::class);
        $events->listen(AssetDisposed::class, HandleAssetDisposed::class);
        $events->listen(AGRSaleCompleted::class, HandleAGRSaleCompleted::class);

        AuditTrail::observe(AuditObserver::class);

        Validator::extend('poste_departement', function ($attribute, $value, $parameters, $validator) {
            if (empty($value)) {
                return true;
            }
            $departementId = $parameters[0] ?? null;

            return Poste::where('id', $value)
                ->when($departementId, fn ($q) => $q->where('departement_id', $departementId))
                ->exists();
        }, 'Le poste sélectionné n\'appartient pas au département choisi.');

        Livewire::component('comptabilite.plan-comptable-list', PlanComptableList::class);
        Livewire::component('comptabilite.plan-comptable-form', PlanComptableForm::class);
        Livewire::component('comptabilite.journal-list', JournalList::class);
        Livewire::component('comptabilite.journal-form', JournalForm::class);
        Livewire::component('comptabilite.ecriture-comptable-list', EcritureComptableList::class);
        Livewire::component('comptabilite.ecriture-comptable-form', EcritureComptableForm::class);
        Livewire::component('comptabilite.exercice-comptable-list', ExerciceComptableList::class);
        Livewire::component('comptabilite.exercice-comptable-form', ExerciceComptableForm::class);
        Livewire::component('comptabilite.taux-tva-list', TauxTvaList::class);
        Livewire::component('comptabilite.taux-tva-form', TauxTvaForm::class);
        Livewire::component('comptabilite.declaration-tva-list', DeclarationTvaList::class);
        Livewire::component('comptabilite.declaration-tva-form', DeclarationTvaForm::class);
        Livewire::component('comptabilite.budget-list', BudgetList::class);
        Livewire::component('comptabilite.budget-form', BudgetForm::class);
        Livewire::component('comptabilite.balance-list', BalanceList::class);
        Livewire::component('comptabilite.grand-livre-list', GrandLivreList::class);
        Livewire::component('comptabilite.balance-auxiliaire-list', BalanceAuxiliaireList::class);
        Livewire::component('comptabilite.comptabilite-dashboard', ComptabiliteDashboard::class);
        Livewire::component('rh.employe-list', EmployeList::class);
        Livewire::component('rh.employe-form', EmployeForm::class);
        Livewire::component('rh.employe-detail', EmployeDetail::class);
        Livewire::component('rh.rh-dashboard', RhDashboard::class);

        Livewire::component('audit.mission-audit-list', MissionAuditList::class);
        Livewire::component('audit.mission-audit-form', MissionAuditForm::class);
        Livewire::component('audit.controle-list', ControleList::class);
        Livewire::component('audit.controle-form', ControleForm::class);
        Livewire::component('audit.anomalie-list', AnomalieList::class);
        Livewire::component('audit.anomalie-form', AnomalieForm::class);
        Livewire::component('audit.recommandation-list', RecommandationList::class);
        Livewire::component('audit.recommandation-form', RecommandationForm::class);
        Livewire::component('audit.audit-dashboard', AuditDashboard::class);
        Livewire::component('rh.departement-list', DepartementList::class);
        Livewire::component('rh.departement-form', DepartementForm::class);
        Livewire::component('rh.poste-list', PosteList::class);
        Livewire::component('rh.poste-form', PosteForm::class);
        Livewire::component('rh.presence-list', PresenceList::class);
        Livewire::component('rh.presence-form', PresenceForm::class);
        Livewire::component('rh.conge-list', CongeList::class);
        Livewire::component('rh.conge-form', CongeForm::class);
        Livewire::component('rh.conge-detail', CongeDetail::class);
        Livewire::component('rh.evaluation-list', EvaluationList::class);
        Livewire::component('rh.evaluation-form', EvaluationForm::class);
        Livewire::component('rh.contrat-list', ContratList::class);
        Livewire::component('rh.contrat-form', ContratForm::class);
        Livewire::component('rh.rh-document-list', RhDocumentList::class);
        Livewire::component('rh.rh-rapport-list', RhRapportList::class);
        Livewire::component('rh.repartition-list', RepartitionList::class);
        Livewire::component('rh.repartition-form', RepartitionForm::class);
        Livewire::component('immobilisations.immobilisation-list', ImmobilisationList::class);
        Livewire::component('immobilisations.immobilisation-form', ImmobilisationForm::class);
        Livewire::component('immobilisations.immobilisation-detail', ImmobilisationDetail::class);
        Livewire::component('immobilisations.immobilisation-dashboard', ImmobilisationDashboard::class);
        Livewire::component('immobilisations.affectation-form', AffectationForm::class);
        Livewire::component('immobilisations.reparation-form', ReparationForm::class);
        Livewire::component('immobilisations.amortissement-list', AmortissementList::class);
        Livewire::component('immobilisations.maintenance-list', MaintenanceList::class);
        Livewire::component('immobilisations.cession-list', CessionList::class);
        Livewire::component('immobilisations.cession-form', CessionForm::class);

        Livewire::component('paie.paie-dashboard', PaieDashboard::class);
        Livewire::component('paie.bulletin-paie-tabs', BulletinPaieTabs::class);
        Livewire::component('paie.calcul-paie-workspace', CalculPaieWorkspace::class);
        Livewire::component('paie.bulletin-paie-list', BulletinPaieList::class);
        Livewire::component('paie.prime-list', PrimeList::class);
        Livewire::component('paie.prime-form', PrimeForm::class);
        Livewire::component('paie.paiement-salaire-list', PaiementSalaireList::class);
        Livewire::component('paie.paiement-salaire-form', PaiementSalaireForm::class);
        Livewire::component('paie.cloture-paie-list', CloturePaieList::class);
        Livewire::component('paie.cloture-paie-form', CloturePaieForm::class);
        Livewire::component('paie.periode-paie-list', PeriodePaieList::class);
        Livewire::component('paie.periode-paie-form', PeriodePaieForm::class);
        Livewire::component('paie.parametre-paie-list', ParametrePaieList::class);
        Livewire::component('paie.avance-pret-list', AvancePretList::class);
        Livewire::component('paie.avance-pret-form', AvancePretForm::class);

        // Core / Paramètres
        Livewire::component('core.dashboard', Dashboard::class);
        Livewire::component('core.entite-list', EntiteList::class);
        Livewire::component('core.entite-form', EntiteForm::class);
        Livewire::component('core.devise-list', DeviseList::class);
        Livewire::component('core.devise-form', DeviseForm::class);
        Livewire::component('core.user-list', UserList::class);
        Livewire::component('core.user-form', UserForm::class);

        // Rapports
        Livewire::component('rapports.etat-financier-list', EtatFinancierList::class);
        Livewire::component('rapports.kpi-list', KpiList::class);
        Livewire::component('rapports.kpi-form', KpiForm::class);
        Livewire::component('rapports.export-pdf', ExportPdf::class);
        Livewire::component('rapports.export-excel', ExportExcel::class);

        // Trésorerie
        Livewire::component('tresorerie.tresorerie-dashboard', TresorerieDashboard::class);
        Livewire::component('tresorerie.caisse-list', CaisseList::class);
        Livewire::component('tresorerie.caisse-form', CaisseForm::class);
        Livewire::component('tresorerie.banque-list', BanqueList::class);
        Livewire::component('tresorerie.banque-form', BanqueForm::class);
        Livewire::component('tresorerie.mouvement-tresorerie-list', MouvementTresorerieList::class);
        Livewire::component('tresorerie.mouvement-tresorerie-form', MouvementTresorerieForm::class);
        Livewire::component('tresorerie.encaissement-form', EncaissementForm::class);
        Livewire::component('tresorerie.decaissement-form', DecaissementForm::class);
        Livewire::component('tresorerie.transfert-list', TransfertList::class);
        Livewire::component('tresorerie.transfert-form', TransfertForm::class);
        Livewire::component('tresorerie.demande-paiement-list', DemandePaiementList::class);
        Livewire::component('tresorerie.demande-paiement-form', DemandePaiementForm::class);
        Livewire::component('tresorerie.bailleur-list', BailleurList::class);
        Livewire::component('tresorerie.bailleur-form', BailleurForm::class);
        Livewire::component('tresorerie.financement-list', FinancementList::class);
        Livewire::component('tresorerie.financement-form', FinancementForm::class);
        Livewire::component('tresorerie.tranche-financement-form', TrancheFinancementForm::class);
        Livewire::component('tresorerie.activite-agr-list', ActiviteAgrList::class);
        Livewire::component('tresorerie.activite-agr-form', ActiviteAgrForm::class);
        Livewire::component('tresorerie.transaction-agr-form', TransactionAgrForm::class);
        Livewire::component('tresorerie.comptes-financiers', ComptesFinanciers::class);
        Livewire::component('tresorerie.compte-financier-list', CompteFinancierList::class);
        Livewire::component('tresorerie.compte-financier-detail', CompteFinancierDetail::class);
        Livewire::component('tresorerie.financial-account-form', FinancialAccountForm::class);
    }
}
