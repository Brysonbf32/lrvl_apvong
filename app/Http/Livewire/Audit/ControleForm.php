<?php

namespace App\Http\Livewire\Audit;

use App\Domain\Audit\Models\Controle;
use App\Domain\Audit\Models\MissionAudit;
use App\Models\User;
use Livewire\Attributes\On;
use Livewire\Component;

class ControleForm extends Component
{
    public ?int $controle_id = null;

    public string $mission_id = '';

    public string $description = '';

    public string $date_controle = '';

    public string $resultat = '';

    public string $controleur_id = '';

    public bool $showModal = false;

    protected $rules = [
        'mission_id' => 'required|exists:missions_audit,id',
        'description' => 'required|string',
        'date_controle' => 'required|date',
        'resultat' => 'nullable|string',
        'controleur_id' => 'nullable|exists:users,id',
    ];

    #[On('openCreateControle')]
    public function openCreate(): void
    {
        $this->resetForm();
        $this->showModal = true;
    }

    #[On('openEditControle')]
    public function openEdit($id): void
    {
        $controle = Controle::findOrFail($id);
        $this->controle_id = $controle->id;
        $this->mission_id = (string) $controle->mission_id;
        $this->description = $controle->description;
        $this->date_controle = $controle->date_controle?->format('Y-m-d') ?? '';
        $this->resultat = $controle->resultat ?? '';
        $this->controleur_id = (string) ($controle->controleur_id ?? '');
        $this->resetErrorBag();
        $this->showModal = true;
    }

    public function resetForm(): void
    {
        $this->controle_id = null;
        $this->mission_id = '';
        $this->description = '';
        $this->date_controle = '';
        $this->resultat = '';
        $this->controleur_id = '';
        $this->resetErrorBag();
    }

    public function save(): void
    {
        $this->validate();

        $data = [
            'mission_id' => $this->mission_id,
            'description' => $this->description,
            'date_controle' => $this->date_controle,
            'resultat' => $this->resultat ?: null,
            'controleur_id' => $this->controleur_id ?: null,
        ];

        if ($this->controle_id) {
            $controle = Controle::findOrFail($this->controle_id);
            $controle->update($data);
            $message = 'Contrôle mis à jour avec succès.';
        } else {
            Controle::create($data);
            $message = 'Contrôle créé avec succès.';
        }

        $this->showModal = false;
        $this->dispatch('controle-saved');
        $this->dispatch('notify', type: 'success', message: $message);
    }

    public function render()
    {
        $missions = MissionAudit::orderBy('titre')->get();
        $controleurs = User::orderBy('nom')->get();

        return view('livewire.audit.controle-form', compact('missions', 'controleurs'));
    }
}
