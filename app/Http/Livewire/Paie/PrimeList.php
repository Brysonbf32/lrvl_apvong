<?php

namespace App\Http\Livewire\Paie;

use App\Domain\Paie\Models\Prime;
use Livewire\Attributes\On;
use Livewire\Component;
use Livewire\WithPagination;

class PrimeList extends Component
{
    use WithPagination;

    public string $search = '';

    public string $selectedType = '';

    protected $queryString = ['search', 'selectedType'];

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function updatingSelectedType(): void
    {
        $this->resetPage();
    }

    public function filter(): void
    {
        $this->resetPage();
    }

    #[On('prime-saved')]
    public function refreshList(): void
    {
    }

    public function delete($id): void
    {
        $prime = Prime::findOrFail($id);
        $prime->delete();

        $this->dispatch('notify', type: 'success', message: 'Prime supprimée avec succès.');
    }

    public function render()
    {
        $query = Prime::query()->with('employe');

        if ($this->search) {
            $query->where(function ($q) {
                $q->where('type_prime', 'like', '%' . $this->search . '%')
                  ->orWhere('motif', 'like', '%' . $this->search . '%')
                  ->orWhere('periode', 'like', '%' . $this->search . '%')
                  ->orWhereHas('employe', function ($eq) {
                      $eq->where('nom', 'like', '%' . $this->search . '%')
                         ->orWhere('prenom', 'like', '%' . $this->search . '%');
                  });
            });
        }

        if ($this->selectedType) {
            $query->where('type_prime', $this->selectedType);
        }

        $primes = $query->orderByDesc('id')->paginate(10);

        return view('livewire.paie.prime-list', compact('primes'))
            ->layout('layouts.erp');
    }
}
