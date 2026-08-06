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

    public function archive(int $id): void
    {
        abort_unless(auth()->user()?->can('compabilite.journal.modifier'), 403);

        $journal = $this->query()->findOrFail($id);
        $journal->update(['statut' => 'archive']);

        $this->dispatch('notify', type: 'success', message: 'Journal archivé avec succès. Les écritures historiques sont conservées.');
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

        if ($this->selectedType) {
            $query->where('type_journal', $this->selectedType);
        }

        $journaux = $query->orderBy('code')->paginate(10);

        return view('livewire.comptabilite.journal-list', compact('journaux'))
            ->layout('layouts.erp');
    }

    private function query(): \Illuminate\Database\Eloquent\Builder
    {
        $user = auth()->user();

        abort_unless($user?->can('compabilite.journal.lister') && $user->entite_id, 403);

        return Journal::query()->where('entite_id', $user->entite_id);
    }
}
