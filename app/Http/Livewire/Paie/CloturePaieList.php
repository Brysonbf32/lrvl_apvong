<?php

namespace App\Http\Livewire\Paie;

use App\Domain\Paie\Models\CloturePaie;
use Livewire\Attributes\On;
use Livewire\Component;
use Livewire\WithPagination;

class CloturePaieList extends Component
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

    #[On('cloture-paie-saved')]
    public function refreshList(): void
    {
    }

    public function delete($id): void
    {
        $cloture = CloturePaie::findOrFail($id);
        $cloture->delete();

        $this->dispatch('notify', type: 'success', message: 'Clôture supprimée avec succès.');
    }

    public function render()
    {
        $query = CloturePaie::query()->with('cloturePar');

        if ($this->search) {
            $query->where('periode', 'like', '%' . $this->search . '%');
        }

        if ($this->selectedStatut) {
            $query->where('statut', $this->selectedStatut);
        }

        $clotures = $query->orderByDesc('id')->paginate(10);

        return view('livewire.paie.cloture-paie-list', compact('clotures'))
            ->layout('layouts.erp');
    }
}
