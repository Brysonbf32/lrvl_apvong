<?php

declare(strict_types=1);

namespace App\Http\Livewire\Traits;

use App\Domain\Tresorerie\Models\Banque;
use App\Domain\Tresorerie\Models\Caisse;
use Livewire\Attributes\Computed;

trait HasBalance
{
    public ?int $balanceCaisseId = null;

    public ?int $balanceBanqueId = null;

    #[Computed(persist: false)]
    public function soldeCaisse(): float
    {
        if (!$this->balanceCaisseId) return 0;
        $caisse = Caisse::find($this->balanceCaisseId);
        return $caisse ? (float) $caisse->solde_actuel : 0;
    }

    #[Computed(persist: false)]
    public function soldeBanque(): float
    {
        if (!$this->balanceBanqueId) return 0;
        $banque = Banque::find($this->balanceBanqueId);
        return $banque ? (float) $banque->solde_actuel : 0;
    }

    #[Computed(persist: false)]
    public function dernierMouvementCaisse(): ?string
    {
        if (!$this->balanceCaisseId) return null;
        $last = \App\Domain\Tresorerie\Models\MouvementTresorerie::where('caisse_id', $this->balanceCaisseId)
            ->orderByDesc('date_mouvement')->orderByDesc('id')->first();
        return $last?->date_mouvement?->diffForHumans();
    }

    #[Computed(persist: false)]
    public function dernierMouvementBanque(): ?string
    {
        if (!$this->balanceBanqueId) return null;
        $last = \App\Domain\Tresorerie\Models\MouvementTresorerie::where('banque_id', $this->balanceBanqueId)
            ->orderByDesc('date_mouvement')->orderByDesc('id')->first();
        return $last?->date_mouvement?->diffForHumans();
    }

    #[Computed(persist: false)]
    public function mouvementsAujourdhui(): int
    {
        $q = \App\Domain\Tresorerie\Models\MouvementTresorerie::whereDate('date_mouvement', now()->toDateString());
        if ($this->balanceCaisseId) $q->where('caisse_id', $this->balanceCaisseId);
        if ($this->balanceBanqueId) $q->where('banque_id', $this->balanceBanqueId);
        return $q->count();
    }

    public function updatedBalanceCaisseId(): void
    {
        $this->balanceBanqueId = null;
        unset($this->soldeCaisse, $this->dernierMouvementCaisse, $this->mouvementsAujourdhui);
    }

    public function updatedBalanceBanqueId(): void
    {
        $this->balanceCaisseId = null;
        unset($this->soldeBanque, $this->dernierMouvementBanque, $this->mouvementsAujourdhui);
    }
}
