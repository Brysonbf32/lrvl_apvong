<?php

namespace App\Http\Livewire\Comptabilite;

use App\Domain\Comptabilite\Models\Budget;
use App\Domain\Comptabilite\Models\ExerciceComptable;
use App\Domain\Comptabilite\Models\PlanComptable;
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
        'periode' => 'required|string|max:7',
        'montant_prevu' => 'required|numeric|min:0',
        'montant_engage' => 'required|numeric|min:0',
        'montant_realise' => 'required|numeric|min:0',
    ];

    #[On('openCreateBudget')]
    public function openCreate(): void
    {
        $this->resetForm();
        $this->showModal = true;
    }

    #[On('openEditBudget')]
    public function openEdit($id): void
    {
        $budget = Budget::findOrFail($id);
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
        $this->validate();

        $data = [
            'exercice_id' => $this->exercice_id,
            'compte_id' => $this->compte_id,
            'periode' => $this->periode,
            'montant_prevu' => $this->montant_prevu,
            'montant_engage' => $this->montant_engage,
            'montant_realise' => $this->montant_realise,
        ];

        if ($this->budget_id) {
            $budget = Budget::findOrFail($this->budget_id);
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
        return view('livewire.comptabilite.budget-form', [
            'exercices' => ExerciceComptable::orderBy('annee', 'desc')->get(),
            'comptes' => PlanComptable::orderBy('code')->get(),
        ]);
    }
}
