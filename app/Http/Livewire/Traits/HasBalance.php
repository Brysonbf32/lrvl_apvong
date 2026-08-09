<?php

declare(strict_types=1);

namespace App\Http\Livewire\Traits;

use App\Domain\Tresorerie\Models\FinancialAccount;
use App\Domain\Tresorerie\Models\MouvementTresorerie;
use Livewire\Attributes\Computed;

trait HasBalance
{
    public ?int $balanceAccountId = null;

    #[Computed(persist: false)]
    public function soldeCompte(): float
    {
        if (! $this->balanceAccountId) {
            return 0;
        }
        $account = FinancialAccount::find($this->balanceAccountId);

        return $account ? (float) $account->solde_actuel : 0;
    }

    #[Computed(persist: false)]
    public function soldeDisponibleCompte(): float
    {
        if (! $this->balanceAccountId) {
            return 0;
        }
        $account = FinancialAccount::find($this->balanceAccountId);

        return $account ? $account->soldeDisponible() : 0;
    }

    #[Computed(persist: false)]
    public function compteFinancier(): ?FinancialAccount
    {
        if (! $this->balanceAccountId) {
            return null;
        }

        return FinancialAccount::find($this->balanceAccountId);
    }

    #[Computed(persist: false)]
    public function dernierMouvement(): ?string
    {
        if (! $this->balanceAccountId) {
            return null;
        }
        $last = MouvementTresorerie::where('financial_account_id', $this->balanceAccountId)
            ->orderByDesc('date_mouvement')->orderByDesc('id')->first();

        return $last?->date_mouvement?->diffForHumans();
    }

    #[Computed(persist: false)]
    public function mouvementsAujourdhui(): int
    {
        if (! $this->balanceAccountId) {
            return 0;
        }

        return MouvementTresorerie::where('financial_account_id', $this->balanceAccountId)
            ->whereDate('date_mouvement', now()->toDateString())
            ->count();
    }

    public function updatedBalanceAccountId(): void
    {
        unset($this->soldeCompte, $this->soldeDisponibleCompte, $this->compteFinancier, $this->dernierMouvement, $this->mouvementsAujourdhui);
    }
}
