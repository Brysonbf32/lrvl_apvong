<?php

namespace App\Http\Livewire\Core;

use App\Models\User;
use App\Services\ReferenceGeneratorService;
use Livewire\Attributes\Computed;
use Livewire\Attributes\On;
use Livewire\Component;
use Spatie\Permission\Models\Role;

class UserForm extends Component
{
    public ?int $user_id = null;

    public string $matricule = '';

    public string $nom = '';

    public string $prenom = '';

    public string $email = '';

    public string $telephone = '';

    public string $password = '';

    public string $password_confirmation = '';

    public string $statut = 'ACTIF';

    public array $selectedRoles = [];

    public bool $showModal = false;

    protected function rules(): array
    {
        $rules = [
            'matricule' => 'required|string|max:50',
            'nom' => 'required|string|max:100',
            'prenom' => 'required|string|max:100',
            'email' => 'required|email|max:255|unique:users,email,'.($this->user_id ?? 'NULL'),
            'telephone' => 'nullable|string|max:20',
            'statut' => 'required|string|in:ACTIF,INACTIF,SUSPENDU',
            'selectedRoles' => 'required|array|min:1',
        ];

        if (! $this->user_id) {
            $rules['password'] = 'required|string|min:8|confirmed';
            $rules['password_confirmation'] = 'required|string';
        } else {
            $rules['password'] = 'nullable|string|min:8|confirmed';
        }

        return $rules;
    }

    #[Computed(persist: false)]
    public function prochainMatricule(): string
    {
        return app(ReferenceGeneratorService::class)->preview('utilisateur');
    }

    #[On('openCreateUser')]
    public function openCreate(): void
    {
        $this->resetForm();
        $this->matricule = $this->prochainMatricule;
        $this->showModal = true;
    }

    #[On('openEditUser')]
    public function openEdit($id): void
    {
        $user = User::with('roles')->findOrFail($id);
        $this->user_id = $user->id;
        $this->matricule = $user->matricule ?? '';
        $this->nom = $user->nom;
        $this->prenom = $user->prenom;
        $this->email = $user->email;
        $this->telephone = $user->telephone ?? '';
        $this->statut = $user->statut ?? 'ACTIF';
        $this->selectedRoles = $user->roles->pluck('name')->toArray();
        $this->password = '';
        $this->password_confirmation = '';
        $this->resetErrorBag();
        $this->showModal = true;
    }

    public function resetForm(): void
    {
        $this->user_id = null;
        $this->matricule = '';
        $this->nom = '';
        $this->prenom = '';
        $this->email = '';
        $this->telephone = '';
        $this->password = '';
        $this->password_confirmation = '';
        $this->statut = 'ACTIF';
        $this->selectedRoles = [];
        $this->resetErrorBag();
    }

    public function save(): void
    {
        $this->validate();

        $data = [
            'matricule' => $this->matricule,
            'nom' => $this->nom,
            'prenom' => $this->prenom,
            'email' => $this->email,
            'telephone' => $this->telephone ?: null,
            'statut' => $this->statut,
            'entite_id' => auth()->user()?->entite_id ?? 1,
        ];

        if ($this->password) {
            $data['password'] = bcrypt($this->password);
        }

        if ($this->user_id) {
            $user = User::findOrFail($this->user_id);
            $user->update($data);
            $user->syncRoles($this->selectedRoles);
            $message = 'Utilisateur mis à jour avec succès.';
        } else {
            $data['password'] = bcrypt($this->password ?: 'password');
            $user = User::create($data);
            $user->assignRole($this->selectedRoles);
            $message = 'Utilisateur créé avec succès.';
        }

        $this->showModal = false;
        $this->dispatch('user-saved');
        $this->dispatch('notify', type: 'success', message: $message);
    }

    public function render()
    {
        return view('livewire.core.user-form', [
            'roles' => Role::orderBy('niveau_hierarchique', 'desc')->get(),
        ]);
    }
}
