<?php

namespace App\Http\Livewire\Comptabilite;

use App\Domain\Comptabilite\Models\PlanComptable;
use Livewire\Attributes\On;
use Livewire\Component;
use Livewire\WithPagination;

class PlanComptableList extends Component
{
    use WithPagination;

    public string $search = '';

    public string $selectedClasse = '';

    public string $selectedType = '';

    protected $queryString = ['search', 'selectedClasse', 'selectedType'];

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function updatingSelectedClasse(): void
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

    #[On('compte-saved')]
    public function refreshList(): void
    {
    }

    public function deactivate(int $id): void
    {
        abort_unless(auth()->user()?->can('compabilite.plan-comptable.modifier'), 403);

        $compte = $this->query()->findOrFail($id);
        $compte->update(['is_active' => false]);

        $this->dispatch('notify', type: 'success', message: 'Compte désactivé avec succès. Les écritures historiques sont conservées.');
    }

    public function render()
    {
        $query = $this->query();

        if ($this->search) {
            $query->where(function ($q) {
                $q->where('code', 'like', '%' . $this->search . '%')
                  ->orWhere('libelle', 'like', '%' . $this->search . '%');
            });
        }

        if ($this->selectedClasse) {
            $query->where('classe', $this->selectedClasse);
        }

        if ($this->selectedType) {
            $query->where('type_compte', $this->selectedType);
        }

        $comptes = $query->orderBy('code')->paginate(10);

        return view('livewire.comptabilite.plan-comptable-list', compact('comptes'))
            ->layout('layouts.erp');
    }

    private function query(): \Illuminate\Database\Eloquent\Builder
    {
        $user = auth()->user();

        abort_unless($user?->can('compabilite.plan-comptable.lister') && $user->entite_id, 403);

        return PlanComptable::query()
            ->with(['compteParent'])
            ->where('entite_id', $user->entite_id);
    }
}
