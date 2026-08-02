<?php

namespace App\Http\Livewire\RH;

use App\Domain\RH\Models\Departement;
use App\Domain\RH\Models\Employe;
use Livewire\Attributes\On;
use Livewire\Component;

class DepartementForm extends Component
{
    public ?int $departement_id = null;

    public string $nom = '';

    public string $responsable_id = '';

    public bool $showModal = false;

    protected $rules = [
        'nom' => 'required|string|max:255',
        'responsable_id' => 'nullable|exists:employes,id',
    ];

    #[On('openDepartementForm')]
    public function openCreate(): void
    {
        $this->resetForm();
        $this->showModal = true;
    }

    #[On('openEditDepartement')]
    public function openEdit($id): void
    {
        $departement = Departement::findOrFail($id);
        $this->departement_id = $departement->id;
        $this->nom = $departement->nom;
        $this->responsable_id = (string) $departement->responsable_id;
        $this->resetErrorBag();
        $this->showModal = true;
    }

    public function resetForm(): void
    {
        $this->departement_id = null;
        $this->nom = '';
        $this->responsable_id = '';
        $this->resetErrorBag();
    }

    public function save(): void
    {
        $this->validate();

        $data = [
            'nom' => $this->nom,
            'responsable_id' => $this->responsable_id ?: null,
            'entite_id' => auth()->user()?->entite_id ?? 1,
        ];

        if ($this->departement_id) {
            $departement = Departement::findOrFail($this->departement_id);
            $departement->update($data);
            $message = 'Département mis à jour avec succès.';
        } else {
            Departement::create($data);
            $message = 'Département créé avec succès.';
        }

        $this->showModal = false;
        $this->dispatch('departementSaved');
        $this->dispatch('notify', type: 'success', message: $message);
    }

    public function render()
    {
        $responsables = Employe::where('statut', 'ACTIF')->orderBy('nom')->orderBy('prenom')->get();
        return view('livewire.rh.departement-form', compact('responsables'));
    }
}
