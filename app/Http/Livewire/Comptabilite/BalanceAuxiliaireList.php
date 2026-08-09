<?php

declare(strict_types=1);

namespace App\Http\Livewire\Comptabilite;

use App\Domain\Comptabilite\Models\ExerciceComptable;
use App\Domain\Comptabilite\Models\PlanComptable;
use App\Services\ComptabiliteService;
use Livewire\Component;

class BalanceAuxiliaireList extends Component
{
    public ?int $selectedExercice = null;

    public string $compteCollectif = '';

    protected $queryString = ['selectedExercice', 'compteCollectif'];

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

        $collectifs = PlanComptable::whereIn('classe', ['4'])
            ->where(function ($q) {
                $q->where('code', 'like', '40%')
                    ->orWhere('code', 'like', '41%')
                    ->orWhere('code', 'like', '42%')
                    ->orWhere('code', 'like', '44%');
            })
            ->orderBy('code')
            ->get();

        $lignes = collect();

        if ($this->compteCollectif) {
            $lignes = $service->balanceAuxiliaire(
                $this->compteCollectif,
                $this->selectedExercice,
                null,
                null,
            );
        }

        return view('livewire.comptabilite.balance-auxiliaire-list', compact(
            'exercices',
            'lignes',
            'collectifs',
        ))->layout('layouts.erp');
    }
}
