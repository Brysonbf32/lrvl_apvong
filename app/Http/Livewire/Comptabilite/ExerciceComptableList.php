<?php

namespace App\Http\Livewire\Comptabilite;

use App\Domain\Comptabilite\Models\ExerciceComptable;
use App\Domain\Core\Models\Entite;
use App\Services\ExerciceComptableService;
use Livewire\Component;
use Livewire\WithPagination;

class ExerciceComptableList extends Component
{
    use WithPagination;

    public string $search = '';

    public string $selectedEntite = '';

    public string $selectedStatut = '';

    public string $sortField = 'annee';

    public string $sortDirection = 'desc';

    protected $listeners = [
        'exercice-saved' => '$refresh',
        'exercice-deleted' => '$refresh',
        'exercice-clotured' => '$refresh',
    ];

    public function updatingSearch(): void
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
    }

    public function cloturerExercice($id): void
    {
        try {
            app(ExerciceComptableService::class)->cloturer((int) $id);
            $this->dispatch('notify', type: 'success', message: 'Exercice clôturé avec succès.');
            $this->dispatch('exercice-clotured');
        } catch (\Throwable $exception) {
            $this->dispatch('notify', type: 'error', message: $exception->getMessage());
        }
    }

    public function reouvrirExercice($id): void
    {
        try {
            app(ExerciceComptableService::class)->reouvrir((int) $id);
            $this->dispatch('notify', type: 'success', message: 'Exercice rouvert avec succès.');
            $this->dispatch('exercice-clotured');
        } catch (\Throwable $exception) {
            $this->dispatch('notify', type: 'error', message: $exception->getMessage());
        }
    }

    public function deleteExercice($id): void
    {
        try {
            app(ExerciceComptableService::class)->supprimer((int) $id);
            $this->dispatch('notify', type: 'success', message: 'Exercice supprimé avec succès.');
            $this->dispatch('exercice-deleted');
        } catch (\Throwable $exception) {
            $this->dispatch('notify', type: 'error', message: $exception->getMessage());
        }
    }

    public function render()
    {
        $user = auth()->user();
        abort_unless($user?->can('compabilite.exercice.lister') && $user->entite_id, 403);

        $query = ExerciceComptable::with(['entite', 'cloturePar'])
            ->where('entite_id', $user->entite_id)
            ->when($this->search, function ($query) {
                $query->where(function ($q) {
                    $q->where('annee', 'like', '%'.$this->search.'%')
                        ->orWhereHas('entite', function ($q2) {
                            $q2->where('nom', 'like', '%'.$this->search.'%');
                        });
                });
            })
            ->when($this->selectedEntite, function ($query) {
                $query->where('entite_id', $this->selectedEntite);
            })
            ->when($this->selectedStatut, function ($query) {
                $query->where('statut', $this->selectedStatut);
            });

        $exercices = $query->orderBy($this->sortField, $this->sortDirection)
            ->paginate(15);

        $entites = Entite::whereKey($user->entite_id)->get();
        $statuts = ['OUVERT', 'CLOTURE', 'EN_COURS'];

        return view('livewire.comptabilite.exercice-comptable-list', [
            'exercices' => $exercices,
            'entites' => $entites,
            'statuts' => $statuts,
        ]);
    }
}
