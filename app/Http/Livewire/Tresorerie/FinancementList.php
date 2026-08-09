<?php

namespace App\Http\Livewire\Tresorerie;

use App\Domain\Tresorerie\Models\Bailleur;
use App\Domain\Tresorerie\Models\Financement;
use App\Domain\Tresorerie\Models\TrancheFinancement;
use Livewire\Attributes\On;
use Livewire\Component;
use Livewire\WithPagination;

class FinancementList extends Component
{
    use WithPagination;

    public string $search = '';

    public string $selectedStatut = '';

    public string $selectedBailleur = '';

    protected $queryString = ['search', 'selectedStatut', 'selectedBailleur'];

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function updatingSelectedStatut(): void
    {
        $this->resetPage();
    }

    public function updatingSelectedBailleur(): void
    {
        $this->resetPage();
    }

    public function filter(): void
    {
        $this->resetPage();
    }

    #[On('financement-saved')]
    public function refreshList(): void {}

    public function delete($id): void
    {
        $financement = Financement::findOrFail($id);
        $financement->delete();

        $this->dispatch('notify', type: 'success', message: 'Financement supprimé avec succès.');
    }

    public function parametresExport(array $extra = []): array
    {
        $params = array_filter([
            'search' => $this->search,
            'selectedStatut' => $this->selectedStatut,
            'bailleurId' => $this->selectedBailleur !== '' ? (int) $this->selectedBailleur : null,
        ], fn ($v) => $v !== '' && $v !== null && $v !== 0 && $v !== '0');

        return array_merge($params, $extra);
    }

    public function urlExportPdf(): string
    {
        return route('tresorerie.financements.export-pdf', $this->parametresExport());
    }

    public function urlExportExcel(): string
    {
        return route('tresorerie.financements.export-excel', $this->parametresExport());
    }

    public function render()
    {
        $query = Financement::with(['bailleur', 'devise', 'entite', 'tranches']);

        if ($this->search) {
            $query->where(function ($q) {
                $q->where('reference_contrat', 'like', '%'.$this->search.'%')
                    ->orWhere('intitule', 'like', '%'.$this->search.'%');
            });
        }

        if ($this->selectedStatut) {
            $query->where('statut', $this->selectedStatut);
        }

        if ($this->selectedBailleur) {
            $query->where('bailleur_id', $this->selectedBailleur);
        }

        $financements = $query->orderByDesc('date_debut')->paginate(10);

        $base = (clone $query)->getQuery();

        $ids = (clone $base)->pluck('financements.id');
        $debloque = (float) TrancheFinancement::whereIn('financement_id', $ids)
            ->where('statut', 'debloque')
            ->sum('montant_recu');

        $stats = [
            'total' => $ids->count(),
            'accorde' => (float) (clone $base)->sum('montant_accorde'),
            'debloque' => $debloque,
            'restant' => max(0, (float) (clone $base)->sum('montant_accorde') - $debloque),
            'actifs' => (int) (clone $base)->where('statut', 'ACTIF')->count(),
        ];

        $bailleurs = Bailleur::where('is_active', true)->orderBy('nom')->get();

        return view('livewire.tresorerie.financement-list', compact('financements', 'stats', 'bailleurs'))
            ->layout('layouts.erp');
    }
}
