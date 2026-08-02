<?php

namespace App\Http\Livewire\Core;

use App\Domain\Core\Models\Devise;
use App\Domain\Core\Models\Entite;
use Livewire\Attributes\On;
use Livewire\Component;

class EntiteForm extends Component
{
    public ?int $entite_id = null;

    public string $code = '';

    public string $nom = '';

    public string $pays = '';

    public ?int $devise_id = null;

    public bool $is_active = true;

    public bool $showModal = false;

    protected $rules = [
        'code' => 'required|string|max:20',
        'nom' => 'required|string|max:200',
        'pays' => 'required|string|max:100',
        'devise_id' => 'nullable|exists:devises,id',
        'is_active' => 'boolean',
    ];

    #[On('openCreateEntite')]
    public function openCreate(): void
    {
        $this->resetForm();
        $this->showModal = true;
    }

    #[On('openEditEntite')]
    public function openEdit($id): void
    {
        $entite = Entite::findOrFail($id);
        $this->entite_id = $entite->id;
        $this->code = $entite->code;
        $this->nom = $entite->nom;
        $this->pays = $entite->pays;
        $this->devise_id = $entite->devise_id;
        $this->is_active = $entite->is_active;
        $this->resetErrorBag();
        $this->showModal = true;
    }

    public function resetForm(): void
    {
        $this->entite_id = null;
        $this->code = '';
        $this->nom = '';
        $this->pays = '';
        $this->devise_id = null;
        $this->is_active = true;
        $this->resetErrorBag();
    }

    public function save(): void
    {
        $this->validate();

        $data = [
            'code' => $this->code,
            'nom' => $this->nom,
            'pays' => $this->pays,
            'devise_id' => $this->devise_id ?: null,
            'is_active' => $this->is_active,
        ];

        if ($this->entite_id) {
            $entite = Entite::findOrFail($this->entite_id);
            $entite->update($data);
            $message = 'Entité mise à jour avec succès.';
        } else {
            Entite::create($data);
            $message = 'Entité créée avec succès.';
        }

        $this->showModal = false;
        $this->dispatch('entite-saved');
        $this->dispatch('notify', type: 'success', message: $message);
    }

    public function render()
    {
        return view('livewire.core.entite-form', [
            'devises' => Devise::orderBy('code')->get(),
        ]);
    }
}
