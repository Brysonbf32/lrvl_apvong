<?php

namespace App\Http\Livewire\Comptabilite;

use App\Domain\Comptabilite\Models\TauxTva;
use Livewire\Attributes\On;
use Livewire\Component;

class TauxTvaForm extends Component
{
    public ?int $taux_tva_id = null;

    public string $libelle = '';

    public string $taux = '';

    public bool $is_active = true;

    public bool $showModal = false;

    protected $rules = [
        'libelle' => 'required|string|max:200',
        'taux' => 'required|numeric|min:0|max:100',
        'is_active' => 'boolean',
    ];

    #[On('openCreateTauxTva')]
    public function openCreate(): void
    {
        abort_unless(auth()->user()?->can('compabilite.tva.declarer'), 403);

        $this->resetForm();
        $this->showModal = true;
    }

    #[On('openEditTauxTva')]
    public function openEdit($id): void
    {
        abort_unless(auth()->user()?->can('compabilite.tva.declarer'), 403);

        $taux = TauxTva::findOrFail($id);
        $this->taux_tva_id = $taux->id;
        $this->libelle = $taux->libelle;
        $this->taux = (string) $taux->taux;
        $this->is_active = $taux->is_active;
        $this->resetErrorBag();
        $this->showModal = true;
    }

    public function resetForm(): void
    {
        $this->taux_tva_id = null;
        $this->libelle = '';
        $this->taux = '';
        $this->is_active = true;
        $this->resetErrorBag();
    }

    public function save(): void
    {
        abort_unless(auth()->user()?->can('compabilite.tva.declarer'), 403);

        $this->validate();

        $data = [
            'libelle' => $this->libelle,
            'taux' => $this->taux,
            'is_active' => $this->is_active,
        ];

        if ($this->taux_tva_id) {
            $taux = TauxTva::findOrFail($this->taux_tva_id);
            $taux->update($data);
            $message = 'Taux TVA mis à jour avec succès.';
        } else {
            TauxTva::create($data);
            $message = 'Taux TVA créé avec succès.';
        }

        $this->showModal = false;
        $this->dispatch('taux-tva-saved');
        $this->dispatch('notify', type: 'success', message: $message);
    }

    public function render()
    {
        return view('livewire.comptabilite.taux-tva-form');
    }
}
