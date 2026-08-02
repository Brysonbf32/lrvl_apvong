<?php

namespace App\Http\Livewire\RH;

use App\Domain\RH\Models\Poste;
use App\Domain\RH\Models\Recrutement;
use Livewire\Attributes\On;
use Livewire\Component;

class RecrutementForm extends Component
{
    public ?int $recrutement_id = null;

    public string $poste_id = '';

    public string $titre_offre = '';

    public string $description = '';

    public string $date_publication = '';

    public string $date_cloture = '';

    public string $statut = 'PUBLIE';

    public bool $showModal = false;

    protected $rules = [
        'poste_id' => 'required|exists:postes,id',
        'titre_offre' => 'required|string|max:255',
        'description' => 'nullable|string',
        'date_publication' => 'required|date',
        'date_cloture' => 'nullable|date|after_or_equal:date_publication',
        'statut' => 'required|in:PUBLIE,EN_COURS,CLOTURE,ANNULE',
    ];

    #[On('openRecrutementForm')]
    public function openCreate(): void
    {
        $this->resetForm();
        $this->showModal = true;
    }

    #[On('openEditRecrutement')]
    public function openEdit($id): void
    {
        $recrutement = Recrutement::findOrFail($id);
        $this->recrutement_id = $recrutement->id;
        $this->poste_id = (string) $recrutement->poste_id;
        $this->titre_offre = $recrutement->titre_offre;
        $this->description = $recrutement->description ?? '';
        $this->date_publication = $recrutement->date_publication?->format('Y-m-d') ?? '';
        $this->date_cloture = $recrutement->date_cloture?->format('Y-m-d') ?? '';
        $this->statut = $recrutement->statut;
        $this->resetErrorBag();
        $this->showModal = true;
    }

    public function resetForm(): void
    {
        $this->recrutement_id = null;
        $this->poste_id = '';
        $this->titre_offre = '';
        $this->description = '';
        $this->date_publication = '';
        $this->date_cloture = '';
        $this->statut = 'PUBLIE';
        $this->resetErrorBag();
    }

    public function save(): void
    {
        $this->validate();

        $data = [
            'poste_id' => $this->poste_id,
            'titre_offre' => $this->titre_offre,
            'description' => $this->description ?: null,
            'date_publication' => $this->date_publication,
            'date_cloture' => $this->date_cloture ?: null,
            'statut' => $this->statut,
        ];

        if ($this->recrutement_id) {
            $recrutement = Recrutement::findOrFail($this->recrutement_id);
            $recrutement->update($data);
            $message = 'Recrutement mis à jour avec succès.';
        } else {
            Recrutement::create($data);
            $message = 'Recrutement créé avec succès.';
        }

        $this->showModal = false;
        $this->dispatch('recrutementSaved');
        $this->dispatch('notify', type: 'success', message: $message);
    }

    public function render()
    {
        $postes = Poste::with('departement')->orderBy('titre')->get();
        return view('livewire.rh.recrutement-form', compact('postes'));
    }
}
