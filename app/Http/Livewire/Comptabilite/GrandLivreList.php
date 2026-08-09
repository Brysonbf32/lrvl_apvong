<?php

declare(strict_types=1);

namespace App\Http\Livewire\Comptabilite;

use App\Domain\Comptabilite\Models\ExerciceComptable;
use App\Domain\Comptabilite\Models\PlanComptable;
use App\Services\ComptabiliteService;
use Livewire\Component;

class GrandLivreList extends Component
{
    public ?int $selectedExercice = null;

    public ?int $compteId = null;

    public string $from = '';

    public string $to = '';

    protected $queryString = ['selectedExercice', 'compteId', 'from', 'to'];

    public function mount(): void
    {
        $exercice = ExerciceComptable::where('statut', 'OUVERT')->first();
        if ($exercice) {
            $this->selectedExercice = (int) $exercice->id;
        }
    }

    public function render()
    {
        $service = app(ComptabiliteService::class);

        $exercices = ExerciceComptable::orderBy('annee', 'desc')->get();
        $comptes = PlanComptable::orderBy('code')->get();

        $lignes = collect();
        $compte = null;
        $soldes = ['debit' => 0.0, 'credit' => 0.0, 'solde' => 0.0];

        if ($this->compteId) {
            $compte = PlanComptable::find($this->compteId);
            $lignes = $service->grandLivre(
                (int) $this->compteId,
                $this->selectedExercice,
                $this->from ?: null,
                $this->to ?: null,
            );
            $soldes = [
                'debit' => (float) $lignes->sum('debit'),
                'credit' => (float) $lignes->sum('credit'),
                'solde' => $lignes->last()->solde ?? 0.0,
            ];
        }

        return view('livewire.comptabilite.grand-livre-list', compact(
            'exercices',
            'comptes',
            'lignes',
            'compte',
            'soldes',
        ))->layout('layouts.erp');
    }
}
