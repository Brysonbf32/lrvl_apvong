<?php

namespace App\Http\Livewire\RH;

use App\Domain\RH\Models\Formation;
use Livewire\Attributes\On;
use Livewire\Component;
use Livewire\WithPagination;

class FormationList extends Component
{
    use WithPagination;

    public string $search = '';

    protected $queryString = ['search'];

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    #[On('formationSaved')]
    public function refreshList(): void
    {
        $this->resetPage();
    }

    public function delete($id): void
    {
        $formation = Formation::findOrFail($id);
        $formation->delete();
        $this->dispatch('notify', type: 'success', message: 'Formation supprimée avec succès.');
    }

    public function render()
    {
        $query = Formation::withCount(['participations'])
            ->when($this->search, fn($q) => $q->where('titre', 'like', '%' . $this->search . '%')
                ->orWhere('formateur', 'like', '%' . $this->search . '%')
                ->orWhere('lieu', 'like', '%' . $this->search . '%'))
            ->orderBy('date_debut', 'desc');

        $formations = $query->paginate(10);

        return view('livewire.rh.formation-list', compact('formations'))
            ->layout('layouts.erp');
    }
}
