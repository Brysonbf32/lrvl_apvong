<?php

namespace App\Http\Livewire\Rapports;

use App\Domain\Comptabilite\Models\PlanComptable;
use App\Domain\Comptabilite\Models\EcritureComptable;
use App\Domain\Comptabilite\Models\LigneEcriture;
use Livewire\Component;

class EtatFinancierList extends Component
{
    public ?int $exercice = null;

    public string $selectedPeriode = '';

    public string $selectedType = 'BILAN';

    public array $exercices = [];

    public function mount(): void
    {
        $this->exercices = EcritureComptable::selectRaw('YEAR(date_ecriture) as annee')
            ->distinct()
            ->orderBy('annee', 'desc')
            ->pluck('annee')
            ->toArray();

        if (!empty($this->exercices)) {
            $this->exercice = $this->exercices[0];
        }
    }

    public function render()
    {
        $totaux = [];
        $grandTotal = 0;

        if ($this->exercice) {
            $soldes = LigneEcriture::query()
                ->join('ecritures_comptables', 'lignes_ecritures.ecriture_id', '=', 'ecritures_comptables.id')
                ->whereIn('ecritures_comptables.statut', ['valide', 'COMPTABILISE'])
                ->whereYear('ecritures_comptables.date_ecriture', $this->exercice)
                ->groupBy('lignes_ecritures.compte_id')
                ->selectRaw('lignes_ecritures.compte_id,
                    SUM(COALESCE(lignes_ecritures.debit, 0)) as total_debit,
                    SUM(COALESCE(lignes_ecritures.credit, 0)) as total_credit')
                ->get()
                ->mapWithKeys(fn($row) => [$row->compte_id => (float) $row->total_debit - (float) $row->total_credit]);

            $comptes = PlanComptable::orderBy('code')->get();

            foreach ($comptes as $compte) {
                $solde = $soldes[$compte->id] ?? 0;
                $totaux[$compte->classe][] = [
                    'compte' => $compte,
                    'solde' => $solde,
                ];
                $grandTotal += $solde;
            }
        }

        return view('livewire.rapports.etats-list', [
            'totaux' => $totaux,
            'grandTotal' => $grandTotal,
        ])->layout('layouts.erp');
    }
}
