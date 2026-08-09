<?php

namespace App\Http\Livewire\Tresorerie;

use App\Domain\Core\Models\Devise;
use App\Domain\Tresorerie\Enums\SourceModule;
use App\Domain\Tresorerie\Models\Bailleur;
use App\Domain\Tresorerie\Models\Financement;
use App\Domain\Tresorerie\Models\FinancialAccount;
use App\Http\Livewire\Traits\HasBalance;
use App\Http\Livewire\Traits\WithFinancialValidation;
use App\Services\AuditService;
use App\Services\TreasuryService;
use Illuminate\Support\Facades\DB;
use Livewire\Attributes\Computed;
use Livewire\Attributes\On;
use Livewire\Component;

class FinancementForm extends Component
{
    use HasBalance, WithFinancialValidation;

    public ?int $financement_id = null;

    public ?int $bailleur_id = null;

    public string $reference_contrat = '';

    public string $intitule = '';

    public string $montant_accorde = '0.00';

    public ?int $devise_id = null;

    public string $date_debut = '';

    public string $date_fin = '';

    public string $statut = 'ACTIF';

    public ?int $document_id = null;

    public ?int $financial_account_id = null;

    public bool $showModal = false;

    protected $rules = [
        'bailleur_id' => 'required|exists:bailleurs,id',
        'reference_contrat' => 'required|string|max:100',
        'intitule' => 'required|string|max:255',
        'montant_accorde' => 'required|numeric|min:0.01',
        'devise_id' => 'nullable|exists:devises,id',
        'date_debut' => 'required|date|before_or_equal:today',
        'date_fin' => 'nullable|date|after_or_equal:date_debut',
        'statut' => 'required|string|max:50',
        'document_id' => 'nullable|exists:documents,id',
        'financial_account_id' => 'nullable|exists:financial_accounts,id',
    ];

    protected $validationAttributes = [
        'bailleur_id' => 'bailleur',
        'reference_contrat' => 'référence contrat',
        'montant_accorde' => 'montant accordé',
        'date_debut' => 'date de début',
        'date_fin' => 'date de fin',
        'financial_account_id' => 'compte de destination',
    ];

    public function updatedFinancialAccountId($value): void
    {
        $this->balanceAccountId = $value;
    }

    #[Computed(persist: false)]
    public function montantAccordeFloat(): float
    {
        return (float) ($this->montant_accorde ?: 0);
    }

    #[Computed(persist: false)]
    public function montantUtilise(): float
    {
        if (! $this->financement_id) {
            return 0;
        }
        $financement = Financement::find($this->financement_id);
        if (! $financement) {
            return 0;
        }

        return (float) ($financement->tranches()->where('statut', 'debloque')->sum('montant_recu') ?: 0);
    }

    #[Computed(persist: false)]
    public function montantRestant(): float
    {
        return max(0, $this->montantAccordeFloat - $this->montantUtilise);
    }

    #[Computed(persist: false)]
    public function pourcentageConsomme(): float
    {
        if ($this->montantAccordeFloat <= 0) {
            return 0;
        }

        return round(($this->montantUtilise / $this->montantAccordeFloat) * 100, 1);
    }

    #[Computed(persist: false)]
    public function genererMouvement(): bool
    {
        return ! $this->financement_id && $this->statut === 'ACTIF' && $this->financial_account_id;
    }

    #[On('openCreateFinancement')]
    public function openCreate(): void
    {
        $this->resetForm();
        $this->showModal = true;
    }

    #[On('openEditFinancement')]
    public function openEdit($id): void
    {
        $financement = Financement::with('tranches')->findOrFail($id);
        $this->financement_id = $financement->id;
        $this->bailleur_id = $financement->bailleur_id;
        $this->reference_contrat = $financement->reference_contrat;
        $this->intitule = $financement->intitule;
        $this->montant_accorde = $financement->montant_accorde;
        $this->devise_id = $financement->devise_id;
        $this->date_debut = $financement->date_debut?->format('Y-m-d');
        $this->date_fin = $financement->date_fin?->format('Y-m-d');
        $this->statut = $financement->statut;
        $this->document_id = $financement->document_id;
        $this->resetErrorBag();
        $this->showModal = true;
    }

    public function resetForm(): void
    {
        $this->financement_id = null;
        $this->bailleur_id = null;
        $this->reference_contrat = '';
        $this->intitule = '';
        $this->montant_accorde = '';
        $this->devise_id = null;
        $this->date_debut = now()->format('Y-m-d');
        $this->date_fin = '';
        $this->statut = 'ACTIF';
        $this->document_id = null;
        $this->financial_account_id = null;
        $this->balanceAccountId = null;
        $this->resetErrorBag();
    }

    public function save(): void
    {
        $this->validate();

        if ($this->genererMouvement) {
            $this->demandeConfirmation(
                action: 'executerSave',
                title: 'Confirmer le financement',
                message: 'Voulez-vous enregistrer ce financement de '.usd((float) $this->montant_accorde)." ?\n\n".
                    "Un mouvement de trésorerie (encaissement) sera automatiquement créé avec la provenance SUBVENTION.\n".
                    'Une écriture comptable sera générée (débit 111, crédit 401).',
                type: 'info',
            );
        } else {
            $this->executerSave();
        }
    }

    public function executerSave(TreasuryService $treasury): void
    {
        $this->validate();

        DB::transaction(function () use ($treasury) {
            $data = [
                'bailleur_id' => $this->bailleur_id,
                'reference_contrat' => $this->reference_contrat,
                'intitule' => $this->intitule,
                'montant_accorde' => $this->montant_accorde,
                'devise_id' => $this->devise_id ?: null,
                'date_debut' => $this->date_debut,
                'date_fin' => $this->date_fin ?: null,
                'statut' => $this->statut,
                'document_id' => $this->document_id ?: null,
                'entite_id' => auth()->user()?->entite_id ?? 1,
            ];

            $audit = app(AuditService::class);

            if ($this->financement_id) {
                $financement = Financement::findOrFail($this->financement_id);
                $old = $financement->toArray();
                $financement->update($data);
                $audit->logUpdate($financement, $old, $data);
                $message = 'Financement mis à jour avec succès.';
            } else {
                $data['cree_par'] = auth()->id();
                $financement = Financement::create($data);
                $audit->logCreate($financement, $data);
                $message = 'Financement créé avec succès.';

                if ($this->statut === 'ACTIF' && $this->financial_account_id) {
                    $amount = (float) $this->montant_accorde;
                    $sourceUrl = request()?->url().'?id='.$financement->id;

                    $treasury->creerEncaissement(
                        module: SourceModule::FINANCEMENT,
                        montant: $amount,
                        date: $this->date_debut,
                        financialAccountId: $this->financial_account_id,
                        motif: 'Subvention reçue: '.($this->intitule ?: $this->reference_contrat),
                        reference: $this->reference_contrat,
                        sourceId: $financement->id,
                        sourceUrl: $sourceUrl,
                    );

                    $message .= ' Encaissement créé, écriture comptable et Grand Livre mis à jour.';
                }
            }

            $this->showModal = false;
            $this->dispatch('financement-saved');
            $this->dispatch('notify', type: 'success', message: $message);
        });
    }

    public function render()
    {
        return view('livewire.tresorerie.financement-form', [
            'bailleurs' => Bailleur::where('is_active', true)->orderBy('nom')->get(),
            'devises' => Devise::orderBy('code')->get(),
            'accounts' => FinancialAccount::where('statut', 'ACTIVE')->orderBy('nom')->get(),
        ]);
    }
}
