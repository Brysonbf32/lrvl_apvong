<?php

namespace App\Http\Livewire\RH;

use App\Domain\RH\Models\Evaluation;
use Livewire\Attributes\Computed;
use Livewire\Attributes\On;
use Livewire\Component;
use Livewire\WithPagination;

class EvaluationList extends Component
{
    use WithPagination;

    public string $search = '';
    public string $selectedPeriode = '';

    protected $queryString = ['search', 'selectedPeriode'];

    #[Computed]
    public function periodes()
    {
        return Evaluation::distinct('periode')->pluck('periode')->filter();
    }

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function updatingSelectedPeriode(): void
    {
        $this->resetPage();
    }

    #[On('evaluationSaved')]
    public function refreshList(): void
    {
        $this->resetPage();
    }

    public function delete($id): void
    {
        $evaluation = Evaluation::findOrFail($id);
        $evaluation->delete();
        $this->dispatch('notify', type: 'success', message: 'Évaluation supprimée avec succès.');
    }

    public function render()
    {
        $query = Evaluation::with(['employe', 'evaluateur'])
            ->when($this->search, fn($q) => $q->whereHas('employe', fn($q) => $q->where('nom', 'like', '%' . $this->search . '%')->orWhere('prenom', 'like', '%' . $this->search . '%')))
            ->when($this->selectedPeriode, fn($q) => $q->where('periode', $this->selectedPeriode))
            ->orderBy('date_evaluation', 'desc');

        $evaluations = $query->paginate(10);

        return view('livewire.rh.evaluation-list', compact('evaluations'))
            ->layout('layouts.erp');
    }
}
