<?php

namespace App\Http\Livewire\Comptabilite;

use App\Domain\Comptabilite\Models\ExerciceComptable;
use App\Domain\Comptabilite\Models\LigneEcriture;
use App\Domain\Comptabilite\Models\PlanComptable;
use Livewire\Component;
use Livewire\WithPagination;

class BalanceList extends Component
{
    use WithPagination;

    public string $selectedExercice = '';

    public string $search = '';

    protected $queryString = ['selectedExercice', 'search'];

    public function mount(): void
    {
        $exercice = ExerciceComptable::where('statut', 'OUVERT')->first();
        if ($exercice) {
            $this->selectedExercice = (string) $exercice->id;
        }
    }

    public function render()
    {
        $exercices = ExerciceComptable::orderBy('annee', 'desc')->get();

        $query = PlanComptable::query()->orderBy('code');

        if ($this->search) {
            $query->where(function ($q) {
                $q->where('code', 'like', '%' . $this->search . '%')
                  ->orWhere('libelle', 'like', '%' . $this->search . '%');
            });
        }

        $comptes = $query->paginate(15);

        $lignesQuery = LigneEcriture::query()
            ->join('ecritures_comptables', 'lignes_ecritures.ecriture_id', '=', 'ecritures_comptables.id')
            ->whereIn('ecritures_comptables.statut', ['valide', 'COMPTABILISE']);

        if ($this->selectedExercice) {
            $lignesQuery->where('ecritures_comptables.exercice_id', $this->selectedExercice);
        }

        $soldes = $lignesQuery
            ->groupBy('lignes_ecritures.compte_id')
            ->selectRaw('lignes_ecritures.compte_id,
                SUM(COALESCE(lignes_ecritures.debit, 0)) as total_debit,
                SUM(COALESCE(lignes_ecritures.credit, 0)) as total_credit')
            ->get()
            ->mapWithKeys(function ($row) {
                return [$row->compte_id => ['debit' => (float) $row->total_debit, 'credit' => (float) $row->total_credit]];
            });

        $totalDebit = collect($soldes)->sum('debit');
        $totalCredit = collect($soldes)->sum('credit');

        return view('livewire.comptabilite.balance-list', compact('comptes', 'soldes', 'exercices', 'totalDebit', 'totalCredit'))
            ->layout('layouts.erp');
    }
}
