<?php

namespace App\Http\Livewire\RH;

use App\Domain\RH\Models\Employe;
use App\Domain\RH\Models\EmployeRepartition;
use App\Domain\Tresorerie\Models\Financement;
use App\Services\AuditService;
use Illuminate\Support\Facades\DB;
use Livewire\Attributes\Computed;
use Livewire\Attributes\On;
use Livewire\Component;

class RepartitionForm extends Component
{
    public ?int $repartition_id = null;

    public string $employe_id = '';

    public string $financement_id = '';

    public string $pourcentage = '';

    public string $date_debut = '';

    public string $date_fin = '';

    public bool $showModal = false;

    protected function rules(): array
    {
        return [
            'employe_id' => 'required|exists:employes,id',
            'financement_id' => 'required|exists:financements,id',
            'pourcentage' => 'required|numeric|gt:0|lte:100',
            'date_debut' => 'required|date',
            'date_fin' => 'nullable|date|after_or_equal:date_debut',
        ];
    }

    protected $validationAttributes = [
        'employe_id' => 'employé',
        'financement_id' => 'financement',
        'pourcentage' => 'pourcentage',
        'date_debut' => 'date de début',
        'date_fin' => 'date de fin',
    ];

    #[Computed(persist: false)]
    public function employes()
    {
        return Employe::where('statut', 'ACTIF')->orderBy('nom')->orderBy('prenom')->get();
    }

    #[Computed(persist: false)]
    public function financements()
    {
        return Financement::whereIn('statut', ['ACTIF', 'SUSPENDU'])
            ->orderBy('intitule')
            ->get();
    }

    #[On('openRepartitionForm')]
    public function openCreate(): void
    {
        $this->resetForm();
        $this->showModal = true;
    }

    #[On('openEditRepartition')]
    public function openEdit($id): void
    {
        $repartition = EmployeRepartition::findOrFail($id);
        $this->repartition_id = $repartition->id;
        $this->employe_id = (string) $repartition->employe_id;
        $this->financement_id = (string) $repartition->financement_id;
        $this->pourcentage = (string) $repartition->pourcentage;
        $this->date_debut = $repartition->date_debut?->format('Y-m-d') ?? '';
        $this->date_fin = $repartition->date_fin?->format('Y-m-d') ?? '';
        $this->resetErrorBag();
        $this->showModal = true;
    }

    public function resetForm(): void
    {
        $this->repartition_id = null;
        $this->employe_id = '';
        $this->financement_id = '';
        $this->pourcentage = '';
        $this->date_debut = '';
        $this->date_fin = '';
        $this->resetErrorBag();
    }

    public function save(): void
    {
        $this->validate();

        if (! $this->repartitionEstComplete()) {
            $this->addError('pourcentage', 'La somme des pourcentages de répartition doit être égale à 100 % sur la période couverte.');

            return;
        }

        $data = [
            'employe_id' => $this->employe_id,
            'financement_id' => $this->financement_id,
            'pourcentage' => $this->pourcentage,
            'date_debut' => $this->date_debut,
            'date_fin' => $this->date_fin ?: null,
            'cree_par' => auth()->id(),
        ];

        if ($this->repartition_id) {
            $repartition = EmployeRepartition::findOrFail($this->repartition_id);
            $old = $repartition->toArray();
            $repartition->update($data);
            app(AuditService::class)->logUpdate($repartition, $old, $repartition->fresh()->toArray());
            $message = 'Répartition mise à jour avec succès.';
        } else {
            $repartition = EmployeRepartition::create($data);
            app(AuditService::class)->logCreate($repartition);
            $message = 'Répartition créée avec succès.';
        }

        $this->showModal = false;
        $this->resetForm();
        $this->dispatch('repartitionSaved');
        $this->dispatch('notify', type: 'success', message: $message);
    }

    /**
     * La somme des pourcentages couvrant la période de la ligne courante (y
     * compris elle-même) doit valoir exactement 100 %.
     */
    private function repartitionEstComplete(): bool
    {
        $debut = $this->date_debut;
        $fin = $this->date_fin;

        $somme = DB::table('employe_repartitions')
            ->where('employe_id', $this->employe_id)
            ->when($this->repartition_id, fn ($q) => $q->where('id', '!=', $this->repartition_id))
            ->where('date_debut', '<=', $fin ?: '9999-12-31')
            ->where(function ($q) use ($debut) {
                $q->whereNull('date_fin')->orWhere('date_fin', '>=', $debut);
            })
            ->sum('pourcentage');

        return abs((float) $somme + (float) $this->pourcentage - 100) < 0.01;
    }

    public function render()
    {
        return view('livewire.rh.repartition-form');
    }
}
