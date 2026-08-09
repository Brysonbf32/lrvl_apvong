<?php

declare(strict_types=1);

namespace App\Services;

use App\Domain\Comptabilite\Models\Budget;
use App\Domain\Core\Models\PostingLine;
use App\Domain\RH\Models\Employe;
use App\Domain\Tresorerie\Models\Financement;
use App\Domain\Tresorerie\Models\MouvementTresorerie;
use App\Models\Account;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

class DashboardService
{
    public function __construct(
        private readonly ReportingService $reporting,
        private readonly TreasuryService $treasury,
        private readonly BudgetService $budget,
        private readonly LedgerService $ledger,
    ) {}

    public function kpi(): array
    {
        $key = 'dashboard.kpi.'.now()->format('Y-m-d');

        return Cache::remember($key, 60, function () {
            $now = now();
            $monthStart = $now->copy()->startOfMonth()->format('Y-m-d');
            $yearStart = $now->copy()->startOfYear()->format('Y-m-d');
            $today = $now->format('Y-m-d');

            $incomeStatement = $this->reporting->incomeStatement($yearStart, $today);
            $cashFlow = $this->reporting->cashFlow($yearStart, $today);
            $budgetAnnuel = $this->budget->budgetAnnuel($now->year);

            $cashAccount = Account::byCode('101')->first();
            $bankAccount = Account::byCode('102')->first();

            return [
                'solde_banque' => $bankAccount ? $this->ledger->balance($bankAccount->id, $today) : $this->treasury->soldeBanque(null, $today),
                'solde_caisse' => $cashAccount ? $this->ledger->balance($cashAccount->id, $today) : $this->treasury->soldeCaisse(null, $today),
                'solde_disponible' => $this->treasury->soldeDisponible($today),
                'total_employes' => Employe::where('statut', 'ACTIF')->count(),
                'projets_actifs' => Financement::where('statut', 'ACTIF')->count(),
                'budget_annuel' => $budgetAnnuel['total_prevu'],
                'budget_consomme' => $budgetAnnuel['total_realise'],
                'budget_engage' => $budgetAnnuel['total_engage'],
                'budget_disponible' => $budgetAnnuel['total_disponible'],
                'revenus_mois' => $this->revenusPeriode($monthStart, $today),
                'depenses_mois' => $this->depensesPeriode($monthStart, $today),
                'total_produits' => $incomeStatement['total_income'],
                'total_charges' => $incomeStatement['total_expenses'],
                'resultat_net' => $incomeStatement['net_result'],
                'cash_flow' => $cashFlow['closing_balance'],
                'variation_cash' => $cashFlow['net_change'],
                'creances' => $this->soldeCompteParClasse(4, $today),
                'dettes' => $this->soldeCompteParClasse(3, $today),
            ];
        });
    }

    public function mouvementsRecents(int $limit = 5): array
    {
        return Cache::remember('dashboard.mouvements_recents.'.$limit, 30, function () use ($limit) {
            return MouvementTresorerie::query()
                ->latest('date_mouvement')
                ->latest('id')
                ->take($limit)
                ->get(['date_mouvement', 'type_mouvement', 'montant', 'statut'])
                ->toArray();
        });
    }

    public static function clearCache(): void
    {
        Cache::forget('dashboard.kpi.'.now()->format('Y-m-d'));
        Cache::forget('dashboard.mouvements_recents.5');
    }

    public function budgetRepartition(): array
    {
        $budgets = Budget::select(
            DB::raw('COALESCE(SUM(montant_prevu), 0) as total_prevu'),
            DB::raw('COALESCE(SUM(montant_realise), 0) as total_realise'),
        )->first();

        $total = (float) ($budgets?->total_prevu ?: 1);
        $categories = Budget::select('departement_id', DB::raw('SUM(montant_prevu) as total'))
            ->groupBy('departement_id')
            ->get();

        if ($categories->isEmpty()) {
            return [
                ['label' => 'Personnel', 'value' => 35],
                ['label' => 'Fonctionnement', 'value' => 20],
                ['label' => 'Programmes', 'value' => 25],
                ['label' => 'Investissements', 'value' => 15],
                ['label' => 'Réserves', 'value' => 5],
            ];
        }

        return $categories->map(fn ($c) => [
            'departement_id' => $c->departement_id,
            'label' => 'Département #'.$c->departement_id,
            'value' => round(((float) $c->total / $total) * 100),
        ])->toArray();
    }

    private function revenusPeriode(string $from, string $to): float
    {
        $ids = Account::where('code', 'like', '7%')->pluck('id');
        if ($ids->isEmpty()) {
            return 0;
        }

        return PostingLine::whereIn('account_id', $ids)
            ->whereHas('financialPosting', fn ($q) => $q
                ->whereBetween('date_operation', [$from, $to])
                ->where('statut', 'VALIDE'))
            ->sum('credit');
    }

    private function depensesPeriode(string $from, string $to): float
    {
        $ids = Account::where('code', 'like', '6%')->pluck('id');
        if ($ids->isEmpty()) {
            return 0;
        }

        return PostingLine::whereIn('account_id', $ids)
            ->whereHas('financialPosting', fn ($q) => $q
                ->whereBetween('date_operation', [$from, $to])
                ->where('statut', 'VALIDE'))
            ->sum('debit');
    }

    private function soldeCompteParClasse(int $classe, string $date): float
    {
        $ids = Account::where('code', 'like', $classe.'%')->pluck('id');
        if ($ids->isEmpty()) {
            return 0;
        }

        $lines = PostingLine::whereIn('account_id', $ids)
            ->whereHas('financialPosting', fn ($q) => $q
                ->where('statut', 'VALIDE')
                ->where('date_operation', '<=', $date))
            ->selectRaw('COALESCE(SUM(debit), 0) as total_debit, COALESCE(SUM(credit), 0) as total_credit')
            ->first();

        return (float) ($lines->total_debit - $lines->total_credit);
    }
}
