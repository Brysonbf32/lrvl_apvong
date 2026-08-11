<?php

namespace App\Http\Livewire\Paie;

use App\Domain\Paie\Models\BulletinPaie;
use App\Services\PayrollService;
use Livewire\Attributes\Computed;
use Livewire\Attributes\On;
use Livewire\Component;
use Livewire\WithPagination;

class BulletinPaieList extends Component
{
    use WithPagination;

    public string $search = '';

    public string $selectedStatut = '';

    public ?int $detailId = null;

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

        if ($bulletin->statut === 'VALIDE') {
            $this->dispatch('notify', type: 'info', message: 'Ce bulletin est déjà validé.');

            return;
        }

        if (! in_array($bulletin->statut, ['BROUILLON', 'CALCULE'], true)) {
            $this->dispatch('notify', type: 'error', message: 'Seuls les bulletins calculés peuvent être validés.');

            return;
        }

        $payroll = app(PayrollService::class);
        $bloquantes = $payroll->anomaliesBloquantes($bulletin->anomalies ?? []);

        if (count($bloquantes) > 0) {
            $this->dispatch('notify', type: 'error', message: 'Validation impossible : '.count($bloquantes).' anomalie(s) bloquante(s) à corriger.');

            return;
        }

        $bulletin->update(['statut' => 'VALIDE']);
        unset($this->stats);
        $this->dispatch('notify', type: 'success', message: 'Bulletin validé avec succès.');
    }

    public function payer($id): void
    {
        $this->authorize('paie.paiement.effectuer');

        $bulletin = BulletinPaie::with('paiement')->findOrFail($id);

        if ($bulletin->statut !== 'VALIDE') {
            $this->dispatch('notify', type: 'error', message: 'Seuls les bulletins validés peuvent être payés.');

            return;
        }

        if ($bulletin->paiement) {
            $this->dispatch('openEditPaiementSalaire', $bulletin->paiement->id);

            return;
        }

        $this->dispatch('openCreatePaiementSalaire', bulletinId: $id);
    }

    public function voir($id): void
    {
        $this->detailId = (int) $id;
    }

    public function fermerDetail(): void
    {
        $this->detailId = null;
    }

    public function delete($id): void
    {
        $bulletin = BulletinPaie::findOrFail($id);

        if (in_array($bulletin->statut, ['VALIDE', 'PAYE'], true)) {
            $this->dispatch('notify', type: 'error', message: 'Un bulletin validé ou payé ne peut pas être supprimé.');

            return;
        }

        $bulletin->delete();

        unset($this->stats);
        $this->dispatch('notify', type: 'success', message: 'Bulletin supprimé avec succès.');
    }

    public function render()
    {
        $query = BulletinPaie::query()->with('employe.departement', 'paiement');

        if ($this->search) {
            $query->where(function ($q) {
                $q->where('periode', 'like', '%'.$this->search.'%')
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

        $bulletins = $query->orderByDesc('id')->paginate(10);

        $detail = $this->detailId
            ? BulletinPaie::with(['employe', 'paiement', 'lignes.rubrique', 'periodePaie'])->find($this->detailId)
            : null;

        return view('livewire.paie.bulletin-paie-list', compact('bulletins', 'detail'))
            ->layout('layouts.erp');
    }
}
