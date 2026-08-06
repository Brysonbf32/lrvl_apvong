<?php

namespace App\Http\Livewire\Comptabilite;

use App\Domain\Comptabilite\Models\DeclarationTva;
use Livewire\Attributes\On;
use Livewire\Component;
use Livewire\WithPagination;

class DeclarationTvaList extends Component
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

    #[On('declaration-tva-saved')]
    public function refreshList(): void
    {
    }

    public function cancel(int $id): void
    {
        abort_unless(auth()->user()?->can('compabilite.tva.declarer'), 403);

        $declaration = $this->query()->findOrFail($id);
        if ($declaration->statut === 'ANNULE') {
            $this->dispatch('notify', type: 'error', message: 'Cette déclaration est déjà annulée.');
            return;
        }

        $declaration->update(['statut' => 'ANNULE']);

        $this->dispatch('notify', type: 'success', message: 'Déclaration TVA annulée. Son historique est conservé.');
    }

    public function render()
    {
        $query = $this->query();

        if ($this->search) {
            $query->where(function ($q) {
                $q->where('periode', 'like', '%' . $this->search . '%');
            });
        }

        if ($this->selectedStatut) {
            $query->where('statut', $this->selectedStatut);
        }

        $declarations = $query->orderBy('date_declaration', 'desc')->paginate(10);

        return view('livewire.comptabilite.declaration-tva-list', compact('declarations'))
            ->layout('layouts.erp');
    }

    public function canDeclarer(): bool
    {
        return auth()->user()?->can('compabilite.tva.declarer') ?? false;
    }

    private function query(): \Illuminate\Database\Eloquent\Builder
    {
        $user = auth()->user();

        abort_unless($user?->can('compabilite.tva.lister') && $user->entite_id, 403);

        return DeclarationTva::query()->where('entite_id', $user->entite_id);
    }
}
