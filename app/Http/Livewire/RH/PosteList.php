<?php

namespace App\Http\Livewire\RH;

use App\Domain\RH\Models\Departement;
use App\Domain\RH\Models\Poste;
use App\Services\AuditService;
use Livewire\Attributes\On;
use Livewire\Component;
use Livewire\WithPagination;

class PosteList extends Component
{
    use WithPagination;

    public string $search = '';

    public string $selectedDepartement = '';

    protected $queryString = ['search', 'selectedDepartement'];

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function updatingSelectedDepartement(): void
    {
        $this->resetPage();
    }

    #[On('posteSaved')]
    public function refreshList(): void
    {
        $this->resetPage();
    }

    public function delete($id): void
    {
        $poste = Poste::findOrFail($id);

        if ($poste->employes()->exists()) {
            $this->dispatch('notify', type: 'error', message: 'Impossible de supprimer : des employés occupent ce poste.');

            return;
        }

        app(AuditService::class)->logDelete($poste);
        $poste->delete();
        $this->dispatch('notify', type: 'success', message: 'Poste supprimé avec succès.');
    }

    public function render()
    {
        $query = Poste::with(['departement'])
            ->withCount('employes')
            ->when($this->search, fn ($q) => $q->where('titre', 'like', '%'.$this->search.'%'))
            ->when($this->selectedDepartement, fn ($q) => $q->where('departement_id', $this->selectedDepartement))
            ->orderBy('titre');

        $postes = $query->paginate(10);
        $departements = Departement::orderBy('nom')->get();
        $totalPostes = Poste::count();
        $postesParDepartement = Poste::selectRaw('departement_id, COUNT(*) as total')
            ->groupBy('departement_id')
            ->pluck('total', 'departement_id');
        $effectifTotal = (int) Poste::withCount('employes')->get()->sum('employes_count');

        return view('livewire.rh.poste-list', compact('postes', 'departements', 'totalPostes', 'postesParDepartement', 'effectifTotal'))
            ->layout('layouts.erp');
    }
}
