<?php

namespace App\Http\Livewire\Tresorerie;

use App\Domain\Tresorerie\Models\Financement;
use Livewire\Attributes\On;
use Livewire\Component;
use Livewire\WithPagination;

class FinancementList extends Component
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

    #[On('financement-saved')]
    public function refreshList(): void
    {
    }

    public function delete($id): void
    {
        $financement = Financement::findOrFail($id);
        $financement->delete();

        $this->dispatch('notify', type: 'success', message: 'Financement supprimé avec succès.');
    }

    public function render()
    {
        $query = Financement::with(['bailleur', 'devise', 'entite', 'tranches']);

        if ($this->search) {
            $query->where(function ($q) {
                $q->where('reference_contrat', 'like', '%' . $this->search . '%')
                  ->orWhere('intitule', 'like', '%' . $this->search . '%');
            });
        }

        if ($this->selectedStatut) {
            $query->where('statut', $this->selectedStatut);
        }

        $financements = $query->orderByDesc('date_debut')->paginate(10);

        return view('livewire.tresorerie.financement-list', compact('financements'))
            ->layout('layouts.erp');
    }
}
