<?php

namespace App\Http\Livewire\Tresorerie;

use App\Domain\Tresorerie\Models\FinancialAccount;
use App\Domain\Tresorerie\Models\MouvementTresorerie;
use Livewire\Attributes\On;
use Livewire\Component;
use Livewire\WithPagination;

class CompteFinancierList extends Component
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

    public function filter(): void
    {
        $this->resetPage();
    }

    #[On('financial-account-saved')]
    #[On('caisse-saved')]
    #[On('banque-saved')]
    public function refreshList(): void
    {
    }

    public function delete($id): void
    {
        $account = FinancialAccount::findOrFail($id);

        $mouvementsCount = MouvementTresorerie::where('financial_account_id', $id)->count();
        if ($mouvementsCount > 0) {
            $this->dispatch('notify', type: 'error',
                message: "Impossible de supprimer ce compte : {$mouvementsCount} mouvement(s) de trésorerie y sont liés. Désactivez-le plutôt via le statut.");
            return;
        }

        $account->delete();
        $this->dispatch('notify', type: 'success', message: 'Compte financier supprimé avec succès.');
    }

    public function render()
    {
        $query = FinancialAccount::with(['responsable', 'devise']);

        if ($this->search) {
            $query->where(function ($q) {
                $q->where('nom', 'like', '%' . $this->search . '%')
                  ->orWhere('code', 'like', '%' . $this->search . '%')
                  ->orWhere('nom_banque', 'like', '%' . $this->search . '%')
                  ->orWhere('numero_compte', 'like', '%' . $this->search . '%');
            });
        }

        if ($this->selectedStatut) {
            $query->where('statut', $this->selectedStatut);
        }

        if ($this->selectedType) {
            $query->where('type', $this->selectedType);
        }

        $accounts = $query->orderBy('type')->orderBy('nom')->paginate(10);

        return view('livewire.tresorerie.compte-financier-list', compact('accounts'))
            ->layout('components.layouts.erp');
    }
}
