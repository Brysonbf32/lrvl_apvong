<?php

namespace App\Http\Livewire\Tresorerie;

use App\Domain\Tresorerie\Models\Transfert;
use Livewire\Attributes\On;
use Livewire\Component;
use Livewire\WithPagination;

class TransfertList extends Component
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

    #[On('transfert-saved')]
    public function refreshList(): void {}

    public function render()
    {
        $query = Transfert::with([
            'caisseSource', 'banqueSource', 'caisseDest', 'banqueDest',
            'creePar', 'validePar',
        ]);

        if ($this->search) {
            $query->where(function ($q) {
                $q->where('reference', 'like', '%'.$this->search.'%')
                    ->orWhere('motif', 'like', '%'.$this->search.'%');
            });
        }
        if ($this->selectedType) {
            $query->where('type_transfert', $this->selectedType);
        }
        if ($this->selectedStatut) {
            $query->where('statut', $this->selectedStatut);
        }

        $transferts = $query->orderByDesc('date_transfert')->paginate(10);

        return view('livewire.tresorerie.transfert-list', compact('transferts'))
            ->layout('layouts.erp');
    }
}
