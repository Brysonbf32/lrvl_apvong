<?php

namespace App\Http\Livewire\Comptabilite;

use App\Domain\Comptabilite\Models\EcritureComptable;
use App\Domain\Comptabilite\Models\Journal;
use App\Domain\Comptabilite\Models\LigneEcriture;
use App\Domain\Comptabilite\Models\PlanComptable;
use App\Services\AccountingService;
use App\Services\ReferenceGeneratorService;
use Livewire\Attributes\Computed;
use Livewire\Attributes\On;
use Livewire\Component;

class EcritureComptableForm extends Component
{
    public ?int $ecriture_id = null;

    public string $numero_ecriture = '';

    public string $date_ecriture = '';

    public string $date_originale = '';

    public bool $isBackdating = false;

    public string $motif_backdating = '';

    public string $libelle = '';

    public string $reference_piece = '';

    public array $lignes = [];

    public bool $showModal = false;

    protected $rules = [
        'libelle' => 'required|string|max:255',
        'date_ecriture' => 'required|date',
        'reference_piece' => 'nullable|string|max:100',
        'lignes' => 'required|array|min:2',
        'lignes.*.compte_id' => 'required|exists:plan_comptable,id',
        'lignes.*.libelle' => 'nullable|string|max:255',
        'lignes.*.debit' => 'nullable|numeric|min:0',
        'lignes.*.credit' => 'nullable|numeric|min:0',
    ];

    protected $validationAttributes = [
        'libelle' => 'libellé',
        'date_ecriture' => 'date d\'écriture',
        'lignes' => 'lignes d\'écriture',
        'lignes.*.compte_id' => 'compte comptable',
        'lignes.*.debit' => 'montant débit',
        'lignes.*.credit' => 'montant crédit',
    ];

    public function mount(): void
    {
        $this->date_ecriture = now()->toDateString();
        $this->lignes = [
            $this->newLigne(),
            $this->newLigne(),
        ];
    }

    protected function newLigne(): array
    {
        return [
            'compte_id' => '',
            'libelle' => '',
            'debit' => '',
            'credit' => '',
        ];
    }

    #[Computed(persist: false)]
    public function journalOD(): ?Journal
    {
        return Journal::where('code', 'OD')->where('statut', 'actif')->first();
    }

    #[Computed(persist: false)]
    public function prochaineReference(): string
    {
        $journal = $this->journalOD;
        if (!$journal) {
            return 'ECR-...';
        }

        $exercice = \App\Domain\Comptabilite\Models\ExerciceComptable::where('statut', 'OUVERT')
            ->whereDate('date_debut', '<=', $this->date_ecriture ?: now()->toDateString())
            ->whereDate('date_fin', '>=', $this->date_ecriture ?: now()->toDateString())
            ->first();

        if (!$exercice) {
            return 'ECR-...';
        }

        return app(ReferenceGeneratorService::class)->preview(
            'ecriture_comptable',
            $exercice->id . ':' . $journal->id
        );
    }

    #[Computed(persist: false)]
    public function totalDebit(): float
    {
        return (float) collect($this->lignes)->sum(fn($l) => (float) ($l['debit'] ?? 0));
    }

    #[Computed(persist: false)]
    public function totalCredit(): float
    {
        return (float) collect($this->lignes)->sum(fn($l) => (float) ($l['credit'] ?? 0));
    }

    #[Computed(persist: false)]
    public function equilibre(): bool
    {
        return abs($this->totalDebit - $this->totalCredit) < 0.01 && $this->totalDebit > 0;
    }

    #[Computed(persist: false)]
    public function peutSauvegarder(): bool
    {
        if (!$this->equilibre) {
            return false;
        }
        if ($this->date_ecriture && !$this->periodeOuverte) {
            return false;
        }
        return true;
    }

    #[Computed(persist: false)]
    public function periodeOuverte(): bool
    {
        if (!$this->date_ecriture) {
            return false;
        }
        return \App\Domain\Comptabilite\Models\ExerciceComptable::where('statut', 'OUVERT')
            ->whereDate('date_debut', '<=', $this->date_ecriture)
            ->whereDate('date_fin', '>=', $this->date_ecriture)
            ->exists();
    }

    public function ajouterLigne(): void
    {
        $this->lignes[] = $this->newLigne();
    }

    public function supprimerLigne(int $index): void
    {
        if (count($this->lignes) <= 1) {
            return;
        }
        unset($this->lignes[$index]);
        $this->lignes = array_values($this->lignes);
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
        $ecriture = EcritureComptable::with('lignes')->findOrFail($id);

        if ($ecriture->statut === 'COMPTABILISE' || $ecriture->statut === 'ANNULE') {
            $this->dispatch('notify', type: 'error', message: 'Une écriture comptabilisée ou annulée ne peut pas être modifiée.');
            return;
        }

        $this->ecriture_id = $ecriture->id;
        $this->numero_ecriture = $ecriture->numero_ecriture;
        $this->date_originale = $ecriture->date_ecriture?->format('Y-m-d') ?? now()->toDateString();
        $this->date_ecriture = $this->date_originale;
        $this->isBackdating = false;
        $this->motif_backdating = '';
        $this->libelle = $ecriture->libelle;
        $this->reference_piece = $ecriture->reference_piece ?? '';
        $this->lignes = $ecriture->lignes->map(fn($l) => [
            'compte_id' => (string) $l->compte_id,
            'libelle' => $l->libelle,
            'debit' => (string) $l->debit,
            'credit' => (string) $l->credit,
        ])->toArray();

        $this->resetErrorBag();
        $this->showModal = true;
    }

    public function resetForm(): void
    {
        $this->ecriture_id = null;
        $this->numero_ecriture = '';
        $this->date_ecriture = now()->toDateString();
        $this->date_originale = '';
        $this->isBackdating = false;
        $this->motif_backdating = '';
        $this->libelle = '';
        $this->reference_piece = '';
        $this->lignes = [
            $this->newLigne(),
            $this->newLigne(),
        ];
        $this->resetErrorBag();
    }

    /**
     * Permission requise pour modifier une date d'écriture (saisie rétroactive).
     * Sans cette permission, la date reste figée sur la date serveur.
     */
    #[Computed(persist: false)]
    public function peutBackdater(): bool
    {
        return auth()->user()?->can('compabilite.ecriture.backdater') ?? false;
    }

    public function updatedDateEcriture($value): void
    {
        $aujourdhui = now()->toDateString();

        if (!$value || $value === $aujourdhui) {
            $this->isBackdating = false;
            return;
        }

        // Toute date différente d'aujourd'hui = saisie rétroactive (backdating).
        if (!$this->peutBackdater) {
            $this->date_ecriture = $aujourdhui;
            $this->isBackdating = false;
            $this->dispatch('notify', type: 'error', message: 'Modification de la date refusée : vous n\'avez pas la permission de saisir une écriture rétroactive.');
            return;
        }

        $this->isBackdating = true;
    }

    public function save(): void
    {
        // Un backdating (date ≠ aujourd'hui) exige un motif justificatif.
        if ($this->isBackdating && !trim((string) $this->motif_backdating)) {
            $this->addError('motif_backdating', 'Un motif est obligatoire pour une saisie d\'écriture rétroactive.');
            return;
        }

        $this->validate();

        if (!$this->equilibre) {
            $this->addError('lignes', 'Le total des débits doit être égal au total des crédits.');
            return;
        }

        $journal = $this->journalOD;
        if (!$journal) {
            $this->dispatch('notify', type: 'error', message: 'Le journal des opérations diverses (OD) est introuvable ou inactif.');
            return;
        }

        $lignes = array_map(fn($l) => [
            'compte_id' => (int) $l['compte_id'],
            'libelle' => $l['libelle'] ?: $this->libelle,
            'debit' => (float) ($l['debit'] ?? 0),
            'credit' => (float) ($l['credit'] ?? 0),
        ], $this->lignes);

        try {
            $service = app(AccountingService::class);

            if ($this->ecriture_id) {
                $ecriture = EcritureComptable::findOrFail($this->ecriture_id);
                $ecriture->update([
                    'date_ecriture' => $this->date_ecriture,
                    'date_comptable' => $this->date_ecriture,
                    'libelle' => $this->libelle,
                    'reference_piece' => $this->reference_piece ?: null,
                    'module_source' => 'OD',
                    'updated_by' => auth()->id(),
                    'montant_total' => $this->totalDebit,
                ]);
                LigneEcriture::where('ecriture_id', $ecriture->id)->delete();
                foreach ($lignes as $i => $ligne) {
                    LigneEcriture::create($ligne + [
                        'ecriture_id' => $ecriture->id,
                        'devise_id' => \App\Domain\Core\Models\Devise::where('code', 'USD')->value('id'),
                        'ordre' => $i + 1,
                    ]);
                }
                $message = 'Écriture mise à jour avec succès.';
            } else {
                $ecriture = $service->createEntry([
                    'journal_id' => $journal->id,
                    'date' => $this->date_ecriture,
                    'date_comptable' => $this->date_ecriture,
                    'libelle' => $this->libelle,
                    'reference_piece' => $this->reference_piece ?: null,
                    'module_source' => 'OD',
                    'lignes' => $lignes,
                    'statut' => 'BROUILLON',
                ]);
                $message = 'Écriture créée avec succès.';
            }

            // Trace d'audit de la modification de date (backdating) :
            // utilisateur, ancienne date, nouvelle date, motif.
            if ($this->isBackdating && $this->date_originale !== $this->date_ecriture) {
                app(\App\Services\AuditService::class)->logCustom(
                    action: 'DATE_CHANGE',
                    table: 'ecritures_comptables',
                    recordId: $ecriture->id,
                    oldValues: ['date_ecriture' => $this->date_originale],
                    newValues: [
                        'date_ecriture' => $this->date_ecriture,
                        'motif_backdating' => $this->motif_backdating,
                    ],
                );
            }
        } catch (\Throwable $e) {
            $this->dispatch('notify', type: 'error', message: $e->getMessage());
            return;
        }

        $this->showModal = false;
        $this->dispatch('ecriture-saved');
        $this->dispatch('notify', type: 'success', message: $message);
    }

    public function render()
    {
        return view('livewire.comptabilite.ecriture-comptable-form', [
            'comptes' => PlanComptable::where('is_active', true)
                ->orderBy('code')
                ->get(['id', 'code', 'libelle']),
        ]);
    }
}
