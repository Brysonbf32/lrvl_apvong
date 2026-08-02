<?php

namespace App\Http\Livewire\Immobilisations;

use App\Domain\Immobilisations\Models\Cession;
use App\Domain\Immobilisations\Models\Immobilisation;
use Livewire\Attributes\On;
use Livewire\Component;
use Livewire\WithPagination;

class CessionList extends Component
{
    use WithPagination;

    public string $search = '';

    public string $selectedImmobilisation = '';

    protected $queryString = ['search', 'selectedImmobilisation'];

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function updatingSelectedImmobilisation(): void
    {
        $this->resetPage();
    }

    public function filter(): void
    {
        $this->resetPage();
    }

    #[On('cession-saved')]
    public function refreshList(): void
    {
    }

    public function delete($id): void
    {
        $cession = Cession::findOrFail($id);
        $cession->delete();

        $this->dispatch('notify', type: 'success', message: 'Cession supprimée avec succès.');
    }

    public function render()
    {
        $query = Cession::query()->with(['immobilisation', 'validePar']);

        if ($this->search) {
            $query->where(function ($q) {
                $q->whereHas('immobilisation', function ($q) {
                    $q->where('designation', 'like', '%' . $this->search . '%');
                })->orWhere('motif', 'like', '%' . $this->search . '%')
                  ->orWhere('acquereur', 'like', '%' . $this->search . '%');
            });
        }

        if ($this->selectedImmobilisation) {
            $query->where('immobilisation_id', $this->selectedImmobilisation);
        }

        $cessions = $query->orderBy('created_at', 'desc')->paginate(10);
        $immobilisations = Immobilisation::orderBy('designation')->get();

        return view('livewire.immobilisations.cession-list', compact('cessions', 'immobilisations'))
            ->layout('layouts.erp');
    }
}
