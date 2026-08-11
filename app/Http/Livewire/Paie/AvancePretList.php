<?php

namespace App\Http\Livewire\Paie;

use App\Domain\Paie\Models\AvancePret;
use Livewire\Attributes\On;
use Livewire\Component;
use Livewire\WithPagination;

class AvancePretList extends Component
{
    use WithPagination;

    public string $search = '';

    public string $selectedStatut = '';

    public string $selectedType = '';

    protected $queryString = ['search', 'selectedStatut', 'selectedType'];

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function updatingSelectedStatut(): void
    {
        $this->resetPage();
    }

    public function updatingSelectedType(): void
    {
        $this->resetPage();
    }

    #[On('avance-pret-saved')]
    public function refreshList(): void {}

    public function valider($id): void
    {
        $avance = AvancePret::findOrFail($id);

        if ($avance->statut !== 'EN_ATTENTE') {
            $this->dispatch('notify', type: 'error', message: 'Seule une demande « En attente » peut être validée.');

            return;
        }

        $avance->update([
            'statut' => 'VALIDE',
            'valide_par' => auth()->id(),
            'date_validation' => now(),
            'solde_restant' => (float) $avance->solde_restant === 0.0 ? (float) $avance->montant : (float) $avance->solde_restant,
        ]);

        $this->dispatch('notify', type: 'success', message: $avance->typeLabel().' validé(e) : la retenue sera appliquée sur les bulletins à partir de '.($avance->date_debut_retenue?->format('m/Y') ?? 'la période indiquée').'.');
    }

    public function refuser($id): void
    {
        $avance = AvancePret::findOrFail($id);

        if ($avance->statut !== 'EN_ATTENTE') {
            $this->dispatch('notify', type: 'error', message: 'Seule une demande « En attente » peut être refusée.');

            return;
        }

        $avance->update([
            'statut' => 'REFUSE',
            'valide_par' => auth()->id(),
            'date_validation' => now(),
        ]);

        $this->dispatch('notify', type: 'success', message: $avance->typeLabel().' refusé(e).');
    }

    public function solde($id): void
    {
        $avance = AvancePret::findOrFail($id);

        if ($avance->statut !== 'VALIDE') {
            $this->dispatch('notify', type: 'error', message: 'Seule une avance/prêt « Validé » peut être soldé.');

            return;
        }

        $avance->update([
            'statut' => 'SOLDE',
            'solde_restant' => 0,
        ]);

        $this->dispatch('notify', type: 'success', message: $avance->typeLabel().' soldé(e).');
    }

    public function annuler($id): void
    {
        $avance = AvancePret::findOrFail($id);

        if ($avance->statut !== 'VALIDE') {
            $this->dispatch('notify', type: 'error', message: 'Seule une avance/prêt « Validé » peut être annulé.');

            return;
        }

        $avance->update(['statut' => 'ANNULE']);

        $this->dispatch('notify', type: 'success', message: $avance->typeLabel().' annulé(e).');
    }

    public function supprimer($id): void
    {
        $avance = AvancePret::findOrFail($id);

        if ($avance->statut === 'VALIDE') {
            $this->dispatch('notify', type: 'error', message: 'Une avance/prêt en cours ne peut pas être supprimée.');

            return;
        }

        $avance->delete();

        $this->dispatch('notify', type: 'success', message: 'Demande supprimée.');
    }

    public function render()
    {
        $query = AvancePret::query()->with('employe');

        if ($this->search) {
            $query->whereHas('employe', fn ($q) => $q->where('nom', 'like', '%'.$this->search.'%')
                ->orWhere('prenom', 'like', '%'.$this->search.'%'))
                ->orWhere('motif', 'like', '%'.$this->search.'%');
        }

        if ($this->selectedStatut) {
            $query->where('statut', $this->selectedStatut);
        }

        if ($this->selectedType) {
            $query->where('type', $this->selectedType);
        }

        $avances = $query->orderByDesc('id')->paginate(10);

        return view('livewire.paie.avance-pret-list', compact('avances'))
            ->layout('layouts.erp');
    }
}
