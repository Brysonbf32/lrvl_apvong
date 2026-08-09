<?php

namespace App\Http\Livewire\RH;

use App\Domain\RH\Models\Departement;
use App\Domain\RH\Models\Employe;
use App\Services\AuditService;
use Livewire\Attributes\Computed;
use Livewire\Attributes\On;
use Livewire\Component;
use Livewire\WithPagination;

class EmployeList extends Component
{
    use WithPagination;

    public string $search = '';

    public string $selectedDepartement = '';

    public string $selectedStatut = '';

    public int $total = 0;

    public int $actifs = 0;

    public int $enConge = 0;

    public int $sortis = 0;

    protected $queryString = ['search', 'selectedDepartement', 'selectedStatut'];

    public function mount(): void
    {
        $this->loadStats();
    }

    #[On('employeSaved')]
    public function refreshList(): void
    {
        $this->resetPage();
        $this->loadStats();
    }

    public function loadStats(): void
    {
        $counts = Employe::selectRaw('statut, COUNT(*) as total')
            ->groupBy('statut')
            ->pluck('total', 'statut');

        $this->total = (int) $counts->sum();
        $this->actifs = (int) ($counts['ACTIF'] ?? 0);
        $this->enConge = (int) ($counts['CONGE'] ?? 0);
        $this->sortis = (int) ($counts['SORTIE'] ?? 0);
    }

    #[Computed(persist: false)]
    public function urlExportPdf(): string
    {
        return route('rh.employes.export-pdf', [
            'search' => $this->search,
            'selectedDepartement' => $this->selectedDepartement,
            'selectedStatut' => $this->selectedStatut,
        ]);
    }

    #[Computed(persist: false)]
    public function urlExportExcel(): string
    {
        return route('rh.employes.export-excel', [
            'search' => $this->search,
            'selectedDepartement' => $this->selectedDepartement,
            'selectedStatut' => $this->selectedStatut,
        ]);
    }

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function updatingSelectedDepartement(): void
    {
        $this->resetPage();
    }

    public function updatingSelectedStatut(): void
    {
        $this->resetPage();
    }

    public function delete($id): void
    {
        $employe = Employe::findOrFail($id);

        if ($employe->conges()->whereIn('statut', ['EN_ATTENTE', 'APPROUVE'])->exists()
            || $employe->contrats()->exists()) {
            $this->dispatch('notify', type: 'error', message: 'Impossible de supprimer : congés ou contrats liés existent.');

            return;
        }

        app(AuditService::class)->logDelete($employe);
        $employe->delete();
        $this->loadStats();
        $this->dispatch('notify', type: 'success', message: 'Employé supprimé avec succès.');
    }

    public function render()
    {
        $query = Employe::query()
            ->with(['poste', 'departement'])
            ->when($this->search, fn ($q) => $q->where(function ($q) {
                $q->where('matricule', 'like', '%'.$this->search.'%')
                    ->orWhere('nom', 'like', '%'.$this->search.'%')
                    ->orWhere('prenom', 'like', '%'.$this->search.'%')
                    ->orWhere('email', 'like', '%'.$this->search.'%');
            }))
            ->when($this->selectedDepartement, fn ($q) => $q->where('departement_id', $this->selectedDepartement))
            ->when($this->selectedStatut, fn ($q) => $q->where('statut', $this->selectedStatut))
            ->orderBy('created_at', 'desc');

        $employes = $query->paginate(10);
        $departements = Departement::orderBy('nom')->get();

        return view('livewire.rh.employe-list', compact('employes', 'departements'))
            ->layout('layouts.erp');
    }
}
