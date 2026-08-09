<?php

namespace App\Http\Livewire\Tresorerie;

use App\Domain\Core\Models\Devise;
use App\Domain\RH\Models\Employe;
use App\Domain\Tresorerie\Models\Banque;
use Livewire\Attributes\On;
use Livewire\Component;

class BanqueForm extends Component
{
    public ?int $banque_id = null;

    public string $nom_banque = '';

    public string $numero_compte = '';

    public string $iban = '';

    public string $swift = '';

    public ?int $responsable_id = null;

    public ?int $devise_id = null;

    public string $solde_actuel = '0.00';

    public bool $showModal = false;

    protected $rules = [
        'nom_banque' => 'required|string|max:255',
        'numero_compte' => 'required|string|max:50',
        'iban' => 'nullable|string|max:34',
        'swift' => 'nullable|string|max:11',
        'responsable_id' => 'nullable|exists:employes,id',
        'devise_id' => 'nullable|exists:devises,id',
        'solde_actuel' => 'required|numeric',
    ];

    #[On('openCreateBanque')]
    public function openCreate(): void
    {
        $this->resetForm();
        $this->showModal = true;
    }

    #[On('openEditBanque')]
    public function openEdit($id): void
    {
        $banque = Banque::findOrFail($id);
        $this->banque_id = $banque->id;
        $this->nom_banque = $banque->nom_banque;
        $this->numero_compte = $banque->numero_compte;
        $this->iban = $banque->iban;
        $this->swift = $banque->swift;
        $this->devise_id = $banque->devise_id;
        $this->responsable_id = $banque->responsable_id;
        $this->solde_actuel = $banque->solde_actuel;
        $this->resetErrorBag();
        $this->showModal = true;
    }

    public function resetForm(): void
    {
        $this->banque_id = null;
        $this->nom_banque = '';
        $this->numero_compte = '';
        $this->iban = '';
        $this->swift = '';
        $this->responsable_id = null;
        $this->devise_id = null;
        $this->solde_actuel = '0.00';
        $this->resetErrorBag();
    }

    public function save(): void
    {
        $this->validate();

        $data = [
            'nom_banque' => $this->nom_banque,
            'numero_compte' => $this->numero_compte,
            'iban' => $this->iban ?: null,
            'swift' => $this->swift ?: null,
            'responsable_id' => $this->responsable_id ?: null,
            'devise_id' => $this->devise_id ?: null,
            'solde_actuel' => $this->solde_actuel,
            'entite_id' => auth()->user()?->entite_id ?? 1,
        ];

        if ($this->banque_id) {
            $banque = Banque::findOrFail($this->banque_id);
            $banque->update($data);
            $message = 'Banque mise à jour avec succès.';
        } else {
            Banque::create($data);
            $message = 'Banque créée avec succès.';
        }

        $this->showModal = false;
        $this->dispatch('banque-saved');
        $this->dispatch('notify', type: 'success', message: $message);
    }

    public function render()
    {
        return view('livewire.tresorerie.banque-form', [
            'responsables' => Employe::orderBy('nom')->get(),
            'devises' => Devise::orderBy('code')->get(),
        ]);
    }
}
