<?php

namespace App\Http\Livewire\Immobilisations;

use App\Domain\Immobilisations\Models\Immobilisation;
use App\Domain\Immobilisations\Models\Maintenance;
use Livewire\Attributes\On;
use Livewire\Component;
use Livewire\WithPagination;

class MaintenanceList extends Component
{
    use WithPagination;

    public string $search = '';

    public string $selectedImmobilisation = '';

    public string $selectedType = '';

    protected $queryString = ['search', 'selectedImmobilisation', 'selectedType'];

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function updatingSelectedImmobilisation(): void
    {
        $this->resetPage();
    }

    public function updatingSelectedType(): void
    {
        $this->resetPage();
    }

    public function filter(): void
    {
        $this->resetPage();
    }

    #[On('maintenance-saved')]
    public function refreshList(): void
    {
    }

    public function delete($id): void
    {
        $maintenance = Maintenance::findOrFail($id);
        $maintenance->delete();

        $this->dispatch('notify', type: 'success', message: 'Maintenance supprimée avec succès.');
    }

    public function render()
    {
        $query = Maintenance::query()->with(['immobilisation']);

        if ($this->search) {
            $query->where(function ($q) {
                $q->whereHas('immobilisation', function ($q) {
                    $q->where('designation', 'like', '%' . $this->search . '%');
                })->orWhere('prestataire', 'like', '%' . $this->search . '%');
            });
        }

        if ($this->selectedImmobilisation) {
            $query->where('immobilisation_id', $this->selectedImmobilisation);
        }

        if ($this->selectedType) {
            $query->where('type_maintenance', $this->selectedType);
        }

        $maintenances = $query->orderBy('created_at', 'desc')->paginate(10);
        $immobilisations = Immobilisation::orderBy('designation')->get();

        return view('livewire.immobilisations.maintenance-list', compact('maintenances', 'immobilisations'))
            ->layout('layouts.erp');
    }
}
