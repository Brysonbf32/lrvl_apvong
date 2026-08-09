<?php

namespace App\Http\Livewire\Comptabilite;

use App\Domain\Comptabilite\Models\Budget;
use App\Domain\Comptabilite\Models\ExerciceComptable;
use App\Domain\Comptabilite\Models\PlanComptable;
use Illuminate\Database\Eloquent\Builder;
use Livewire\Attributes\On;
use Livewire\Component;

class BudgetForm extends Component
{
    public ?int $budget_id = null;

    public string $exercice_id = '';

    public string $compte_id = '';

    public string $periode = '';

    public string $montant_prevu = '';

    public string $montant_engage = '';

    public string $montant_realise = '';

    public bool $showModal = false;

    protected $rules = [
        'exercice_id' => 'required|exists:exercices_comptables,id',
        'compte_id' => 'required|exists:plan_comptable,id',
        'periode' => 'required|date_format:Y-m',
        'montant_prevu' => 'required|numeric|min:0',
        'montant_engage' => 'required|numeric|min:0',
        'montant_realise' => 'required|numeric|min:0',
    ];

    #[On('openCreateBudget')]
    public function openCreate(): void
    {
        abort_unless(auth()->user()?->can('compabilite.budget.creer') && auth()->user()->entite_id, 403);

        $this->resetForm();
        $this->showModal = true;
    }

    #[On('openEditBudget')]
    public function openEdit($id): void
    {
        $user = auth()->user();
        abort_unless($user?->can('compabilite.budget.modifier') && $user->entite_id, 403);

        $budget = $this->queryForEntite($user->entite_id)->findOrFail($id);
        $this->budget_id = $budget->id;
        $this->exercice_id = (string) $budget->exercice_id;
        $this->compte_id = (string) $budget->compte_id;
        $this->periode = $budget->periode;
        $this->montant_prevu = (string) $budget->montant_prevu;
        $this->montant_engage = (string) $budget->montant_engage;
        $this->montant_realise = (string) $budget->montant_realise;
        $this->resetErrorBag();
        $this->showModal = true;
    }

    public function resetForm(): void
    {
        $this->budget_id = null;
        $this->exercice_id = '';
        $this->compte_id = '';
        $this->periode = '';
        $this->montant_prevu = '';
        $this->montant_engage = '';
        $this->montant_realise = '';
        $this->resetErrorBag();
    }

    public function save(): void
    {
        $user = auth()->user();
        abort_unless($user?->can($this->budget_id ? 'compabilite.budget.modifier' : 'compabilite.budget.creer') && $user->entite_id, 403);

        $this->validate();

        $exercice = ExerciceComptable::where('entite_id', $user->entite_id)->find($this->exercice_id);
        if (! $exercice) {
            $this->addError('exercice_id', 'L\'exercice doit appartenir à votre entité.');

            return;
        }

        $compte = PlanComptable::where('entite_id', $user->entite_id)
            ->where('is_active', true)
            ->find($this->compte_id);
        if (! $compte) {
            $this->addError('compte_id', 'Le compte doit être actif et appartenir à votre entité.');

            return;
        }

        $data = [
            'exercice_id' => $this->exercice_id,
            'compte_id' => $this->compte_id,
            'periode' => $this->periode,
            'montant_prevu' => $this->montant_prevu,
            'montant_engage' => $this->montant_engage,
            'montant_realise' => $this->montant_realise,
        ];

        if ($this->budget_id) {
            $budget = $this->queryForEntite($user->entite_id)->findOrFail($this->budget_id);
            $budget->update($data);
            $message = 'Budget mis à jour avec succès.';
        } else {
            Budget::create($data);
            $message = 'Budget créé avec succès.';
        }

        $this->showModal = false;
        $this->dispatch('budget-saved');
        $this->dispatch('notify', type: 'success', message: $message);
    }

    public function render()
    {
        $entiteId = auth()->user()?->entite_id;

        return view('livewire.comptabilite.budget-form', [
            'exercices' => ExerciceComptable::where('entite_id', $entiteId)->orderBy('annee', 'desc')->get(),
            'comptes' => PlanComptable::where('entite_id', $entiteId)->where('is_active', true)->orderBy('code')->get(),
        ]);
    }

    private function queryForEntite(int $entiteId): Builder
    {
        return Budget::query()
            ->whereHas('exercice', fn ($exercice) => $exercice->where('entite_id', $entiteId))
            ->whereHas('compte', fn ($compte) => $compte->where('entite_id', $entiteId));
    }
}
