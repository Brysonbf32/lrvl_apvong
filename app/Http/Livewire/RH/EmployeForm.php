<?php

namespace App\Http\Livewire\RH;

use App\Domain\RH\Models\Departement;
use App\Domain\RH\Models\Employe;
use App\Domain\RH\Models\Poste;
use App\Domain\Tresorerie\Models\FinancialAccount;
use App\Services\AuditService;
use App\Services\ReferenceGeneratorService;
use Livewire\Attributes\Computed;
use Livewire\Attributes\On;
use Livewire\Component;

class EmployeForm extends Component
{
    public const OPERATEURS_RDC = [
        'M-Pesa' => 'M-Pesa (Vodacom)',
        'Airtel Money' => 'Airtel Money',
        'Orange Money' => 'Orange Money',
        'Equity Mobile' => 'Equity Mobile (EquityBCDC)',
        'Afri Money' => 'Afri Money (Africell)',
    ];

    public const BANQUES_RDC = [
        'Equity BCDC',
        'Rawbank',
        'BGFI Bank RDC',
        'Ecobank RDC',
        'Afriland First Bank',
        'Access Bank RDC',
        'Standard Bank RDC',
        'Bank of Africa RDC (BOA)',
        'Trust Merchant Bank (TMB)',
        'Stanbic Bank RDC',
        'First Bank DRC',
        'UBA RDC',
        'Sofibanque',
        'Advans Banque Congo',
        'FINCA RDC',
    ];

    public ?Employe $employe = null;

    public bool $isOpen = false;

    public string $matricule = '';

    public string $nom = '';

    public string $prenom = '';

    public string $email = '';

    public string $telephone = '';

    public string $date_naissance = '';

    public string $date_embauche = '';

    public string $sexe = 'M';

    public string $adresse = '';

    public string $statut = 'ACTIF';

    public string $departement_id = '';

    public string $poste_id = '';

    public string $mode_paiement = 'ESPECES';

    public string $compte_financier_id = '';

    public string $banque = '';

    public string $numero_compte = '';

    public string $operateur_mobile = '';

    public string $numero_mobile = '';

    public string $titulaire_mobile = '';

    public array $postes = [];

    protected function rules(): array
    {
        return [
            'nom' => 'required|string|max:100',
            'prenom' => 'required|string|max:100',
            'email' => 'required|email|max:150|unique:employes,email,'.($this->employe?->id ?? 'NULL').',id',
            'telephone' => 'nullable|string|max:20',
            'date_naissance' => 'nullable|date|before:today',
            'date_embauche' => 'required|date|before_or_equal:today',
            'sexe' => 'required|in:M,F',
            'adresse' => 'nullable|string',
            'statut' => 'required|in:ACTIF,CONGE,SUSPENDU,SORTIE',
            'departement_id' => 'required|exists:departements,id',
            'poste_id' => 'required|exists:postes,id|poste_departement:'.$this->departement_id,
            'mode_paiement' => 'required|in:ESPECES,BANQUE,MOBILE_MONEY',
            'compte_financier_id' => 'nullable|exists:financial_accounts,id',
            'banque' => 'required_if:mode_paiement,BANQUE|nullable|string|max:100',
            'numero_compte' => 'required_if:mode_paiement,BANQUE|nullable|string|max:50',
            'operateur_mobile' => 'required_if:mode_paiement,MOBILE_MONEY|nullable|string|max:30',
            'numero_mobile' => 'required_if:mode_paiement,MOBILE_MONEY|nullable|string|max:30',
            'titulaire_mobile' => 'required_if:mode_paiement,MOBILE_MONEY|nullable|string|max:100',
        ];
    }

    protected $validationAttributes = [
        'email' => 'adresse email',
        'telephone' => 'numéro de téléphone',
        'mode_paiement' => 'mode de paiement',
        'compte_financier_id' => 'compte financier',
        'banque' => 'banque',
        'numero_compte' => 'numéro de compte',
        'operateur_mobile' => 'opérateur',
        'numero_mobile' => 'numéro mobile',
        'titulaire_mobile' => 'titulaire',
    ];

    #[Computed(persist: false)]
    public function emailExiste(): bool
    {
        if (! $this->email) {
            return false;
        }

        return Employe::where('email', $this->email)
            ->when($this->employe?->id, fn ($q) => $q->where('id', '!=', $this->employe->id))
            ->exists();
    }

    #[Computed(persist: false)]
    public function telephoneExiste(): bool
    {
        if (! $this->telephone) {
            return false;
        }

        return Employe::where('telephone', $this->telephone)
            ->when($this->employe?->id, fn ($q) => $q->where('id', '!=', $this->employe->id))
            ->exists();
    }

    #[Computed(persist: false)]
    public function prochainMatricule(): string
    {
        return app(ReferenceGeneratorService::class)->preview('employe');
    }

    #[Computed(persist: false)]
    public function peutSauvegarder(): bool
    {
        return ! $this->emailExiste && ! $this->telephoneExiste;
    }

    #[Computed(persist: false)]
    public function comptesBancaires()
    {
        return FinancialAccount::where('type', 'BANK')->orderBy('nom')->get();
    }

    public function mount(): void {}

    #[On('openEmployeForm')]
    public function openCreate(): void
    {
        $this->resetForm();
        $this->matricule = $this->prochainMatricule;
        $this->isOpen = true;
    }

    #[On('openEditEmploye')]
    public function openEdit($id): void
    {
        $this->employe = Employe::findOrFail($id);
        $this->matricule = $this->employe->matricule;
        $this->nom = $this->employe->nom;
        $this->prenom = $this->employe->prenom;
        $this->email = $this->employe->email;
        $this->telephone = $this->employe->telephone ?? '';
        $this->date_naissance = $this->employe->date_naissance?->format('Y-m-d') ?? '';
        $this->date_embauche = $this->employe->date_embauche->format('Y-m-d');
        $this->sexe = $this->employe->sexe;
        $this->adresse = $this->employe->adresse ?? '';
        $this->statut = $this->employe->statut;
        $this->departement_id = (string) $this->employe->departement_id;
        $this->poste_id = (string) $this->employe->poste_id;
        $this->mode_paiement = $this->employe->mode_paiement ?? 'ESPECES';
        $this->compte_financier_id = (string) ($this->employe->compte_financier_id ?? '');
        $this->banque = $this->employe->banque ?? '';
        $this->numero_compte = $this->employe->numero_compte ?? '';
        $this->operateur_mobile = $this->employe->operateur_mobile ?? '';
        $this->numero_mobile = $this->employe->numero_mobile ?? '';
        $this->titulaire_mobile = $this->employe->titulaire_mobile ?? '';
        $this->updatedDepartementId(false);
        $this->poste_id = (string) $this->employe->poste_id;
        $this->isOpen = true;
    }

    public function updatedDepartementId(bool $resetPoste = true): void
    {
        $this->postes = Poste::where('departement_id', $this->departement_id)
            ->orderBy('titre')
            ->get()
            ->toArray();
        if ($resetPoste) {
            $this->poste_id = '';
        }
    }

    public function updatedModePaiement(): void
    {
        $this->resetErrorBag();
    }

    public function save(): void
    {
        $this->validate();

        $data = [
            'nom' => $this->nom,
            'prenom' => $this->prenom,
            'email' => $this->email,
            'telephone' => $this->telephone,
            'date_naissance' => $this->date_naissance ?: null,
            'date_embauche' => $this->date_embauche,
            'sexe' => $this->sexe,
            'adresse' => $this->adresse,
            'statut' => $this->statut,
            'departement_id' => $this->departement_id,
            'poste_id' => $this->poste_id,
            'mode_paiement' => $this->mode_paiement,
            'compte_financier_id' => $this->mode_paiement === 'BANQUE' && $this->compte_financier_id ? $this->compte_financier_id : null,
            'banque' => $this->mode_paiement === 'BANQUE' ? $this->banque : null,
            'numero_compte' => $this->mode_paiement === 'BANQUE' ? $this->numero_compte : null,
            'operateur_mobile' => $this->mode_paiement === 'MOBILE_MONEY' ? $this->operateur_mobile : null,
            'numero_mobile' => $this->mode_paiement === 'MOBILE_MONEY' ? $this->numero_mobile : null,
            'titulaire_mobile' => $this->mode_paiement === 'MOBILE_MONEY' ? $this->titulaire_mobile : null,
        ];

        if ($this->employe) {
            $old = $this->employe->toArray();
            $this->employe->update($data);
            app(AuditService::class)->logUpdate($this->employe, $old, $this->employe->fresh()->toArray());
            $message = 'Employé modifié avec succès.';
        } else {
            // Le matricule est généré automatiquement (non modifiable) par HasAutoReference
            $employe = Employe::create($data);
            app(AuditService::class)->logCreate($employe);
            $message = 'Employé créé avec succès. Matricule : '.$employe->matricule;
        }

        $this->resetForm();
        $this->dispatch('employeSaved');
        $this->dispatch('notify', type: 'success', message: $message);
    }

    public function resetForm(): void
    {
        $this->reset([
            'employe', 'matricule', 'nom', 'prenom', 'email', 'telephone', 'date_naissance',
            'date_embauche', 'sexe', 'adresse', 'statut', 'departement_id', 'poste_id',
            'mode_paiement', 'compte_financier_id', 'banque', 'numero_compte',
            'operateur_mobile', 'numero_mobile', 'titulaire_mobile', 'postes', 'isOpen',
        ]);
    }

    public function render()
    {
        $departements = Departement::orderBy('nom')->get();

        return view('livewire.rh.employe-form', compact('departements'));
    }
}
