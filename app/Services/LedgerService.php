<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\Account;
use Illuminate\Support\Facades\DB;

class LedgerService
{
    /**
     * Enregistre une ligne dans le Grand Livre et met à jour le solde du compte.
     */
    public function post(
        int $accountId,
        ?int $ecritureId,
        string $entryDate,
        string $label,
        float $debit,
        float $credit,
        ?string $referenceType = null,
        ?int $referenceId = null,
        ?int $userId = null,
    ): void {
        DB::transaction(function () use ($accountId, $ecritureId, $entryDate, $label, $debit, $credit, $referenceType, $referenceId, $userId) {
            $lastBalance = DB::table('general_ledger')
                ->where('account_id', $accountId)
                ->orderByDesc('id')
                ->value('balance') ?? 0;

            $account = DB::table('accounts')->find($accountId);
            $isDebitNormal = $account && $account->normal_balance === 'DEBIT';

            $balance = $isDebitNormal
                ? ($lastBalance + $debit - $credit)
                : ($lastBalance - $debit + $credit);

            DB::table('general_ledger')->insert([
                'account_id' => $accountId,
                'ecriture_id' => $ecritureId,
                'entry_date' => $entryDate,
                'reference_type' => $referenceType,
                'reference_id' => $referenceId,
                'label' => $label,
                'debit' => $debit,
                'credit' => $credit,
                'balance' => $balance,
                'created_by' => $userId,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        });
    }

    /**
     * Solde d'un compte à une date donnée.
     */
    public function balance(int $accountId, ?string $upTo = null): float
    {
        $query = DB::table('general_ledger')->where('account_id', $accountId);
        if ($upTo) {
            $query->where('entry_date', '<=', $upTo);
        }
        $last = $query->orderByDesc('id')->value('balance');
        return (float) ($last ?? 0);
    }

    /**
     * Solde de plusieurs comptes (additionne les soldes).
     */
    public function balanceGroup(array $accountIds, ?string $upTo = null): float
    {
        $total = 0;
        foreach ($accountIds as $id) {
            $total += $this->balance($id, $upTo);
        }
        return $total;
    }

    /**
     * Récupère les mouvements d'un compte.
     */
    public function movements(int $accountId, ?string $from = null, ?string $to = null): array
    {
        $query = DB::table('general_ledger')->where('account_id', $accountId);
        if ($from) $query->where('entry_date', '>=', $from);
        if ($to) $query->where('entry_date', '<=', $to);
        return $query->orderBy('entry_date')->orderBy('id')->get()->toArray();
    }

    /**
     * Toutes les écritures du Grand Livre pour une période.
     */
    public function allMovements(?string $from = null, ?string $to = null): array
    {
        $query = DB::table('general_ledger')
            ->join('accounts', 'accounts.id', '=', 'general_ledger.account_id')
            ->select('general_ledger.*', 'accounts.code as account_code', 'accounts.label as account_label');
        if ($from) $query->where('general_ledger.entry_date', '>=', $from);
        if ($to) $query->where('general_ledger.entry_date', '<=', $to);
        return $query->orderBy('general_ledger.entry_date')->orderBy('general_ledger.id')->get()->toArray();
    }
}
