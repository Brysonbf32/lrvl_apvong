<?php

namespace App\Http\Livewire\Immobilisations;

use App\Domain\Immobilisations\Models\CategorieImmobilisation;
use App\Domain\Immobilisations\Models\Immobilisation;
use Livewire\Attributes\On;
use Livewire\Component;
use Livewire\WithPagination;

class ImmobilisationList extends Component
{
    use WithPagination;

    public string $search = '';

    public string $selectedCategorie = '';

    public string $selectedStatut = '';

    protected $queryString = ['search', 'selectedCategorie', 'selectedStatut'];

    public int $total = 0;
    public int $enService = 0;
    public int $enMaintenance = 0;
    public int $cede = 0;

    public function mount(): void
    {
        $this->loadStats();
    }

    public function loadStats(): void
    {
        $counts = Immobilisation::selectRaw('statut, COUNT(*) as total')
            ->groupBy('statut')
            ->pluck('total', 'statut');

        $this->total = (int) $counts->sum();
        $this->enService = (int) ($counts['EN_SERVICE'] ?? 0);
        $this->enMaintenance = (int) ($counts['EN_MAINTENANCE'] ?? 0);
        $this->cede = (int) ($counts['CEDE'] ?? 0);
    }

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function updatingSelectedCategorie(): void
    {
        $this->resetPage();
    }

    public function updatingSelectedStatut(): void
    {
        $this->resetPage();
    }

    public function filter(): void
    {
        $this->resetPage();
    }

    #[On('immobilisation-saved')]
    public function refreshList(): void
    {
        $this->loadStats();
    }

    public function delete($id): void
    {
        $immobilisation = Immobilisation::findOrFail($id);
        $immobilisation->delete();
        $this->loadStats();
        $this->dispatch('notify', type: 'success', message: 'Immobilisation supprimée avec succès.');
    }

    public function render()
    {
        $query = Immobilisation::query()->with(['categorie', 'responsable']);

        if ($this->search) {
            $query->where(function ($q) {
                $q->where('code_qr', 'like', '%' . $this->search . '%')
                  ->orWhere('designation', 'like', '%' . $this->search . '%')
                  ->orWhere('fournisseur', 'like', '%' . $this->search . '%');
            });
        }

        if ($this->selectedCategorie) {
            $query->where('categorie_id', $this->selectedCategorie);
        }

        if ($this->selectedStatut) {
            $query->where('statut', $this->selectedStatut);
        }

        $immobilisations = $query->orderBy('created_at', 'desc')->paginate(10);
        $categories = CategorieImmobilisation::orderBy('nom')->get();

        return view('livewire.immobilisations.immobilisation-list', compact('immobilisations', 'categories'))
            ->layout('layouts.erp');
    }
}
