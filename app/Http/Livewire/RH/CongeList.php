<?php

namespace App\Http\Livewire\RH;

use App\Domain\RH\Models\Conge;
use App\Domain\RH\Models\TypeConge;
use Livewire\Attributes\Computed;
use Livewire\Attributes\On;
use Livewire\Component;
use Livewire\WithPagination;

class CongeList extends Component
{
    use WithPagination;

    public string $search = '';
    public string $selectedStatut = '';
    public string $selectedTypeConge = '';

    protected $queryString = ['search', 'selectedStatut', 'selectedTypeConge'];

    #[Computed]
    public function typesConge()
    {
        return TypeConge::orderBy('nom')->get();
    }

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function updatingSelectedStatut(): void
    {
        $this->resetPage();
    }

    public function updatingSelectedTypeConge(): void
    {
        $this->resetPage();
    }

    #[On('congeSaved')]
    public function refreshList(): void
    {
        $this->resetPage();
    }

    public function delete($id): void
    {
        $conge = Conge::findOrFail($id);
        $conge->delete();
        $this->dispatch('notify', type: 'success', message: 'Congé supprimé avec succès.');
    }

    public function render()
    {
        $query = Conge::with(['employe', 'typeConge'])
            ->when($this->search, fn($q) => $q->whereHas('employe', fn($q) => $q->where('nom', 'like', '%' . $this->search . '%')->orWhere('prenom', 'like', '%' . $this->search . '%')))
            ->when($this->selectedStatut, fn($q) => $q->where('statut', $this->selectedStatut))
            ->when($this->selectedTypeConge, fn($q) => $q->where('type_conge_id', $this->selectedTypeConge))
            ->orderBy('created_at', 'desc');

        $conges = $query->paginate(10);

        return view('livewire.rh.conge-list', compact('conges'))
            ->layout('layouts.erp');
    }
}
