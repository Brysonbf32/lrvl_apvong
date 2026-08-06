<?php

namespace App\Http\Livewire\Tresorerie;

use App\Domain\Tresorerie\Enums\SourceModule;
use App\Services\TreasuryService;
use Livewire\Attributes\Computed;
use Livewire\Attributes\On;
use Livewire\Component;
use Livewire\WithPagination;

class MouvementTresorerieList extends Component
{
    use WithPagination;

    public string $search = '';
    public string $selectedType = '';
    public string $selectedStatut = '';
    public string $selectedSource = '';
    public ?int $compteFilterId = null;
    public ?int $banqueFilterId = null;
    public ?int $caisseFilterId = null;
    public ?int $projectFilterId = null;
    public ?int $userFilterId = null;
    public string $dateFrom = '';
    public string $dateTo = '';
    public ?int $viewMouvementId = null;
    public bool $showDetail = false;

    protected $queryString = [
        'search', 'selectedType', 'selectedStatut', 'selectedSource',
        'compteFilterId', 'banqueFilterId', 'caisseFilterId', 'projectFilterId',
        'userFilterId', 'dateFrom', 'dateTo',
    ];

    public function updatingSearch(): void { $this->resetPage(); }
    public function updatingSelectedType(): void { $this->resetPage(); }
    public function updatingSelectedStatut(): void { $this->resetPage(); }
    public function updatingCompteFilterId(): void { $this->resetPage(); }
    public function filter(): void { $this->resetPage(); }

    public function resetFilters(): void
    {
        $this->reset('search', 'selectedType', 'selectedStatut', 'selectedSource',
            'compteFilterId', 'banqueFilterId', 'caisseFilterId', 'projectFilterId',
            'userFilterId', 'dateFrom', 'dateTo');
        $this->resetPage();
    }

    #[Computed(persist: false)]
    public function sourcesDisponibles(): array
    {
        return SourceModule::cases();
    }

    #[Computed]
    public function comptes()
    {
        return \App\Domain\Tresorerie\Models\FinancialAccount::where('statut', 'ACTIVE')->orderBy('type')->orderBy('nom')->get();
    }

    #[Computed]
    public function caisses()
    {
        return \App\Domain\Tresorerie\Models\Caisse::where('statut', 'ACTIVE')->orderBy('nom')->get();
    }

    #[Computed]
    public function banques()
    {
        return \App\Domain\Tresorerie\Models\Banque::where('statut', 'ACTIVE')->orderBy('nom_banque')->get();
    }

    #[Computed]
    public function users()
    {
        return \App\Models\User::orderBy('nom')->get();
    }

    #[On('mouvement-saved')]
    #[On('encaissement-saved')]
    #[On('decaissement-saved')]
    #[On('transfert-saved')]
    public function refreshList(): void {}

    public function voirDetail($id): void
    {
        $this->viewMouvementId = $id;
        $this->showDetail = true;
    }

    public function fermerDetail(): void
    {
        $this->showDetail = false;
        $this->viewMouvementId = null;
    }

    public function valider($id, TreasuryService $treasury): void
    {
        $mouvement = \App\Domain\Tresorerie\Models\MouvementTresorerie::findOrFail($id);
        $mouvement->update([
            'statut' => 'valide',
            'valide_par' => auth()->id(),
        ]);
        $this->dispatch('notify', type: 'success', message: 'Mouvement validé.');
    }

    public function delete($id): void
    {
        \App\Domain\Tresorerie\Models\MouvementTresorerie::findOrFail($id)->delete();
        $this->dispatch('notify', type: 'success', message: 'Mouvement supprimé.');
    }

    public function render(TreasuryService $treasury)
    {
        $filters = array_filter([
            'search' => $this->search,
            'type' => $this->selectedType,
            'statut' => $this->selectedStatut,
            'source_module' => $this->selectedSource,
            'financial_account_id' => $this->compteFilterId,
            'banque_id' => $this->banqueFilterId,
            'caisse_id' => $this->caisseFilterId,
            'project_id' => $this->projectFilterId,
            'cree_par' => $this->userFilterId,
            'date_from' => $this->dateFrom,
            'date_to' => $this->dateTo,
            'per_page' => 15,
        ]);

        $mouvements = $treasury->rechercher($filters);
        $detailMouvement = $this->viewMouvementId ? $treasury->mouvementDetail($this->viewMouvementId) : null;

        return view('livewire.tresorerie.mouvement-tresorerie-list', compact(
            'mouvements', 'detailMouvement'
        ))->layout('layouts.erp');
    }
}
