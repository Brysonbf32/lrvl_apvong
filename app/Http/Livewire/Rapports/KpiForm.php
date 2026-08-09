<?php

namespace App\Http\Livewire\Rapports;

use App\Domain\Core\Models\Kpi;
use Livewire\Attributes\On;
use Livewire\Component;

class KpiForm extends Component
{
    public ?int $kpi_id = null;

    public string $nom = '';

    public string $description = '';

    public string $module = '';

    public string $formule_calcul = '';

    public ?float $valeur_cible = null;

    public bool $showModal = false;

    protected $rules = [
        'nom' => 'required|string|max:200',
        'description' => 'nullable|string',
        'module' => 'required|string|max:50',
        'formule_calcul' => 'nullable|string',
        'valeur_cible' => 'nullable|numeric|min:0',
    ];

    #[On('openCreateKpi')]
    public function openCreate(): void
    {
        $this->resetForm();
        $this->showModal = true;
    }

    #[On('openEditKpi')]
    public function openEdit($id): void
    {
        $kpi = Kpi::findOrFail($id);
        $this->kpi_id = $kpi->id;
        $this->nom = $kpi->nom;
        $this->description = $kpi->description;
        $this->module = $kpi->module;
        $this->formule_calcul = $kpi->formule_calcul;
        $this->valeur_cible = $kpi->valeur_cible;
        $this->resetErrorBag();
        $this->showModal = true;
    }

    public function resetForm(): void
    {
        $this->kpi_id = null;
        $this->nom = '';
        $this->description = '';
        $this->module = '';
        $this->formule_calcul = '';
        $this->valeur_cible = null;
        $this->resetErrorBag();
    }

    public function save(): void
    {
        $this->validate();

        $data = [
            'nom' => $this->nom,
            'description' => $this->description,
            'module' => $this->module,
            'formule_calcul' => $this->formule_calcul,
            'valeur_cible' => $this->valeur_cible,
        ];

        if ($this->kpi_id) {
            $kpi = Kpi::findOrFail($this->kpi_id);
            $kpi->update($data);
            $message = 'KPI mis à jour avec succès.';
        } else {
            Kpi::create($data);
            $message = 'KPI créé avec succès.';
        }

        $this->showModal = false;
        $this->dispatch('kpi-saved');
        $this->dispatch('notify', type: 'success', message: $message);
    }

    public function render()
    {
        $modules = Kpi::select('module')->distinct()->orderBy('module')->pluck('module');

        return view('livewire.rapports.kpi-form', compact('modules'));
    }
}
