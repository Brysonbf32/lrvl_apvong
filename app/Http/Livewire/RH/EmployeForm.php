<?php

namespace App\Http\Livewire\RH;

use App\Domain\RH\Models\Departement;
use App\Domain\RH\Models\Employe;
use App\Domain\RH\Models\Poste;
use Livewire\Attributes\Computed;
use Livewire\Attributes\On;
use Livewire\Component;

class EmployeForm extends Component
{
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
    public array $postes = [];

    protected function rules(): array
    {
        return [
            'matricule' => 'required|string|max:50|unique:employes,matricule,' . ($this->employe?->id ?? 'NULL') . ',id',
            'nom' => 'required|string|max:100',
            'prenom' => 'required|string|max:100',
            'email' => 'required|email|max:150|unique:employes,email,' . ($this->employe?->id ?? 'NULL') . ',id',
            'telephone' => 'nullable|string|max:20',
            'date_naissance' => 'nullable|date|before:today',
            'date_embauche' => 'required|date|before_or_equal:today',
            'sexe' => 'required|in:M,F',
            'adresse' => 'nullable|string',
            'statut' => 'required|in:ACTIF,CONGE,SUSPENDU,SORTIE',
            'departement_id' => 'required|exists:departements,id',
            'poste_id' => 'required|exists:postes,id',
        ];
    }

    protected $validationAttributes = [
        'matricule' => 'matricule',
        'email' => 'adresse email',
        'telephone' => 'numéro de téléphone',
    ];

    #[Computed(persist: false)]
    public function emailExiste(): bool
    {
        if (!$this->email) return false;
        return Employe::where('email', $this->email)
            ->when($this->employe?->id, fn($q) => $q->where('id', '!=', $this->employe->id))
            ->exists();
    }

    #[Computed(persist: false)]
    public function telephoneExiste(): bool
    {
        if (!$this->telephone) return false;
        return Employe::where('telephone', $this->telephone)
            ->when($this->employe?->id, fn($q) => $q->where('id', '!=', $this->employe->id))
            ->exists();
    }

    #[Computed(persist: false)]
    public function matriculeExiste(): bool
    {
        if (!$this->matricule) return false;
        return Employe::where('matricule', $this->matricule)
            ->when($this->employe?->id, fn($q) => $q->where('id', '!=', $this->employe->id))
            ->exists();
    }

    #[Computed(persist: false)]
    public function prochainMatricule(): string
    {
        return app(\App\Services\ReferenceGeneratorService::class)->preview('employe');
    }

    #[Computed(persist: false)]
    public function peutSauvegarder(): bool
    {
        return !$this->emailExiste && !$this->telephoneExiste && !$this->matriculeExiste;
    }

    public function mount(): void
    {
    }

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
        $this->updatedDepartementId();
        $this->isOpen = true;
    }

    public function updatedDepartementId(): void
    {
        $this->postes = Poste::where('departement_id', $this->departement_id)
            ->orderBy('titre')
            ->get()
            ->toArray();
        $this->poste_id = '';
    }

    public function save(): void
    {
        $this->validate();

        $data = [
            'matricule' => $this->matricule,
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
        ];

        if ($this->employe) {
            $this->employe->update($data);
            $message = 'Employé modifié avec succès.';
        } else {
            Employe::create($data);
            $message = 'Employé créé avec succès.';
        }

        $this->resetForm();
        $this->dispatch('employeSaved');
        $this->dispatch('notify', type: 'success', message: $message);
    }

    public function resetForm(): void
    {
        $this->reset(['employe', 'matricule', 'nom', 'prenom', 'email', 'telephone', 'date_naissance', 'date_embauche', 'sexe', 'adresse', 'statut', 'departement_id', 'poste_id', 'postes', 'isOpen']);
    }

    public function render()
    {
        $departements = Departement::orderBy('nom')->get();
        return view('livewire.rh.employe-form', compact('departements'));
    }
}
