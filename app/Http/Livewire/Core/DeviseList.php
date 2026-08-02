<?php

namespace App\Http\Livewire\Core;

use App\Domain\Core\Models\Devise;
use Livewire\Attributes\On;
use Livewire\Component;
use Livewire\WithPagination;

class DeviseList extends Component
{
    use WithPagination;

    public string $search = '';

    protected $queryString = ['search'];

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    #[On('devise-saved')]
    public function refreshList(): void
    {
    }

    public function delete($id): void
    {
        $devise = Devise::findOrFail($id);
        $devise->delete();

        $this->dispatch('notify', type: 'success', message: 'Devise supprimée avec succès.');
    }

    public function render()
    {
        $query = Devise::query();

        if ($this->search) {
            $query->where(function ($q) {
                $q->where('code', 'like', '%' . $this->search . '%')
                  ->orWhere('nom', 'like', '%' . $this->search . '%');
            });
        }

        $devises = $query->orderBy('code')->paginate(10);

        return view('livewire.core.devise-list', compact('devises'))
            ->layout('layouts.erp');
    }
}
