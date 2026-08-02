<?php

namespace App\Http\Livewire\Immobilisations;

use App\Domain\Immobilisations\Models\Immobilisation;
use App\Domain\Immobilisations\Models\Maintenance;
use Livewire\Attributes\On;
use Livewire\Component;

class MaintenanceForm extends Component
{
    public ?int $maintenance_id = null;

    public string $immobilisation_id = '';
    public string $type_maintenance = 'PREVENTIVE';
    public string $date_maintenance = '';
    public string $cout = '';
    public string $prestataire = '';
    public string $description = '';

    public bool $showModal = false;

    protected $rules = [
        'immobilisation_id' => 'required|exists:immobilisations,id',
        'type_maintenance' => 'required|in:PREVENTIVE,CORRECTIVE,INSPECTION',
        'date_maintenance' => 'required|date',
        'cout' => 'required|numeric|min:0',
        'prestataire' => 'nullable|string|max:255',
        'description' => 'nullable|string',
    ];

    #[On('openCreateMaintenance')]
    public function openCreate(): void
    {
        $this->resetForm();
        $this->showModal = true;
    }

    #[On('openEditMaintenance')]
    public function openEdit($id): void
    {
        $item = Maintenance::findOrFail($id);
        $this->maintenance_id = $item->id;
        $this->immobilisation_id = (string) $item->immobilisation_id;
        $this->type_maintenance = $item->type_maintenance;
        $this->date_maintenance = $item->date_maintenance?->format('Y-m-d') ?? '';
        $this->cout = (string) $item->cout;
        $this->prestataire = $item->prestataire ?? '';
        $this->description = $item->description ?? '';
        $this->resetErrorBag();
        $this->showModal = true;
    }

    public function resetForm(): void
    {
        $this->maintenance_id = null;
        $this->immobilisation_id = '';
        $this->type_maintenance = 'PREVENTIVE';
        $this->date_maintenance = '';
        $this->cout = '';
        $this->prestataire = '';
        $this->description = '';
        $this->resetErrorBag();
    }

    public function save(): void
    {
        $this->validate();

        $data = [
            'immobilisation_id' => $this->immobilisation_id,
            'type_maintenance' => $this->type_maintenance,
            'date_maintenance' => $this->date_maintenance,
            'cout' => $this->cout,
            'prestataire' => $this->prestataire ?: null,
            'description' => $this->description ?: null,
        ];

        if ($this->maintenance_id) {
            $item = Maintenance::findOrFail($this->maintenance_id);
            $item->update($data);
            $message = 'Maintenance mise à jour avec succès.';
        } else {
            Maintenance::create($data);
            $message = 'Maintenance créée avec succès.';
        }

        $this->showModal = false;
        $this->dispatch('maintenance-saved');
        $this->dispatch('notify', type: 'success', message: $message);
    }

    public function render()
    {
        $immobilisations = Immobilisation::orderBy('designation')->get();

        return view('livewire.immobilisations.maintenance-form', compact('immobilisations'));
    }
}
