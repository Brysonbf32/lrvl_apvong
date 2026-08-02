<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\Account;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class ReportingService
{
    public function __construct(
        private readonly LedgerService $ledger,
    ) {}

    /**
     * Balance de vérification (Balance Générale)
     */
    public function trialBalance(?string $date = null): Collection
    {
        $date ??= now()->format('Y-m-d');
        $accounts = Account::active()->get();

        return collect($accounts)->map(function ($account) use ($date) {
            $balance = $this->ledger->balance($account->id, $date);
            return (object) [
                'code' => $account->code,
                'label' => $account->label,
                'level' => $account->level,
                'type' => $account->normal_balance,
                'debit' => $balance > 0 && $account->normal_balance === 'DEBIT' ? $balance : 0,
                'credit' => $balance > 0 && $account->normal_balance === 'CREDIT' ? $balance : 0,
                'balance' => $balance,
            ];
        });
    }

    /**
     * Grand Livre complet
     */
    public function generalLedger(?string $from = null, ?string $to = null): Collection
    {
        return collect($this->ledger->allMovements($from, $to));
    }

    /**
     * Journal d'un type
     */
    public function journal(string $journalCode, ?string $from = null, ?string $to = null): Collection
    {
        $query = DB::table('general_ledger')
            ->join('ecritures_comptables', 'ecritures_comptables.id', '=', 'general_ledger.ecriture_id')
            ->join('journaux', 'journaux.id', '=', 'ecritures_comptables.journal_id')
            ->join('accounts', 'accounts.id', '=', 'general_ledger.account_id')
            ->where('journaux.code', $journalCode)
            ->select(
                'general_ledger.*',
                'ecritures_comptables.numero_ecriture',
                'ecritures_comptables.date_ecriture',
                'ecritures_comptables.libelle as ecriture_libelle',
                'accounts.code as account_code',
                'accounts.label as account_label',
            );

        if ($from) $query->where('general_ledger.entry_date', '>=', $from);
        if ($to) $query->where('general_ledger.entry_date', '<=', $to);

        return $query->orderBy('general_ledger.entry_date')->get();
    }

    private function leafIds(int $parentId): array
    {
        $children = Account::where('parent_id', $parentId)->get(['id', 'level']);
        if ($children->isEmpty()) {
            return [$parentId];
        }
        $ids = [];
        foreach ($children as $child) {
            $ids = array_merge($ids, $this->leafIds($child->id));
        }
        return $ids;
    }

    /**
     * Bilan (Balance Sheet)
     */
    public function balanceSheet(?string $date = null): array
    {
        $date ??= now()->format('Y-m-d');

        $bsAccountIds = \App\Models\AccountType::where('is_balance_sheet', true)
            ->pluck('id');

        $assetRoots = Account::active()
            ->whereIn('account_type_id', $bsAccountIds)
            ->where('normal_balance', 'DEBIT')
            ->where('level', 1)
            ->get();

        $liabilityRoots = Account::active()
            ->whereIn('account_type_id', $bsAccountIds)
            ->where('normal_balance', 'CREDIT')
            ->where('level', 1)
            ->get();

        $totalAssets = 0;
        $totalLiabilities = 0;

        foreach ($assetRoots as $a) {
            $totalAssets += $this->ledger->balanceGroup($this->leafIds($a->id), $date);
        }
        foreach ($liabilityRoots as $l) {
            $totalLiabilities += $this->ledger->balanceGroup($this->leafIds($l->id), $date);
        }

        return [
            'total_assets' => $totalAssets,
            'total_liabilities' => $totalLiabilities,
            'equity' => $totalAssets - $totalLiabilities,
            'date' => $date,
        ];
    }

    /**
     * Compte de Résultat (Income Statement)
     */
    public function incomeStatement(?string $from = null, ?string $to = null): array
    {
        $from ??= now()->startOfYear()->format('Y-m-d');
        $to ??= now()->format('Y-m-d');

        $isAccountIds = \App\Models\AccountType::where('is_balance_sheet', false)
            ->pluck('id');

        $incomes = Account::whereIn('account_type_id', $isAccountIds)
            ->where('normal_balance', 'CREDIT')->get();
        $expenses = Account::whereIn('account_type_id', $isAccountIds)
            ->where('normal_balance', 'DEBIT')->get();

        $totalIncome = $incomes->sum(fn($a) => $this->ledger->balance($a->id, $to));
        $totalExpense = $expenses->sum(fn($a) => $this->ledger->balance($a->id, $to));
        $netResult = $totalIncome - $totalExpense;

        return [
            'total_income' => $totalIncome,
            'total_expenses' => $totalExpense,
            'net_result' => $netResult,
            'from' => $from,
            'to' => $to,
        ];
    }

    /**
     * Flux de Trésorerie (Cash Flow)
     */
    public function cashFlow(?string $from = null, ?string $to = null): array
    {
        $from ??= now()->startOfYear()->format('Y-m-d');
        $to ??= now()->format('Y-m-d');

        $bankAccounts = Account::where('is_bank_account', true)->get();
        $cashAccounts = Account::where('is_cash_account', true)->get();

        $openingBank = $bankAccounts->sum(fn($a) => $this->ledger->balance($a->id, $from));
        $openingCash = $cashAccounts->sum(fn($a) => $this->ledger->balance($a->id, $from));
        $closingBank = $bankAccounts->sum(fn($a) => $this->ledger->balance($a->id, $to));
        $closingCash = $cashAccounts->sum(fn($a) => $this->ledger->balance($a->id, $to));

        return [
            'opening_balance' => $openingBank + $openingCash,
            'closing_balance' => $closingBank + $closingCash,
            'bank_balance' => $closingBank,
            'cash_balance' => $closingCash,
            'net_change' => ($closingBank + $closingCash) - ($openingBank + $openingCash),
            'from' => $from,
            'to' => $to,
        ];
    }
}
