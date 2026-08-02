<?php

namespace App\Http\Livewire\Comptabilite;

use App\Domain\Comptabilite\Models\DeclarationTva;
use Livewire\Attributes\On;
use Livewire\Component;
use Livewire\WithPagination;

class DeclarationTvaList extends Component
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

    #[On('declaration-tva-saved')]
    public function refreshList(): void
    {
    }

    public function delete($id): void
    {
        $declaration = DeclarationTva::findOrFail($id);
        $declaration->delete();

        $this->dispatch('notify', type: 'success', message: 'Déclaration TVA supprimée avec succès.');
    }

    public function render()
    {
        $query = DeclarationTva::query();

        if ($this->search) {
            $query->where(function ($q) {
                $q->where('periode', 'like', '%' . $this->search . '%');
            });
        }

        if ($this->selectedStatut) {
            $query->where('statut', $this->selectedStatut);
        }

        $declarations = $query->orderBy('date_declaration', 'desc')->paginate(10);

        return view('livewire.comptabilite.declaration-tva-list', compact('declarations'))
            ->layout('layouts.erp');
    }
}
