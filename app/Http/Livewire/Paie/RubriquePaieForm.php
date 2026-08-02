<?php

namespace App\Http\Livewire\Paie;

use App\Domain\Paie\Models\RubriquePaie;
use Livewire\Attributes\On;
use Livewire\Component;

class RubriquePaieForm extends Component
{
    public ?int $rubrique_id = null;

    public string $code = '';

    public string $libelle = '';

    public string $type_rubrique = '';

    public string $formule = '';

    public bool $is_active = true;

    public bool $showModal = false;

    protected $rules = [
        'code' => 'required|string|max:20',
        'libelle' => 'required|string|max:200',
        'type_rubrique' => 'required|string|max:50',
        'formule' => 'nullable|string|max:500',
        'is_active' => 'boolean',
    ];

    #[On('openCreateRubriquePaie')]
    public function openCreate(): void
    {
        $this->resetForm();
        $this->showModal = true;
    }

    #[On('openEditRubriquePaie')]
    public function openEdit($id): void
    {
        $rubrique = RubriquePaie::findOrFail($id);
        $this->rubrique_id = $rubrique->id;
        $this->code = $rubrique->code;
        $this->libelle = $rubrique->libelle;
        $this->type_rubrique = $rubrique->type_rubrique;
        $this->formule = $rubrique->formule;
        $this->is_active = $rubrique->is_active;
        $this->resetErrorBag();
        $this->showModal = true;
    }

    public function resetForm(): void
    {
        $this->rubrique_id = null;
        $this->code = '';
        $this->libelle = '';
        $this->type_rubrique = '';
        $this->formule = '';
        $this->is_active = true;
        $this->resetErrorBag();
    }

    public function save(): void
    {
        $this->validate();

        $data = [
            'code' => $this->code,
            'libelle' => $this->libelle,
            'type_rubrique' => $this->type_rubrique,
            'formule' => $this->formule ?: null,
            'is_active' => $this->is_active,
        ];

        if ($this->rubrique_id) {
            $rubrique = RubriquePaie::findOrFail($this->rubrique_id);
            $rubrique->update($data);
            $message = 'Rubrique mise à jour avec succès.';
        } else {
            RubriquePaie::create($data);
            $message = 'Rubrique créée avec succès.';
        }

        $this->showModal = false;
        $this->dispatch('rubrique-paie-saved');
        $this->dispatch('notify', type: 'success', message: $message);
    }

    public function render()
    {
        return view('livewire.paie.rubrique-paie-form');
    }
}
