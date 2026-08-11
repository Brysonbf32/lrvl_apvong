<?php

namespace App\Http\Livewire\Paie;

use App\Domain\Paie\Models\AvancePret;
use App\Domain\RH\Models\Employe;
use Illuminate\Validation\Rule;
use Livewire\Attributes\On;
use Livewire\Component;

class AvancePretForm extends Component
{
    public ?int $avance_pret_id = null;

    public string $employe_id = '';

    public string $type = 'AVANCE';

    public string $montant = '';

    public string $motif = '';

    public string $date_demande = '';

    public string $date_debut_retenue = '';

    public string $nb_echeances = '';

    public string $echeance_montant = '';

    public bool $showModal = false;

    protected function rules(): array
    {
        return [
            'employe_id' => ['required', 'exists:employes,id'],
            'type' => ['required', Rule::in(['AVANCE', 'PRET'])],
            'montant' => ['required', 'numeric', 'gt:0'],
            'motif' => ['required', 'string', 'max:255'],
            'date_demande' => ['required', 'date'],
            'date_debut_retenue' => ['required', 'date'],
            'nb_echeances' => ['nullable', 'integer', 'min:1'],
            'echeance_montant' => ['nullable', 'numeric', 'gt:0'],
        ];
    }

    protected $validationAttributes = [
        'employe_id' => 'employé',
        'montant' => 'montant',
        'motif' => 'motif',
        'date_demande' => 'date de demande',
        'date_debut_retenue' => 'date de début de retenue',
        'nb_echeances' => 'nombre d’échéances',
        'echeance_montant' => 'échéance mensuelle',
    ];

    #[On('openCreateAvancePret')]
    public function openCreate(): void
    {
        $this->resetForm();
        $this->date_demande = now()->toDateString();
        $this->showModal = true;
    }

    #[On('openEditAvancePret')]
    public function openEdit($id): void
    {
        $avance = AvancePret::findOrFail($id);
        $this->avance_pret_id = $avance->id;
        $this->employe_id = (string) $avance->employe_id;
        $this->type = $avance->type;
        $this->montant = (string) $avance->montant;
        $this->motif = $avance->motif;
        $this->date_demande = $avance->date_demande?->toDateString() ?? now()->toDateString();
        $this->date_debut_retenue = $avance->date_debut_retenue?->toDateString() ?? '';
        $this->nb_echeances = $avance->nb_echeances ? (string) $avance->nb_echeances : '';
        $this->echeance_montant = $avance->echeance_montant ? (string) $avance->echeance_montant : '';
        $this->resetErrorBag();
        $this->showModal = true;
    }

    public function resetForm(): void
    {
        $this->avance_pret_id = null;
        $this->employe_id = '';
        $this->type = 'AVANCE';
        $this->montant = '';
        $this->motif = '';
        $this->date_demande = '';
        $this->date_debut_retenue = '';
        $this->nb_echeances = '';
        $this->echeance_montant = '';
        $this->resetErrorBag();
    }

    public function save(): void
    {
        $this->validate();

        $montant = (float) $this->montant;
        $nbEcheances = $this->nb_echeances !== '' ? (int) $this->nb_echeances : null;
        $echeance = $this->echeance_montant !== '' ? (float) $this->echeance_montant : null;

        if ($nbEcheances && ! $echeance) {
            $echeance = round($montant / $nbEcheances, 2);
        }

        $data = [
            'employe_id' => $this->employe_id,
            'type' => $this->type,
            'montant' => $montant,
            'motif' => $this->motif,
            'date_demande' => $this->date_demande,
            'date_debut_retenue' => $this->date_debut_retenue ?: null,
            'nb_echeances' => $nbEcheances,
            'echeance_montant' => $echeance,
        ];

        if ($this->avance_pret_id) {
            $avance = AvancePret::findOrFail($this->avance_pret_id);
            $avance->update($data);
            $message = $avance->typeLabel().' mis à jour avec succès.';
        } else {
            $data['statut'] = 'EN_ATTENTE';
            $data['solde_restant'] = $montant;
            $data['cree_par'] = auth()->id();
            $avance = AvancePret::create($data);
            $message = $avance->typeLabel().' créé(e) avec succès (en attente de validation).';
        }

        $this->showModal = false;
        $this->dispatch('avance-pret-saved');
        $this->dispatch('notify', type: 'success', message: $message);
    }

    public function render()
    {
        $employes = Employe::where('statut', 'ACTIF')->orderBy('nom')->orderBy('prenom')->get();

        return view('livewire.paie.avance-pret-form', compact('employes'));
    }
}
