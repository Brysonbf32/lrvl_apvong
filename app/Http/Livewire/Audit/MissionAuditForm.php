<?php

namespace App\Http\Livewire\Audit;

use App\Domain\Audit\Models\MissionAudit;
use App\Models\User;
use Livewire\Attributes\On;
use Livewire\Component;

class MissionAuditForm extends Component
{
    public ?int $mission_id = null;

    public string $titre = '';

    public string $type_mission = '';

    public string $perimetre = '';

    public string $date_debut = '';

    public string $date_fin = '';

    public string $auditeur_id = '';

    public string $statut = 'PLANIFIEE';

    public bool $showModal = false;

    protected $rules = [
        'titre' => 'required|string|max:255',
        'type_mission' => 'required|string|max:100',
        'perimetre' => 'nullable|string',
        'date_debut' => 'required|date',
        'date_fin' => 'nullable|date|after_or_equal:date_debut',
        'auditeur_id' => 'nullable|exists:users,id',
        'statut' => 'required|string|in:PLANIFIEE,EN_COURS,TERMINEE,ANNULEE',
    ];

    #[On('openCreateMission')]
    public function openCreate(): void
    {
        $this->resetForm();
        $this->showModal = true;
    }

    #[On('openEditMission')]
    public function openEdit($id): void
    {
        $mission = MissionAudit::findOrFail($id);
        $this->mission_id = $mission->id;
        $this->titre = $mission->titre;
        $this->type_mission = $mission->type_mission;
        $this->perimetre = $mission->perimetre ?? '';
        $this->date_debut = $mission->date_debut?->format('Y-m-d') ?? '';
        $this->date_fin = $mission->date_fin?->format('Y-m-d') ?? '';
        $this->auditeur_id = (string) ($mission->auditeur_id ?? '');
        $this->statut = $mission->statut;
        $this->resetErrorBag();
        $this->showModal = true;
    }

    public function resetForm(): void
    {
        $this->mission_id = null;
        $this->titre = '';
        $this->type_mission = '';
        $this->perimetre = '';
        $this->date_debut = '';
        $this->date_fin = '';
        $this->auditeur_id = '';
        $this->statut = 'PLANIFIEE';
        $this->resetErrorBag();
    }

    public function save(): void
    {
        $this->validate();

        $data = [
            'titre' => $this->titre,
            'type_mission' => $this->type_mission,
            'perimetre' => $this->perimetre ?: null,
            'date_debut' => $this->date_debut,
            'date_fin' => $this->date_fin ?: null,
            'auditeur_id' => $this->auditeur_id ?: null,
            'statut' => $this->statut,
        ];

        if ($this->mission_id) {
            $mission = MissionAudit::findOrFail($this->mission_id);
            $mission->update($data);
            $message = 'Mission mise à jour avec succès.';
        } else {
            MissionAudit::create($data);
            $message = 'Mission créée avec succès.';
        }

        $this->showModal = false;
        $this->dispatch('mission-saved');
        $this->dispatch('notify', type: 'success', message: $message);
    }

    public function render()
    {
        $auditeurs = User::orderBy('nom')->get();

        return view('livewire.audit.mission-audit-form', compact('auditeurs'));
    }
}
