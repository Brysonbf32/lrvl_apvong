<?php

namespace App\Http\Livewire\RH;

use App\Domain\RH\Models\Formation;
use Livewire\Attributes\On;
use Livewire\Component;

class FormationForm extends Component
{
    public ?int $formation_id = null;

    public string $titre = '';

    public string $description = '';

    public string $date_debut = '';

    public string $date_fin = '';

    public string $formateur = '';

    public string $cout = '';

    public string $lieu = '';

    public bool $showModal = false;

    protected $rules = [
        'titre' => 'required|string|max:255',
        'description' => 'nullable|string',
        'date_debut' => 'required|date',
        'date_fin' => 'required|date|after_or_equal:date_debut',
        'formateur' => 'required|string|max:255',
        'cout' => 'nullable|numeric|min:0',
        'lieu' => 'nullable|string|max:255',
    ];

    #[On('openFormationForm')]
    public function openCreate(): void
    {
        $this->resetForm();
        $this->showModal = true;
    }

    #[On('openEditFormation')]
    public function openEdit($id): void
    {
        $formation = Formation::findOrFail($id);
        $this->formation_id = $formation->id;
        $this->titre = $formation->titre;
        $this->description = $formation->description ?? '';
        $this->date_debut = $formation->date_debut?->format('Y-m-d') ?? '';
        $this->date_fin = $formation->date_fin?->format('Y-m-d') ?? '';
        $this->formateur = $formation->formateur;
        $this->cout = (string) $formation->cout;
        $this->lieu = $formation->lieu ?? '';
        $this->resetErrorBag();
        $this->showModal = true;
    }

    public function resetForm(): void
    {
        $this->formation_id = null;
        $this->titre = '';
        $this->description = '';
        $this->date_debut = '';
        $this->date_fin = '';
        $this->formateur = '';
        $this->cout = '';
        $this->lieu = '';
        $this->resetErrorBag();
    }

    public function save(): void
    {
        $this->validate();

        $data = [
            'titre' => $this->titre,
            'description' => $this->description ?: null,
            'date_debut' => $this->date_debut,
            'date_fin' => $this->date_fin,
            'formateur' => $this->formateur,
            'cout' => $this->cout ?: null,
            'lieu' => $this->lieu ?: null,
        ];

        if ($this->formation_id) {
            $formation = Formation::findOrFail($this->formation_id);
            $formation->update($data);
            $message = 'Formation mise à jour avec succès.';
        } else {
            Formation::create($data);
            $message = 'Formation créée avec succès.';
        }

        $this->showModal = false;
        $this->dispatch('formationSaved');
        $this->dispatch('notify', type: 'success', message: $message);
    }

    public function render()
    {
        return view('livewire.rh.formation-form');
    }
}
