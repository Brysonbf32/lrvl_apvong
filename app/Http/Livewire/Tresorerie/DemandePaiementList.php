<?php

namespace App\Http\Livewire\Tresorerie;

use App\Domain\Tresorerie\Models\DemandePaiement;
use App\Services\PaymentWorkflow;
use Livewire\Attributes\On;
use Livewire\Component;
use Livewire\WithPagination;

class DemandePaiementList extends Component
{
    use WithPagination;

    public string $search = '';
    public string $selectedStatut = '';
    public string $selectedType = '';
    public string $dateFrom = '';
    public string $dateTo = '';

    protected $queryString = ['search', 'selectedStatut', 'selectedType', 'dateFrom', 'dateTo'];

    public function updatingSearch(): void { $this->resetPage(); }
    public function updatingSelectedStatut(): void { $this->resetPage(); }
    public function updatingSelectedType(): void { $this->resetPage(); }
    public function filter(): void { $this->resetPage(); }

    #[On('demande-paiement-saved')]
    public function refreshList(): void {}

    public function soumettre($id, PaymentWorkflow $workflow): void
    {
        $demande = DemandePaiement::findOrFail($id);
        $workflow->soumettre($demande);
        $this->dispatch('notify', type: 'success', message: 'Demande soumise pour validation.');
    }

    public function validerResponsable($id, PaymentWorkflow $workflow): void
    {
        $demande = DemandePaiement::findOrFail($id);
        $workflow->validerResponsable($demande);
        $this->dispatch('notify', type: 'success', message: 'Demande validée par le responsable.');
    }

    public function validerFinance($id, PaymentWorkflow $workflow): void
    {
        $demande = DemandePaiement::findOrFail($id);
        $workflow->validerFinance($demande);
        $this->dispatch('notify', type: 'success', message: 'Demande validée par les finances.');
    }

    public function validerDirection($id, PaymentWorkflow $workflow): void
    {
        $demande = DemandePaiement::findOrFail($id);
        $workflow->validerDirection($demande);
        $this->dispatch('notify', type: 'success', message: 'Demande validée par la direction.');
    }

    public function decaisser($id, PaymentWorkflow $workflow): void
    {
        try {
            $demande = DemandePaiement::findOrFail($id);
            $workflow->decaisser($demande);
            $this->dispatch('notify', type: 'success', message: 'Décaissement effectué avec succès.');
        } catch (\Exception $e) {
            $this->dispatch('notify', type: 'error', message: $e->getMessage());
        }
    }

    public function rejeter($id, PaymentWorkflow $workflow, string $etape = 'RESPONSABLE'): void
    {
        $demande = DemandePaiement::findOrFail($id);
        $motif = 'Rejeté par ' . match ($etape) {
            'RESPONSABLE' => 'le responsable',
            'FINANCE' => 'les finances',
            'DIRECTION' => 'la direction',
            default => 'le système',
        };

        match ($etape) {
            'RESPONSABLE' => $workflow->rejeterResponsable($demande, $motif),
            'FINANCE' => $workflow->rejeterFinance($demande, $motif),
            'DIRECTION' => $workflow->rejeterDirection($demande, $motif),
            default => null,
        };

        $this->dispatch('notify', type: 'warning', message: 'Demande rejetée: ' . $motif);
    }

    public function supprimer($id): void
    {
        $demande = DemandePaiement::findOrFail($id);
        if (!$demande->peutEtreModifiee()) {
            $this->dispatch('notify', type: 'error', message: 'Cette demande ne peut plus être supprimée.');
            return;
        }
        $demande->delete();
        $this->dispatch('notify', type: 'success', message: 'Demande supprimée.');
    }

    public function render()
    {
        $query = DemandePaiement::with([
            'caisse', 'banque', 'soumisPar',
            'valideResponsablePar', 'valideFinancePar', 'valideDirectionPar',
            'mouvement',
        ]);

        if ($this->search) {
            $query->where(function ($q) {
                $q->where('reference', 'like', '%' . $this->search . '%')
                  ->orWhere('intitule', 'like', '%' . $this->search . '%')
                  ->orWhere('beneficiaire', 'like', '%' . $this->search . '%');
            });
        }
        if ($this->selectedStatut) $query->where('statut', $this->selectedStatut);
        if ($this->selectedType) $query->where('type_paiement', $this->selectedType);
        if ($this->dateFrom) $query->whereDate('date_demande', '>=', $this->dateFrom);
        if ($this->dateTo) $query->whereDate('date_demande', '<=', $this->dateTo);

        $demandes = $query->orderByDesc('date_demande')->paginate(10);

        return view('livewire.tresorerie.demande-paiement-list', compact('demandes'))
            ->layout('layouts.erp');
    }
}
