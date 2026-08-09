<?php

declare(strict_types=1);

namespace App\Http\Livewire\Immobilisations;

use App\Domain\Immobilisations\Models\CategorieImmobilisation;
use App\Domain\Immobilisations\Models\Immobilisation;
use App\Domain\Immobilisations\Models\ImmobilisationHistorique;
use App\Domain\RH\Models\Departement;
use App\Domain\RH\Models\Employe;
use App\Domain\Tresorerie\Models\Bailleur;
use App\Domain\Tresorerie\Models\Financement;
use App\Domain\Tresorerie\Models\FinancialAccount;
use App\Events\AssetAcquired;
use App\Http\Livewire\Traits\WithFinancialValidation;
use App\Services\AuditService;
use App\Services\DepreciationService;
use App\Services\ReferenceGeneratorService;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Livewire\Attributes\Computed;
use Livewire\Attributes\On;
use Livewire\Component;

class ImmobilisationForm extends Component
{
    use WithFinancialValidation;

    public ?int $immobilisation_id = null;

    public string $code_qr = '';

    public string $designation = '';

    public string $description = '';

    public string $marque = '';

    public string $modele = '';

    public string $numero_serie = '';

    public string $quantite = '1';

    public string $categorie_id = '';

    public string $date_acquisition = '';

    public string $date_mise_en_service = '';

    public string $duree_utilisation_annees = '';

    public string $valeur_acquisition = '';

    public string $valeur_residuelle = '0';

    public string $reference_facture = '';

    public string $fournisseur = '';

    public string $localisation = '';

    public string $responsable_id = '';

    public string $departement_id = '';

    public string $chef_departement_id = '';

    public string $employe_affecte_id = '';

    public string $projet_id = '';

    public string $bailleur_id = '';

    public string $statut = 'NEUF';

    public ?int $financial_account_id = null;

    public bool $showModal = false;

    protected function rules(): array
    {
        return [
            'code_qr' => 'required|string|max:100|unique:immobilisations,code_qr,'.($this->immobilisation_id ?? 'NULL').',id',
            'designation' => 'required|string|max:200',
            'description' => 'nullable|string',
            'marque' => 'nullable|string|max:100',
            'modele' => 'nullable|string|max:100',
            'numero_serie' => 'nullable|string|max:100',
            'quantite' => 'required|integer|min:1',
            'categorie_id' => 'required|exists:categories_immobilisations,id',
            'date_acquisition' => 'required|date|before_or_equal:today',
            'date_mise_en_service' => 'nullable|date|after_or_equal:date_acquisition',
            'duree_utilisation_annees' => 'nullable|integer|min:1|max:50',
            'valeur_acquisition' => 'required|numeric|min:0.01',
            'valeur_residuelle' => 'nullable|numeric|min:0',
            'reference_facture' => 'nullable|string|max:100',
            'fournisseur' => 'nullable|string|max:150',
            'localisation' => 'nullable|string|max:150',
            'responsable_id' => 'nullable|exists:employes,id',
            'departement_id' => 'nullable|exists:departements,id',
            'chef_departement_id' => ['nullable', 'exists:employes,id', function ($attribute, $value, $fail) {
                if ($value && $this->departement_id) {
                    $chef = Employe::find($value);
                    if ($chef && (int) $chef->departement_id !== (int) $this->departement_id) {
                        $fail('Le responsable sélectionné n\'appartient pas au département choisi.');
                    }
                }
            }],
            'employe_affecte_id' => ['nullable', 'exists:employes,id', function ($attribute, $value, $fail) {
                if ($value && $this->departement_id) {
                    $employe = Employe::find($value);
                    if ($employe && (int) $employe->departement_id !== (int) $this->departement_id) {
                        $fail('L\'employé sélectionné n\'appartient pas au département choisi.');
                    }
                }
            }],
            'projet_id' => 'nullable|exists:financements,id',
            'bailleur_id' => 'nullable|exists:bailleurs,id',
            'statut' => 'required|in:'.implode(',', array_keys(Immobilisation::STATUTS)),
            'financial_account_id' => 'nullable|exists:financial_accounts,id',
        ];
    }

    protected $validationAttributes = [
        'code_qr' => 'numéro',
        'valeur_acquisition' => 'prix d\'acquisition',
        'valeur_residuelle' => 'valeur résiduelle',
        'categorie_id' => 'catégorie',
        'date_mise_en_service' => 'date de mise en service',
        'duree_utilisation_annees' => 'durée d\'utilisation',
    ];

    #[Computed(persist: false)]
    public function dureeAnneeEffective(): int
    {
        if ($this->duree_utilisation_annees !== '') {
            return max(1, (int) $this->duree_utilisation_annees);
        }
        $cat = CategorieImmobilisation::find($this->categorie_id);

        return (int) ($cat?->duree_amortissement_annees ?? DepreciationService::DUREE_PAR_DEFAUT_ANNES);
    }

    #[Computed(persist: false)]
    public function baseAmortissable(): float
    {
        return max(0, (float) ($this->valeur_acquisition ?: 0) - (float) ($this->valeur_residuelle ?: 0));
    }

    #[Computed(persist: false)]
    public function amortissementMensuel(): float
    {
        return round($this->baseAmortissable / max(1, $this->dureeAnneeEffective * 12), 2);
    }

    #[Computed(persist: false)]
    public function acquisitionMontant(): float
    {
        return (float) ($this->valeur_acquisition ?: 0);
    }

    #[Computed(persist: false)]
    public function compteFinancier(): ?FinancialAccount
    {
        if (! $this->financial_account_id) {
            return null;
        }

        return FinancialAccount::find($this->financial_account_id);
    }

    #[Computed(persist: false)]
    public function soldeDisponibleCompte(): float
    {
        return (float) ($this->compteFinancier?->soldeDisponible() ?? 0);
    }

    #[Computed(persist: false)]
    public function soldeAchatInsuffisant(): bool
    {
        return $this->financial_account_id && $this->acquisitionMontant > $this->soldeDisponibleCompte;
    }

    #[Computed(persist: false)]
    public function dateFinVie(): ?string
    {
        $debut = $this->date_mise_en_service ?: $this->date_acquisition;
        if (! $debut) {
            return null;
        }

        return Carbon::parse($debut)
            ->addMonths($this->dureeAnneeEffective * 12)
            ->format('d/m/Y');
    }

    #[Computed(persist: false)]
    public function statutsPossibles(): array
    {
        if ($this->immobilisation_id) {
            $item = Immobilisation::find($this->immobilisation_id);

            return Immobilisation::statutsAutorisesDepuis($item?->statut);
        }

        return array_keys(Immobilisation::STATUTS);
    }

    public function updatedCategorieId($value): void
    {
        if (! $value) {
            return;
        }

        $categorie = CategorieImmobilisation::find($value);
        if ($categorie?->duree_amortissement_annees && $this->duree_utilisation_annees === '') {
            $this->duree_utilisation_annees = (string) $categorie->duree_amortissement_annees;
        }
    }

    public function updatedDepartementId($value): void
    {
        $this->chef_departement_id = '';
        $this->employe_affecte_id = '';
        $this->resetErrorBag('chef_departement_id', 'employe_affecte_id');

        if (! $value) {
            return;
        }

        $departement = Departement::find($value);
        if ($departement?->responsable_id) {
            $this->chef_departement_id = (string) $departement->responsable_id;
        }
    }

    #[On('openCreateImmobilisation')]
    public function openCreate(): void
    {
        $this->resetForm();
        $this->code_qr = app(ReferenceGeneratorService::class)->preview('immobilisation');
        $this->showModal = true;
    }

    #[On('openEditImmobilisation')]
    public function openEdit($id): void
    {
        $item = Immobilisation::findOrFail($id);
        $this->immobilisation_id = $item->id;
        $this->code_qr = $item->code_qr;
        $this->designation = $item->designation;
        $this->description = $item->description ?? '';
        $this->marque = $item->marque ?? '';
        $this->modele = $item->modele ?? '';
        $this->numero_serie = $item->numero_serie ?? '';
        $this->quantite = (string) ($item->quantite ?? 1);
        $this->categorie_id = (string) $item->categorie_id;
        $this->date_acquisition = $item->date_acquisition?->format('Y-m-d') ?? '';
        $this->date_mise_en_service = $item->date_mise_en_service?->format('Y-m-d') ?? '';
        $this->duree_utilisation_annees = $item->duree_utilisation_annees !== null ? (string) $item->duree_utilisation_annees : '';
        $this->valeur_acquisition = (string) $item->valeur_acquisition;
        $this->valeur_residuelle = (string) ($item->valeur_residuelle ?? 0);
        $this->reference_facture = $item->reference_facture ?? '';
        $this->fournisseur = $item->fournisseur ?? '';
        $this->localisation = $item->localisation ?? '';
        $this->responsable_id = (string) ($item->responsable_id ?? '');
        $this->departement_id = (string) ($item->departement_id ?? '');
        $this->chef_departement_id = (string) ($item->chef_departement_id ?? '');
        $this->employe_affecte_id = (string) ($item->employe_affecte_id ?? '');
        $this->projet_id = (string) ($item->projet_id ?? '');
        $this->bailleur_id = (string) ($item->bailleur_id ?? '');
        $this->statut = $item->statut;
        $this->resetErrorBag();
        $this->showModal = true;
    }

    public function resetForm(): void
    {
        $this->immobilisation_id = null;
        $this->code_qr = '';
        $this->designation = '';
        $this->description = '';
        $this->marque = '';
        $this->modele = '';
        $this->numero_serie = '';
        $this->quantite = '1';
        $this->categorie_id = '';
        $this->date_acquisition = '';
        $this->date_mise_en_service = '';
        $this->duree_utilisation_annees = '';
        $this->valeur_acquisition = '';
        $this->valeur_residuelle = '0';
        $this->reference_facture = '';
        $this->fournisseur = '';
        $this->localisation = '';
        $this->responsable_id = '';
        $this->departement_id = '';
        $this->chef_departement_id = '';
        $this->employe_affecte_id = '';
        $this->projet_id = '';
        $this->bailleur_id = '';
        $this->statut = 'NEUF';
        $this->financial_account_id = null;
        $this->resetErrorBag();
    }

    public function save(): void
    {
        $this->validate();

        if (! $this->immobilisation_id) {
            $this->demandeConfirmation(
                action: 'executerSave',
                title: 'Confirmer l\'acquisition',
                message: 'Voulez-vous enregistrer l\'acquisition de « '.$this->designation.' » pour '.usd((float) $this->valeur_acquisition).' ?'
                    ."\nLe numéro, l'amortissement et le calendrier seront générés automatiquement.",
                type: 'info',
            );
        } else {
            $this->executerSave();
        }
    }

    public function executerSave(): void
    {
        if ($this->immobilisation_id) {
            $item = Immobilisation::findOrFail($this->immobilisation_id);

            if ($item->statut !== $this->statut
                && ! Immobilisation::transitionAutorisee($item->statut, $this->statut)) {
                $this->addError('statut', 'Transition de statut « '.$item->statutLabel().' → '.($this->statut ?: '—').' » non autorisée.');
                $this->dispatch('notify', type: 'error', message: 'Changement de statut non autorisé.');

                return;
            }
        }

        $this->validate();

        $data = $this->donnees();

        if ($this->immobilisation_id) {
            $this->authorize('immobilisation.modifier');
            $item = Immobilisation::findOrFail($this->immobilisation_id);
            $avant = $item->toArray();
            $item->update($data);
            app(DepreciationService::class)->genererCalendrier($item->fresh());
            $this->tracer($item, 'MODIFICATION', 'Fiche du matériel modifiée', $avant, $item->fresh()->toArray());
            app(AuditService::class)->logUpdate($item->fresh(), $avant, $item->fresh()->toArray());
            $message = 'Matériel mis à jour avec succès.';
        } else {
            $this->authorize('immobilisation.creer');
            DB::transaction(function () use ($data) {
                $item = Immobilisation::create($data);
                app(DepreciationService::class)->genererCalendrier($item->fresh());
                $this->tracer($item, 'ACQUISITION', 'Acquisition du matériel '.$item->code_qr, null, $item->fresh()->toArray());
                app(AuditService::class)->logCreate($item->fresh());

                AssetAcquired::dispatch(
                    acquisitionCost: $item->valeurAcquisition(),
                    description: $item->designation,
                    assetType: (string) ($item->categorie_id ?? 0),
                    assetId: $item->id,
                    categoryId: (int) ($item->categorie_id ?? 0),
                    date: $item->date_acquisition?->format('Y-m-d'),
                    userId: auth()->id(),
                );
            });
            $message = 'Matériel créé avec succès.';
        }

        $this->showModal = false;
        $this->dispatch('immobilisation-saved');
        $this->dispatch('notify', type: 'success', message: $message);
    }

    private function donnees(): array
    {
        return [
            'code_qr' => $this->immobilisation_id
                ? $this->code_qr
                : app(ReferenceGeneratorService::class)->next('immobilisation'),
            'designation' => $this->designation,
            'description' => $this->description ?: null,
            'marque' => $this->marque ?: null,
            'modele' => $this->modele ?: null,
            'numero_serie' => $this->numero_serie ?: null,
            'quantite' => (int) ($this->quantite ?: 1),
            'categorie_id' => $this->categorie_id,
            'date_acquisition' => $this->date_acquisition,
            'date_mise_en_service' => $this->date_mise_en_service ?: null,
            'duree_utilisation_annees' => $this->duree_utilisation_annees !== '' ? (int) $this->duree_utilisation_annees : null,
            'valeur_acquisition' => $this->valeur_acquisition,
            'valeur_residuelle' => $this->valeur_residuelle !== '' ? (float) $this->valeur_residuelle : 0,
            'reference_facture' => $this->reference_facture ?: null,
            'fournisseur' => $this->fournisseur ?: null,
            'localisation' => $this->localisation ?: null,
            'responsable_id' => $this->responsable_id ?: null,
            'departement_id' => $this->departement_id ?: null,
            'chef_departement_id' => $this->chef_departement_id ?: null,
            'employe_affecte_id' => $this->employe_affecte_id ?: null,
            'projet_id' => $this->projet_id ?: null,
            'bailleur_id' => $this->bailleur_id ?: null,
            'statut' => $this->statut,
        ];
    }

    private function tracer(Immobilisation $immo, string $action, string $libelle, ?array $avant, ?array $apres): void
    {
        ImmobilisationHistorique::create([
            'immobilisation_id' => $immo->id,
            'user_id' => auth()->id(),
            'action' => $action,
            'libelle' => $libelle,
            'ancienne_valeur' => $avant,
            'nouvelle_valeur' => $apres,
            'date_evenement' => now(),
        ]);
    }

    public function render()
    {
        $categories = CategorieImmobilisation::orderBy('nom')->get();
        $departements = Departement::orderBy('nom')->get();
        $employes = $this->departement_id
            ? Employe::where('departement_id', $this->departement_id)->orderBy('nom')->orderBy('prenom')->get()
            : collect();
        $tousEmployes = Employe::orderBy('nom')->orderBy('prenom')->get();
        $projets = Financement::orderBy('intitule')->get();
        $bailleurs = Bailleur::orderBy('nom')->get();
        $comptes = FinancialAccount::where('statut', 'ACTIVE')->orderBy('type')->orderBy('nom')->get();

        return view('livewire.immobilisations.immobilisation-form', compact(
            'categories', 'departements', 'employes', 'tousEmployes', 'projets', 'bailleurs', 'comptes',
        ));
    }
}
