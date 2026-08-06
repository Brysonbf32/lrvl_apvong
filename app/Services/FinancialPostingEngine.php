<?php

declare(strict_types=1);

namespace App\Services;

use App\Domain\Comptabilite\Models\Budget;
use App\Domain\Comptabilite\Models\EcritureComptable;
use App\Domain\Comptabilite\Models\LigneEcriture;
use App\Domain\Comptabilite\Models\PlanComptable;
use App\Domain\Core\Models\FiscalPeriod;
use App\Domain\Core\Models\FiscalYear;
use App\Domain\Core\Models\FinancialPosting;
use App\Domain\Core\Models\PostingLine;
use App\Domain\Core\Models\PostingRule;
use App\Domain\Core\Models\BudgetControl;
use App\Domain\Tresorerie\Models\Caisse;
use App\Domain\Tresorerie\Models\Banque;
use App\Domain\Tresorerie\Models\FinancialAccount;
use App\Domain\Tresorerie\Models\MouvementTresorerie;
use App\Domain\Tresorerie\Enums\SourceModule;
use App\Models\Account;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;

class FinancialPostingEngine
{
    public function __construct(
        private readonly LedgerService $ledger,
        private readonly BudgetService $budgetService,
        private readonly AuditService $audit,
        private readonly AccountingService $accounting,
    ) {}

    public function process(array $data): FinancialPostingResult
    {
        return DB::transaction(function () use ($data) {
            $this->validatePeriodeComptable($data['date_operation'] ?? now()->toDateString());
            $entiteId = $this->resolveEntiteId($data);

            $rule = isset($data['posting_rule_code'])
                ? PostingRule::where('code', $data['posting_rule_code'])->where('is_active', true)->first()
                : null;

            if (!$rule && isset($data['posting_rule_id'])) {
                $rule = PostingRule::find($data['posting_rule_id']);
            }

            $montant = (float) ($data['montant'] ?? 0);

            if ($rule?->requires_budget_check) {
                $this->controlerBudget($data, $montant);
            }

            if ($rule?->requires_balance_check) {
                $this->controlerSoldeDisponible($data);
            }

            $postingNumber = $this->nextPostingNumber($data['module'] ?? 'GEN');

            $posting = FinancialPosting::create([
                'posting_number' => $postingNumber,
                'posting_rule_id' => $rule?->id,
                'module' => $data['module'] ?? 'GENERAL',
                'action' => $data['action'] ?? 'POSTING',
                'statut' => 'VALIDE',
                'source_type' => $data['source_type'] ?? null,
                'source_id' => $data['source_id'] ?? null,
                'montant' => $montant,
                'date_operation' => $data['date_operation'] ?? now()->toDateString(),
                'devise' => $data['devise'] ?? 'USD',
                'description' => $data['description'] ?? null,
                'meta_data' => $data['meta_data'] ?? null,
                'cree_par' => $data['user_id'] ?? auth()->id(),
                'date_comptabilisation' => now(),
                'adresse_ip' => request()?->ip(),
            ]);

            $lines = $this->buildPostingLines($data, $rule, $posting, $montant);
            $totalDebit = 0;
            $totalCredit = 0;

            foreach ($lines as $i => $line) {
                $code = $line['account_code'] ?? null;
                $compte = $this->resolveCompteComptable($code, $entiteId);

                if (!$compte) {
                    throw new \RuntimeException(
                        "Compte du plan comptable officiel introuvable ou inactif pour le code '" . ($code ?? '?') . "' (règle " . ($rule?->code ?? 'libre') . ")."
                    );
                }

                $line['plan_comptable_id'] = $compte->id;
                // Le compte legacy reste un miroir facultatif pour les écrans
                // historiques. Les écritures officielles reposent sur le plan.
                $line['account_id'] = Account::where('code', $compte->code)->value('id');
                $line['financial_posting_id'] = $posting->id;
                $line['ordre'] = $i + 1;
                $totalDebit += (float) ($line['debit'] ?? 0);
                $totalCredit += (float) ($line['credit'] ?? 0);
                PostingLine::create($line);
            }

            if (abs($totalDebit - $totalCredit) > 0.01) {
                throw new \RuntimeException(
                    "Déséquilibre comptable : Débit ($totalDebit) ≠ Crédit ($totalCredit)"
                );
            }

            $accountId = $this->resolveAccountId($data);

            if (!($data['skip_cash_update'] ?? false)) {
                if ($accountId) {
                    $this->mettreAJourCompteFinancier(
                        $accountId,
                        $montant,
                        $data['sens'] ?? 'entree',
                        $posting,
                        $data
                    );
                }
            }

            $entryNumber = $this->accounting->createEntry([
                'journal_code' => $data['journal_code'] ?? $rule?->journal_code ?? 'TRES',
                'date' => $data['date_operation'] ?? now()->toDateString(),
                'date_comptable' => $data['date_operation'] ?? now()->toDateString(),
                'libelle' => $data['description'] ?? 'Opération financière',
                'reference_piece' => $postingNumber,
                'statut' => 'COMPTABILISE',
                'user_id' => $data['user_id'] ?? auth()->id(),
                'entite_id' => $entiteId,
                'module_source' => $data['module_source'] ?? $data['module'] ?? null,
                'source_type' => $data['source_type'] ?? null,
                'source_id' => $data['source_id'] ?? null,
                'devise' => $data['devise'] ?? 'USD',
                'lignes' => collect($lines)->map(fn($l) => [
                    'compte_id' => $this->resolveCompteComptable($l['account_code'] ?? null, $entiteId)?->id,
                    'libelle' => $l['libelle'] ?? $data['description'] ?? '',
                    'debit' => $l['debit'] ?? 0,
                    'credit' => $l['credit'] ?? 0,
                ])->toArray(),
            ]);

            $mouvement = null;

            if (!($data['skip_cash_tracking'] ?? false)) {
                $mouvement = MouvementTresorerie::create([
                'type_mouvement' => $data['sens'] === 'sortie' ? MouvementTresorerie::TYPE_DISBURSEMENT : MouvementTresorerie::TYPE_ENCASHMENT,
                'financial_account_id' => $accountId,
                'caisse_id' => $data['caisse_id'] ?? null,
                'banque_id' => $data['banque_id'] ?? null,
                'date_mouvement' => $data['date_operation'] ?? now()->toDateString(),
                'montant' => $montant,
                'motif' => $data['description'] ?? null,
                'reference' => $postingNumber,
                'tiers' => $data['tiers'] ?? null,
                'source_module' => $data['source_module'] ?? null,
                'source_type' => $posting->source_type,
                'source_id' => $posting->source_id,
                'source_url' => $data['source_url'] ?? null,
                'account_id' => $data['account_id'] ?? null,
                'payment_method' => $data['payment_method'] ?? null,
                'cree_par' => $data['user_id'] ?? auth()->id(),
                'statut' => 'valide',
                'adresse_ip' => request()?->ip(),
            ]);
            }

            if (isset($data['budget_id']) && $rule?->requires_budget_check) {
                $this->budgetService->realiser((int) $data['budget_id'], $montant);
            }

            $this->audit->logCustom(
                action: $data['action'] ?? 'POSTING',
                table: 'financial_postings',
                recordId: $posting->id,
                newValues: [
                    'posting_number' => $postingNumber,
                    'montant' => $montant,
                    'comptes' => collect($lines)->pluck('account_code')->implode(', '),
                ],
                userId: $data['user_id'] ?? auth()->id(),
            );

            DashboardService::clearCache();

            $result = new FinancialPostingResult(
                success: true,
                posting: $posting,
                lines: collect($lines),
                postingNumber: $postingNumber,
                mouvementId: isset($mouvement) ? $mouvement->id : null,
                entryNumber: $entryNumber ?? null,
            );

            $this->dispatchPostingEvent($posting, $result, $data);

            return $result;
        });
    }

    private function buildPostingLines(array $data, ?PostingRule $rule, FinancialPosting $posting, float $montant): array
    {
        if (!empty($data['lines'])) {
            return $data['lines'];
        }

        if ($rule?->debit_account_code && $rule?->credit_account_code) {
            return [
                ['account_code' => $rule->debit_account_code, 'debit' => $montant, 'credit' => 0, 'libelle' => $data['description'] ?? ''],
                ['account_code' => $rule->credit_account_code, 'debit' => 0, 'credit' => $montant, 'libelle' => $data['description'] ?? ''],
            ];
        }

        if (!empty($data['debit_account']) && !empty($data['credit_account'])) {
            return [
                ['account_code' => $data['debit_account'], 'debit' => $montant, 'credit' => 0, 'libelle' => $data['description'] ?? ''],
                ['account_code' => $data['credit_account'], 'debit' => 0, 'credit' => $montant, 'libelle' => $data['description'] ?? ''],
            ];
        }

        throw new \RuntimeException('Aucune règle de comptabilisation trouvée pour cette opération.');
    }

    private function controlerBudget(array $data, float $montant): void
    {
        if (!isset($data['budget_id'])) return;
        $budget = Budget::find((int) $data['budget_id']);
        if (!$budget) {
            throw new \RuntimeException('Budget introuvable.');
        }
        $disponible = $this->budgetService->budgetDisponible((int) $data['budget_id'], $data['date_operation'] ?? now()->toDateString());
        if ($montant > $disponible) {
            throw new \RuntimeException(
                "Budget insuffisant. Disponible: " . number_format($disponible, 2) . " USD, Demandé: " . number_format($montant, 2) . " USD"
            );
        }
    }

    private function controlerSoldeDisponible(array $data): void
    {
        $montant = (float) ($data['montant'] ?? 0);
        $sens = $data['sens'] ?? 'entree';
        if ($sens !== 'sortie') return;

        $accountId = $this->resolveAccountId($data);
        if ($accountId) {
            $account = FinancialAccount::find($accountId);
            if ($account && !$account->estSuffisant($montant)) {
                throw new \RuntimeException(
                    "Solde insuffisant sur le compte '" . $account->displayName() . "'. " .
                    "Disponible: " . number_format($account->soldeDisponible(), 2) . " USD"
                );
            }
        }

        if (isset($data['caisse_id']) && !$accountId) {
            $caisse = Caisse::find((int) $data['caisse_id']);
            if ($caisse && !$caisse->estSuffisant($montant)) {
                throw new \RuntimeException(
                    "Solde insuffisant en caisse. Disponible: " . number_format($caisse->soldeDisponible(), 2) . " USD"
                );
            }
        }

        if (isset($data['banque_id']) && !$accountId) {
            $banque = Banque::find((int) $data['banque_id']);
            if ($banque && !$banque->estSuffisant($montant)) {
                throw new \RuntimeException(
                    "Solde insuffisant en banque. Disponible: " . number_format($banque->soldeDisponible(), 2) . " USD"
                );
            }
        }
    }

    /**
     * Résout l'identifiant du compte financier à partir des données transmises.
     * Priorité : financial_account_id, puis caisse_id, puis banque_id.
     */
    public function resolveAccountId(array $data): ?int
    {
        if (!empty($data['financial_account_id'])) {
            return (int) $data['financial_account_id'];
        }

        if (!empty($data['caisse_id'])) {
            return FinancialAccount::where('source_table', 'caisses')
                ->where('source_id', (int) $data['caisse_id'])
                ->value('id');
        }

        if (!empty($data['banque_id'])) {
            return FinancialAccount::where('source_table', 'banques')
                ->where('source_id', (int) $data['banque_id'])
                ->value('id');
        }

        return null;
    }

    private function mettreAJourCompteFinancier(int $accountId, float $montant, string $sens, FinancialPosting $posting, array $data): void
    {
        $account = FinancialAccount::findOrFail($accountId);
        $soldeAvant = (float) $account->solde_actuel;
        $soldeApres = $sens === 'entree' ? $soldeAvant + $montant : $soldeAvant - $montant;

        $account->update(['solde_actuel' => $soldeApres]);

        // Maintien des anciens compteurs (compatibilité) si le compte provient d'une caisse/banque
        if ($account->source_table === 'caisses' && $account->source_id) {
            $caisse = Caisse::find($account->source_id);
            $caisse?->update(['solde_actuel' => $soldeApres]);
        } elseif ($account->source_table === 'banques' && $account->source_id) {
            $banque = Banque::find($account->source_id);
            $banque?->update(['solde_actuel' => $soldeApres]);
        }
    }

    private function validatePeriodeComptable(string $date): void
    {
        $year = FiscalYear::where('date_debut', '<=', $date)
            ->where('date_fin', '>=', $date)
            ->where('statut', 'OUVERT')
            ->first();

        if (!$year) {
            throw new \RuntimeException("Aucun exercice comptable ouvert pour la date $date.");
        }

        $month = (int) substr($date, 5, 2);
        $period = $year->periods()->where('mois', $month)->first();

        if ($period && $period->is_cloture) {
            throw new \RuntimeException("La période $month/{$year->annee} est clôturée.");
        }
    }

    private function exerciceActifId(): ?int
    {
        return FiscalYear::where('statut', 'OUVERT')
            ->where('date_debut', '<=', now())
            ->where('date_fin', '>=', now())
            ->value('id');
    }

    private function getJournalId(string $code): ?int
    {
        return \App\Domain\Comptabilite\Models\Journal::where('code', $code)->value('id');
    }

    private function nextPostingNumber(string $module): string
    {
        $module = strtoupper($module);

        $known = ['TRESORERIE', 'FINANCEMENT', 'AGR', 'PAIE', 'IMMOBILISATION', 'ACHAT', 'BUDGET'];
        $scope = in_array($module, $known, true) ? $module : 'GENERAL';

        return app(ReferenceGeneratorService::class)->next('posting', $scope);
    }

    private function resolveCompteComptable(?string $accountCode, int $entiteId): ?PlanComptable
    {
        if (!$accountCode) return null;

        return PlanComptable::where('entite_id', $entiteId)
            ->where('code', $accountCode)
            ->where('is_active', true)
            ->first();
    }

    private function resolveEntiteId(array $data): int
    {
        if (isset($data['entite_id'])) {
            return (int) $data['entite_id'];
        }

        $user = isset($data['user_id']) ? User::find($data['user_id']) : auth()->user();

        if ($user?->entite_id) {
            return (int) $user->entite_id;
        }

        return (int) \App\Domain\Core\Models\Entite::query()->value('id');
    }

    private function dispatchPostingEvent(FinancialPosting $posting, FinancialPostingResult $result, array $data): void
    {
    }
}

class FinancialPostingResult
{
    public function __construct(
        public readonly bool $success,
        public readonly ?FinancialPosting $posting,
        public readonly mixed $lines,
        public readonly ?string $postingNumber,
        public readonly ?int $mouvementId,
        public readonly mixed $entryNumber,
    ) {}

    public function toArray(): array
    {
        return [
            'success' => $this->success,
            'posting_number' => $this->postingNumber,
            'mouvement_id' => $this->mouvementId,
            'entry_number' => $this->entryNumber,
        ];
    }
}
