<?php

namespace App\Http\Livewire\Tresorerie;

use App\Domain\Tresorerie\Models\Bailleur;
use Livewire\Attributes\On;
use Livewire\Component;

class BailleurForm extends Component
{
    public ?int $bailleur_id = null;

    public string $code = '';

    public string $nom = '';

    public string $type_bailleur = '';

    public string $pays_siege = '';

    public string $contact_nom = '';

    public string $contact_email = '';

    public string $contact_telephone = '';

    public bool $is_active = true;

    public bool $showModal = false;

    protected $rules = [
        'code' => 'required|string|max:20|unique:bailleurs,code',
        'nom' => 'required|string|max:255',
        'type_bailleur' => 'required|string|max:50',
        'pays_siege' => 'nullable|string|max:100',
        'contact_nom' => 'nullable|string|max:255',
        'contact_email' => 'nullable|email|max:255',
        'contact_telephone' => 'nullable|string|max:50',
        'is_active' => 'boolean',
    ];

    #[On('openCreateBailleur')]
    public function openCreate(): void
    {
        $this->resetForm();
        $this->showModal = true;
    }

    #[On('openEditBailleur')]
    public function openEdit($id): void
    {
        $bailleur = Bailleur::findOrFail($id);
        $this->bailleur_id = $bailleur->id;
        $this->code = $bailleur->code;
        $this->nom = $bailleur->nom;
        $this->type_bailleur = $bailleur->type_bailleur;
        $this->pays_siege = $bailleur->pays_siege;
        $this->contact_nom = $bailleur->contact_nom;
        $this->contact_email = $bailleur->contact_email;
        $this->contact_telephone = $bailleur->contact_telephone;
        $this->is_active = $bailleur->is_active;
        $this->resetErrorBag();
        $this->showModal = true;
    }

    public function resetForm(): void
    {
        $this->bailleur_id = null;
        $this->code = '';
        $this->nom = '';
        $this->type_bailleur = '';
        $this->pays_siege = '';
        $this->contact_nom = '';
        $this->contact_email = '';
        $this->contact_telephone = '';
        $this->is_active = true;
        $this->resetErrorBag();
    }

    public function save(): void
    {
        $this->validate();

        $data = [
            'code' => $this->code,
            'nom' => $this->nom,
            'type_bailleur' => $this->type_bailleur,
            'pays_siege' => $this->pays_siege ?: null,
            'contact_nom' => $this->contact_nom ?: null,
            'contact_email' => $this->contact_email ?: null,
            'contact_telephone' => $this->contact_telephone ?: null,
            'is_active' => $this->is_active,
        ];

        if ($this->bailleur_id) {
            $bailleur = Bailleur::findOrFail($this->bailleur_id);
            $rules = $this->rules;
            $rules['code'] = 'required|string|max:20|unique:bailleurs,code,' . $this->bailleur_id;
            $this->validate($rules);

            $bailleur->update($data);
            $message = 'Bailleur mis à jour avec succès.';
        } else {
            Bailleur::create($data);
            $message = 'Bailleur créé avec succès.';
        }

        $this->showModal = false;
        $this->dispatch('bailleur-saved');
        $this->dispatch('notify', type: 'success', message: $message);
    }

    public function render()
    {
        return view('livewire.tresorerie.bailleur-form');
    }
}
