<?php

declare(strict_types=1);

namespace App\Http\Livewire\Tresorerie;

use App\Domain\RH\Models\Employe;
use App\Domain\Tresorerie\Models\FinancialAccount;
use App\Domain\Tresorerie\Models\Financement;
use App\Domain\Tresorerie\Models\MouvementTresorerie;
use Illuminate\Support\Collection;
use Livewire\Attributes\On;
use Livewire\Component;
use Livewire\WithPagination;

class CompteFinancierList extends Component
{
    use WithPagination;

    public string $search = '';

    public string $selectedStatut = '';

    public string $selectedType = '';

    public string $selectedResponsable = '';

    public string $selectedProjet = '';

    public string $sort = 'nom_asc';

    public ?string $type = null;

    protected $queryString = ['search', 'selectedStatut', 'selectedResponsable', 'selectedProjet', 'sort'];

    public function mount(?string $type = null): void
    {
        if ($type === 'caisses') {
            $this->type = 'caisses';
            $this->selectedType = FinancialAccount::TYPE_CASH;
        } elseif ($type === 'banques') {
            $this->type = 'banques';
            $this->selectedType = FinancialAccount::TYPE_BANK;
        }
    }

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

    public function updatingSelectedResponsable(): void
    {
        $this->resetPage();
    }

    public function updatingSelectedProjet(): void
    {
        $this->resetPage();
    }

    public function updatingSort(): void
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

    // ===== EXPORTS =====

    public function parametresExport(array $extra = []): array
    {
        $params = array_filter([
            'search' => $this->search,
            'selectedType' => $this->selectedType,
            'selectedStatut' => $this->selectedStatut,
            'selectedResponsable' => $this->selectedResponsable,
            'selectedProjet' => $this->selectedProjet,
            'sort' => $this->sort,
        ], fn ($v) => $v !== '' && $v !== null && $v !== 0 && $v !== '0');

        return array_merge($params, $extra);
    }

    public function urlExportPdf(): string
    {
        return route('tresorerie.comptes.export-pdf', $this->parametresExport());
    }

    public function urlExportExcel(): string
    {
        return route('tresorerie.comptes.export-excel', $this->parametresExport());
    }

    private function baseQuery()
    {
        $query = FinancialAccount::with(['responsable', 'devise', 'projet']);

        if ($this->type === 'caisses') {
            $query->where('type', FinancialAccount::TYPE_CASH);
        } elseif ($this->type === 'banques') {
            $query->where('type', FinancialAccount::TYPE_BANK);
        } elseif ($this->selectedType) {
            $query->where('type', $this->selectedType);
        }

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

        if ($this->selectedResponsable) {
            $query->where('responsable_id', $this->selectedResponsable);
        }

        if ($this->selectedProjet) {
            $query->where('projet_id', $this->selectedProjet);
        }

        return $query;
    }

    public function render()
    {
        $query = $this->baseQuery();

        [$column, $direction] = match ($this->sort) {
            'nom_desc' => ['nom', 'desc'],
            'solde_desc' => ['solde_actuel', 'desc'],
            'solde_asc' => ['solde_actuel', 'asc'],
            'date_desc' => ['date_ouverture', 'desc'],
            default => ['nom', 'asc'],
        };

        $accounts = (clone $query)->orderBy($column, $direction)->paginate(10);

        $totalCount = (clone $query)->count();
        $soldeTotal = (float) (clone $query)->sum('solde_actuel');

        $ids = (clone $query)->pluck('id');
        $mouvementCount = MouvementTresorerie::whereIn('financial_account_id', $ids)->count();
        $derniereOperation = MouvementTresorerie::with('financialAccount')
            ->whereIn('financial_account_id', $ids)
            ->latest('date_mouvement')->latest('id')
            ->first();

        $dernierMvtParCompte = $this->derniersMouvementsParCompte($ids);

        $responsables = Employe::whereIn('id', (clone $query)->whereNotNull('responsable_id')->pluck('responsable_id'))
            ->orderBy('nom')->get(['id', 'nom', 'prenom']);

        $projets = Financement::whereIn('id', (clone $query)->whereNotNull('projet_id')->pluck('projet_id'))
            ->orderBy('intitule')->get(['id', 'intitule']);

        return view('livewire.tresorerie.compte-financier-list', compact(
            'accounts', 'totalCount', 'soldeTotal', 'mouvementCount', 'derniereOperation',
            'dernierMvtParCompte', 'responsables', 'projets',
        ))->layout('components.layouts.erp');
    }

    private function derniersMouvementsParCompte(Collection $ids): Collection
    {
        if ($ids->isEmpty()) {
            return collect();
        }

        return MouvementTresorerie::with('financialAccount')
            ->whereIn('financial_account_id', $ids)
            ->orderBy('date_mouvement')->orderBy('id')
            ->get()
            ->groupBy('financial_account_id')
            ->map->last();
    }
}
