<?php

namespace App\Http\Livewire\RH;

use App\Domain\RH\Models\Conge;
use App\Domain\RH\Models\Employe;
use App\Domain\RH\Models\TypeConge;
use Livewire\Attributes\On;
use Livewire\Component;

class CongeForm extends Component
{
    public ?int $conge_id = null;

    public string $employe_id = '';

    public string $type_conge_id = '';

    public string $date_debut = '';

    public string $date_fin = '';

    public string $nb_jours = '';

    public string $statut = 'EN_ATTENTE';

    public bool $showModal = false;

    protected $rules = [
        'employe_id' => 'required|exists:employes,id',
        'type_conge_id' => 'required|exists:types_conges,id',
        'date_debut' => 'required|date',
        'date_fin' => 'required|date|after_or_equal:date_debut',
        'nb_jours' => 'required|numeric|min:0.5',
        'statut' => 'required|in:EN_ATTENTE,APPROUVE,REFUSE',
    ];

    #[On('openCongeForm')]
    public function openCreate(): void
    {
        $this->resetForm();
        $this->showModal = true;
    }

    #[On('openEditConge')]
    public function openEdit($id): void
    {
        $conge = Conge::findOrFail($id);
        $this->conge_id = $conge->id;
        $this->employe_id = (string) $conge->employe_id;
        $this->type_conge_id = (string) $conge->type_conge_id;
        $this->date_debut = $conge->date_debut?->format('Y-m-d') ?? '';
        $this->date_fin = $conge->date_fin?->format('Y-m-d') ?? '';
        $this->nb_jours = (string) $conge->nb_jours;
        $this->statut = $conge->statut;
        $this->resetErrorBag();
        $this->showModal = true;
    }

    public function resetForm(): void
    {
        $this->conge_id = null;
        $this->employe_id = '';
        $this->type_conge_id = '';
        $this->date_debut = '';
        $this->date_fin = '';
        $this->nb_jours = '';
        $this->statut = 'EN_ATTENTE';
        $this->resetErrorBag();
    }

    public function save(): void
    {
        $this->validate();

        $data = [
            'employe_id' => $this->employe_id,
            'type_conge_id' => $this->type_conge_id,
            'date_debut' => $this->date_debut,
            'date_fin' => $this->date_fin,
            'nb_jours' => $this->nb_jours,
            'statut' => $this->statut,
        ];

        if ($this->conge_id) {
            $conge = Conge::findOrFail($this->conge_id);
            $conge->update($data);
            $message = 'Congé mis à jour avec succès.';
        } else {
            Conge::create($data);
            $message = 'Congé créé avec succès.';
        }

        $this->showModal = false;
        $this->dispatch('congeSaved');
        $this->dispatch('notify', type: 'success', message: $message);
    }

    public function render()
    {
        $employes = Employe::orderBy('nom')->orderBy('prenom')->get();
        $typesConge = TypeConge::orderBy('nom')->get();
        return view('livewire.rh.conge-form', compact('employes', 'typesConge'));
    }
}
