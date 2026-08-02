<?php

namespace App\Http\Livewire\Comptabilite;

use App\Domain\Comptabilite\Models\EcritureComptable;
use App\Domain\Comptabilite\Models\ExerciceComptable;
use App\Domain\Comptabilite\Models\Journal;
use App\Http\Livewire\Traits\WithFinancialValidation;
use Livewire\Attributes\Computed;
use Livewire\Attributes\On;
use Livewire\Component;

class EcritureComptableForm extends Component
{
    use WithFinancialValidation;

    public ?int $ecriture_id = null;

    public string $numero_ecriture = '';

    public string $journal_id = '';

    public string $exercice_id = '';

    public string $date_ecriture = '';

    public string $libelle = '';

    public string $reference_piece = '';

    public string $statut = 'BROUILLON';

    public bool $showModal = false;

    protected $rules = [
        'numero_ecriture' => 'required|string|max:50',
        'journal_id' => 'required|exists:journaux,id',
        'exercice_id' => 'required|exists:exercices_comptables,id',
        'date_ecriture' => 'required|date',
        'libelle' => 'required|string|max:255',
        'reference_piece' => 'nullable|string|max:100',
        'statut' => 'required|string|in:BROUILLON,VALIDE,ANNULE',
    ];

    protected $validationAttributes = [
        'numero_ecriture' => 'numéro d\'écriture',
        'journal_id' => 'journal',
        'exercice_id' => 'exercice',
        'date_ecriture' => 'date d\'écriture',
        'libelle' => 'libellé',
    ];

    #[Computed(persist: false)]
    public function journalActif(): bool
    {
        if (!$this->journal_id) return false;
        $journal = Journal::find($this->journal_id);
        return $journal && $journal->statut === 'actif';
    }

    #[Computed(persist: false)]
    public function periodeOuverte(): bool
    {
        if (!$this->exercice_id || !$this->date_ecriture) return false;
        $exercice = ExerciceComptable::find($this->exercice_id);
        if (!$exercice) return false;
        $date = \Carbon\Carbon::parse($this->date_ecriture);
        return $date->between($exercice->date_debut, $exercice->date_fin);
    }

    #[Computed(persist: false)]
    public function peutSauvegarder(): bool
    {
        if ($this->journal_id && !$this->journalActif) return false;
        if ($this->exercice_id && $this->date_ecriture && !$this->periodeOuverte) return false;
        return true;
    }

    #[Computed(persist: false)]
    public function statutJournal(): ?string
    {
        if (!$this->journal_id) return null;
        return Journal::find($this->journal_id)?->statut;
    }

    #[Computed(persist: false)]
    public function periodeExercice(): ?string
    {
        if (!$this->exercice_id) return null;
        $ex = ExerciceComptable::find($this->exercice_id);
        if (!$ex) return null;
        return $ex->date_debut->format('d/m/Y') . ' - ' . $ex->date_fin->format('d/m/Y');
    }

    #[On('openCreateEcriture')]
    public function openCreate(): void
    {
        $this->resetForm();
        $this->showModal = true;
    }

    #[On('openEditEcriture')]
    public function openEdit($id): void
    {
        $ecriture = EcritureComptable::findOrFail($id);
        $this->ecriture_id = $ecriture->id;
        $this->numero_ecriture = $ecriture->numero_ecriture;
        $this->journal_id = (string) $ecriture->journal_id;
        $this->exercice_id = (string) $ecriture->exercice_id;
        $this->date_ecriture = $ecriture->date_ecriture?->format('Y-m-d') ?? '';
        $this->libelle = $ecriture->libelle;
        $this->reference_piece = $ecriture->reference_piece ?? '';
        $this->statut = $ecriture->statut;
        $this->resetErrorBag();
        $this->showModal = true;
    }

    public function resetForm(): void
    {
        $this->ecriture_id = null;
        $this->numero_ecriture = '';
        $this->journal_id = '';
        $this->exercice_id = '';
        $this->date_ecriture = '';
        $this->libelle = '';
        $this->reference_piece = '';
        $this->statut = 'BROUILLON';
        $this->resetErrorBag();
    }

    public function save(): void
    {
        $this->validate();

        if ($this->journal_id && !$this->journalActif) {
            $this->dispatch('notify', type: 'error', message: 'Le journal sélectionné est inactif.');
            return;
        }

        if ($this->exercice_id && $this->date_ecriture && !$this->periodeOuverte) {
            $this->dispatch('notify', type: 'error', message: 'La date n\'est pas dans la période de l\'exercice sélectionné.');
            return;
        }

        $data = [
            'numero_ecriture' => $this->numero_ecriture,
            'journal_id' => $this->journal_id,
            'exercice_id' => $this->exercice_id,
            'date_ecriture' => $this->date_ecriture,
            'libelle' => $this->libelle,
            'reference_piece' => $this->reference_piece ?: null,
            'statut' => $this->statut,
            'cree_par' => auth()->id(),
        ];

        if ($this->ecriture_id) {
            $ecriture = EcritureComptable::findOrFail($this->ecriture_id);
            $ecriture->update($data);
            $message = 'Écriture mise à jour avec succès.';
        } else {
            EcritureComptable::create($data);
            $message = 'Écriture créée avec succès.';
        }

        $this->showModal = false;
        $this->dispatch('ecriture-saved');
        $this->dispatch('notify', type: 'success', message: $message);
    }

    public function render()
    {
        return view('livewire.comptabilite.ecriture-comptable-form', [
            'journaux' => Journal::orderBy('code')->get(),
            'exercices' => ExerciceComptable::orderBy('annee', 'desc')->get(),
        ]);
    }
}
