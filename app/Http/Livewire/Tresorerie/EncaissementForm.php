<?php

namespace App\Http\Livewire\Tresorerie;

use App\Domain\Tresorerie\Enums\SourceModule;
use App\Domain\Tresorerie\Models\MouvementTresorerie;
use App\Services\TreasuryService;
use Livewire\Attributes\Computed;
use Livewire\Attributes\On;
use Livewire\Component;
use Illuminate\Support\Facades\DB;

class EncaissementForm extends Component
{
    use \App\Http\Livewire\Traits\HasBalance;
    use \App\Http\Livewire\Traits\WithFinancialValidation;

    public ?int $mouvement_id = null;
    public ?int $caisse_id = null;
    public ?int $banque_id = null;
    public string $date_mouvement = '';
    public string $montant = '';
    public string $tiers = '';
    public string $motif = '';
    public string $reference = '';
    public string $source_module = '';
    public string $reference_number = '';
    public ?int $project_id = null;
    public ?int $donor_id = null;
    public ?int $account_id = null;
    public string $payment_method = '';
    public string $remarks = '';
    public bool $showModal = false;

    protected $rules = [
        'caisse_id' => 'nullable|exists:caisses,id',
        'banque_id' => 'nullable|exists:banques,id',
        'date_mouvement' => 'required|date|before_or_equal:today',
        'montant' => 'required|numeric|min:0.01',
        'tiers' => 'nullable|string|max:255',
        'motif' => 'nullable|string|max:500',
        'reference' => 'nullable|string|max:100',
        'source_module' => 'required|string|max:50',
        'reference_number' => 'nullable|string|max:100',
        'project_id' => 'nullable|exists:financements,id',
        'donor_id' => 'nullable|exists:bailleurs,id',
        'account_id' => 'nullable|exists:accounts,id',
        'payment_method' => 'nullable|string|max:30',
        'remarks' => 'nullable|string|max:1000',
    ];

    #[Computed(persist: false)]
    public function prochaineReference(): string
    {
        return app(\App\Services\ReferenceGeneratorService::class)->preview('posting', 'TRESORERIE');
    }

    protected $validationAttributes = [
        'caisse_id' => 'caisse',
        'banque_id' => 'banque',
        'date_mouvement' => 'date d\'encaissement',
        'montant' => 'montant',
        'source_module' => 'provenance',
        'donor_id' => 'bailleur',
        'account_id' => 'compte comptable',
    ];

    #[Computed(persist: false)]
    public function modulesDisponibles(): array
    {
        return SourceModule::encaissements();
    }

    #[Computed(persist: false)]
    public function montantInsuffisant(): bool
    {
        return false;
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

    #[On('openCreateEncaissement')]
    public function openCreate(): void
    {
        $this->resetForm();
        $this->showModal = true;
    }

    public function resetForm(): void
    {
        $this->mouvement_id = null;
        $this->caisse_id = null;
        $this->banque_id = null;
        $this->balanceCaisseId = null;
        $this->balanceBanqueId = null;
        $this->date_mouvement = now()->format('Y-m-d');
        $this->montant = '';
        $this->tiers = '';
        $this->motif = '';
        $this->reference = '';
        $this->source_module = '';
        $this->reference_number = '';
        $this->project_id = null;
        $this->donor_id = null;
        $this->account_id = null;
        $this->payment_method = '';
        $this->remarks = '';
        $this->resetErrorBag();
    }

    public function save(TreasuryService $treasury): void
    {
        $this->validate();

        if (!$this->caisse_id && !$this->banque_id) {
            $this->addError('caisse_id', 'Sélectionnez une caisse ou une banque.');
            return;
        }

        $this->demandeConfirmation(
            action: 'executerSave',
            title: 'Confirmer l\'encaissement',
            message: "Encaissement de " . usd((float) $this->montant) . "\n" .
                "Provenance : " . (SourceModule::tryFrom($this->source_module)?->label() ?? $this->source_module) .
                "\n\nCette opération créera :\n- un mouvement de trésorerie (solde avant/après)\n- une écriture comptable\n- une mise à jour du Grand Livre",
            type: 'info',
        );
    }

    public function executerSave(TreasuryService $treasury): void
    {
        $this->validate();
        DB::transaction(function () use ($treasury) {
            // Référence de mouvement générée automatiquement (jamais saisie manuellement).
            $reference = $this->mouvement_id
                ? ($this->reference ?: app(\App\Services\ReferenceGeneratorService::class)->preview('posting', 'TRESORERIE'))
                : app(\App\Services\ReferenceGeneratorService::class)->next('posting', 'TRESORERIE');

            $treasury->creerEncaissement(
                module: SourceModule::tryFrom($this->source_module) ?? SourceModule::DIVERS_ENTREE,
                montant: (float) $this->montant,
                date: $this->date_mouvement,
                caisseId: $this->caisse_id,
                banqueId: $this->banque_id,
                motif: $this->motif,
                tiers: $this->tiers,
                reference: $reference,
                sourceId: $this->mouvement_id,
                projectId: $this->project_id,
                accountId: $this->account_id,
                paymentMethod: $this->payment_method,
                userId: auth()->id(),
            );

            $this->showModal = false;
            $this->dispatch('encaissement-saved');
            $this->dispatch('notify', type: 'success', message: 'Encaissement créé avec succès. Écriture comptable générée.');
        });
    }

    public function render()
    {
        return view('livewire.tresorerie.encaissement-form', [
            'caisses' => \App\Domain\Tresorerie\Models\Caisse::where('statut', 'ACTIVE')->orderBy('nom')->get(),
            'banques' => \App\Domain\Tresorerie\Models\Banque::where('statut', 'ACTIVE')->orderBy('nom_banque')->get(),
            'comptes' => \App\Models\Account::orderBy('code')->get(),
            'bailleurs' => \App\Domain\Tresorerie\Models\Bailleur::where('is_active', true)->orderBy('nom')->get(),
            'projets' => \App\Domain\Tresorerie\Models\Financement::orderBy('intitule')->get(),
        ]);
    }
}
