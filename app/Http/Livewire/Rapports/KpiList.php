<?php

namespace App\Http\Livewire\Rapports;

use App\Domain\Core\Models\Kpi;
use Livewire\Attributes\Computed;
use Livewire\Attributes\On;
use Livewire\Component;
use Livewire\WithPagination;

class KpiList extends Component
{
    use WithPagination;

    public string $search = '';

    public string $selectedModule = '';

    protected $queryString = ['search', 'selectedModule'];

    #[Computed]
    public function modules()
    {
        return Kpi::select('module')->distinct()->orderBy('module')->pluck('module');
    }

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function updatingSelectedModule(): void
    {
        $this->resetPage();
    }

    #[On('kpi-saved')]
    public function refreshList(): void
    {
    }

    public function delete($id): void
    {
        $kpi = Kpi::findOrFail($id);
        $kpi->valeurs()->delete();
        $kpi->delete();

        $this->dispatch('notify', type: 'success', message: 'KPI supprimé avec succès.');
    }

    public function render()
    {
        $query = Kpi::query()->with('valeurs');

        if ($this->search) {
            $query->where(function ($q) {
                $q->where('nom', 'like', '%' . $this->search . '%')
                  ->orWhere('description', 'like', '%' . $this->search . '%');
            });
        }

        if ($this->selectedModule) {
            $query->where('module', $this->selectedModule);
        }

        $kpis = $query->orderBy('nom')->paginate(10);

        return view('livewire.rapports.kpi-list', compact('kpis'))
            ->layout('layouts.erp');
    }
}
