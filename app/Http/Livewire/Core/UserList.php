<?php

namespace App\Http\Livewire\Core;

use App\Models\User;
use Livewire\Attributes\On;
use Livewire\Component;
use Livewire\WithPagination;
use Spatie\Permission\Models\Role;

class UserList extends Component
{
    use WithPagination;

    public string $search = '';

    public string $selectedRole = '';

    public string $selectedStatut = '';

    protected $queryString = ['search', 'selectedRole', 'selectedStatut'];

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function updatingSelectedRole(): void
    {
        $this->resetPage();
    }

    public function updatingSelectedStatut(): void
    {
        $this->resetPage();
    }

    #[On('user-saved')]
    public function refreshList(): void
    {
    }

    public function delete($id): void
    {
        $user = User::findOrFail($id);
        if ($user->id === auth()->id()) {
            $this->dispatch('notify', type: 'error', message: 'Vous ne pouvez pas supprimer votre propre compte.');
            return;
        }
        $user->delete();
        $this->dispatch('notify', type: 'success', message: 'Utilisateur supprimé avec succès.');
    }

    public function render()
    {
        $query = User::query()->with('roles');

        if ($this->search) {
            $query->where(function ($q) {
                $q->where('nom', 'like', '%' . $this->search . '%')
                  ->orWhere('prenom', 'like', '%' . $this->search . '%')
                  ->orWhere('email', 'like', '%' . $this->search . '%')
                  ->orWhere('matricule', 'like', '%' . $this->search . '%');
            });
        }

        if ($this->selectedRole) {
            $query->role($this->selectedRole);
        }

        if ($this->selectedStatut) {
            $query->where('statut', $this->selectedStatut);
        }

        $users = $query->orderBy('created_at', 'desc')->paginate(10);
        $roles = Role::orderBy('name')->get();

        return view('livewire.core.user-list', compact('users', 'roles'))
            ->layout('layouts.erp');
    }
}
