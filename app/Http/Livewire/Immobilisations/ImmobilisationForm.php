<?php

namespace App\Http\Livewire\Immobilisations;

use App\Domain\Comptabilite\Models\Budget;
use App\Domain\Immobilisations\Models\CategorieImmobilisation;
use App\Domain\Immobilisations\Models\Immobilisation;
use App\Domain\RH\Models\Employe;
use App\Events\AssetAcquired;
use App\Events\AssetDisposed;
use App\Http\Livewire\Traits\HasBalance;
use App\Http\Livewire\Traits\WithFinancialValidation;
use App\Services\BudgetService;
use Livewire\Attributes\Computed;
use Livewire\Attributes\On;
use Livewire\Component;
use Illuminate\Support\Facades\DB;

class ImmobilisationForm extends Component
{
    use HasBalance, WithFinancialValidation;

    public ?int $immobilisation_id = null;

    public string $code_qr = '';
    public string $designation = '';
    public string $categorie_id = '';
    public string $date_acquisition = '';
    public string $valeur_acquisition = '';
    public string $fournisseur = '';
    public string $localisation = '';
    public string $responsable_id = '';
    public string $statut = 'EN_SERVICE';
    public ?int $financial_account_id = null;

    public bool $showModal = false;

    protected function rules(): array
    {
        return [
            'code_qr' => 'required|string|max:100|unique:immobilisations,code_qr,' . ($this->immobilisation_id ?? 'NULL') . ',id',
            'designation' => 'required|string|max:255',
            'categorie_id' => 'required|exists:categories_immobilisations,id',
            'date_acquisition' => 'required|date|before_or_equal:today',
            'valeur_acquisition' => 'required|numeric|min:0.01',
            'fournisseur' => 'nullable|string|max:255',
            'localisation' => 'nullable|string|max:255',
            'responsable_id' => 'nullable|exists:employes,id',
            'statut' => 'required|in:EN_SERVICE,EN_MAINTENANCE,CEDE,REFORME',
            'financial_account_id' => 'nullable|exists:financial_accounts,id',
        ];
    }

    #[Computed(persist: false)]
    public function budgetRestant(): float
    {
        try {
            $budget = Budget::where('categorie', 'IMMOBILISATIONS')->where('statut', 'actif')->first();
            if (!$budget) return 0;
            return app(BudgetService::class)->budgetDisponible($budget->id);
        } catch (\Exception) {
            return 0;
        }
    }

    #[Computed(persist: false)]
    public function acquisitionMontant(): float
    {
        return (float) ($this->valeur_acquisition ?: 0);
    }

    #[Computed(persist: false)]
    public function budgetInsuffisant(): bool
    {
        if ($this->immobilisation_id) return false;
        $montant = $this->acquisitionMontant;
        return $montant > 0 && $montant > $this->budgetRestant;
    }

    #[Computed(persist: false)]
    public function soldeAchatInsuffisant(): bool
    {
        if (!$this->financial_account_id || $this->acquisitionMontant <= 0) return false;
        $this->balanceAccountId = $this->financial_account_id;
        unset($this->soldeCompte);
        return $this->acquisitionMontant > $this->soldeCompte;
    }

    #[Computed(persist: false)]
    public function peutSauvegarder(): bool
    {
        if ($this->budgetInsuffisant || $this->soldeAchatInsuffisant) return false;
        return true;
    }

    public function updatedFinancialAccountId($value): void
    {
        if ($value) {
            $this->balanceAccountId = (int) $value;
        }
    }

    #[On('openCreateImmobilisation')]
    public function openCreate(): void
    {
        $this->resetForm();
        $this->code_qr = app(\App\Services\ReferenceGeneratorService::class)->preview('immobilisation');
        $this->showModal = true;
    }

    #[On('openEditImmobilisation')]
    public function openEdit($id): void
    {
        $item = Immobilisation::findOrFail($id);
        $this->immobilisation_id = $item->id;
        $this->code_qr = $item->code_qr;
        $this->designation = $item->designation;
        $this->categorie_id = (string) $item->categorie_id;
        $this->date_acquisition = $item->date_acquisition?->format('Y-m-d') ?? '';
        $this->valeur_acquisition = (string) $item->valeur_acquisition;
        $this->fournisseur = $item->fournisseur ?? '';
        $this->localisation = $item->localisation ?? '';
        $this->responsable_id = (string) ($item->responsable_id ?? '');
        $this->statut = $item->statut;
        $this->resetErrorBag();
        $this->showModal = true;
    }

    public function resetForm(): void
    {
        $this->immobilisation_id = null;
        $this->code_qr = '';
        $this->designation = '';
        $this->categorie_id = '';
        $this->date_acquisition = '';
        $this->valeur_acquisition = '';
        $this->fournisseur = '';
        $this->localisation = '';
        $this->responsable_id = '';
        $this->statut = 'EN_SERVICE';
        $this->financial_account_id = null;
        $this->balanceAccountId = null;
        $this->resetErrorBag();
    }

    public function save(): void
    {
        $this->validate();

        if ($this->budgetInsuffisant) {
            $this->dispatch('notify', type: 'error', message: 'Budget immobilisations insuffisant. Restant: ' . usd($this->budgetRestant) . ', Requis: ' . usd($this->acquisitionMontant));
            return;
        }

        if ($this->soldeAchatInsuffisant) {
            $this->dispatch('notify', type: 'error', message: 'Solde du compte insuffisant pour cette acquisition.');
            return;
        }

        if (!$this->immobilisation_id) {
            $this->demandeConfirmation(
                action: 'executerSave',
                title: 'Confirmer l\'acquisition',
                message: 'Voulez-vous vraiment acquérir ' . $this->designation . ' pour ' . usd($this->acquisitionMontant) . ' ?' .
                    "\nCette opération créera automatiquement :\n- une écriture comptable,\n- un mouvement de trésorerie,\n- la mise à jour du Grand Livre.",
                type: 'info',
            );
        } else {
            $this->executerSave();
        }
    }

    public function executerSave(): void
    {
        $this->validate();

        $data = [
            // Code QR (identifiant système) auto-généré à la création, jamais saisi.
            // next() consomme la séquence ; preview() est réservé à l'affichage.
            'code_qr' => $this->immobilisation_id
                ? $this->code_qr
                : app(\App\Services\ReferenceGeneratorService::class)->next('immobilisation'),
            'designation' => $this->designation,
            'categorie_id' => $this->categorie_id,
            'date_acquisition' => $this->date_acquisition,
            'valeur_acquisition' => $this->valeur_acquisition,
            'fournisseur' => $this->fournisseur ?: null,
            'localisation' => $this->localisation ?: null,
            'responsable_id' => $this->responsable_id ?: null,
            'statut' => $this->statut,
        ];

        if ($this->immobilisation_id) {
            $item = Immobilisation::findOrFail($this->immobilisation_id);
            $oldStatut = $item->statut;
            $item->update($data);
            $message = 'Immobilisation mise à jour avec succès.';

            if ($this->statut === 'CEDE' && $oldStatut !== 'CEDE') {
                AssetDisposed::dispatch(
                    salePrice: $this->acquisitionMontant,
                    netBookValue: $this->acquisitionMontant,
                    description: $this->designation,
                    assetId: $item->id,
                    date: now()->format('Y-m-d'),
                    userId: auth()->id(),
                );
            }
        } else {
            DB::transaction(function () use ($data) {
                $item = Immobilisation::create($data);

                AssetAcquired::dispatch(
                    acquisitionCost: $this->acquisitionMontant,
                    description: $this->designation,
                    assetType: (string) $this->categorie_id,
                    assetId: $item->id,
                    categoryId: (int) $this->categorie_id,
                    date: $this->date_acquisition,
                    userId: auth()->id(),
                );
            });
            $message = 'Immobilisation créée avec succès.';
        }

        $this->showModal = false;
        $this->dispatch('immobilisation-saved');
        $this->dispatch('notify', type: 'success', message: $message);
    }

    public function render()
    {
        $categories = CategorieImmobilisation::orderBy('nom')->get();
        $employes = Employe::orderBy('nom')->orderBy('prenom')->get();
        $comptes = \App\Domain\Tresorerie\Models\FinancialAccount::where('statut', 'ACTIVE')->orderBy('type')->orderBy('nom')->get();

        return view('livewire.immobilisations.immobilisation-form', compact('categories', 'employes', 'comptes'));
    }
}
