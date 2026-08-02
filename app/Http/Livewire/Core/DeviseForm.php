<?php

namespace App\Http\Livewire\Core;

use App\Domain\Core\Models\Devise;
use Livewire\Attributes\On;
use Livewire\Component;

class DeviseForm extends Component
{
    public ?int $devise_id = null;

    public string $code = '';

    public string $nom = '';

    public ?float $taux_change = null;

    public ?string $date_maj = null;

    public bool $is_pivot = false;

    public bool $showModal = false;

    protected $rules = [
        'code' => 'required|string|max:10',
        'nom' => 'required|string|max:100',
        'taux_change' => 'nullable|numeric|min:0',
        'date_maj' => 'nullable|date',
        'is_pivot' => 'boolean',
    ];

    #[On('openCreateDevise')]
    public function openCreate(): void
    {
        $this->resetForm();
        $this->showModal = true;
    }

    #[On('openEditDevise')]
    public function openEdit($id): void
    {
        $devise = Devise::findOrFail($id);
        $this->devise_id = $devise->id;
        $this->code = $devise->code;
        $this->nom = $devise->nom;
        $this->taux_change = $devise->taux_change;
        $this->date_maj = $devise->date_maj?->format('Y-m-d');
        $this->is_pivot = $devise->is_pivot;
        $this->resetErrorBag();
        $this->showModal = true;
    }

    public function resetForm(): void
    {
        $this->devise_id = null;
        $this->code = '';
        $this->nom = '';
        $this->taux_change = null;
        $this->date_maj = null;
        $this->is_pivot = false;
        $this->resetErrorBag();
    }

    public function save(): void
    {
        $this->validate();

        $data = [
            'code' => $this->code,
            'nom' => $this->nom,
            'taux_change' => $this->taux_change ?: 0,
            'date_maj' => $this->date_maj ?: now(),
            'is_pivot' => $this->is_pivot,
        ];

        if ($this->devise_id) {
            $devise = Devise::findOrFail($this->devise_id);
            $devise->update($data);
            $message = 'Devise mise à jour avec succès.';
        } else {
            Devise::create($data);
            $message = 'Devise créée avec succès.';
        }

        $this->showModal = false;
        $this->dispatch('devise-saved');
        $this->dispatch('notify', type: 'success', message: $message);
    }

    public function render()
    {
        return view('livewire.core.devise-form');
    }
}
