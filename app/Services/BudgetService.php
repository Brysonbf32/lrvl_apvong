<?php

declare(strict_types=1);

namespace App\Services;

use App\Domain\Comptabilite\Models\Budget;
use App\Domain\Comptabilite\Models\ExerciceComptable;
use App\Models\Account;
use App\Services\LedgerService;
use Illuminate\Support\Facades\DB;

class BudgetService
{
    public function __construct(
        private readonly LedgerService $ledger,
        private readonly AuditService $audit,
    ) {}

    public function budgetDisponible(int $budgetId, ?string $date = null): float
    {
        $budget = Budget::findOrFail($budgetId);
        $consomme = $this->consommationReelle($budget->compte_id, $budget->periode, $date);
        return (float) $budget->montant_prevu - (float) $budget->montant_engage - $consomme;
    }

    public function consommationReelle(?int $compteId, ?string $periode = null, ?string $date = null): float
    {
        if (!$compteId) {
            return 0;
        }
        $account = Account::find($compteId);
        if (!$account) {
            return 0;
        }
        $balance = $this->ledger->balance($compteId, $date);
        return $account->normal_balance === 'DEBIT' ? max(0, $balance) : 0;
    }

    public function controlerAvantDepense(int $budgetId, float $montant): void
    {
        $disponible = $this->budgetDisponible($budgetId);
        if ($montant > $disponible) {
            throw new \RuntimeException(
                "Budget insuffisant. Disponible: USD " . number_format($disponible, 2) .
                ", Requis: USD " . number_format($montant, 2)
            );
        }
    }

    public function engager(int $budgetId, float $montant, ?int $userId = null): Budget
    {
        return DB::transaction(function () use ($budgetId, $montant, $userId) {
            $budget = Budget::findOrFail($budgetId);
            $oldEngage = $budget->montant_engage;

            $this->controlerAvantDepense($budgetId, $montant);

            $budget->update([
                'montant_engage' => (float) $budget->montant_engage + $montant,
            ]);

            $this->audit->logUpdate($budget, [
                'montant_engage' => $oldEngage,
            ], [
                'montant_engage' => $budget->montant_engage,
            ], $userId);

            return $budget->fresh();
        });
    }

    public function realiser(int $budgetId, float $montant, ?int $userId = null): Budget
    {
        return DB::transaction(function () use ($budgetId, $montant, $userId) {
            $budget = Budget::findOrFail($budgetId);
            $oldRealise = $budget->montant_realise;
            $oldEngage = $budget->montant_engage;

            $budget->update([
                'montant_realise' => (float) $budget->montant_realise + $montant,
                'montant_engage' => max(0, (float) $budget->montant_engage - $montant),
            ]);

            $this->audit->logUpdate($budget, [
                'montant_realise' => $oldRealise,
                'montant_engage' => $oldEngage,
            ], [
                'montant_realise' => $budget->montant_realise,
                'montant_engage' => $budget->montant_engage,
            ], $userId);

            return $budget->fresh();
        });
    }

    public function budgetParExercice(int $exerciceId): array
    {
        $budgets = Budget::where('exercice_id', $exerciceId)->get();
        $totalPrevu = $budgets->sum('montant_prevu');
        $totalEngage = $budgets->sum('montant_engage');
        $totalRealise = $budgets->sum('montant_realise');

        return [
            'total_prevu' => (float) $totalPrevu,
            'total_engage' => (float) $totalEngage,
            'total_realise' => (float) $totalRealise,
            'total_disponible' => (float) $totalPrevu - $totalEngage - $totalRealise,
            'budgets' => $budgets,
        ];
    }

    public function budgetAnnuel(?int $annee = null): array
    {
        $annee ??= now()->year;
        $exercice = ExerciceComptable::where('annee', $annee)->first();
        if (!$exercice) {
            return ['total_prevu' => 0, 'total_engage' => 0, 'total_realise' => 0, 'total_disponible' => 0];
        }
        return $this->budgetParExercice($exercice->id);
    }
}
