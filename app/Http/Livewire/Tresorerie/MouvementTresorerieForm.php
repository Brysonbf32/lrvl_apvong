<?php

namespace App\Http\Livewire\Tresorerie;

use App\Domain\Tresorerie\Enums\SourceModule;
use App\Domain\Tresorerie\Models\MouvementTresorerie;
use App\Http\Livewire\Traits\HasBalance;
use App\Http\Livewire\Traits\WithFinancialValidation;
use App\Services\TreasuryService;
use Livewire\Attributes\Computed;
use Livewire\Attributes\On;
use Livewire\Component;
use Illuminate\Support\Facades\DB;

class MouvementTresorerieForm extends Component
{
    use HasBalance, WithFinancialValidation;

    public ?int $mouvement_id = null;

    public string $type_mouvement = 'encaissement';

    public ?int $caisse_id = null;

    public ?int $banque_id = null;

    public string $date_mouvement = '';

    public string $montant = '';

    public string $tiers = '';

    public string $categorie = '';

    public string $motif = '';

    public string $reference = '';

    public string $source_module = '';

    public string $reference_number = '';

    public ?int $project_id = null;

    public ?int $account_id = null;

    public string $payment_method = '';

    public string $remarks = '';

    public bool $showModal = false;

    protected $rules = [
        'type_mouvement' => 'required|string|in:encaissement,decaissement,virement',
        'caisse_id' => 'nullable|exists:caisses,id',
        'banque_id' => 'nullable|exists:banques,id',
        'date_mouvement' => 'required|date|before_or_equal:today',
        'montant' => 'required|numeric|min:0.01',
        'tiers' => 'nullable|string|max:255',
        'categorie' => 'nullable|string|max:100',
        'motif' => 'nullable|string|max:500',
        'reference' => 'nullable|string|max:100',
        'source_module' => 'nullable|string|max:50',
        'reference_number' => 'nullable|string|max:100',
        'project_id' => 'nullable|exists:projets,id',
        'account_id' => 'nullable|exists:accounts,id',
        'payment_method' => 'nullable|string|max:30',
        'remarks' => 'nullable|string|max:1000',
    ];

    protected $validationAttributes = [
        'caisse_id' => 'caisse',
        'banque_id' => 'banque',
        'date_mouvement' => 'date de mouvement',
        'montant' => 'montant',
        'type_mouvement' => 'type de mouvement',
        'source_module' => 'provenance',
        'reference_number' => 'numéro de référence',
        'account_id' => 'compte comptable',
    ];

    #[Computed(persist: false)]
    public function estDecaissement(): bool
    {
        return $this->type_mouvement === 'decaissement';
    }

    #[Computed(persist: false)]
    public function sourceSolde(): float
    {
        if ($this->caisse_id) return $this->soldeCaisse;
        if ($this->banque_id) return $this->soldeBanque;
        return 0;
    }

    #[Computed(persist: false)]
    public function montantInsuffisant(): bool
    {
        if (!$this->estDecaissement) return false;
        $montant = (float) ($this->montant ?: 0);
        return $montant > 0 && $montant > $this->sourceSolde;
    }

    #[Computed(persist: false)]
    public function peutSauvegarder(): bool
    {
        if ($this->montantInsuffisant) return false;
        return true;
    }

    #[Computed(persist: false)]
    public function modulesDisponibles(): array
    {
        return SourceModule::typesPour($this->type_mouvement);
    }

    #[Computed(persist: false)]
    public function prochaineReference(): string
    {
        return app(\App\Services\ReferenceGeneratorService::class)->preview('posting', 'TRESORERIE');
    }

    #[Computed(persist: false)]
    public function sourceLabel(): string
    {
        if (!$this->source_module) return '';
        return SourceModule::tryFrom($this->source_module)?->label() ?? $this->source_module;
    }

    public function updatedCaisseId($value): void
    {
        $this->balanceCaisseId = $value;
        $this->banque_id = null;
        $this->balanceBanqueId = null;
    }

    public function updatedBanqueId($value): void
    {
        $this->balanceBanqueId = $value;
        $this->caisse_id = null;
        $this->balanceCaisseId = null;
    }

    public function updatedTypeMouvement(): void
    {
        $this->source_module = '';
    }

    #[On('openCreateMouvement')]
    public function openCreate(): void
    {
        $this->resetForm();
        $this->showModal = true;
    }

    #[On('openEditMouvement')]
    public function openEdit($id): void
    {
        $mouvement = MouvementTresorerie::findOrFail($id);
        $this->mouvement_id = $mouvement->id;
        $this->type_mouvement = $mouvement->type_mouvement;
        $this->caisse_id = $mouvement->caisse_id;
        $this->banque_id = $mouvement->banque_id;
        $this->balanceCaisseId = $mouvement->caisse_id;
        $this->balanceBanqueId = $mouvement->banque_id;
        $this->date_mouvement = $mouvement->date_mouvement?->format('Y-m-d');
        $this->montant = $mouvement->montant;
        $this->tiers = $mouvement->tiers;
        $this->categorie = $mouvement->categorie;
        $this->motif = $mouvement->motif;
        $this->reference = $mouvement->reference;
        $this->source_module = $mouvement->source_module ?? '';
        $this->reference_number = $mouvement->reference_number ?? '';
        $this->project_id = $mouvement->project_id;
        $this->account_id = $mouvement->account_id;
        $this->payment_method = $mouvement->payment_method ?? '';
        $this->remarks = $mouvement->remarks ?? '';
        $this->resetErrorBag();
        $this->showModal = true;
    }

    public function resetForm(): void
    {
        $this->mouvement_id = null;
        $this->type_mouvement = 'encaissement';
        $this->caisse_id = null;
        $this->banque_id = null;
        $this->balanceCaisseId = null;
        $this->balanceBanqueId = null;
        $this->date_mouvement = now()->format('Y-m-d');
        $this->montant = '';
        $this->tiers = '';
        $this->categorie = '';
        $this->motif = '';
        $this->reference = '';
        $this->source_module = '';
        $this->reference_number = '';
        $this->project_id = null;
        $this->account_id = null;
        $this->payment_method = '';
        $this->remarks = '';
        $this->resetErrorBag();
    }

    public function save(): void
    {
        $this->validate();

        if ($this->montantInsuffisant) {
            $this->dispatch('notify', type: 'error', message: 'Fonds insuffisants pour ce décaissement.');
            return;
        }

        $this->demandeConfirmation(
            action: 'executerSave',
            title: 'Confirmer l\'opération',
            message: 'Voulez-vous vraiment effectuer ce ' . ($this->type_mouvement === 'encaissement' ? 'encaissement' : 'décaissement') . ' de ' . usd((float) $this->montant) . ' ?' .
                ($this->source_module ? "\nProvenance : " . $this->sourceLabel : '') .
                "\nCette opération créera automatiquement :\n- une écriture comptable,\n- un mouvement de trésorerie,\n- une mise à jour du Grand Livre,\n- une mise à jour des rapports financiers.",
            type: $this->type_mouvement === 'decaissement' ? 'danger' : 'info',
        );
    }

    public function executerSave(TreasuryService $treasury): void
    {
        $this->validate();

        $module = SourceModule::tryFrom($this->source_module) ?? SourceModule::DIVERS_ENTREE;
        $amount = (float) $this->montant;

        if ($this->mouvement_id) {
            $mouvement = MouvementTresorerie::findOrFail($this->mouvement_id);
            $mouvement->update([
                'type_mouvement' => $this->type_mouvement,
                'caisse_id' => $this->caisse_id,
                'banque_id' => $this->banque_id,
                'date_mouvement' => $this->date_mouvement,
                'montant' => $amount,
                'tiers' => $this->tiers,
                'motif' => $this->motif,
                'reference' => $this->reference,
                'source_module' => $this->source_module,
                'account_id' => $this->account_id,
                'payment_method' => $this->payment_method,
                'remarks' => $this->remarks,
            ]);
            $message = 'Mouvement mis à jour avec succès.';
            $this->dispatch('mouvement-saved');
        } elseif ($this->type_mouvement === 'encaissement') {
            $treasury->creerEncaissement(
                module: $module,
                montant: $amount,
                date: $this->date_mouvement,
                caisseId: $this->caisse_id,
                banqueId: $this->banque_id,
                motif: $this->motif,
                tiers: $this->tiers,
                reference: $this->reference,
                accountId: $this->account_id,
                paymentMethod: $this->payment_method,
            );
            $message = 'Encaissement créé avec succès.';
        } elseif ($this->type_mouvement === 'decaissement') {
            $treasury->creerDecaissement(
                module: $module,
                montant: $amount,
                date: $this->date_mouvement,
                caisseId: $this->caisse_id,
                banqueId: $this->banque_id,
                motif: $this->motif,
                tiers: $this->tiers,
                reference: $this->reference,
                accountId: $this->account_id,
                paymentMethod: $this->payment_method,
            );
            $message = 'Décaissement créé avec succès.';
        }

        $this->showModal = false;
        $this->dispatch('mouvement-saved');
        $this->dispatch('notify', type: 'success', message: $message ?? 'Mouvement créé avec succès.');
    }

    public function render()
    {
        return view('livewire.tresorerie.mouvement-tresorerie-form', [
            'caisses' => \App\Domain\Tresorerie\Models\Caisse::where('statut', 'ACTIVE')->orderBy('nom')->get(),
            'banques' => \App\Domain\Tresorerie\Models\Banque::orderBy('nom_banque')->get(),
            'comptes' => \App\Models\Account::orderBy('code')->get(),
        ]);
    }
}
