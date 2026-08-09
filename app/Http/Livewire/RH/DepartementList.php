<?php

namespace App\Http\Livewire\RH;

use App\Domain\RH\Models\Departement;
use App\Services\AuditService;
use Livewire\Attributes\On;
use Livewire\Component;
use Livewire\WithPagination;

class DepartementList extends Component
{
    use WithPagination;

    public string $search = '';

    public string $selectedStatut = '';

    protected $queryString = ['search', 'selectedStatut'];

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function updatingSelectedStatut(): void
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
        $this->authorize('rh.departement.supprimer');

        $departement = Departement::findOrFail($id);

        if ($departement->employes()->exists() || $departement->postes()->exists()) {
            $this->dispatch('notify', type: 'error', message: 'Impossible de supprimer : le département contient des postes ou des employés.');

            return;
        }

        app(AuditService::class)->logDelete($departement);
        $departement->delete();
        $this->dispatch('notify', type: 'success', message: 'Département supprimé avec succès.');
    }

    public function render()
    {
        $this->authorize('rh.departement.lister');

        $query = Departement::withCount(['employes', 'postes'])
            ->with(['responsable'])
            ->when($this->search, fn ($q) => $q->where(fn ($inner) => $inner
                ->where('nom', 'like', '%'.$this->search.'%')
                ->orWhere('code', 'like', '%'.strtoupper($this->search).'%')))
            ->when($this->selectedStatut, fn ($q) => $q->where('statut', $this->selectedStatut))
            ->orderBy('nom');

        $departements = $query->paginate(10);
        $totalDepartements = Departement::count();
        $totalActifs = Departement::where('statut', 'ACTIF')->count();
        $budgetTotal = (float) Departement::sum('budget_annuel');
        $statuts = Departement::STATUTS;

        return view('livewire.rh.departement-list', compact('departements', 'totalDepartements', 'totalActifs', 'budgetTotal', 'statuts'))
            ->layout('layouts.erp');
    }
}
