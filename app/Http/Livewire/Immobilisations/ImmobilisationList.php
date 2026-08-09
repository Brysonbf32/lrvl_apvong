<?php

declare(strict_types=1);

namespace App\Http\Livewire\Immobilisations;

use App\Domain\Immobilisations\Models\CategorieImmobilisation;
use App\Domain\Immobilisations\Models\Immobilisation;
use App\Domain\RH\Models\Departement;
use Livewire\Attributes\Computed;
use Livewire\Attributes\On;
use Livewire\Component;
use Livewire\WithPagination;

class ImmobilisationList extends Component
{
    use WithPagination;

    public string $search = '';

    public string $selectedCategorie = '';

    public string $selectedStatut = '';

    public string $selectedDepartement = '';

    public string $sortField = 'created_at';

    public string $sortDirection = 'desc';

    public int $perPage = 10;

    protected $queryString = ['search', 'selectedCategorie', 'selectedStatut', 'selectedDepartement', 'sortField', 'sortDirection'];

    #[Computed(persist: false)]
    public function stats(): array
    {
        $base = Immobilisation::query();

        $total = (clone $base)->count();
        $valeur = (float) (clone $base)->sum('valeur_acquisition');
        $vnc = 0.0;
        $enReparation = 0;
        $aCeder = 0;

        Immobilisation::query()->withSum('amortissements as cumul', 'amortissement_periode')->chunk(200, function ($items) use (&$vnc, &$enReparation, &$aCeder) {
            foreach ($items as $item) {
                $vnc += max(0, $item->baseAmortissable() - (float) ($item->cumul ?? 0));
                if ($item->statut === 'EN_REPARATION') {
                    $enReparation++;
                }
                if ($item->statut === 'A_CEDER') {
                    $aCeder++;
                }
            }
        });

        return [
            'total' => $total,
            'valeur' => $valeur,
            'vnc' => $vnc,
            'enReparation' => $enReparation,
            'aCeder' => $aCeder,
            'parStatut' => Immobilisation::selectRaw('statut, COUNT(*) as total')
                ->groupBy('statut')->pluck('total', 'statut'),
        ];
    }

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function updatingSelectedCategorie(): void
    {
        $this->resetPage();
    }

    public function updatingSelectedStatut(): void
    {
        $this->resetPage();
    }

    public function updatingSelectedDepartement(): void
    {
        $this->resetPage();
    }

    public function sortBy(string $field): void
    {
        if ($this->sortField === $field) {
            $this->sortDirection = $this->sortDirection === 'asc' ? 'desc' : 'asc';
        } else {
            $this->sortField = $field;
            $this->sortDirection = 'asc';
        }
        $this->resetPage();
    }

    public function resetFilters(): void
    {
        $this->reset('search', 'selectedCategorie', 'selectedStatut', 'selectedDepartement');
    }

    #[On('immobilisation-saved')]
    public function refreshList(): void
    {
        unset($this->stats);
    }

    public function delete($id): void
    {
        $this->authorize('immobilisation.supprimer');

        $item = Immobilisation::withCount([
            'amortissements', 'historique', 'affectations', 'maintenances', 'cessions', 'assurances',
        ])->findOrFail($id);

        if ($item->amortissements_count || $item->historique_count || $item->affectations_count
            || $item->maintenances_count || $item->cessions_count || $item->assurances_count) {
            $this->dispatch('notify', type: 'error', message: 'Impossible de supprimer : le matériel possède un historique lié.');

            return;
        }

        $item->delete();
        unset($this->stats);
        $this->dispatch('notify', type: 'success', message: 'Matériel supprimé avec succès.');
    }

    public function render()
    {
        $query = Immobilisation::query()
            ->with(['categorie', 'responsable', 'departement', 'employeAffecte'])
            ->withSum('amortissements as cumul', 'amortissement_periode');

        if ($this->search) {
            $query->where(function ($q) {
                $q->where('code_qr', 'like', '%'.$this->search.'%')
                    ->orWhere('designation', 'like', '%'.$this->search.'%')
                    ->orWhere('fournisseur', 'like', '%'.$this->search.'%')
                    ->orWhere('numero_serie', 'like', '%'.$this->search.'%');
            });
        }

        if ($this->selectedCategorie) {
            $query->where('categorie_id', $this->selectedCategorie);
        }

        if ($this->selectedStatut) {
            $query->where('statut', $this->selectedStatut);
        }

        if ($this->selectedDepartement) {
            $query->where('departement_id', $this->selectedDepartement);
        }

        $query->orderBy($this->sortField, $this->sortDirection);

        $immobilisations = $query->paginate($this->perPage);
        $categories = CategorieImmobilisation::orderBy('nom')->get();
        $departements = Departement::orderBy('nom')->get();

        return view('livewire.immobilisations.immobilisation-list', compact('immobilisations', 'categories', 'departements'));
    }
}
