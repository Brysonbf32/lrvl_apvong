<?php

namespace App\Http\Livewire\RH;

use App\Domain\RH\Models\Presence;
use Livewire\Attributes\On;
use Livewire\Component;
use Livewire\WithPagination;

class PresenceList extends Component
{
    use WithPagination;

    public string $search = '';
    public string $selectedStatut = '';
    public string $selectedDate = '';

    protected $queryString = ['search', 'selectedStatut', 'selectedDate'];

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function updatingSelectedStatut(): void
    {
        $this->resetPage();
    }

    public function updatingSelectedDate(): void
    {
        $this->resetPage();
    }

    #[On('presenceSaved')]
    public function refreshList(): void
    {
        $this->resetPage();
    }

    public function delete($id): void
    {
        $presence = Presence::findOrFail($id);
        $presence->delete();
        $this->dispatch('notify', type: 'success', message: 'Présence supprimée avec succès.');
    }

    public function render()
    {
        $query = Presence::with(['employe'])
            ->when($this->search, fn($q) => $q->whereHas('employe', fn($q) => $q->where('nom', 'like', '%' . $this->search . '%')->orWhere('prenom', 'like', '%' . $this->search . '%')))
            ->when($this->selectedStatut, fn($q) => $q->where('statut', $this->selectedStatut))
            ->when($this->selectedDate, fn($q) => $q->whereDate('date_jour', $this->selectedDate))
            ->orderBy('date_jour', 'desc');

        $presences = $query->paginate(10);

        return view('livewire.rh.presence-list', compact('presences'))
            ->layout('layouts.erp');
    }
}
