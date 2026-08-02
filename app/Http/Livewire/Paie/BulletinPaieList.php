<?php

namespace App\Http\Livewire\Paie;

use App\Domain\Paie\Models\BulletinPaie;
use Livewire\Attributes\On;
use Livewire\Component;
use Livewire\WithPagination;

class BulletinPaieList extends Component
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

    #[On('bulletin-paie-saved')]
    public function refreshList(): void
    {
    }

    public function delete($id): void
    {
        $bulletin = BulletinPaie::findOrFail($id);
        $bulletin->delete();

        $this->dispatch('notify', type: 'success', message: 'Bulletin supprimé avec succès.');
    }

    public function render()
    {
        $query = BulletinPaie::query()->with('employe');

        if ($this->search) {
            $query->where(function ($q) {
                $q->where('periode', 'like', '%' . $this->search . '%')
                  ->orWhereHas('employe', function ($eq) {
                      $eq->where('nom', 'like', '%' . $this->search . '%')
                         ->orWhere('prenom', 'like', '%' . $this->search . '%');
                  });
            });
        }

        if ($this->selectedStatut) {
            $query->where('statut', $this->selectedStatut);
        }

        $bulletins = $query->orderByDesc('id')->paginate(10);

        return view('livewire.paie.bulletin-paie-list', compact('bulletins'))
            ->layout('layouts.erp');
    }
}
