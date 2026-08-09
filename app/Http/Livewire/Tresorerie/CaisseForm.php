<?php

namespace App\Http\Livewire\Tresorerie;

use App\Domain\Core\Models\Devise;
use App\Domain\RH\Models\Employe;
use App\Domain\Tresorerie\Models\Caisse;
use Livewire\Attributes\On;
use Livewire\Component;

class CaisseForm extends Component
{
    public ?int $caisse_id = null;

    public string $nom = '';

    public ?int $responsable_id = null;

    public ?int $devise_id = null;

    public string $solde_actuel = '0.00';

    public string $statut = 'ACTIVE';

    public bool $showModal = false;

    protected $rules = [
        'nom' => 'required|string|max:255',
        'responsable_id' => 'nullable|exists:employes,id',
        'devise_id' => 'nullable|exists:devises,id',
        'solde_actuel' => 'required|numeric|min:0',
        'statut' => 'required|string|in:ACTIVE,INACTIVE,SUSPENDU',
    ];

    #[On('openCreateCaisse')]
    public function openCreate(): void
    {
        $this->resetForm();
        $this->showModal = true;
    }

    #[On('openEditCaisse')]
    public function openEdit($id): void
    {
        $caisse = Caisse::findOrFail($id);
        $this->caisse_id = $caisse->id;
        $this->nom = $caisse->nom;
        $this->responsable_id = $caisse->responsable_id;
        $this->devise_id = $caisse->devise_id;
        $this->solde_actuel = $caisse->solde_actuel;
        $this->statut = $caisse->statut;
        $this->resetErrorBag();
        $this->showModal = true;
    }

    public function resetForm(): void
    {
        $this->caisse_id = null;
        $this->nom = '';
        $this->responsable_id = null;
        $this->devise_id = null;
        $this->solde_actuel = '0.00';
        $this->statut = 'ACTIVE';
        $this->resetErrorBag();
    }

    public function save(): void
    {
        $this->validate();

        $data = [
            'nom' => $this->nom,
            'responsable_id' => $this->responsable_id ?: null,
            'devise_id' => $this->devise_id ?: null,
            'solde_actuel' => $this->solde_actuel,
            'statut' => $this->statut,
            'entite_id' => auth()->user()?->entite_id ?? 1,
        ];

        if ($this->caisse_id) {
            $caisse = Caisse::findOrFail($this->caisse_id);
            $caisse->update($data);
            $message = 'Caisse mise à jour avec succès.';
        } else {
            Caisse::create($data);
            $message = 'Caisse créée avec succès.';
        }

        $this->showModal = false;
        $this->dispatch('caisse-saved');
        $this->dispatch('notify', type: 'success', message: $message);
    }

    public function render()
    {
        return view('livewire.tresorerie.caisse-form', [
            'responsables' => Employe::orderBy('nom')->get(),
            'devises' => Devise::orderBy('code')->get(),
        ]);
    }
}
