<?php

namespace App\Http\Livewire\Tresorerie;

use App\Domain\RH\Models\Employe;
use App\Domain\Tresorerie\Enums\SourceModule;
use App\Domain\Tresorerie\Models\Financement;
use App\Domain\Tresorerie\Models\FinancialAccount;
use App\Http\Livewire\Traits\HasBalance;
use App\Http\Livewire\Traits\WithFinancialValidation;
use App\Models\Account;
use App\Services\ReferenceGeneratorService;
use App\Services\TreasuryService;
use Illuminate\Support\Facades\DB;
use Livewire\Attributes\Computed;
use Livewire\Attributes\On;
use Livewire\Component;

class DecaissementForm extends Component
{
    use HasBalance;
    use WithFinancialValidation;

    public ?int $mouvement_id = null;

    public ?int $financial_account_id = null;

    public string $date_mouvement = '';

    public string $montant = '';

    public string $tiers = '';

    public string $motif = '';

    public string $reference = '';

    public string $source_module = '';

    public string $reference_number = '';

    public ?int $project_id = null;

    public ?int $employee_id = null;

    public ?int $supplier_id = null;

    public ?int $account_id = null;

    public string $payment_method = '';

    public string $remarks = '';

    public bool $showModal = false;

    protected $rules = [
        'financial_account_id' => 'required|exists:financial_accounts,id',
        'date_mouvement' => 'required|date|before_or_equal:today',
        'montant' => 'required|numeric|min:0.01',
        'tiers' => 'nullable|string|max:255',
        'motif' => 'nullable|string|max:500',
        'reference' => 'nullable|string|max:100',
        'source_module' => 'required|string|max:50',
        'reference_number' => 'nullable|string|max:100',
        'project_id' => 'nullable|exists:financements,id',
        'employee_id' => 'nullable|exists:employes,id',
        'account_id' => 'nullable|exists:accounts,id',
        'payment_method' => 'nullable|string|max:30',
        'remarks' => 'nullable|string|max:1000',
    ];

    protected $validationAttributes = [
        'financial_account_id' => 'compte financier',
        'date_mouvement' => 'date de décaissement',
        'montant' => 'montant',
        'source_module' => 'provenance',
        'employee_id' => 'employé',
    ];

    #[Computed(persist: false)]
    public function modulesDisponibles(): array
    {
        return SourceModule::decaissements();
    }

    #[Computed(persist: false)]
    public function prochaineReference(): string
    {
        return app(ReferenceGeneratorService::class)->preview('posting', 'TRESORERIE');
    }

    #[Computed(persist: false)]
    public function sourceSolde(): float
    {
        return $this->soldeCompte;
    }

    #[Computed(persist: false)]
    public function montantInsuffisant(): bool
    {
        $montant = (float) ($this->montant ?: 0);

        return $montant > 0 && $montant > $this->sourceSolde;
    }

    public function updatedFinancialAccountId($value): void
    {
        $this->balanceAccountId = $value;
    }

    #[On('openCreateDecaissement')]
    public function openCreate(): void
    {
        $this->resetForm();
        $this->showModal = true;
    }

    public function resetForm(): void
    {
        $this->mouvement_id = null;
        $this->financial_account_id = null;
        $this->balanceAccountId = null;
        $this->date_mouvement = now()->format('Y-m-d');
        $this->montant = '';
        $this->tiers = '';
        $this->motif = '';
        $this->reference = '';
        $this->source_module = '';
        $this->reference_number = '';
        $this->project_id = null;
        $this->employee_id = null;
        $this->supplier_id = null;
        $this->account_id = null;
        $this->payment_method = '';
        $this->remarks = '';
        $this->resetErrorBag();
    }

    public function save(TreasuryService $treasury): void
    {
        $this->validate();

        if ($this->montantInsuffisant) {
            $this->dispatch('notify', type: 'error',
                message: 'FONDS INSUFFISANTS - Opération bloquée. Solde disponible: '.usd($this->sourceSolde).', Montant demandé: '.usd((float) $this->montant));

            return;
        }

        $this->demandeConfirmation(
            action: 'executerSave',
            title: 'Confirmer le décaissement',
            message: 'Décaissement de '.usd((float) $this->montant)."\n".
                'Provenance : '.(SourceModule::tryFrom($this->source_module)?->label() ?? $this->source_module).
                ($this->tiers ? "\nBénéficiaire : ".$this->tiers : '').
                "\n\nCette opération créera :\n- un mouvement de trésorerie (solde avant/après)\n- une écriture comptable\n- une mise à jour du Grand Livre",
            type: 'danger',
        );
    }

    public function executerSave(TreasuryService $treasury): void
    {
        $this->validate();
        DB::transaction(function () use ($treasury) {
            // Référence de mouvement générée automatiquement (jamais saisie manuellement).
            $reference = app(ReferenceGeneratorService::class)->next('posting', 'TRESORERIE');

            $treasury->creerDecaissement(
                module: SourceModule::tryFrom($this->source_module) ?? SourceModule::DIVERS_SORTIE,
                montant: (float) $this->montant,
                date: $this->date_mouvement,
                financialAccountId: $this->financial_account_id,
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
            $this->dispatch('decaissement-saved');
            $this->dispatch('notify', type: 'success', message: 'Décaissement créé avec succès.');
        });
    }

    public function render()
    {
        return view('livewire.tresorerie.decaissement-form', [
            'accounts' => FinancialAccount::where('statut', 'ACTIVE')->orderBy('nom')->get(),
            'comptes' => Account::orderBy('code')->get(),
            'employes' => Employe::orderBy('nom')->get(),
            'projets' => Financement::orderBy('intitule')->get(),
        ]);
    }
}
