<?php

namespace App\Http\Livewire\Tresorerie;

use App\Domain\Tresorerie\Models\Caisse;
use App\Domain\Tresorerie\Models\MouvementTresorerie;
use Livewire\Attributes\On;
use Livewire\Component;
use Livewire\WithPagination;

class CaisseList extends Component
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

    #[On('caisse-saved')]
    public function refreshList(): void {}

    public function delete($id): void
    {
        $caisse = Caisse::findOrFail($id);

        $mouvementsCount = MouvementTresorerie::where('caisse_id', $id)->count();
        if ($mouvementsCount > 0) {
            $this->dispatch('notify', type: 'error',
                message: "Impossible de supprimer cette caisse : {$mouvementsCount} mouvement(s) de trésorerie y sont liés. Désactivez-la plutôt via le statut.");

            return;
        }

        $caisse->delete();
        $this->dispatch('notify', type: 'success', message: 'Caisse supprimée avec succès.');
    }

    public function render()
    {
        $query = Caisse::with(['responsable', 'devise']);

        if ($this->search) {
            $query->where(function ($q) {
                $q->where('nom', 'like', '%'.$this->search.'%');
            });
        }

        if ($this->selectedStatut) {
            $query->where('statut', $this->selectedStatut);
        }

        $caisses = $query->orderBy('nom')->paginate(10);

        return view('livewire.tresorerie.caisse-list', compact('caisses'))
            ->layout('layouts.erp');
    }
}
