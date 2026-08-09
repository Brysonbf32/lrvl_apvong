<?php

namespace App\Http\Livewire\RH;

use App\Domain\RH\Models\Departement;
use App\Domain\RH\Models\Poste;
use App\Services\AuditService;
use Livewire\Attributes\On;
use Livewire\Component;

class PosteForm extends Component
{
    public ?int $poste_id = null;

    public string $titre = '';

    public string $description = '';

    public string $departement_id = '';

    public string $salaire_base = '';

    public bool $showModal = false;

    protected $rules = [
        'titre' => 'required|string|max:150',
        'description' => 'nullable|string|max:500',
        'departement_id' => 'required|exists:departements,id',
        'salaire_base' => 'nullable|numeric|min:0',
    ];

    #[On('openPosteForm')]
    public function openCreate(): void
    {
        $this->resetForm();
        $this->showModal = true;
    }

    #[On('openEditPoste')]
    public function openEdit($id): void
    {
        $poste = Poste::findOrFail($id);
        $this->poste_id = $poste->id;
        $this->titre = $poste->titre;
        $this->description = $poste->description ?? '';
        $this->departement_id = (string) $poste->departement_id;
        $this->salaire_base = $poste->salaire_base !== null ? (string) $poste->salaire_base : '';
        $this->resetErrorBag();
        $this->showModal = true;
    }

    public function resetForm(): void
    {
        $this->poste_id = null;
        $this->titre = '';
        $this->description = '';
        $this->departement_id = '';
        $this->salaire_base = '';
        $this->resetErrorBag();
    }

    public function save(): void
    {
        $this->validate();

        $data = [
            'titre' => $this->titre,
            'description' => $this->description ?: null,
            'departement_id' => $this->departement_id,
            'salaire_base' => $this->salaire_base !== '' ? $this->salaire_base : null,
        ];

        if ($this->poste_id) {
            $poste = Poste::findOrFail($this->poste_id);
            $old = $poste->toArray();
            $poste->update($data);
            app(AuditService::class)->logUpdate($poste, $old, $poste->fresh()->toArray());
            $message = 'Poste mis à jour avec succès.';
        } else {
            $poste = Poste::create($data);
            app(AuditService::class)->logCreate($poste);
            $message = 'Poste créé avec succès.';
        }

        $this->showModal = false;
        $this->dispatch('posteSaved');
        $this->dispatch('notify', type: 'success', message: $message);
    }

    public function render()
    {
        $departements = Departement::orderBy('nom')->get();

        return view('livewire.rh.poste-form', compact('departements'));
    }
}
