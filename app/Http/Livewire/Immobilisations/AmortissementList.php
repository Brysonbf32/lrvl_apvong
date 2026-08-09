<?php

declare(strict_types=1);

namespace App\Http\Livewire\Immobilisations;

use App\Domain\Immobilisations\Models\Amortissement;
use App\Domain\Immobilisations\Models\Immobilisation;
use App\Services\DepreciationService;
use Livewire\Attributes\Computed;
use Livewire\Attributes\On;
use Livewire\Component;
use Livewire\WithPagination;

class AmortissementList extends Component
{
    use WithPagination;

    public string $search = '';

    public string $selectedImmobilisation = '';

    public string $selectedAnnee = '';

    protected $queryString = ['search', 'selectedImmobilisation', 'selectedAnnee'];

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function updatingSelectedImmobilisation(): void
    {
        $this->resetPage();
    }

    public function updatingSelectedAnnee(): void
    {
        $this->resetPage();
    }

    #[On('immobilisation-saved')]
    #[On('immobilisation-refresh')]
    public function refreshList(): void
    {
        unset($this->stats);
    }

    public function regenererCalendrier(int $id): void
    {
        $this->authorize('immobilisation.amortissement.calculer');

        $immo = Immobilisation::findOrFail($id);
        app(DepreciationService::class)->genererCalendrier($immo->fresh());
        unset($this->stats);
        $this->dispatch('notify', type: 'success', message: 'Calendrier de « '.$immo->designation.' » régénéré.');
    }

    #[Computed(persist: false)]
    public function stats(): array
    {
        $totalCumule = (float) Amortissement::where('statut', '!=', 'ARRETE')->sum('amortissement_cumule');

        $immobilisations = Immobilisation::query()
            ->withSum('amortissements as cumul', 'amortissement_periode')
            ->withMax('amortissements as derniere_periode', 'periode')
            ->get();

        $vnc = 0.0;
        foreach ($immobilisations as $immo) {
            if (in_array($immo->statut, ['CEDE', 'MIS_AU_REBUT'], true)) {
                continue;
            }
            $vnc += max(0, $immo->baseAmortissable() - (float) ($immo->cumul ?? 0));
        }

        $mensuelTotal = (float) Amortissement::query()
            ->where('annee', now()->year)
            ->where('mois', now()->month)
            ->sum('amortissement_periode');

        return [
            'total_cumule' => $totalCumule,
            'vnc_globale' => $vnc,
            'mensuel_periode' => $mensuelTotal,
            'materiels_amortis' => $immobilisations->count(),
        ];
    }

    public function render()
    {
        $query = Amortissement::query()->with(['immobilisation.categorie']);

        if ($this->search) {
            $query->whereHas('immobilisation', function ($q) {
                $q->where('designation', 'like', '%'.$this->search.'%')
                    ->orWhere('code_qr', 'like', '%'.$this->search.'%');
            });
        }

        if ($this->selectedImmobilisation) {
            $query->where('immobilisation_id', $this->selectedImmobilisation);
        }

        if ($this->selectedAnnee) {
            $query->where('annee', $this->selectedAnnee);
        }

        $amortissements = $query->orderByDesc('periode')->orderByDesc('immobilisation_id')->paginate(12);
        $immobilisations = Immobilisation::orderBy('designation')->get();
        $annees = Amortissement::query()->distinct()->orderByDesc('annee')->pluck('annee');

        return view('livewire.immobilisations.amortissement-list', compact('amortissements', 'immobilisations', 'annees'));
    }
}
