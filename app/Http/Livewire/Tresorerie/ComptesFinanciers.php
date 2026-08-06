<?php

namespace App\Http\Livewire\Tresorerie;

use App\Domain\Tresorerie\Models\FinancialAccount;
use App\Domain\Tresorerie\Models\MouvementTresorerie;
use App\Services\TreasuryService;
use Livewire\Component;

class ComptesFinanciers extends Component
{
    public string $periode = '30';

    public function render(TreasuryService $treasury)
    {
        $caisses = FinancialAccount::cash()->orderBy('nom')->get();
        $banques = FinancialAccount::bank()->orderBy('nom')->get();

        $soldeCaisses = $caisses->sum('solde_actuel');
        $soldeBanques = $banques->sum('solde_actuel');

        $debut = now()->subDays((int) $this->periode)->startOfDay();

        $encaissementsPeriode = MouvementTresorerie::where('type_mouvement', 'encaissement')
            ->where('statut', 'valide')->whereDate('date_mouvement', '>=', $debut)->sum('montant');
        $decaissementsPeriode = MouvementTresorerie::where('type_mouvement', 'decaissement')
            ->where('statut', 'valide')->whereDate('date_mouvement', '>=', $debut)->sum('montant');

        $mouvementsRecents = MouvementTresorerie::with(['financialAccount'])
            ->orderByDesc('date_mouvement')->orderByDesc('id')
            ->limit(8)->get();

        return view('livewire.tresorerie.comptes-financiers', compact(
            'caisses', 'banques', 'soldeCaisses', 'soldeBanques',
            'encaissementsPeriode', 'decaissementsPeriode', 'mouvementsRecents',
        ))->layout('components.layouts.erp');
    }
}
