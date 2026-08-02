<?php

namespace App\Http\Livewire\Core;

use App\Domain\Core\Models\Entite;
use Livewire\Attributes\On;
use Livewire\Component;
use Livewire\WithPagination;

class EntiteList extends Component
{
    use WithPagination;

    public string $search = '';

    protected $queryString = ['search'];

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    #[On('entite-saved')]
    public function refreshList(): void
    {
    }

    public function delete($id): void
    {
        $entite = Entite::findOrFail($id);
        $entite->delete();

        $this->dispatch('notify', type: 'success', message: 'Entité supprimée avec succès.');
    }

    public function render()
    {
        $query = Entite::query()->with('devise');

        if ($this->search) {
            $query->where(function ($q) {
                $q->where('code', 'like', '%' . $this->search . '%')
                  ->orWhere('nom', 'like', '%' . $this->search . '%')
                  ->orWhere('pays', 'like', '%' . $this->search . '%');
            });
        }

        $entites = $query->orderBy('code')->paginate(10);

        return view('livewire.core.entite-list', compact('entites'))
            ->layout('layouts.erp');
    }
}
