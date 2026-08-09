<?php

namespace App\Http\Livewire\Tresorerie;

use App\Domain\Tresorerie\Models\Banque;
use App\Domain\Tresorerie\Models\MouvementTresorerie;
use Livewire\Attributes\On;
use Livewire\Component;
use Livewire\WithPagination;

class BanqueList extends Component
{
    use WithPagination;

    public string $search = '';

    protected $queryString = ['search'];

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function filter(): void
    {
        $this->resetPage();
    }

    #[On('banque-saved')]
    public function refreshList(): void {}

    public function delete($id): void
    {
        $banque = Banque::findOrFail($id);

        $mouvementsCount = MouvementTresorerie::where('banque_id', $id)->count();
        if ($mouvementsCount > 0) {
            $this->dispatch('notify', type: 'error',
                message: "Impossible de supprimer cette banque : {$mouvementsCount} mouvement(s) de trésorerie y sont liés.");

            return;
        }

        $banque->delete();
        $this->dispatch('notify', type: 'success', message: 'Banque supprimée avec succès.');
    }

    public function render()
    {
        $query = Banque::with(['devise', 'responsable']);

        if ($this->search) {
            $query->where(function ($q) {
                $q->where('nom_banque', 'like', '%'.$this->search.'%')
                    ->orWhere('numero_compte', 'like', '%'.$this->search.'%')
                    ->orWhere('iban', 'like', '%'.$this->search.'%');
            });
        }

        $banques = $query->orderBy('nom_banque')->paginate(10);

        return view('livewire.tresorerie.banque-list', compact('banques'))
            ->layout('layouts.erp');
    }
}
