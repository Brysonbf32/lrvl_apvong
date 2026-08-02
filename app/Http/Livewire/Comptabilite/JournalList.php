<?php

namespace App\Http\Livewire\Comptabilite;

use App\Domain\Comptabilite\Models\Journal;
use Livewire\Attributes\On;
use Livewire\Component;
use Livewire\WithPagination;

class JournalList extends Component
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

    #[On('journal-saved')]
    public function refreshList(): void
    {
    }

    public function delete($id): void
    {
        $journal = Journal::findOrFail($id);
        $journal->delete();

        $this->dispatch('notify', type: 'success', message: 'Journal supprimé avec succès.');
    }

    public function render()
    {
        $query = Journal::query();

        if ($this->search) {
            $query->where(function ($q) {
                $q->where('code', 'like', '%' . $this->search . '%')
                  ->orWhere('libelle', 'like', '%' . $this->search . '%');
            });
        }

        if ($this->selectedType) {
            $query->where('type_journal', $this->selectedType);
        }

        $journaux = $query->orderBy('code')->paginate(10);

        return view('livewire.comptabilite.journal-list', compact('journaux'))
            ->layout('layouts.erp');
    }
}
