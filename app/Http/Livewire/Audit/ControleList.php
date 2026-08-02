<?php

namespace App\Http\Livewire\Audit;

use App\Domain\Audit\Models\Controle;
use Livewire\Attributes\On;
use Livewire\Component;
use Livewire\WithPagination;

class ControleList extends Component
{
    use WithPagination;

    public string $search = '';

    protected $queryString = ['search'];

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function filter(): void
    {
        $this->resetPage();
    }

    #[On('controle-saved')]
    public function refreshList(): void
    {
    }

    public function delete($id): void
    {
        $controle = Controle::findOrFail($id);
        $controle->delete();

        $this->dispatch('notify', type: 'success', message: 'Contrôle supprimé avec succès.');
    }

    public function render()
    {
        $query = Controle::query()->with(['mission', 'controleur']);

        if ($this->search) {
            $query->where(function ($q) {
                $q->where('description', 'like', '%' . $this->search . '%')
                  ->orWhere('resultat', 'like', '%' . $this->search . '%');
            });
        }

        $controles = $query->orderBy('date_controle', 'desc')->paginate(10);

        return view('livewire.audit.controle-list', compact('controles'))
            ->layout('layouts.erp');
    }
}