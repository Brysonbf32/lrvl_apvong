<?php

namespace App\Http\Livewire\Audit;

use App\Domain\Audit\Models\Anomalie;
use App\Domain\Audit\Models\Controle;
use App\Domain\Audit\Models\MissionAudit;
use Livewire\Attributes\On;
use Livewire\Component;

class AnomalieForm extends Component
{
    public ?int $anomalie_id = null;

    public string $mission_id = '';

    public string $controle_id = '';

    public string $description = '';

    public string $gravite = 'MOYENNE';

    public string $statut = 'OUVERTE';

    public string $date_detection = '';

    public bool $showModal = false;

    protected $rules = [
        'mission_id' => 'required|exists:missions_audit,id',
        'controle_id' => 'nullable|exists:controles,id',
        'description' => 'required|string',
        'gravite' => 'required|string|in:FAIBLE,MOYENNE,ELEVEE,CRITIQUE',
        'statut' => 'required|string|in:OUVERTE,EN_COURS,RESOLUE,IGNOREE',
        'date_detection' => 'required|date',
    ];

    #[On('openCreateAnomalie')]
    public function openCreate(): void
    {
        $this->resetForm();
        $this->showModal = true;
    }

    #[On('openEditAnomalie')]
    public function openEdit($id): void
    {
        $anomalie = Anomalie::findOrFail($id);
        $this->anomalie_id = $anomalie->id;
        $this->mission_id = (string) $anomalie->mission_id;
        $this->controle_id = (string) ($anomalie->controle_id ?? '');
        $this->description = $anomalie->description;
        $this->gravite = $anomalie->gravite;
        $this->statut = $anomalie->statut;
        $this->date_detection = $anomalie->date_detection?->format('Y-m-d') ?? '';
        $this->resetErrorBag();
        $this->showModal = true;
    }

    public function resetForm(): void
    {
        $this->anomalie_id = null;
        $this->mission_id = '';
        $this->controle_id = '';
        $this->description = '';
        $this->gravite = 'MOYENNE';
        $this->statut = 'OUVERTE';
        $this->date_detection = '';
        $this->resetErrorBag();
    }

    public function save(): void
    {
        $this->validate();

        $data = [
            'mission_id' => $this->mission_id,
            'controle_id' => $this->controle_id ?: null,
            'description' => $this->description,
            'gravite' => $this->gravite,
            'statut' => $this->statut,
            'date_detection' => $this->date_detection,
        ];

        if ($this->anomalie_id) {
            $anomalie = Anomalie::findOrFail($this->anomalie_id);
            $anomalie->update($data);
            $message = 'Anomalie mise à jour avec succès.';
        } else {
            Anomalie::create($data);
            $message = 'Anomalie créée avec succès.';
        }

        $this->showModal = false;
        $this->dispatch('anomalie-saved');
        $this->dispatch('notify', type: 'success', message: $message);
    }

    public function render()
    {
        $missions = MissionAudit::orderBy('titre')->get();
        $controles = Controle::orderBy('description')->get();

        return view('livewire.audit.anomalie-form', compact('missions', 'controles'));
    }
}
