<?php

namespace App\Http\Livewire\RH;

use App\Domain\RH\Models\Recrutement;
use Livewire\Attributes\On;
use Livewire\Component;
use Livewire\WithPagination;

class RecrutementList extends Component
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

    #[On('recrutementSaved')]
    public function refreshList(): void
    {
        $this->resetPage();
    }

    public function delete($id): void
    {
        $recrutement = Recrutement::findOrFail($id);
        $recrutement->delete();
        $this->dispatch('notify', type: 'success', message: 'Recrutement supprimé avec succès.');
    }

    public function render()
    {
        $query = Recrutement::with(['poste'])
            ->withCount(['candidats'])
            ->when($this->search, fn($q) => $q->where('titre_offre', 'like', '%' . $this->search . '%'))
            ->when($this->selectedStatut, fn($q) => $q->where('statut', $this->selectedStatut))
            ->orderBy('created_at', 'desc');

        $recrutements = $query->paginate(10);

        return view('livewire.rh.recrutement-list', compact('recrutements'))
            ->layout('layouts.erp');
    }
}
