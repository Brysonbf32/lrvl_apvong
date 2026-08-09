<?php

namespace App\Http\Livewire\RH;

use App\Domain\RH\Models\Contrat;
use App\Services\AuditService;
use Livewire\Attributes\On;
use Livewire\Component;
use Livewire\WithPagination;

class ContratList extends Component
{
    use WithPagination;

    public string $search = '';

    public string $selectedStatut = '';

    public string $selectedType = '';

    public int $total = 0;

    public int $actifs = 0;

    public int $termines = 0;

    public float $masseSalariale = 0;

    protected $queryString = ['search', 'selectedStatut', 'selectedType'];

    public function mount(): void
    {
        $this->loadStats();
    }

    public function loadStats(): void
    {
        $this->total = Contrat::count();
        $this->actifs = Contrat::where('statut', 'ACTIF')->count();
        $this->termines = Contrat::whereIn('statut', ['TERMINE', 'RESILIE'])->count();
        $this->masseSalariale = (float) Contrat::where('statut', 'ACTIF')->sum('salaire');
    }

    #[On('contratSaved')]
    public function refreshList(): void
    {
        $this->resetPage();
        $this->loadStats();
    }

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function updatingSelectedStatut(): void
    {
        $this->resetPage();
    }

    public function updatingSelectedType(): void
    {
        $this->resetPage();
    }

    public function delete($id): void
    {
        $contrat = Contrat::findOrFail($id);
        app(AuditService::class)->logDelete($contrat);
        $contrat->delete();
        $this->loadStats();
        $this->dispatch('notify', type: 'success', message: 'Contrat supprimé avec succès.');
    }

    public function render()
    {
        $query = Contrat::with(['employe'])
            ->when($this->search, fn ($q) => $q->whereHas('employe', fn ($q) => $q->where('nom', 'like', '%'.$this->search.'%')->orWhere('prenom', 'like', '%'.$this->search.'%')))
            ->when($this->selectedStatut, fn ($q) => $q->where('statut', $this->selectedStatut))
            ->when($this->selectedType, fn ($q) => $q->where('type_contrat', $this->selectedType))
            ->orderBy('created_at', 'desc');

        $contrats = $query->paginate(10);
        $types = Contrat::distinct()->pluck('type_contrat')->sort()->values();

        return view('livewire.rh.contrat-list', compact('contrats', 'types'))
            ->layout('layouts.erp');
    }
}
