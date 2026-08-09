<?php

namespace App\Http\Livewire\RH;

use App\Domain\RH\Models\Conge;
use App\Domain\RH\Models\Employe;
use App\Domain\RH\Models\TypeConge;
use App\Services\AuditService;
use Livewire\Attributes\Computed;
use Livewire\Attributes\On;
use Livewire\Component;

class CongeForm extends Component
{
    public ?int $conge_id = null;

    public string $employe_id = '';

    public string $type_conge_id = '';

    public string $date_debut = '';

    public string $date_fin = '';

    public bool $showModal = false;

    protected $rules = [
        'employe_id' => 'required|exists:employes,id',
        'type_conge_id' => 'required|exists:types_conges,id',
        'date_debut' => 'required|date',
        'date_fin' => 'required|date|after_or_equal:date_debut',
    ];

    protected $validationAttributes = [
        'employe_id' => 'employé',
        'type_conge_id' => 'type de congé',
        'date_debut' => 'date de début',
        'date_fin' => 'date de fin',
    ];

    #[Computed(persist: false)]
    public function joursCalcules(): float
    {
        return Conge::calculerJours($this->date_debut, $this->date_fin);
    }

    #[Computed(persist: false)]
    public function employes()
    {
        return Employe::orderBy('nom')->orderBy('prenom')->get();
    }

    #[Computed(persist: false)]
    public function typesConge()
    {
        return TypeConge::orderBy('nom')->get();
    }

    #[On('openCongeForm')]
    public function openCreate(): void
    {
        $this->resetForm();
        $this->showModal = true;
    }

    #[On('openEditConge')]
    public function openEdit($id): void
    {
        $conge = Conge::findOrFail($id);
        $this->conge_id = $conge->id;
        $this->employe_id = (string) $conge->employe_id;
        $this->type_conge_id = (string) $conge->type_conge_id;
        $this->date_debut = $conge->date_debut?->format('Y-m-d') ?? '';
        $this->date_fin = $conge->date_fin?->format('Y-m-d') ?? '';
        $this->resetErrorBag();
        $this->showModal = true;
    }

    public function resetForm(): void
    {
        $this->conge_id = null;
        $this->employe_id = '';
        $this->type_conge_id = '';
        $this->date_debut = '';
        $this->date_fin = '';
        $this->resetErrorBag();
    }

    public function updatedDateDebut(): void
    {
        $this->resetErrorBag('date_fin');
    }

    public function updatedDateFin(): void
    {
        $this->resetErrorBag('date_fin');
    }

    public function save(): void
    {
        $this->validate();

        // Le nombre de jours est toujours calculé automatiquement (week-ends + fériés Gabon exclus)
        $data = [
            'employe_id' => $this->employe_id,
            'type_conge_id' => $this->type_conge_id,
            'date_debut' => $this->date_debut,
            'date_fin' => $this->date_fin,
            'nb_jours' => Conge::calculerJours($this->date_debut, $this->date_fin),
        ];

        if ($this->conge_id) {
            $conge = Conge::findOrFail($this->conge_id);
            $old = $conge->toArray();
            $conge->update($data);
            app(AuditService::class)->logUpdate($conge, $old, $conge->fresh()->toArray());
            $message = 'Congé mis à jour avec succès. Jours calculés : '.number_format((float) $conge->nb_jours, 1, ',', ' ');
        } else {
            $conge = Conge::create($data + ['statut' => 'EN_ATTENTE']);
            app(AuditService::class)->logCreate($conge);
            $message = 'Congé créé avec succès (en attente). Jours calculés : '.number_format((float) $conge->nb_jours, 1, ',', ' ');
        }

        $this->showModal = false;
        $this->resetForm();
        $this->dispatch('congeSaved');
        $this->dispatch('notify', type: 'success', message: $message);
    }

    public function render()
    {
        return view('livewire.rh.conge-form');
    }
}
