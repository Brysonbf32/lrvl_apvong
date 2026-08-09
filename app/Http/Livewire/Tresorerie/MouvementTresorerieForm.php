<?php

namespace App\Http\Livewire\Tresorerie;

use App\Domain\Tresorerie\Enums\SourceModule;
use App\Domain\Tresorerie\Models\FinancialAccount;
use App\Domain\Tresorerie\Models\MouvementTresorerie;
use App\Http\Livewire\Traits\HasBalance;
use App\Http\Livewire\Traits\WithFinancialValidation;
use App\Models\Account;
use App\Services\ReferenceGeneratorService;
use App\Services\TransferEngine;
use App\Services\TreasuryService;
use Livewire\Attributes\Computed;
use Livewire\Attributes\On;
use Livewire\Component;

class MouvementTresorerieForm extends Component
{
    use HasBalance, WithFinancialValidation;

    public ?int $mouvement_id = null;

    public string $type_mouvement = MouvementTresorerie::TYPE_ENCASHMENT;

    public ?int $financial_account_id = null;

    public ?int $financial_account_dest_id = null;

    public ?int $balanceDestAccountId = null;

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
        'type_mouvement' => 'required|string|in:ENCASHMENT,DISBURSEMENT,TRANSFER',
        'financial_account_id' => 'required|exists:financial_accounts,id',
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
        'financial_account_id' => 'compte financier',
        'financial_account_dest_id' => 'compte destination',
        'date_mouvement' => 'date de mouvement',
        'montant' => 'montant',
        'type_mouvement' => 'type de mouvement',
        'source_module' => 'provenance',
        'reference_number' => 'numéro de référence',
        'account_id' => 'compte comptable',
    ];

    #[Computed(persist: false)]
    public function estEncaissement(): bool
    {
        return $this->type_mouvement === MouvementTresorerie::TYPE_ENCASHMENT;
    }

    #[Computed(persist: false)]
    public function estDecaissement(): bool
    {
        return $this->type_mouvement === MouvementTresorerie::TYPE_DISBURSEMENT;
    }

    #[Computed(persist: false)]
    public function estTransfert(): bool
    {
        return $this->type_mouvement === MouvementTresorerie::TYPE_TRANSFER;
    }

    #[Computed(persist: false)]
    public function sourceSolde(): float
    {
        if ($this->financial_account_id) {
            return $this->soldeDisponibleCompte;
        }

        return 0;
    }

    #[Computed(persist: false)]
    public function soldeCompteDest(): float
    {
        if (! $this->balanceDestAccountId) {
            return 0;
        }
        $account = FinancialAccount::find($this->balanceDestAccountId);

        return $account ? (float) $account->solde_actuel : 0;
    }

    #[Computed(persist: false)]
    public function compteDest(): ?FinancialAccount
    {
        if (! $this->balanceDestAccountId) {
            return null;
        }

        return FinancialAccount::find($this->balanceDestAccountId);
    }

    #[Computed(persist: false)]
    public function montantInsuffisant(): bool
    {
        if (! $this->estDecaissement && ! $this->estTransfert) {
            return false;
        }
        $montant = (float) ($this->montant ?: 0);

        return $montant > 0 && $montant > $this->sourceSolde;
    }

    #[Computed(persist: false)]
    public function memesComptes(): bool
    {
        return $this->estTransfert
            && $this->financial_account_id
            && $this->financial_account_dest_id
            && $this->financial_account_id === $this->financial_account_dest_id;
    }

    #[Computed(persist: false)]
    public function peutSauvegarder(): bool
    {
        if ($this->montantInsuffisant) {
            return false;
        }
        if ($this->memesComptes) {
            return false;
        }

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
        return app(ReferenceGeneratorService::class)->preview('posting', 'TRESORERIE');
    }

    #[Computed(persist: false)]
    public function sourceLabel(): string
    {
        if (! $this->source_module) {
            return '';
        }

        return SourceModule::tryFrom($this->source_module)?->label() ?? $this->source_module;
    }

    public function updatedFinancialAccountId($value): void
    {
        $this->balanceAccountId = $value;
    }

    public function updatedFinancialAccountDestId($value): void
    {
        $this->balanceDestAccountId = $value;
    }

    public function updatedTypeMouvement(): void
    {
        $this->source_module = '';
        $this->financial_account_dest_id = null;
        $this->balanceDestAccountId = null;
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
        $this->financial_account_id = $mouvement->financial_account_id;
        $this->balanceAccountId = $mouvement->financial_account_id;
        $this->financial_account_dest_id = $mouvement->financial_account_dest_id;
        $this->balanceDestAccountId = $mouvement->financial_account_dest_id;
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
        $this->type_mouvement = MouvementTresorerie::TYPE_ENCASHMENT;
        $this->financial_account_id = null;
        $this->balanceAccountId = null;
        $this->financial_account_dest_id = null;
        $this->balanceDestAccountId = null;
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

        if ($this->estTransfert) {
            $this->validate([
                'financial_account_dest_id' => 'required|exists:financial_accounts,id',
            ]);
            if ($this->financial_account_id === $this->financial_account_dest_id) {
                $this->addError('financial_account_dest_id', 'Le compte destination doit être différent du compte source.');

                return;
            }
        }

        if ($this->montantInsuffisant) {
            $this->dispatch('notify', type: 'error', message: 'Fonds insuffisants pour cette opération.');

            return;
        }

        $this->demandeConfirmation(
            action: 'executerSave',
            title: 'Confirmer l\'opération',
            message: match (true) {
                $this->estTransfert => 'Voulez-vous vraiment transférer '.usd((float) $this->montant).' ?'.
                    "\nCette opération créera automatiquement :\n- une écriture comptable,\n- un mouvement de trésorerie unifié,\n- une mise à jour des soldes des deux comptes.",
                default => 'Voulez-vous vraiment effectuer ce '.($this->estEncaissement ? 'encaissement' : 'décaissement').' de '.usd((float) $this->montant).' ?'.
                    ($this->source_module ? "\nProvenance : ".$this->sourceLabel : '').
                    "\nCette opération créera automatiquement :\n- une écriture comptable,\n- un mouvement de trésorerie,\n- une mise à jour du Grand Livre,\n- une mise à jour des rapports financiers.",
            },
            type: $this->estDecaissement ? 'danger' : 'info',
        );
    }

    public function executerSave(TreasuryService $treasury): void
    {
        $this->validate();

        $module = SourceModule::tryFrom($this->source_module) ?? SourceModule::DIVERS_ENTREE;
        $amount = (float) $this->montant;
        $message = 'Mouvement créé avec succès.';

        if ($this->mouvement_id) {
            $mouvement = MouvementTresorerie::findOrFail($this->mouvement_id);
            $mouvement->update([
                'type_mouvement' => $this->type_mouvement,
                'financial_account_id' => $this->financial_account_id,
                'financial_account_dest_id' => $this->estTransfert ? $this->financial_account_dest_id : null,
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
        } elseif ($this->estTransfert) {
            app(TransferEngine::class)->transferer(
                montant: $amount,
                date: $this->date_mouvement,
                accountSourceId: $this->financial_account_id,
                accountDestId: $this->financial_account_dest_id,
                motif: $this->motif ?: null,
                userId: auth()->id(),
            );
            $message = 'Transfert créé avec succès.';
        } elseif ($this->estEncaissement) {
            $treasury->creerEncaissement(
                module: $module,
                montant: $amount,
                date: $this->date_mouvement,
                financialAccountId: $this->financial_account_id,
                motif: $this->motif,
                tiers: $this->tiers,
                reference: $this->reference,
                accountId: $this->account_id,
                paymentMethod: $this->payment_method,
            );
            $message = 'Encaissement créé avec succès.';
        } else {
            $treasury->creerDecaissement(
                module: $module,
                montant: $amount,
                date: $this->date_mouvement,
                financialAccountId: $this->financial_account_id,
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
        $this->dispatch('notify', type: 'success', message: $message);
    }

    public function render()
    {
        return view('livewire.tresorerie.mouvement-tresorerie-form', [
            'accounts' => FinancialAccount::where('statut', 'ACTIVE')->orderBy('nom')->get(),
            'comptes' => Account::orderBy('code')->get(),
        ]);
    }
}
