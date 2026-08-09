<?php

namespace App\Http\Livewire\Comptabilite;

use App\Domain\Comptabilite\Models\Budget;
use App\Domain\Comptabilite\Models\ExerciceComptable;
use App\Services\ComptabiliteService;
use Illuminate\Database\Eloquent\Builder;
use Livewire\Attributes\Computed;
use Livewire\Attributes\On;
use Livewire\Component;
use Livewire\WithPagination;

class BudgetList extends Component
{
    use WithPagination;

    public string $search = '';

    public string $selectedExercice = '';

    protected $queryString = ['search', 'selectedExercice'];

    #[Computed]
    public function exercices()
    {
        $user = auth()->user();

        abort_unless($user?->can('compabilite.budget.lister') && $user->entite_id, 403);

        return ExerciceComptable::where('entite_id', $user->entite_id)
            ->orderBy('annee', 'desc')
            ->get();
    }

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function updatingSelectedExercice(): void
    {
        $this->resetPage();
    }

    public function filter(): void
    {
        $this->resetPage();
    }

    #[On('budget-saved')]
    public function refreshList(): void {}

    public function render()
    {
        $query = $this->query();

        if ($this->search) {
            $query->where(function ($q) {
                $q->where('periode', 'like', '%'.$this->search.'%');
            });
        }

        if ($this->selectedExercice) {
            $query->where('exercice_id', $this->selectedExercice);
        }

        $budgets = $query->orderBy('created_at', 'desc')->paginate(10);

        $service = app(ComptabiliteService::class);
        $exerciceId = $this->selectedExercice ? (int) $this->selectedExercice : null;
        $soldes = $service->soldesParCompte($exerciceId);

        $budgets->getCollection()->transform(function (Budget $budget) use ($soldes, $service, $exerciceId) {
            $exercice = $budget->exercice;
            $from = $exercice?->date_debut?->toDateString();
            $to = $exercice?->date_fin?->toDateString();

            // Réalisé depuis les écritures comptabilisées sur le compte du budget.
            $realise = $service->reelBudget($budget->compte_id, $exerciceId, $from, $to, $soldes);

            $budget->setAttribute('realise', $realise);
            $budget->setAttribute('ecart', $budget->montant_prevu - $realise);
            $budget->setAttribute('taux_execution', $budget->montant_prevu > 0 ? ($realise / $budget->montant_prevu) * 100 : 0);

            return $budget;
        });

        return view('livewire.comptabilite.budget-list', compact('budgets'))
            ->layout('layouts.erp');
    }

    public function canCreer(): bool
    {
        return auth()->user()?->can('compabilite.budget.creer') ?? false;
    }

    public function canModifier(): bool
    {
        return auth()->user()?->can('compabilite.budget.modifier') ?? false;
    }

    private function query(): Builder
    {
        $user = auth()->user();

        abort_unless($user?->can('compabilite.budget.lister') && $user->entite_id, 403);

        return Budget::with(['compte', 'exercice'])
            ->whereHas('exercice', fn ($exercice) => $exercice->where('entite_id', $user->entite_id))
            ->whereHas('compte', fn ($compte) => $compte->where('entite_id', $user->entite_id));
    }
}
