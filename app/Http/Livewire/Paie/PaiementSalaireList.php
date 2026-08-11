<?php

namespace App\Http\Livewire\Paie;

use App\Domain\Paie\Models\PaiementSalaire;
use Livewire\Attributes\Computed;
use Livewire\Attributes\On;
use Livewire\Component;
use Livewire\WithPagination;

class PaiementSalaireList extends Component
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

    #[On('paiement-salaire-saved')]
    public function refreshList(): void
    {
        unset($this->stats);
    }

    #[Computed(persist: false)]
    public function stats(): array
    {
        $periode = now()->format('Y-m');

        return [
            'effectues' => (int) PaiementSalaire::where('periode', $periode)->where('statut', 'EFFECTUE')->count(),
            'total_effectue' => (float) PaiementSalaire::where('periode', $periode)->where('statut', 'EFFECTUE')->sum('montant'),
            'en_attente' => (int) PaiementSalaire::where('periode', $periode)->where('statut', 'EN_ATTENTE')->count(),
            'montant_attente' => (float) PaiementSalaire::where('periode', $periode)->where('statut', 'EN_ATTENTE')->sum('montant'),
        ];
    }

    public function render()
    {
        $query = PaiementSalaire::query()->with('bulletin.employe.departement', 'financialAccount');

        if ($this->search) {
            $query->where(function ($q) {
                $q->where('periode', 'like', '%'.$this->search.'%')
                    ->orWhere('reference', 'like', '%'.$this->search.'%')
                    ->orWhereHas('employe', function ($eq) {
                        $eq->where('nom', 'like', '%'.$this->search.'%')
                            ->orWhere('prenom', 'like', '%'.$this->search.'%')
                            ->orWhere('matricule', 'like', '%'.$this->search.'%');
                    });
            });
        }

        if ($this->selectedStatut) {
            $query->where('statut', $this->selectedStatut);
        }

        $paiements = $query->orderByDesc('id')->paginate(10);

        return view('livewire.paie.paiement-salaire-list', compact('paiements'));
    }
}
