<?php

namespace App\Http\Livewire\Audit;

use App\Domain\Audit\Models\MissionAudit;
use Livewire\Attributes\On;
use Livewire\Component;
use Livewire\WithPagination;

class MissionAuditList extends Component
{
    use WithPagination;

    public string $search = '';

    public string $selectedStatut = '';

    protected $queryString = ['search', 'selectedStatut'];

    public function updatingSearch(): void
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

    #[On('mission-saved')]
    public function refreshList(): void
    {
    }

    public function delete($id): void
    {
        $mission = MissionAudit::findOrFail($id);
        $mission->delete();

        $this->dispatch('notify', type: 'success', message: 'Mission supprimée avec succès.');
    }

    public function render()
    {
        $query = MissionAudit::query()->with('auditeur');

        if ($this->search) {
            $query->where(function ($q) {
                $q->where('titre', 'like', '%' . $this->search . '%')
                  ->orWhere('type_mission', 'like', '%' . $this->search . '%')
                  ->orWhere('perimetre', 'like', '%' . $this->search . '%');
            });
        }

        if ($this->selectedStatut) {
            $query->where('statut', $this->selectedStatut);
        }

        $missions = $query->orderBy('date_debut', 'desc')->paginate(10);

        return view('livewire.audit.mission-audit-list', compact('missions'))
            ->layout('layouts.erp');
    }
}