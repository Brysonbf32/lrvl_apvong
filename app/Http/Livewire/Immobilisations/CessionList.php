<?php

declare(strict_types=1);

namespace App\Http\Livewire\Immobilisations;

use App\Domain\Immobilisations\Models\Cession;
use App\Domain\Immobilisations\Models\Immobilisation;
use App\Domain\Immobilisations\Models\ImmobilisationHistorique;
use App\Events\AssetDisposed;
use App\Services\AuditService;
use App\Services\DepreciationService;
use Livewire\Attributes\Computed;
use Livewire\Attributes\On;
use Livewire\Component;
use Livewire\WithPagination;

class CessionList extends Component
{
    use WithPagination;

    public string $search = '';

    public string $selectedImmobilisation = '';

    public string $selectedStatut = '';

    protected $queryString = ['search', 'selectedImmobilisation', 'selectedStatut'];

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function updatingSelectedImmobilisation(): void
    {
        $this->resetPage();
    }

    public function updatingSelectedStatut(): void
    {
        $this->resetPage();
    }

    #[On('immobilisation-refresh')]
    public function refreshList(): void
    {
        unset($this->stats);
    }

    #[Computed(persist: false)]
    public function stats(): array
    {
        return [
            'en_attente' => (int) Cession::where('statut', 'EN_ATTENTE')->count(),
            'validees' => (int) Cession::where('statut', 'VALIDEE')->count(),
            'total_valorise' => (float) Cession::where('statut', 'VALIDEE')->sum('valeur_cession'),
            'suggestions' => (int) Cession::where('suggestion_automatique', true)->where('statut', 'EN_ATTENTE')->count(),
        ];
    }

    public function validerCession(int $id): void
    {
        $this->authorize('immobilisation.cession.valider');

        $cession = Cession::with('immobilisation')->findOrFail($id);
        if ($cession->statut !== 'EN_ATTENTE') {
            return;
        }

        $immo = $cession->immobilisation;
        $avant = $cession->toArray();
        $cession->update(['statut' => 'VALIDEE', 'valide_par' => auth()->id()]);

        $immo->update(['statut' => 'CEDE']);
        app(DepreciationService::class)->arreterAuCessation($immo->fresh(), $cession->date_cession);

        $calcul = app(DepreciationService::class)->calculer($immo->fresh(), $cession->date_cession);
        AssetDisposed::dispatch(
            salePrice: (float) $cession->valeur_cession,
            netBookValue: (float) $calcul['vnc'],
            description: $immo->designation.' ('.$immo->code_qr.')',
            assetId: $immo->id,
            date: $cession->date_cession->toDateString(),
            userId: auth()->id(),
        );

        ImmobilisationHistorique::create([
            'immobilisation_id' => $immo->id,
            'user_id' => auth()->id(),
            'action' => 'VALIDATION_CESSION',
            'libelle' => 'Cession n°'.$cession->id.' validée — amortissement arrêté au '.$cession->date_cession->format('d/m/Y'),
            'date_evenement' => now(),
        ]);
        app(AuditService::class)->logUpdate($cession->fresh(), $avant, $cession->fresh()->toArray());

        unset($this->stats);
        $this->dispatch('notify', type: 'success', message: 'Cession validée. Amortissement arrêté automatiquement.');
    }

    public function refuserCession(int $id): void
    {
        $this->authorize('immobilisation.cession.valider');

        $cession = Cession::with('immobilisation')->findOrFail($id);
        if ($cession->statut !== 'EN_ATTENTE') {
            return;
        }

        $immo = $cession->immobilisation;
        $avant = $cession->toArray();
        $cession->update(['statut' => 'REFUSEE']);

        if (! $immo->cessions()->where('statut', 'VALIDEE')->exists()
            && ! in_array($immo->statut, ['CEDE', 'MIS_AU_REBUT'], true)) {
            $immo->update(['statut' => 'EN_SERVICE']);
        }

        ImmobilisationHistorique::create([
            'immobilisation_id' => $immo->id,
            'user_id' => auth()->id(),
            'action' => 'REFUS_CESSION',
            'libelle' => 'Cession n°'.$cession->id.' refusée',
            'date_evenement' => now(),
        ]);
        app(AuditService::class)->logUpdate($cession->fresh(), $avant, $cession->fresh()->toArray());

        unset($this->stats);
        $this->dispatch('notify', type: 'success', message: 'Cession refusée.');
    }

    public function render()
    {
        $query = Cession::query()->with(['immobilisation.categorie', 'validePar', 'creePar']);

        if ($this->search) {
            $query->where(function ($q) {
                $q->whereHas('immobilisation', function ($q) {
                    $q->where('designation', 'like', '%'.$this->search.'%')
                        ->orWhere('code_qr', 'like', '%'.$this->search.'%');
                })->orWhere('motif', 'like', '%'.$this->search.'%')
                    ->orWhere('acquereur', 'like', '%'.$this->search.'%');
            });
        }

        if ($this->selectedImmobilisation) {
            $query->where('immobilisation_id', $this->selectedImmobilisation);
        }

        if ($this->selectedStatut) {
            $query->where('statut', $this->selectedStatut);
        }

        $cessions = $query->orderByDesc('created_at')->paginate(10);
        $immobilisations = Immobilisation::orderBy('designation')->get();

        return view('livewire.immobilisations.cession-list', compact('cessions', 'immobilisations'));
    }
}
