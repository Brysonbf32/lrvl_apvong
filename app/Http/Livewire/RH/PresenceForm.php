<?php

namespace App\Http\Livewire\RH;

use App\Domain\RH\Models\Employe;
use App\Domain\RH\Models\Presence;
use Livewire\Attributes\On;
use Livewire\Component;

class PresenceForm extends Component
{
    public ?int $presence_id = null;

    public string $employe_id = '';

    public string $date_jour = '';

    public string $heure_arrivee = '';

    public string $heure_depart = '';

    public string $heures_sup = '';

    public string $statut = 'PRESENT';

    public bool $showModal = false;

    protected $rules = [
        'employe_id' => 'required|exists:employes,id',
        'date_jour' => 'required|date',
        'heure_arrivee' => 'nullable',
        'heure_depart' => 'nullable',
        'heures_sup' => 'nullable|numeric|min:0|max:24',
        'statut' => 'required|in:PRESENT,ABSENT,RETARD,CONGE,MISSION',
    ];

    #[On('openPresenceForm')]
    public function openCreate(): void
    {
        $this->resetForm();
        $this->showModal = true;
    }

    #[On('openEditPresence')]
    public function openEdit($id): void
    {
        $presence = Presence::findOrFail($id);
        $this->presence_id = $presence->id;
        $this->employe_id = (string) $presence->employe_id;
        $this->date_jour = $presence->date_jour?->format('Y-m-d') ?? '';
        $this->heure_arrivee = $presence->heure_arrivee ?? '';
        $this->heure_depart = $presence->heure_depart ?? '';
        $this->heures_sup = $presence->heures_sup !== null ? (string) $presence->heures_sup : '';
        $this->statut = $presence->statut;
        $this->resetErrorBag();
        $this->showModal = true;
    }

    public function resetForm(): void
    {
        $this->presence_id = null;
        $this->employe_id = '';
        $this->date_jour = '';
        $this->heure_arrivee = '';
        $this->heure_depart = '';
        $this->heures_sup = '';
        $this->statut = 'PRESENT';
        $this->resetErrorBag();
    }

    public function save(): void
    {
        $this->validate();

        $data = [
            'employe_id' => $this->employe_id,
            'date_jour' => $this->date_jour,
            'heure_arrivee' => $this->heure_arrivee ?: null,
            'heure_depart' => $this->heure_depart ?: null,
            'heures_sup' => $this->heures_sup !== '' ? $this->heures_sup : null,
            'statut' => $this->statut,
        ];

        if ($this->presence_id) {
            $presence = Presence::findOrFail($this->presence_id);
            $presence->update($data);
            $message = 'Présence mise à jour avec succès.';
        } else {
            Presence::create($data);
            $message = 'Présence créée avec succès.';
        }

        $this->showModal = false;
        $this->dispatch('presenceSaved');
        $this->dispatch('notify', type: 'success', message: $message);
    }

    public function render()
    {
        $employes = Employe::where('statut', 'ACTIF')->orderBy('nom')->orderBy('prenom')->get();

        return view('livewire.rh.presence-form', compact('employes'));
    }
}
