<?php

namespace App\Http\Livewire\Tresorerie;

use App\Domain\Tresorerie\Models\RapprochementBancaire;
use Livewire\Attributes\On;
use Livewire\Component;
use Livewire\WithPagination;

class RapprochementBancaireList extends Component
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

    public function filter(): void
    {
        $this->resetPage();
    }

    #[On('rapprochement-saved')]
    public function refreshList(): void
    {
    }

    public function delete($id): void
    {
        $rapprochement = RapprochementBancaire::findOrFail($id);
        $rapprochement->delete();

        $this->dispatch('notify', type: 'success', message: 'Rapprochement supprimé avec succès.');
    }

    public function render()
    {
        $query = RapprochementBancaire::with(['banque', 'financialAccount', 'effectuePar']);

        if ($this->search) {
            $query->where(function ($q) {
                $q->where('periode', 'like', '%' . $this->search . '%');
            });
        }

        if ($this->selectedStatut) {
            $query->where('statut', $this->selectedStatut);
        }

        $rapprochements = $query->orderByDesc('date_rapprochement')->paginate(10);

        return view('livewire.tresorerie.rapprochement-bancaire-list', compact('rapprochements'))
            ->layout('layouts.erp');
    }
}
