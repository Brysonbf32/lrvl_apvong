<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Livewire\Livewire;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->singleton(\App\Services\LedgerService::class);
        $this->app->singleton(\App\Services\AccountingService::class);
        $this->app->singleton(\App\Services\ReportingService::class);
        $this->app->singleton(\App\Services\AuditService::class);
        $this->app->singleton(\App\Services\TreasuryService::class);
        $this->app->singleton(\App\Services\BudgetService::class);
        $this->app->singleton(\App\Services\DashboardService::class);
        $this->app->singleton(\App\Services\ApprovalService::class);
        $this->app->singleton(\App\Services\FinancialPostingEngine::class);
        $this->app->singleton(\App\Services\ReferenceGeneratorService::class);
        $this->app->singleton(\App\Services\DocumentPdfService::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        $events = $this->app->make('events');
        $events->listen(\App\Events\CashReceived::class, \App\Listeners\HandleCashReceived::class);
        $events->listen(\App\Events\CashPaid::class, \App\Listeners\HandleCashPaid::class);
        $events->listen(\App\Events\GrantReceived::class, \App\Listeners\HandleGrantReceived::class);
        $events->listen(\App\Events\PayrollProcessed::class, \App\Listeners\HandlePayrollProcessed::class);
        $events->listen(\App\Events\AssetAcquired::class, \App\Listeners\HandleAssetAcquired::class);
        $events->listen(\App\Events\AssetDepreciated::class, \App\Listeners\HandleAssetDepreciated::class);
        $events->listen(\App\Events\AssetDisposed::class, \App\Listeners\HandleAssetDisposed::class);
        $events->listen(\App\Events\AGRSaleCompleted::class, \App\Listeners\HandleAGRSaleCompleted::class);

        \App\Models\AuditTrail::observe(\App\Observers\AuditObserver::class);

        Livewire::component('comptabilite.plan-comptable-list', \App\Http\Livewire\Comptabilite\PlanComptableList::class);
        Livewire::component('comptabilite.plan-comptable-form', \App\Http\Livewire\Comptabilite\PlanComptableForm::class);
        Livewire::component('comptabilite.journal-list', \App\Http\Livewire\Comptabilite\JournalList::class);
        Livewire::component('comptabilite.journal-form', \App\Http\Livewire\Comptabilite\JournalForm::class);
        Livewire::component('comptabilite.ecriture-comptable-list', \App\Http\Livewire\Comptabilite\EcritureComptableList::class);
        Livewire::component('comptabilite.ecriture-comptable-form', \App\Http\Livewire\Comptabilite\EcritureComptableForm::class);
        Livewire::component('comptabilite.exercice-comptable-list', \App\Http\Livewire\Comptabilite\ExerciceComptableList::class);
        Livewire::component('comptabilite.exercice-comptable-form', \App\Http\Livewire\Comptabilite\ExerciceComptableForm::class);
        Livewire::component('comptabilite.taux-tva-list', \App\Http\Livewire\Comptabilite\TauxTvaList::class);
        Livewire::component('comptabilite.taux-tva-form', \App\Http\Livewire\Comptabilite\TauxTvaForm::class);
        Livewire::component('comptabilite.declaration-tva-list', \App\Http\Livewire\Comptabilite\DeclarationTvaList::class);
        Livewire::component('comptabilite.declaration-tva-form', \App\Http\Livewire\Comptabilite\DeclarationTvaForm::class);
        Livewire::component('comptabilite.budget-list', \App\Http\Livewire\Comptabilite\BudgetList::class);
        Livewire::component('comptabilite.budget-form', \App\Http\Livewire\Comptabilite\BudgetForm::class);
        Livewire::component('comptabilite.balance-list', \App\Http\Livewire\Comptabilite\BalanceList::class);
        Livewire::component('comptabilite.grand-livre-list', \App\Http\Livewire\Comptabilite\GrandLivreList::class);
        Livewire::component('comptabilite.balance-auxiliaire-list', \App\Http\Livewire\Comptabilite\BalanceAuxiliaireList::class);
        Livewire::component('rh.employe-list', \App\Http\Livewire\RH\EmployeList::class);
        Livewire::component('rh.employe-form', \App\Http\Livewire\RH\EmployeForm::class);

        Livewire::component('audit.mission-audit-list', \App\Http\Livewire\Audit\MissionAuditList::class);
        Livewire::component('audit.mission-audit-form', \App\Http\Livewire\Audit\MissionAuditForm::class);
        Livewire::component('audit.controle-list', \App\Http\Livewire\Audit\ControleList::class);
        Livewire::component('audit.controle-form', \App\Http\Livewire\Audit\ControleForm::class);
        Livewire::component('audit.anomalie-list', \App\Http\Livewire\Audit\AnomalieList::class);
        Livewire::component('audit.anomalie-form', \App\Http\Livewire\Audit\AnomalieForm::class);
        Livewire::component('audit.recommandation-list', \App\Http\Livewire\Audit\RecommandationList::class);
        Livewire::component('audit.recommandation-form', \App\Http\Livewire\Audit\RecommandationForm::class);
        Livewire::component('rh.departement-list', \App\Http\Livewire\RH\DepartementList::class);
        Livewire::component('rh.departement-form', \App\Http\Livewire\RH\DepartementForm::class);
        Livewire::component('rh.presence-list', \App\Http\Livewire\RH\PresenceList::class);
        Livewire::component('rh.presence-form', \App\Http\Livewire\RH\PresenceForm::class);
        Livewire::component('rh.conge-list', \App\Http\Livewire\RH\CongeList::class);
        Livewire::component('rh.conge-form', \App\Http\Livewire\RH\CongeForm::class);
        Livewire::component('rh.evaluation-list', \App\Http\Livewire\RH\EvaluationList::class);
        Livewire::component('rh.evaluation-form', \App\Http\Livewire\RH\EvaluationForm::class);
        Livewire::component('rh.recrutement-list', \App\Http\Livewire\RH\RecrutementList::class);
        Livewire::component('rh.recrutement-form', \App\Http\Livewire\RH\RecrutementForm::class);
        Livewire::component('rh.formation-list', \App\Http\Livewire\RH\FormationList::class);
        Livewire::component('rh.formation-form', \App\Http\Livewire\RH\FormationForm::class);
        Livewire::component('immobilisations.immobilisation-list', \App\Http\Livewire\Immobilisations\ImmobilisationList::class);
        Livewire::component('immobilisations.immobilisation-form', \App\Http\Livewire\Immobilisations\ImmobilisationForm::class);
        Livewire::component('immobilisations.amortissement-list', \App\Http\Livewire\Immobilisations\AmortissementList::class);
        Livewire::component('immobilisations.amortissement-form', \App\Http\Livewire\Immobilisations\AmortissementForm::class);
        Livewire::component('immobilisations.maintenance-list', \App\Http\Livewire\Immobilisations\MaintenanceList::class);
        Livewire::component('immobilisations.maintenance-form', \App\Http\Livewire\Immobilisations\MaintenanceForm::class);
        Livewire::component('immobilisations.cession-list', \App\Http\Livewire\Immobilisations\CessionList::class);
        Livewire::component('immobilisations.cession-form', \App\Http\Livewire\Immobilisations\CessionForm::class);

        Livewire::component('paie.rubrique-paie-list', \App\Http\Livewire\Paie\RubriquePaieList::class);
        Livewire::component('paie.rubrique-paie-form', \App\Http\Livewire\Paie\RubriquePaieForm::class);
        Livewire::component('paie.bulletin-paie-list', \App\Http\Livewire\Paie\BulletinPaieList::class);
        Livewire::component('paie.bulletin-paie-form', \App\Http\Livewire\Paie\BulletinPaieForm::class);
        Livewire::component('paie.prime-list', \App\Http\Livewire\Paie\PrimeList::class);
        Livewire::component('paie.prime-form', \App\Http\Livewire\Paie\PrimeForm::class);
        Livewire::component('paie.paiement-salaire-list', \App\Http\Livewire\Paie\PaiementSalaireList::class);
        Livewire::component('paie.paiement-salaire-form', \App\Http\Livewire\Paie\PaiementSalaireForm::class);
        Livewire::component('paie.cloture-paie-list', \App\Http\Livewire\Paie\CloturePaieList::class);
        Livewire::component('paie.cloture-paie-form', \App\Http\Livewire\Paie\CloturePaieForm::class);

        // Core / Paramètres
        Livewire::component('core.dashboard', \App\Http\Livewire\Core\Dashboard::class);
        Livewire::component('core.entite-list', \App\Http\Livewire\Core\EntiteList::class);
        Livewire::component('core.entite-form', \App\Http\Livewire\Core\EntiteForm::class);
        Livewire::component('core.devise-list', \App\Http\Livewire\Core\DeviseList::class);
        Livewire::component('core.devise-form', \App\Http\Livewire\Core\DeviseForm::class);
        Livewire::component('core.user-list', \App\Http\Livewire\Core\UserList::class);
        Livewire::component('core.user-form', \App\Http\Livewire\Core\UserForm::class);

        // Rapports
        Livewire::component('rapports.etat-financier-list', \App\Http\Livewire\Rapports\EtatFinancierList::class);
        Livewire::component('rapports.kpi-list', \App\Http\Livewire\Rapports\KpiList::class);
        Livewire::component('rapports.kpi-form', \App\Http\Livewire\Rapports\KpiForm::class);
        Livewire::component('rapports.export-pdf', \App\Http\Livewire\Rapports\ExportPdf::class);
        Livewire::component('rapports.export-excel', \App\Http\Livewire\Rapports\ExportExcel::class);

        // Trésorerie
        Livewire::component('tresorerie.caisse-list', \App\Http\Livewire\Tresorerie\CaisseList::class);
        Livewire::component('tresorerie.caisse-form', \App\Http\Livewire\Tresorerie\CaisseForm::class);
        Livewire::component('tresorerie.banque-list', \App\Http\Livewire\Tresorerie\BanqueList::class);
        Livewire::component('tresorerie.banque-form', \App\Http\Livewire\Tresorerie\BanqueForm::class);
        Livewire::component('tresorerie.mouvement-tresorerie-list', \App\Http\Livewire\Tresorerie\MouvementTresorerieList::class);
        Livewire::component('tresorerie.mouvement-tresorerie-form', \App\Http\Livewire\Tresorerie\MouvementTresorerieForm::class);
        Livewire::component('tresorerie.encaissement-form', \App\Http\Livewire\Tresorerie\EncaissementForm::class);
        Livewire::component('tresorerie.decaissement-form', \App\Http\Livewire\Tresorerie\DecaissementForm::class);
        Livewire::component('tresorerie.transfert-list', \App\Http\Livewire\Tresorerie\TransfertList::class);
        Livewire::component('tresorerie.transfert-form', \App\Http\Livewire\Tresorerie\TransfertForm::class);
        Livewire::component('tresorerie.demande-paiement-list', \App\Http\Livewire\Tresorerie\DemandePaiementList::class);
        Livewire::component('tresorerie.demande-paiement-form', \App\Http\Livewire\Tresorerie\DemandePaiementForm::class);
        Livewire::component('tresorerie.rapprochement-bancaire-list', \App\Http\Livewire\Tresorerie\RapprochementBancaireList::class);
        Livewire::component('tresorerie.rapprochement-bancaire-form', \App\Http\Livewire\Tresorerie\RapprochementBancaireForm::class);
        Livewire::component('tresorerie.bailleur-list', \App\Http\Livewire\Tresorerie\BailleurList::class);
        Livewire::component('tresorerie.bailleur-form', \App\Http\Livewire\Tresorerie\BailleurForm::class);
        Livewire::component('tresorerie.financement-list', \App\Http\Livewire\Tresorerie\FinancementList::class);
        Livewire::component('tresorerie.financement-form', \App\Http\Livewire\Tresorerie\FinancementForm::class);
        Livewire::component('tresorerie.tranche-financement-form', \App\Http\Livewire\Tresorerie\TrancheFinancementForm::class);
        Livewire::component('tresorerie.activite-agr-list', \App\Http\Livewire\Tresorerie\ActiviteAgrList::class);
        Livewire::component('tresorerie.activite-agr-form', \App\Http\Livewire\Tresorerie\ActiviteAgrForm::class);
        Livewire::component('tresorerie.transaction-agr-form', \App\Http\Livewire\Tresorerie\TransactionAgrForm::class);
        Livewire::component('tresorerie.comptes-financiers', \App\Http\Livewire\Tresorerie\ComptesFinanciers::class);
        Livewire::component('tresorerie.compte-financier-list', \App\Http\Livewire\Tresorerie\CompteFinancierList::class);
        Livewire::component('tresorerie.compte-financier-detail', \App\Http\Livewire\Tresorerie\CompteFinancierDetail::class);
        Livewire::component('tresorerie.financial-account-form', \App\Http\Livewire\Tresorerie\FinancialAccountForm::class);
    }
}
