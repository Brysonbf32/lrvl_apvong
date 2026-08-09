<?php

declare(strict_types=1);

namespace App\Http\Livewire\Immobilisations;

use App\Domain\Immobilisations\Models\Immobilisation;
use App\Domain\Immobilisations\Models\ImmobilisationAffectation;
use App\Domain\Immobilisations\Models\ImmobilisationHistorique;
use App\Domain\RH\Models\Departement;
use App\Domain\RH\Models\Employe;
use App\Domain\Tresorerie\Models\Financement;
use App\Services\AuditService;
use Livewire\Attributes\On;
use Livewire\Component;

class AffectationForm extends Component
{
    public ?int $immobilisation_id = null;

    public string $departement_id = '';

    public string $chef_departement_id = '';

    public string $employe_id = '';

    public string $projet_id = '';

    public string $localisation = '';

    public string $date_affectation = '';

    public string $motif = '';

    public bool $showModal = false;

    protected function rules(): array
    {
        return [
            'date_affectation' => 'required|date',
            'departement_id' => 'required|exists:departements,id',
            'chef_departement_id' => ['nullable', 'exists:employes,id', function ($attribute, $value, $fail) {
                if ($value && $this->departement_id) {
                    $chef = Employe::find($value);
                    if ($chef && (int) $chef->departement_id !== (int) $this->departement_id) {
                        $fail('Le responsable sélectionné n\'appartient pas au département choisi.');
                    }
                }
            }],
            'employe_id' => ['nullable', 'exists:employes,id', function ($attribute, $value, $fail) {
                if ($value && $this->departement_id) {
                    $employe = Employe::find($value);
                    if ($employe && (int) $employe->departement_id !== (int) $this->departement_id) {
                        $fail('L\'employé sélectionné n\'appartient pas au département choisi.');
                    }
                }
            }],
            'projet_id' => 'nullable|exists:financements,id',
            'localisation' => 'nullable|string|max:150',
            'motif' => 'nullable|string|max:500',
        ];
    }

    public function updatedDepartementId($value): void
    {
        $this->chef_departement_id = '';
        $this->employe_id = '';
        $this->resetErrorBag('chef_departement_id', 'employe_id');

        if (! $value) {
            return;
        }

        $departement = Departement::find($value);
        if ($departement?->responsable_id) {
            $this->chef_departement_id = (string) $departement->responsable_id;
        }
    }

    #[On('openAffectation')]
    public function open($id): void
    {
        $this->immobilisation_id = (int) $id;
        $immo = Immobilisation::findOrFail($this->immobilisation_id);

        $this->departement_id = (string) ($immo->departement_id ?? '');
        $this->chef_departement_id = (string) ($immo->chef_departement_id ?? '');
        $this->employe_id = (string) ($immo->employe_affecte_id ?? '');
        $this->projet_id = (string) ($immo->projet_id ?? '');
        $this->localisation = $immo->localisation ?? '';
        $this->date_affectation = now()->toDateString();
        $this->motif = '';
        $this->resetErrorBag();
        $this->showModal = true;
    }

    public function resetForm(): void
    {
        $this->reset('departement_id', 'chef_departement_id', 'employe_id', 'projet_id', 'localisation', 'date_affectation', 'motif');
        $this->immobilisation_id = null;
        $this->resetErrorBag();
    }

    public function save(): void
    {
        $this->authorize('immobilisation.affecter');
        $this->validate();

        $immo = Immobilisation::findOrFail($this->immobilisation_id);
        $avant = $immo->only(['departement_id', 'chef_departement_id', 'employe_affecte_id', 'projet_id', 'localisation']);

        $immo->update([
            'departement_id' => $this->departement_id ?: null,
            'chef_departement_id' => $this->chef_departement_id ?: null,
            'employe_affecte_id' => $this->employe_id ?: null,
            'projet_id' => $this->projet_id ?: null,
            'localisation' => $this->localisation ?: null,
        ]);

        ImmobilisationAffectation::create([
            'immobilisation_id' => $immo->id,
            'departement_id' => $this->departement_id,
            'chef_departement_id' => $this->chef_departement_id ?: null,
            'employe_id' => $this->employe_id ?: null,
            'projet_id' => $this->projet_id ?: null,
            'localisation' => $this->localisation ?: null,
            'date_affectation' => $this->date_affectation,
            'motif' => $this->motif ?: null,
            'cree_par' => auth()->id(),
        ]);

        $departement = Departement::find($this->departement_id);
        $employe = Employe::find($this->employe_id);

        ImmobilisationHistorique::create([
            'immobilisation_id' => $immo->id,
            'user_id' => auth()->id(),
            'action' => 'AFFECTATION',
            'libelle' => 'Affectation au département '.($departement?->nom ?? '').($employe ? ' — '.$employe->nomComplet() : ''),
            'ancienne_valeur' => $avant,
            'nouvelle_valeur' => $immo->only(['departement_id', 'chef_departement_id', 'employe_affecte_id', 'projet_id', 'localisation']),
            'commentaire' => $this->motif ?: null,
            'date_evenement' => now(),
        ]);

        app(AuditService::class)->logUpdate($immo->fresh(), $avant, $immo->fresh()->toArray());

        $this->showModal = false;
        $this->dispatch('immobilisation-refresh');
        $this->dispatch('notify', type: 'success', message: 'Matériel affecté avec succès.');
    }

    public function render()
    {
        $departements = Departement::orderBy('nom')->get();
        $employes = $this->departement_id
            ? Employe::where('departement_id', $this->departement_id)->orderBy('nom')->orderBy('prenom')->get()
            : collect();
        $projets = Financement::orderBy('intitule')->get();

        return view('livewire.immobilisations.affectation-form', compact('departements', 'employes', 'projets'));
    }
}
