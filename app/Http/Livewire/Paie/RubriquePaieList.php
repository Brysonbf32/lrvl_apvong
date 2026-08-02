<?php

namespace App\Http\Livewire\Paie;

use App\Domain\Paie\Models\RubriquePaie;
use Livewire\Attributes\On;
use Livewire\Component;
use Livewire\WithPagination;

class RubriquePaieList extends Component
{
    use WithPagination;

    public string $search = '';

    public string $selectedType = '';

    public ?bool $filterActive = null;

    protected $queryString = ['search', 'selectedType', 'filterActive'];

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function updatingSelectedType(): void
    {
        $this->resetPage();
    }

    public function updatingFilterActive(): void
    {
        $this->resetPage();
    }

    public function filter(): void
    {
        $this->resetPage();
    }

    #[On('rubrique-paie-saved')]
    public function refreshList(): void
    {
    }

    public function delete($id): void
    {
        $rubrique = RubriquePaie::findOrFail($id);
        $rubrique->delete();

        $this->dispatch('notify', type: 'success', message: 'Rubrique supprimée avec succès.');
    }

    public function render()
    {
        $query = RubriquePaie::query();

        if ($this->search) {
            $query->where(function ($q) {
                $q->where('code', 'like', '%' . $this->search . '%')
                  ->orWhere('libelle', 'like', '%' . $this->search . '%');
            });
        }

        if ($this->selectedType) {
            $query->where('type_rubrique', $this->selectedType);
        }

        if ($this->filterActive !== null) {
            $query->where('is_active', $this->filterActive);
        }

        $rubriques = $query->orderBy('code')->paginate(10);

        return view('livewire.paie.rubrique-paie-list', compact('rubriques'))
            ->layout('layouts.erp');
    }
}
