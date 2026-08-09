<?php

namespace App\Http\Livewire\Tresorerie;

use App\Domain\Tresorerie\Models\ActiviteAgr;
use App\Domain\Tresorerie\Models\TransactionAgr;
use Livewire\Attributes\On;
use Livewire\Component;
use Livewire\WithPagination;

class ActiviteAgrList extends Component
{
    use WithPagination;

    public string $search = '';

    public string $selectedType = '';

    public string $selectedStatut = '';

    protected $queryString = ['search', 'selectedType', 'selectedStatut'];

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function updatingSelectedType(): void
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

    #[On('activite-saved')]
    #[On('transaction-saved')]
    public function refreshList(): void {}

    public function delete($id): void
    {
        $activite = ActiviteAgr::findOrFail($id);

        if ($activite->transactions()->where('statut', 'valide')->exists()) {
            $this->dispatch('notify', type: 'error', message: 'Impossible de supprimer : des ventes validées existent sur cette activité.');

            return;
        }

        $activite->delete();

        $this->dispatch('notify', type: 'success', message: 'Activité supprimée avec succès.');
    }

    public function parametresExport(array $extra = []): array
    {
        $params = array_filter([
            'search' => $this->search,
            'selectedType' => $this->selectedType,
            'selectedStatut' => $this->selectedStatut,
        ], fn ($v) => $v !== '' && $v !== null && $v !== 0 && $v !== '0');

        return array_merge($params, $extra);
    }

    public function urlExportPdf(): string
    {
        return route('tresorerie.agr.export-pdf', $this->parametresExport());
    }

    public function urlExportExcel(): string
    {
        return route('tresorerie.agr.export-excel', $this->parametresExport());
    }

    public function render()
    {
        $query = ActiviteAgr::with(['responsable', 'transactions']);

        if ($this->search) {
            $query->where(function ($q) {
                $q->where('nom', 'like', '%'.$this->search.'%');
            });
        }

        if ($this->selectedType) {
            $query->where('type_agr', $this->selectedType);
        }

        if ($this->selectedStatut) {
            $query->where('statut', $this->selectedStatut);
        }

        $activites = $query->orderBy('nom')->paginate(10);

        $base = (clone $query)->getQuery();

        $ids = (clone $base)->pluck('activites_agr.id');
        $ventes = (float) TransactionAgr::whereIn('activite_agr_id', $ids)
            ->where('statut', 'valide')
            ->sum('montant');

        $stats = [
            'total' => $ids->count(),
            'actives' => (int) (clone $base)->where('statut', 'ACTIVE')->count(),
            'ventes' => $ventes,
            'ventesMois' => (float) TransactionAgr::whereIn('activite_agr_id', $ids)
                ->where('statut', 'valide')
                ->where('date_transaction', '>=', now()->startOfMonth()->toDateString())
                ->sum('montant'),
        ];

        $types = collect(['agriculture', 'elevage', 'commerce', 'artisanat', 'service'])
            ->merge(ActiviteAgr::query()->whereNotNull('type_agr')->where('type_agr', '!=', '')->distinct()->pluck('type_agr'))
            ->unique()
            ->values()
            ->all();

        return view('livewire.tresorerie.activite-agr-list', compact('activites', 'stats', 'types'))
            ->layout('layouts.erp');
    }
}
