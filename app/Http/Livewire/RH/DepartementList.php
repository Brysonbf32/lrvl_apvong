<?php

namespace App\Http\Livewire\RH;

use App\Domain\RH\Models\Departement;
use Livewire\Attributes\On;
use Livewire\Component;
use Livewire\WithPagination;

class DepartementList extends Component
{
    use WithPagination;

    public string $search = '';

    protected $queryString = ['search'];

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    #[On('departementSaved')]
    public function refreshList(): void
    {
        $this->resetPage();
    }

    public function delete($id): void
    {
        $departement = Departement::findOrFail($id);
        $departement->delete();
        $this->dispatch('notify', type: 'success', message: 'Département supprimé avec succès.');
    }

    public function render()
    {
        $query = Departement::withCount(['employes', 'postes'])
            ->with(['responsable'])
            ->when($this->search, fn($q) => $q->where('nom', 'like', '%' . $this->search . '%'))
            ->orderBy('nom');

        $departements = $query->paginate(10);

        return view('livewire.rh.departement-list', compact('departements'))
            ->layout('layouts.erp');
    }
}
