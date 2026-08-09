<?php

namespace App\Http\Livewire\Paie;

use App\Domain\Paie\Models\BulletinPaie;
use Livewire\Attributes\Computed;
use Livewire\Attributes\On;
use Livewire\Component;
use Livewire\WithPagination;

class BulletinPaieList extends Component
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

    #[Computed(persist: false)]
    public function stats(): array
    {
        $periode = now()->format('Y-m');

        return [
            'masse_mensuelle' => (float) BulletinPaie::where('periode', $periode)->sum('salaire_brut'),
            'net_mensuel' => (float) BulletinPaie::where('periode', $periode)->sum('salaire_net'),
            'effectifs' => (int) BulletinPaie::where('periode', $periode)->count(),
            'en_attente_paiement' => (int) BulletinPaie::where('periode', $periode)->where('statut', '!=', 'PAYE')->count(),
        ];
    }

    #[On('bulletin-paie-saved')]
    public function refreshList(): void
    {
        unset($this->stats);
    }

    #[On('paiement-salaire-saved')]
    public function refreshAfterPaiement(): void
    {
        unset($this->stats);
    }

    public function valider($id): void
    {
        $this->authorize('paie.bulletin.valider');

        $bulletin = BulletinPaie::findOrFail($id);
        if ($bulletin->statut === 'PAYE') {
            $this->dispatch('notify', type: 'error', message: 'Un bulletin payé ne peut plus être modifié.');

            return;
        }

        $bulletin->update(['statut' => 'VALIDE']);
        unset($this->stats);
        $this->dispatch('notify', type: 'success', message: 'Bulletin validé avec succès.');
    }

    public function payer($id): void
    {
        $this->authorize('paie.paiement.effectuer');

        BulletinPaie::findOrFail($id);
        $this->dispatch('openCreatePaiementSalaire', bulletinId: $id);
    }

    public function delete($id): void
    {
        $bulletin = BulletinPaie::findOrFail($id);
        $bulletin->delete();

        unset($this->stats);
        $this->dispatch('notify', type: 'success', message: 'Bulletin supprimé avec succès.');
    }

    public function render()
    {
        $query = BulletinPaie::query()->with('employe', 'paiement');

        if ($this->search) {
            $query->where(function ($q) {
                $q->where('periode', 'like', '%'.$this->search.'%')
                    ->orWhereHas('employe', function ($eq) {
                        $eq->where('nom', 'like', '%'.$this->search.'%')
                            ->orWhere('prenom', 'like', '%'.$this->search.'%');
                    });
            });
        }

        if ($this->selectedStatut) {
            $query->where('statut', $this->selectedStatut);
        }

        $bulletins = $query->orderByDesc('id')->paginate(10);

        return view('livewire.paie.bulletin-paie-list', compact('bulletins'))
            ->layout('layouts.erp');
    }
}
