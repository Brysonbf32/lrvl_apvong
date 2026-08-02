<?php

namespace App\Http\Livewire\Audit;

use App\Domain\Audit\Models\Recommandation;
use Livewire\Attributes\On;
use Livewire\Component;
use Livewire\WithPagination;

class RecommandationList extends Component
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

    #[On('recommandation-saved')]
    public function refreshList(): void
    {
    }

    public function delete($id): void
    {
        $recommandation = Recommandation::findOrFail($id);
        $recommandation->delete();

        $this->dispatch('notify', type: 'success', message: 'Recommandation supprimée avec succès.');
    }

    public function render()
    {
        $query = Recommandation::query()->with(['mission', 'anomalie', 'responsable']);

        if ($this->search) {
            $query->where(function ($q) {
                $q->where('description', 'like', '%' . $this->search . '%');
            });
        }

        if ($this->selectedStatut) {
            $query->where('statut', $this->selectedStatut);
        }

        $recommandations = $query->orderBy('created_at', 'desc')->paginate(10);

        return view('livewire.audit.recommandation-list', compact('recommandations'))
            ->layout('layouts.erp');
    }
}