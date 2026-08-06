<?php

namespace App\Http\Livewire\Tresorerie;

use App\Domain\Tresorerie\Models\DemandePaiement;
use App\Services\PaymentWorkflow;
use Livewire\Attributes\Computed;
use Livewire\Attributes\On;
use Livewire\Component;
use Illuminate\Support\Facades\DB;

class DemandePaiementForm extends Component
{
    use \App\Http\Livewire\Traits\HasBalance;
    use \App\Http\Livewire\Traits\WithFinancialValidation;

    public ?int $demande_id = null;
    public string $intitule = '';
    public string $description = '';
    public string $montant = '';
    public string $date_demande = '';
    public string $date_souhaitee = '';
    public string $type_paiement = 'fournisseur';
    public string $beneficiaire = '';
    public ?int $financial_account_id = null;
    public ?int $fournisseur_id = null;
    public ?int $employe_id = null;
    public ?int $projet_id = null;
    public ?int $compte_comptable_id = null;
    public string $piece_jointe = '';
    public bool $showModal = false;

    protected $rules = [
        'intitule' => 'required|string|max:255',
        'description' => 'nullable|string|max:2000',
        'montant' => 'required|numeric|min:0.01',
        'date_demande' => 'required|date',
        'date_souhaitee' => 'nullable|date|after_or_equal:date_demande',
        'type_paiement' => 'required|string|max:30',
        'beneficiaire' => 'nullable|string|max:255',
        'financial_account_id' => 'required|exists:financial_accounts,id',
        'fournisseur_id' => 'nullable|exists:fournisseurs,id',
        'employe_id' => 'nullable|exists:employes,id',
        'projet_id' => 'nullable|exists:financements,id',
        'compte_comptable_id' => 'nullable|exists:plan_comptable,id',
        'piece_jointe' => 'nullable|string|max:255',
    ];

    protected $validationAttributes = [
        'intitule' => 'intitulé',
        'type_paiement' => 'type de paiement',
        'financial_account_id' => 'compte financier',
    ];

    #[Computed(persist: false)]
    public function typesPaiement(): array
    {
        return DemandePaiement::typesPaiement();
    }

    #[Computed(persist: false)]
    public function prochaineReference(): string
    {
        return app(\App\Services\ReferenceGeneratorService::class)->preview('demande_paiement');
    }

    public function updatedFinancialAccountId($value): void
    {
        $this->balanceAccountId = $value;
    }

    public function updatedTypePaiement(): void
    {
        $this->beneficiaire = '';
        $this->fournisseur_id = null;
        $this->employe_id = null;
    }

    #[On('openCreateDemandePaiement')]
    public function openCreate(): void
    {
        $this->resetForm();
        $this->showModal = true;
    }

    public function resetForm(): void
    {
        $this->demande_id = null;
        $this->intitule = '';
        $this->description = '';
        $this->montant = '';
        $this->date_demande = now()->format('Y-m-d');
        $this->date_souhaitee = '';
        $this->type_paiement = 'fournisseur';
        $this->beneficiaire = '';
        $this->financial_account_id = null;
        $this->fournisseur_id = null;
        $this->employe_id = null;
        $this->projet_id = null;
        $this->compte_comptable_id = null;
        $this->piece_jointe = '';
        $this->balanceAccountId = null;
        $this->resetErrorBag();
    }

    public function save(PaymentWorkflow $workflow): void
    {
        $this->validate();

        $this->demandeConfirmation(
            action: 'executerSave',
            title: 'Soumettre la demande de paiement',
            message: "Demande de " . usd((float) $this->montant) . "\n" .
                "Type : " . (DemandePaiement::typesPaiement()[$this->type_paiement] ?? $this->type_paiement),
            type: 'info',
        );
    }

    public function executerSave(PaymentWorkflow $workflow): void
    {
        $this->validate();

        $demande = DemandePaiement::create([
            'intitule' => $this->intitule,
            'description' => $this->description ?: null,
            'montant' => $this->montant,
            'date_demande' => $this->date_demande,
            'date_souhaitee' => $this->date_souhaitee ?: null,
            'type_paiement' => $this->type_paiement,
            'beneficiaire' => $this->beneficiaire ?: null,
            'financial_account_id' => $this->financial_account_id,
            'fournisseur_id' => $this->fournisseur_id,
            'employe_id' => $this->employe_id,
            'projet_id' => $this->projet_id,
            'compte_comptable_id' => $this->compte_comptable_id,
            'piece_jointe' => $this->piece_jointe ?: null,
            'statut' => 'BROUILLON',
            'adresse_ip' => request()?->ip(),
        ]);

        $this->showModal = false;
        $this->dispatch('demande-paiement-saved');
        $this->dispatch('notify', type: 'success', message: 'Demande de paiement créée avec succès.');
    }

    public function render()
    {
        return view('livewire.tresorerie.demande-paiement-form', [
            'accounts' => \App\Domain\Tresorerie\Models\FinancialAccount::where('statut', 'ACTIVE')->orderBy('nom')->get(),
            'employes' => \App\Domain\RH\Models\Employe::orderBy('nom')->get(),
            'projets' => \App\Domain\Tresorerie\Models\Financement::orderBy('intitule')->get(),
            'comptes' => \App\Domain\Comptabilite\Models\PlanComptable::where('is_active', true)->orderBy('code')->get(),
        ]);
    }
}
