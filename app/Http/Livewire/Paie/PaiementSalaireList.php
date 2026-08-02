<?php

namespace App\Http\Livewire\Paie;

use App\Domain\Paie\Models\PaiementSalaire;
use Livewire\Attributes\On;
use Livewire\Component;
use Livewire\WithPagination;

class PaiementSalaireList extends Component
{
    use WithPagination;

    public string $search = '';

    public string $selectedStatut = '';

    public string $selectedMode = '';

    protected $queryString = ['search', 'selectedStatut', 'selectedMode'];

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function updatingSelectedStatut(): void
    {
        $this->resetPage();
    }

    public function updatingSelectedMode(): void
    {
        $this->resetPage();
    }

    public function filter(): void
    {
        $this->resetPage();
    }

    #[On('paiement-salaire-saved')]
    public function refreshList(): void
    {
    }

    public function delete($id): void
    {
        $paiement = PaiementSalaire::findOrFail($id);
        $paiement->delete();

        $this->dispatch('notify', type: 'success', message: 'Paiement supprimé avec succès.');
    }

    public function render()
    {
        $query = PaiementSalaire::query()->with('bulletin.employe');

        if ($this->search) {
            $query->where(function ($q) {
                $q->where('reference', 'like', '%' . $this->search . '%');
            });
        }

        if ($this->selectedStatut) {
            $query->where('statut', $this->selectedStatut);
        }

        if ($this->selectedMode) {
            $query->where('mode_paiement', $this->selectedMode);
        }

        $paiements = $query->orderByDesc('id')->paginate(10);

        return view('livewire.paie.paiement-salaire-list', compact('paiements'))
            ->layout('layouts.erp');
    }
}
