<?php

namespace App\Http\Livewire\Audit;

use App\Domain\Audit\Models\Anomalie;
use App\Domain\Audit\Models\MissionAudit;
use App\Domain\Audit\Models\Recommandation;
use App\Models\User;
use Livewire\Attributes\On;
use Livewire\Component;

class RecommandationForm extends Component
{
    public ?int $recommandation_id = null;

    public string $mission_id = '';

    public string $anomalie_id = '';

    public string $description = '';

    public string $responsable_id = '';

    public string $delai_echeance = '';

    public string $statut = 'EN_ATTENTE';

    public bool $showModal = false;

    protected $rules = [
        'mission_id' => 'required|exists:missions_audit,id',
        'anomalie_id' => 'nullable|exists:anomalies,id',
        'description' => 'required|string',
        'responsable_id' => 'nullable|exists:users,id',
        'delai_echeance' => 'nullable|date',
        'statut' => 'required|string|in:EN_ATTENTE,EN_COURS,REALISEE,ANNULEE',
    ];

    #[On('openCreateRecommandation')]
    public function openCreate(): void
    {
        $this->resetForm();
        $this->showModal = true;
    }

    #[On('openEditRecommandation')]
    public function openEdit($id): void
    {
        $recommandation = Recommandation::findOrFail($id);
        $this->recommandation_id = $recommandation->id;
        $this->mission_id = (string) $recommandation->mission_id;
        $this->anomalie_id = (string) ($recommandation->anomalie_id ?? '');
        $this->description = $recommandation->description;
        $this->responsable_id = (string) ($recommandation->responsable_id ?? '');
        $this->delai_echeance = $recommandation->delai_echeance?->format('Y-m-d') ?? '';
        $this->statut = $recommandation->statut;
        $this->resetErrorBag();
        $this->showModal = true;
    }

    public function resetForm(): void
    {
        $this->recommandation_id = null;
        $this->mission_id = '';
        $this->anomalie_id = '';
        $this->description = '';
        $this->responsable_id = '';
        $this->delai_echeance = '';
        $this->statut = 'EN_ATTENTE';
        $this->resetErrorBag();
    }

    public function save(): void
    {
        $this->validate();

        $data = [
            'mission_id' => $this->mission_id,
            'anomalie_id' => $this->anomalie_id ?: null,
            'description' => $this->description,
            'responsable_id' => $this->responsable_id ?: null,
            'delai_echeance' => $this->delai_echeance ?: null,
            'statut' => $this->statut,
        ];

        if ($this->recommandation_id) {
            $recommandation = Recommandation::findOrFail($this->recommandation_id);
            $recommandation->update($data);
            $message = 'Recommandation mise à jour avec succès.';
        } else {
            Recommandation::create($data);
            $message = 'Recommandation créée avec succès.';
        }

        $this->showModal = false;
        $this->dispatch('recommandation-saved');
        $this->dispatch('notify', type: 'success', message: $message);
    }

    public function render()
    {
        $missions = MissionAudit::orderBy('titre')->get();
        $anomalies = Anomalie::orderBy('description')->get();
        $responsables = User::orderBy('nom')->get();

        return view('livewire.audit.recommandation-form', compact('missions', 'anomalies', 'responsables'));
    }
}
