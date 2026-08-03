<?php

namespace App\Http\Livewire\Comptabilite;

use App\Domain\Comptabilite\Models\ExerciceComptable;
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
        $exercice = ExerciceComptable::findOrFail($id);

        // Contrôle d'équilibre avant clôture : le bilan de l'exercice doit être équilibré.
        $soldes = app(\App\Services\ComptabiliteService::class)->soldesParCompte(
            (int) $exercice->id,
            $exercice->date_debut?->toDateString(),
            $exercice->date_fin?->toDateString(),
        );

        $totaux = app(\App\Services\ComptabiliteService::class)->totaux(
            (int) $exercice->id,
            $exercice->date_debut?->toDateString(),
            $exercice->date_fin?->toDateString(),
        );

        if (abs($totaux['debit'] - $totaux['credit']) > 0.01) {
            $this->dispatch('notify', type: 'error', message: 'Clôture impossible : le total Débit et Crédit de l\'exercice ne balancent pas.');
            return;
        }

        $exercice->update([
            'statut' => 'CLOTURE',
            'cloture_par' => auth()->id(),
            'date_cloture' => now(),
        ]);

        $this->dispatch('notify', type: 'success', message: 'Exercice clôturé avec succès.');
        $this->dispatch('exercice-clotured');
    }

    public function reouvrirExercice($id): void
    {
        $exercice = ExerciceComptable::findOrFail($id);
        $exercice->update([
            'statut' => 'OUVERT',
            'cloture_par' => null,
            'date_cloture' => null,
        ]);

        $this->dispatch('notify', type: 'success', message: 'Exercice rouvert avec succès.');
        $this->dispatch('exercice-clotured');
    }

    public function deleteExercice($id): void
    {
        $exercice = ExerciceComptable::findOrFail($id);
        $exercice->delete();

        $this->dispatch('notify', type: 'success', message: 'Exercice supprimé avec succès.');
        $this->dispatch('exercice-deleted');
    }

    public function render()
    {
        $query = ExerciceComptable::with(['entite', 'cloturePar'])
            ->when($this->search, function ($query) {
                $query->where(function ($q) {
                    $q->where('annee', 'like', '%' . $this->search . '%')
                      ->orWhereHas('entite', function ($q2) {
                          $q2->where('nom', 'like', '%' . $this->search . '%');
                      });
                });
            })
            ->when($this->selectedEntite, function ($query) {
                $query->where('entite_id', $this->selectedEntite);
            })
            ->when($this->selectedStatut, function ($query) {
                $query->where('statut', $this->selectedStatut);
            });

        // Check if user has permission to see all exercices
        if (!auth()->user()?->hasPermissionTo('compabilite.exercice.lister')) {
            // Filter by user's entité or other logic if needed
            $query->where('entite_id', auth()->user()->entite_id ?? 0);
        }

        $exercices = $query->orderBy($this->sortField, $this->sortDirection)
            ->paginate(15);

        $entites = \App\Domain\Core\Models\Entite::orderBy('nom')->get();
        $statuts = ['OUVERT', 'CLOTURE', 'EN_COURS'];

        return view('livewire.comptabilite.exercice-comptable-list', [
            'exercices' => $exercices,
            'entites' => $entites,
            'statuts' => $statuts,
        ]);
    }
}