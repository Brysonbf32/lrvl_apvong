<?php

namespace App\Http\Livewire\RH;

use App\Domain\RH\Models\EmployeRepartition;
use App\Services\AuditService;
use Livewire\Attributes\On;
use Livewire\Component;
use Livewire\WithPagination;

class RepartitionList extends Component
{
    use WithPagination;

    public string $search = '';

    public string $selectedFinancement = '';

    public int $total = 0;

    public int $totalPourcentage = 0;

    protected $queryString = ['search', 'selectedFinancement'];

    public function mount(): void
    {
        $this->loadStats();
    }

    public function loadStats(): void
    {
        $this->total = EmployeRepartition::count();
        $this->totalPourcentage = (int) round(EmployeRepartition::sum('pourcentage'));
    }

    #[On('repartitionSaved')]
    public function refreshList(): void
    {
        $this->resetPage();
        $this->loadStats();
    }

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function updatingSelectedFinancement(): void
    {
        $this->resetPage();
    }

    public function delete($id): void
    {
        $repartition = EmployeRepartition::findOrFail($id);
        app(AuditService::class)->logDelete($repartition);
        $repartition->delete();
        $this->loadStats();
        $this->dispatch('notify', type: 'success', message: 'Répartition supprimée avec succès.');
    }

    public function render()
    {
        $query = EmployeRepartition::with(['employe', 'financement'])
            ->when($this->search, fn ($q) => $q->whereHas('employe', fn ($q) => $q->where('nom', 'like', '%'.$this->search.'%')->orWhere('prenom', 'like', '%'.$this->search.'%')))
            ->when($this->selectedFinancement, fn ($q) => $q->where('financement_id', $this->selectedFinancement))
            ->orderByDesc('date_debut');

        $repartitions = $query->paginate(10);
        $financements = \App\Domain\Tresorerie\Models\Financement::orderBy('intitule')->get();

        return view('livewire.rh.repartition-list', compact('repartitions', 'financements'))
            ->layout('layouts.erp');
    }
}
