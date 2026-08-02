<?php

namespace App\Http\Livewire\Tresorerie;

use App\Domain\Tresorerie\Models\Bailleur;
use Livewire\Attributes\On;
use Livewire\Component;
use Livewire\WithPagination;

class BailleurList extends Component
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

    #[On('bailleur-saved')]
    public function refreshList(): void
    {
    }

    public function delete($id): void
    {
        $bailleur = Bailleur::findOrFail($id);
        $bailleur->delete();

        $this->dispatch('notify', type: 'success', message: 'Bailleur supprimé avec succès.');
    }

    public function render()
    {
        $query = Bailleur::query();

        if ($this->search) {
            $query->where(function ($q) {
                $q->where('code', 'like', '%' . $this->search . '%')
                  ->orWhere('nom', 'like', '%' . $this->search . '%')
                  ->orWhere('pays_siege', 'like', '%' . $this->search . '%');
            });
        }

        if ($this->selectedType) {
            $query->where('type_bailleur', $this->selectedType);
        }

        if ($this->selectedStatut !== '') {
            $query->where('is_active', filter_var($this->selectedStatut, FILTER_VALIDATE_BOOLEAN));
        }

        $bailleurs = $query->orderBy('nom')->paginate(10);

        return view('livewire.tresorerie.bailleur-list', compact('bailleurs'))
            ->layout('layouts.erp');
    }
}
