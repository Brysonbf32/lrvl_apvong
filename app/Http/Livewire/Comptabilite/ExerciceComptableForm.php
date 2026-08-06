<?php

namespace App\Http\Livewire\Comptabilite;

use App\Domain\Comptabilite\Models\ExerciceComptable;
use Livewire\Attributes\On;
use Livewire\Component;

class ExerciceComptableForm extends Component
{
    public ?int $exercice_id = null;

    public string $entite_id = '';

    public string $annee = '';

    public string $date_debut = '';

    public string $date_fin = '';

    public string $statut = 'OUVERT';

    public bool $showModal = false;

    protected $rules = [
        'entite_id' => 'required|exists:entites,id',
        'annee' => 'required|integer|min:2000|max:2100',
        'date_debut' => 'required|date',
        'date_fin' => 'required|date|after:date_debut',
        'statut' => 'required|string|in:OUVERT',
    ];

    public function mount(): void
    {
        // Set default year to current year
        $this->annee = date('Y');
        $this->date_debut = date('Y') . '-01-01';
        $this->date_fin = date('Y') . '-12-31';
    }

    #[On('openCreateExercice')]
    public function openCreate(): void
    {
        abort_unless(auth()->user()?->can('compabilite.exercice.creer') && auth()->user()->entite_id, 403);

        $this->resetForm();
        $this->entite_id = (string) auth()->user()->entite_id;
        $this->showModal = true;
    }

    #[On('openEditExercice')]
    public function openEdit($id): void
    {
        $user = auth()->user();
        abort_unless($user?->can('compabilite.exercice.modifier') && $user->entite_id, 403);

        $exercice = ExerciceComptable::where('entite_id', $user->entite_id)->findOrFail($id);
        $this->exercice_id = $exercice->id;
        $this->entite_id = (string) $exercice->entite_id;
        $this->annee = (string) $exercice->annee;
        $this->date_debut = $exercice->date_debut?->format('Y-m-d') ?? '';
        $this->date_fin = $exercice->date_fin?->format('Y-m-d') ?? '';
        $this->statut = $exercice->statut;
        $this->resetErrorBag();
        $this->showModal = true;
    }

    public function resetForm(): void
    {
        $this->exercice_id = null;
        $this->entite_id = '';
        $this->annee = date('Y');
        $this->date_debut = date('Y') . '-01-01';
        $this->date_fin = date('Y') . '-12-31';
        $this->statut = 'OUVERT';
        $this->resetErrorBag();
    }

    public function save(): void
    {
        $user = auth()->user();
        abort_unless($user?->can($this->exercice_id ? 'compabilite.exercice.modifier' : 'compabilite.exercice.creer') && $user->entite_id, 403);

        $this->entite_id = (string) $user->entite_id;

        if ($this->exercice_id) {
            $exercice = ExerciceComptable::where('entite_id', $user->entite_id)->findOrFail($this->exercice_id);

            if ($exercice->statut !== 'OUVERT') {
                $this->addError('statut', 'Un exercice clôturé ne peut pas être modifié. Utilisez la réouverture autorisée avant toute correction.');
                return;
            }

            if ((int) $this->entite_id !== (int) $exercice->entite_id) {
                $this->addError('entite_id', 'L\'entité d\'un exercice existant ne peut pas être modifiée.');
                return;
            }
        }

        $this->statut = 'OUVERT';

        // Add conditional unique validation
        $this->rules['annee'] = $this->exercice_id 
            ? 'required|integer|min:2000|max:2100|unique:exercices_comptables,annee,' . $this->exercice_id . ',id,entite_id,' . $this->entite_id
            : 'required|integer|min:2000|max:2100|unique:exercices_comptables,annee,NULL,id,entite_id,' . $this->entite_id;

        $this->validate();

        $data = [
            'entite_id' => $this->entite_id,
            'annee' => $this->annee,
            'date_debut' => $this->date_debut,
            'date_fin' => $this->date_fin,
            'statut' => $this->statut,
        ];

        if ($this->exercice_id) {
            $exercice = ExerciceComptable::where('entite_id', $user->entite_id)->findOrFail($this->exercice_id);
            $exercice->update($data);
            $message = 'Exercice mis à jour avec succès.';
        } else {
            ExerciceComptable::create($data);
            $message = 'Exercice créé avec succès.';
        }

        $this->showModal = false;
        $this->dispatch('exercice-saved');
        $this->dispatch('notify', type: 'success', message: $message);
    }

    public function updatedAnnee($value): void
    {
        if ($value && is_numeric($value)) {
            $this->date_debut = $value . '-01-01';
            $this->date_fin = $value . '-12-31';
        }
    }

    public function render()
    {
        return view('livewire.comptabilite.exercice-comptable-form');
    }
}