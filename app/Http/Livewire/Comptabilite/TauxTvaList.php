<?php

namespace App\Http\Livewire\Comptabilite;

use App\Domain\Comptabilite\Models\TauxTva;
use Livewire\Attributes\On;
use Livewire\Component;
use Livewire\WithPagination;

class TauxTvaList extends Component
{
    use WithPagination;

    public string $search = '';

    protected $queryString = ['search'];

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    #[On('taux-tva-saved')]
    public function refreshList(): void
    {
    }

    public function delete($id): void
    {
        $taux = TauxTva::findOrFail($id);
        $taux->delete();

        $this->dispatch('notify', type: 'success', message: 'Taux TVA supprimé avec succès.');
    }

    public function render()
    {
        $query = TauxTva::query();

        if ($this->search) {
            $query->where(function ($q) {
                $q->where('libelle', 'like', '%' . $this->search . '%')
                  ->orWhere('taux', 'like', '%' . $this->search . '%');
            });
        }

        $tauxTva = $query->orderBy('taux')->paginate(10);

        return view('livewire.comptabilite.taux-tva-list', compact('tauxTva'))
            ->layout('layouts.erp');
    }
}
