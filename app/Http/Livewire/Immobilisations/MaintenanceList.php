<?php

declare(strict_types=1);

namespace App\Http\Livewire\Immobilisations;

use App\Domain\Immobilisations\Models\Immobilisation;
use App\Domain\Immobilisations\Models\Maintenance;
use Livewire\Attributes\Computed;
use Livewire\Attributes\On;
use Livewire\Component;
use Livewire\WithPagination;

class MaintenanceList extends Component
{
    use WithPagination;

    public string $search = '';

    public string $selectedImmobilisation = '';

    public string $selectedType = '';

    public string $selectedStatut = '';

    protected $queryString = ['search', 'selectedImmobilisation', 'selectedType', 'selectedStatut'];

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

    public function updatingSelectedStatut(): void
    {
        $this->resetPage();
    }

    #[On('immobilisation-refresh')]
    public function refreshList(): void
    {
        unset($this->stats);
    }

    #[Computed(persist: false)]
    public function stats(): array
    {
        return [
            'en_cours' => (int) Maintenance::where('type_maintenance', 'REPARATION')->where('statut', 'EN_COURS')->count(),
            'terminees' => (int) Maintenance::where('statut', 'TERMINEE')->count(),
            'cout_reel_total' => (float) Maintenance::where('type_maintenance', 'REPARATION')->sum('cout_reel'),
            'cout_estime_total' => (float) Maintenance::where('type_maintenance', 'REPARATION')->sum('cout_estime'),
        ];
    }

    public function render()
    {
        $query = Maintenance::query()->with(['immobilisation.categorie']);

        if ($this->search) {
            $query->where(function ($q) {
                $q->whereHas('immobilisation', function ($q) {
                    $q->where('designation', 'like', '%'.$this->search.'%')
                        ->orWhere('code_qr', 'like', '%'.$this->search.'%');
                })->orWhere('prestataire', 'like', '%'.$this->search.'%')
                    ->orWhere('motif', 'like', '%'.$this->search.'%');
            });
        }

        if ($this->selectedImmobilisation) {
            $query->where('immobilisation_id', $this->selectedImmobilisation);
        }

        if ($this->selectedType) {
            $query->where('type_maintenance', $this->selectedType);
        }

        if ($this->selectedStatut) {
            $query->where('statut', $this->selectedStatut);
        }

        $maintenances = $query->orderByDesc('date_maintenance')->paginate(10);
        $immobilisations = Immobilisation::orderBy('designation')->get();

        return view('livewire.immobilisations.maintenance-list', compact('maintenances', 'immobilisations'));
    }
}
