<?php

namespace App\Http\Livewire\RH;

use App\Domain\RH\Models\Departement;
use App\Domain\RH\Models\Employe;
use App\Services\AuditService;
use Illuminate\Support\Str;
use Livewire\Attributes\On;
use Livewire\Component;

class DepartementForm extends Component
{
    public ?int $departement_id = null;

    public string $code = '';

    public string $nom = '';

    public string $description = '';

    public string $responsable_id = '';

    public string $email = '';

    public string $telephone = '';

    public string $localisation = '';

    public string $budget_annuel = '';

    public string $date_creation = '';

    public string $statut = 'ACTIF';

    public bool $showModal = false;

    protected function rules(): array
    {
        $uniqueCode = 'unique:departements,code'.($this->departement_id ? ','.$this->departement_id : '');

        return [
            'code' => 'required|string|max:20|regex:/^[A-Za-z0-9_-]+$/|'.$uniqueCode,
            'nom' => 'required|string|max:150',
            'description' => 'nullable|string|max:1000',
            'responsable_id' => 'nullable|exists:employes,id',
            'email' => 'nullable|email|max:150',
            'telephone' => 'nullable|string|max:30',
            'localisation' => 'nullable|string|max:255',
            'budget_annuel' => 'nullable|numeric|min:0',
            'date_creation' => 'required|date',
            'statut' => 'required|in:ACTIF,INACTIF',
        ];
    }

    #[On('openDepartementForm')]
    public function openCreate(): void
    {
        $this->resetForm();
        $this->date_creation = now()->toDateString();
        $this->showModal = true;
    }

    #[On('openEditDepartement')]
    public function openEdit($id): void
    {
        $departement = Departement::findOrFail($id);
        $this->departement_id = $departement->id;
        $this->code = $departement->code;
        $this->nom = $departement->nom;
        $this->description = $departement->description ?? '';
        $this->responsable_id = (string) $departement->responsable_id;
        $this->email = $departement->email ?? '';
        $this->telephone = $departement->telephone ?? '';
        $this->localisation = $departement->localisation ?? '';
        $this->budget_annuel = $departement->budget_annuel !== null ? (string) $departement->budget_annuel : '';
        $this->date_creation = $departement->date_creation?->toDateString() ?? ($departement->created_at?->toDateString() ?? now()->toDateString());
        $this->statut = $departement->statut;
        $this->resetErrorBag();
        $this->showModal = true;
    }

    public function updatedNom(): void
    {
        if ($this->code === '' && $this->departement_id === null) {
            $this->code = $this->suggestCode($this->nom);
        }
    }

    public function updatedCode(): void
    {
        $this->code = strtoupper($this->code);
    }

    private function suggestCode(string $nom): string
    {
        $code = strtoupper(substr(Str::ascii(preg_replace('/[^A-Za-z0-9]+/', '', $nom) ?? ''), 0, 10));

        return $code === '' ? '' : $code;
    }

    public function resetForm(): void
    {
        $this->departement_id = null;
        $this->code = '';
        $this->nom = '';
        $this->description = '';
        $this->responsable_id = '';
        $this->email = '';
        $this->telephone = '';
        $this->localisation = '';
        $this->budget_annuel = '';
        $this->date_creation = now()->toDateString();
        $this->statut = 'ACTIF';
        $this->resetErrorBag();
    }

    public function save(): void
    {
        if ($this->departement_id) {
            $this->authorize('rh.departement.modifier');
        } else {
            $this->authorize('rh.departement.creer');
        }

        $this->validate($this->rules());

        $data = [
            'code' => strtoupper($this->code),
            'nom' => $this->nom,
            'description' => $this->description ?: null,
            'responsable_id' => $this->responsable_id ?: null,
            'email' => $this->email ?: null,
            'telephone' => $this->telephone ?: null,
            'localisation' => $this->localisation ?: null,
            'budget_annuel' => $this->budget_annuel !== '' ? $this->budget_annuel : null,
            'date_creation' => $this->date_creation,
            'statut' => $this->statut,
            'entite_id' => auth()->user()?->entite_id ?? 1,
        ];

        if ($this->departement_id) {
            $departement = Departement::findOrFail($this->departement_id);
            $old = $departement->toArray();
            $departement->update($data);
            app(AuditService::class)->logUpdate($departement, $old, $departement->fresh()->toArray());
            $message = 'Département mis à jour avec succès.';
        } else {
            $departement = Departement::create($data);
            app(AuditService::class)->logCreate($departement);
            $message = 'Département créé avec succès.';
        }

        $this->showModal = false;
        $this->dispatch('departementSaved');
        $this->dispatch('notify', type: 'success', message: $message);
    }

    public function render()
    {
        $responsables = Employe::where('statut', 'ACTIF')->orderBy('nom')->orderBy('prenom')->get();

        return view('livewire.rh.departement-form', compact('responsables'));
    }
}
