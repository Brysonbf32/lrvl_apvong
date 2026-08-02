<?php

namespace App\Http\Livewire\RH;

use App\Domain\RH\Models\Departement;
use App\Domain\RH\Models\Employe;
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
        $employe->delete();
        $this->loadStats();
        session()->flash('success', 'Employé supprimé avec succès.');
    }

    public function render()
    {
        $query = Employe::query()
            ->with(['poste', 'departement'])
            ->when($this->search, fn($q) => $q->where(function ($q) {
                $q->where('matricule', 'like', '%' . $this->search . '%')
                    ->orWhere('nom', 'like', '%' . $this->search . '%')
                    ->orWhere('prenom', 'like', '%' . $this->search . '%')
                    ->orWhere('email', 'like', '%' . $this->search . '%');
            }))
            ->when($this->selectedDepartement, fn($q) => $q->where('departement_id', $this->selectedDepartement))
            ->when($this->selectedStatut, fn($q) => $q->where('statut', $this->selectedStatut))
            ->orderBy('created_at', 'desc');

        $employes = $query->paginate(10);
        $departements = Departement::orderBy('nom')->get();

        return view('livewire.rh.employe-list', compact('employes', 'departements'))
            ->layout('layouts.erp');
    }
}
