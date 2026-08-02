<?php

namespace App\Http\Livewire\Audit;

use App\Domain\Audit\Models\Anomalie;
use Livewire\Attributes\On;
use Livewire\Component;
use Livewire\WithPagination;

class AnomalieList extends Component
{
    use WithPagination;

    public string $search = '';

    public string $selectedGravite = '';

    public string $selectedStatut = '';

    protected $queryString = ['search', 'selectedGravite', 'selectedStatut'];

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function updatingSelectedGravite(): void
    {
        $this->resetPage();
    }

    public function updatingSelectedStatut(): void
    {
        $this->resetPage();
    }

    public function filter(): void
    {
        $this->resetPage();
    }

    #[On('anomalie-saved')]
    public function refreshList(): void
    {
    }

    public function delete($id): void
    {
        $anomalie = Anomalie::findOrFail($id);
        $anomalie->delete();

        $this->dispatch('notify', type: 'success', message: 'Anomalie supprimée avec succès.');
    }

    public function render()
    {
        $query = Anomalie::query()->with(['mission', 'controle']);

        if ($this->search) {
            $query->where(function ($q) {
                $q->where('description', 'like', '%' . $this->search . '%');
            });
        }

        if ($this->selectedGravite) {
            $query->where('gravite', $this->selectedGravite);
        }

        if ($this->selectedStatut) {
            $query->where('statut', $this->selectedStatut);
        }

        $anomalies = $query->orderBy('date_detection', 'desc')->paginate(10);

        return view('livewire.audit.anomalie-list', compact('anomalies'))
            ->layout('layouts.erp');
    }
}