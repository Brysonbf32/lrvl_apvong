<?php

namespace App\Http\Livewire\Comptabilite;

use App\Domain\Comptabilite\Models\Journal;
use Livewire\Attributes\On;
use Livewire\Component;

class JournalForm extends Component
{
    public ?int $journal_id = null;

    public string $code = '';

    public string $libelle = '';

    public string $type_journal = '';

    public bool $showModal = false;

    protected $rules = [
        'code' => 'required|string|max:20',
        'libelle' => 'required|string|max:200',
        'type_journal' => 'required|string|max:50',
    ];

    #[On('openCreateJournal')]
    public function openCreate(): void
    {
        $this->resetForm();
        $this->showModal = true;
    }

    #[On('openEditJournal')]
    public function openEdit($id): void
    {
        $journal = Journal::findOrFail($id);
        $this->journal_id = $journal->id;
        $this->code = $journal->code;
        $this->libelle = $journal->libelle;
        $this->type_journal = $journal->type_journal;
        $this->resetErrorBag();
        $this->showModal = true;
    }

    public function resetForm(): void
    {
        $this->journal_id = null;
        $this->code = '';
        $this->libelle = '';
        $this->type_journal = '';
        $this->resetErrorBag();
    }

    public function save(): void
    {
        $this->validate();

        $data = [
            'code' => $this->code,
            'libelle' => $this->libelle,
            'type_journal' => $this->type_journal,
            'entite_id' => auth()->user()?->entite_id ?? 1,
        ];

        if ($this->journal_id) {
            $journal = Journal::findOrFail($this->journal_id);
            $journal->update($data);
            $message = 'Journal mis à jour avec succès.';
        } else {
            Journal::create($data);
            $message = 'Journal créé avec succès.';
        }

        $this->showModal = false;
        $this->dispatch('journal-saved');
        $this->dispatch('notify', type: 'success', message: $message);
    }

    public function render()
    {
        return view('livewire.comptabilite.journal-form');
    }
}
