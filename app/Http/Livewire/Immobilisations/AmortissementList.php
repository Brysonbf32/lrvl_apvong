<?php

namespace App\Http\Livewire\Immobilisations;

use App\Domain\Immobilisations\Models\Amortissement;
use App\Domain\Immobilisations\Models\Immobilisation;
use App\Domain\Comptabilite\Models\ExerciceComptable;
use Livewire\Attributes\On;
use Livewire\Component;
use Livewire\WithPagination;

class AmortissementList extends Component
{
    use WithPagination;

    public string $search = '';

    public string $selectedImmobilisation = '';

    public string $selectedExercice = '';

    protected $queryString = ['search', 'selectedImmobilisation', 'selectedExercice'];

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function updatingSelectedImmobilisation(): void
    {
        $this->resetPage();
    }

    public function updatingSelectedExercice(): void
    {
        $this->resetPage();
    }

    public function filter(): void
    {
        $this->resetPage();
    }

    #[On('amortissement-saved')]
    public function refreshList(): void
    {
    }

    public function delete($id): void
    {
        $amortissement = Amortissement::findOrFail($id);
        $amortissement->delete();

        $this->dispatch('notify', type: 'success', message: 'Amortissement supprimé avec succès.');
    }

    public function render()
    {
        $query = Amortissement::query()->with(['immobilisation', 'exercice']);

        if ($this->search) {
            $query->whereHas('immobilisation', function ($q) {
                $q->where('designation', 'like', '%' . $this->search . '%');
            });
        }

        if ($this->selectedImmobilisation) {
            $query->where('immobilisation_id', $this->selectedImmobilisation);
        }

        if ($this->selectedExercice) {
            $query->where('exercice_id', $this->selectedExercice);
        }

        $amortissements = $query->orderBy('created_at', 'desc')->paginate(10);
        $immobilisations = Immobilisation::orderBy('designation')->get();
        $exercices = ExerciceComptable::orderBy('annee', 'desc')->get();

        return view('livewire.immobilisations.amortissement-list', compact('amortissements', 'immobilisations', 'exercices'))
            ->layout('layouts.erp');
    }
}
