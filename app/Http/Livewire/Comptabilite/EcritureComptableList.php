<?php

namespace App\Http\Livewire\Comptabilite;

use App\Domain\Comptabilite\Models\EcritureComptable;
use App\Domain\Comptabilite\Models\Journal;
use Livewire\Attributes\Computed;
use Livewire\Attributes\On;
use Livewire\Component;
use Livewire\WithPagination;

class EcritureComptableList extends Component
{
    use WithPagination;

    public string $search = '';

    public string $selectedStatut = '';

    public string $selectedJournal = '';

    protected $queryString = ['search', 'selectedStatut', 'selectedJournal'];

    #[Computed]
    public function journaux()
    {
        return Journal::orderBy('code')->get();
    }

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function updatingSelectedStatut(): void
    {
        $this->resetPage();
    }

    public function updatingSelectedJournal(): void
    {
        $this->resetPage();
    }

    public function filter(): void
    {
        $this->resetPage();
    }

    #[On('ecriture-saved')]
    public function refreshList(): void
    {
    }

    public function delete($id): void
    {
        $ecriture = EcritureComptable::findOrFail($id);

        if (in_array($ecriture->statut, ['valide', 'COMPTABILISE'])) {
            $this->dispatch('notify', type: 'error', message: 'Impossible de supprimer une écriture comptabilisée. Utilisez une contre-passation (annulation).');
            return;
        }

        $ecriture->delete();

        $this->dispatch('notify', type: 'success', message: 'Écriture supprimée avec succès.');
    }

    public function render()
    {
        $query = EcritureComptable::with(['journal']);

        if ($this->search) {
            $query->where(function ($q) {
                $q->where('numero_ecriture', 'like', '%' . $this->search . '%')
                  ->orWhere('libelle', 'like', '%' . $this->search . '%')
                  ->orWhere('reference_piece', 'like', '%' . $this->search . '%');
            });
        }

        if ($this->selectedStatut) {
            $query->where('statut', $this->selectedStatut);
        }

        if ($this->selectedJournal) {
            $query->where('journal_id', $this->selectedJournal);
        }

        $ecritures = $query->orderBy('created_at', 'desc')->paginate(10);

        return view('livewire.comptabilite.ecriture-comptable-list', compact('ecritures'))
            ->layout('layouts.erp');
    }
}
