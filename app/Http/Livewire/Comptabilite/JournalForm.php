<?php

namespace App\Http\Livewire\Comptabilite;

use App\Domain\Comptabilite\Models\Journal;
use App\Services\ReferenceGeneratorService;
use Illuminate\Validation\Rule;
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
        'libelle' => 'required|string|max:200',
        'type_journal' => 'required|string|max:50',
    ];

    #[On('openCreateJournal')]
    public function openCreate(): void
    {
        abort_unless(auth()->user()?->can('compabilite.journal.creer') && auth()->user()->entite_id, 403);

        $this->resetForm();
        // Code généré automatiquement par le service centralisé.
        $this->code = app(ReferenceGeneratorService::class)->preview('journal');
        $this->showModal = true;
    }

    #[On('openEditJournal')]
    public function openEdit($id): void
    {
        abort_unless(auth()->user()?->can('compabilite.journal.modifier') && auth()->user()->entite_id, 403);

        $journal = Journal::where('entite_id', auth()->user()->entite_id)->findOrFail($id);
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
        $user = auth()->user();
        abort_unless($user?->can($this->journal_id ? 'compabilite.journal.modifier' : 'compabilite.journal.creer') && $user->entite_id, 403);

        // Le code est toujours généré par le service (jamais saisi). Au
        // ré-édition, on exclut le record courant de la contrainte d'unicité.
        $this->validate([
            'code' => [
                'required',
                'string',
                'max:20',
                Rule::unique('journaux', 'code')
                    ->where('entite_id', $user->entite_id)
                    ->ignore($this->journal_id),
            ],
            'libelle' => 'required|string|max:200',
            'type_journal' => 'required|string|max:50',
        ]);

        $data = [
            'code' => $this->code,
            'libelle' => $this->libelle,
            'type_journal' => $this->type_journal,
            'entite_id' => $user->entite_id,
        ];

        if ($this->journal_id) {
            $journal = Journal::where('entite_id', $user->entite_id)->findOrFail($this->journal_id);
            $journal->update($data);
            $message = 'Journal mis à jour avec succès.';
        } else {
            // La référence est générée transactionnellement et de façon unique
            // par le service centralisé, insensible à la saisie utilisateur.
            $data['code'] = app(ReferenceGeneratorService::class)->next('journal');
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
