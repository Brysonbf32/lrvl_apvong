<?php

namespace App\Http\Livewire\Comptabilite;

use App\Domain\Comptabilite\Models\Budget;
use App\Domain\Comptabilite\Models\ExerciceComptable;
use Livewire\Attributes\Computed;
use Livewire\Attributes\On;
use Livewire\Component;
use Livewire\WithPagination;

class BudgetList extends Component
{
    use WithPagination;

    public string $search = '';

    public string $selectedExercice = '';

    protected $queryString = ['search', 'selectedExercice'];

    #[Computed]
    public function exercices()
    {
        return ExerciceComptable::orderBy('annee', 'desc')->get();
    }

    public function updatingSearch(): void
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

    #[On('budget-saved')]
    public function refreshList(): void
    {
    }

    public function delete($id): void
    {
        $budget = Budget::findOrFail($id);
        $budget->delete();

        $this->dispatch('notify', type: 'success', message: 'Budget supprimé avec succès.');
    }

    public function render()
    {
        $query = Budget::with(['compte', 'exercice']);

        if ($this->search) {
            $query->where(function ($q) {
                $q->where('periode', 'like', '%' . $this->search . '%');
            });
        }

        if ($this->selectedExercice) {
            $query->where('exercice_id', $this->selectedExercice);
        }

        $budgets = $query->orderBy('created_at', 'desc')->paginate(10);

        return view('livewire.comptabilite.budget-list', compact('budgets'))
            ->layout('layouts.erp');
    }
}
