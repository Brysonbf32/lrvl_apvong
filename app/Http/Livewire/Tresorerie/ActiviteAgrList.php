<?php

namespace App\Http\Livewire\Tresorerie;

use App\Domain\Tresorerie\Models\ActiviteAgr;
use Livewire\Attributes\On;
use Livewire\Component;
use Livewire\WithPagination;

class ActiviteAgrList extends Component
{
    use WithPagination;

    public string $search = '';

    public string $selectedType = '';

    public string $selectedStatut = '';

    protected $queryString = ['search', 'selectedType', 'selectedStatut'];

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function updatingSelectedType(): void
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

    #[On('activite-saved')]
    #[On('transaction-saved')]
    public function refreshList(): void
    {
    }

    public function delete($id): void
    {
        $activite = ActiviteAgr::findOrFail($id);
        $activite->delete();

        $this->dispatch('notify', type: 'success', message: 'Activité supprimée avec succès.');
    }

    public function render()
    {
        $query = ActiviteAgr::with(['responsable', 'transactions']);

        if ($this->search) {
            $query->where(function ($q) {
                $q->where('nom', 'like', '%' . $this->search . '%');
            });
        }

        if ($this->selectedType) {
            $query->where('type_agr', $this->selectedType);
        }

        if ($this->selectedStatut) {
            $query->where('statut', $this->selectedStatut);
        }

        $activites = $query->orderBy('nom')->paginate(10);

        return view('livewire.tresorerie.activite-agr-list', compact('activites'))
            ->layout('layouts.erp');
    }
}
