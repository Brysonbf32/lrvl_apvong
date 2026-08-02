<?php

namespace App\Http\Livewire\Comptabilite;

use App\Domain\Comptabilite\Models\PlanComptable;
use Livewire\Attributes\On;
use Livewire\Component;
use Livewire\WithPagination;

class PlanComptableList extends Component
{
    use WithPagination;

    public string $search = '';

    public string $selectedClasse = '';

    public string $selectedType = '';

    protected $queryString = ['search', 'selectedClasse', 'selectedType'];

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function updatingSelectedClasse(): void
    {
        $this->resetPage();
    }

    public function updatingSelectedType(): void
    {
        $this->resetPage();
    }

    public function filter(): void
    {
        $this->resetPage();
    }

    #[On('compte-saved')]
    public function refreshList(): void
    {
    }

    public function delete($id): void
    {
        $compte = PlanComptable::findOrFail($id);
        $compte->delete();

        $this->dispatch('notify', type: 'success', message: 'Compte supprimé avec succès.');
    }

    public function render()
    {
        $query = PlanComptable::with(['compteParent']);

        if ($this->search) {
            $query->where(function ($q) {
                $q->where('code', 'like', '%' . $this->search . '%')
                  ->orWhere('libelle', 'like', '%' . $this->search . '%');
            });
        }

        if ($this->selectedClasse) {
            $query->where('classe', $this->selectedClasse);
        }

        if ($this->selectedType) {
            $query->where('type_compte', $this->selectedType);
        }

        $comptes = $query->orderBy('code')->paginate(10);

        return view('livewire.comptabilite.plan-comptable-list', compact('comptes'))
            ->layout('layouts.erp');
    }
}
