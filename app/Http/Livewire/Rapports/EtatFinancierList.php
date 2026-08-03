<?php

declare(strict_types=1);

namespace App\Http\Livewire\Rapports;

use App\Domain\Comptabilite\Models\EcritureComptable;
use App\Domain\Comptabilite\Models\PlanComptable;
use App\Services\ComptabiliteService;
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
        $service = app(ComptabiliteService::class);

        $totaux = [];
        $grandTotal = 0;
        $bilan = null;
        $resultat = null;
        $flux = null;
        $equilibre = null;

        if ($this->exercice) {
            $from = $this->exercice . '-01-01';
            $to = $this->exercice . '-12-31';

            $soldes = $service->soldesParCompte(null, $from, $to);

            $classes = match ($this->selectedType) {
                'RESULTAT' => ['6', '7', '8'],
                'TRESORERIE' => ['5'],
                default => ['1', '2', '3', '4', '5'],
            };

            $comptes = PlanComptable::whereIn('classe', $classes)->orderBy('code')->get();

            foreach ($comptes as $compte) {
                $solde = $soldes[$compte->id]['solde'] ?? 0;
                $totaux[$compte->classe][] = [
                    'compte' => $compte,
                    'solde' => $solde,
                ];
                $grandTotal += $solde;
            }

            $bilan = $service->bilan(null, $to);
            $resultat = $service->compteResultat(null, $from, $to);
            $flux = $service->fluxTresorerie(null, $from, $to);
            $equilibre = $bilan['equilibre'];
        }

        return view('livewire.rapports.etats-list', [
            'totaux' => $totaux,
            'grandTotal' => $grandTotal,
            'selectedType' => $this->selectedType,
            'bilan' => $bilan,
            'resultat' => $resultat,
            'flux' => $flux,
            'equilibre' => $equilibre,
        ])->layout('layouts.erp');
    }
}