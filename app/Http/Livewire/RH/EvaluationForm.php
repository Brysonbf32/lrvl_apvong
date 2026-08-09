<?php

namespace App\Http\Livewire\RH;

use App\Domain\RH\Models\Employe;
use App\Domain\RH\Models\Evaluation;
use App\Models\User;
use Livewire\Attributes\On;
use Livewire\Component;

class EvaluationForm extends Component
{
    public ?int $evaluation_id = null;

    public string $employe_id = '';

    public string $periode = '';

    public string $evaluateur_id = '';

    public string $objectifs = '';

    public string $note_globale = '';

    public string $commentaire = '';

    public string $date_evaluation = '';

    public bool $showModal = false;

    protected $rules = [
        'employe_id' => 'required|exists:employes,id',
        'periode' => 'required|string|max:100',
        'evaluateur_id' => 'required|exists:users,id',
        'objectifs' => 'nullable|string',
        'note_globale' => 'nullable|numeric|min:0|max:20',
        'commentaire' => 'nullable|string',
        'date_evaluation' => 'required|date',
    ];

    #[On('openEvaluationForm')]
    public function openCreate(): void
    {
        $this->resetForm();
        $this->showModal = true;
    }

    #[On('openEditEvaluation')]
    public function openEdit($id): void
    {
        $evaluation = Evaluation::findOrFail($id);
        $this->evaluation_id = $evaluation->id;
        $this->employe_id = (string) $evaluation->employe_id;
        $this->periode = $evaluation->periode;
        $this->evaluateur_id = (string) $evaluation->evaluateur_id;
        $this->objectifs = $evaluation->objectifs ?? '';
        $this->note_globale = (string) $evaluation->note_globale;
        $this->commentaire = $evaluation->commentaire ?? '';
        $this->date_evaluation = $evaluation->date_evaluation?->format('Y-m-d') ?? '';
        $this->resetErrorBag();
        $this->showModal = true;
    }

    public function resetForm(): void
    {
        $this->evaluation_id = null;
        $this->employe_id = '';
        $this->periode = '';
        $this->evaluateur_id = '';
        $this->objectifs = '';
        $this->note_globale = '';
        $this->commentaire = '';
        $this->date_evaluation = '';
        $this->resetErrorBag();
    }

    public function save(): void
    {
        $this->validate();

        $data = [
            'employe_id' => $this->employe_id,
            'periode' => $this->periode,
            'evaluateur_id' => $this->evaluateur_id,
            'objectifs' => $this->objectifs ?: null,
            'note_globale' => $this->note_globale ?: null,
            'commentaire' => $this->commentaire ?: null,
            'date_evaluation' => $this->date_evaluation,
        ];

        if ($this->evaluation_id) {
            $evaluation = Evaluation::findOrFail($this->evaluation_id);
            $evaluation->update($data);
            $message = 'Évaluation mise à jour avec succès.';
        } else {
            Evaluation::create($data);
            $message = 'Évaluation créée avec succès.';
        }

        $this->showModal = false;
        $this->dispatch('evaluationSaved');
        $this->dispatch('notify', type: 'success', message: $message);
    }

    public function render()
    {
        $employes = Employe::orderBy('nom')->orderBy('prenom')->get();
        $evaluateurs = User::orderBy('nom')->orderBy('prenom')->get();

        return view('livewire.rh.evaluation-form', compact('employes', 'evaluateurs'));
    }
}
