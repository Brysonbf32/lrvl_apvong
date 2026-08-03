<?php

namespace App\Http\Livewire\Comptabilite;

use App\Domain\Comptabilite\Models\DeclarationTva;
use Livewire\Attributes\On;
use Livewire\Component;

class DeclarationTvaForm extends Component
{
    public ?int $declaration_id = null;

    public string $periode = '';

    public string $montant_collectee = '';

    public string $montant_deductible = '';

    public string $montant_du = '';

    public string $statut = 'BROUILLON';

    public string $date_declaration = '';

    public bool $showModal = false;

    protected $rules = [
        'periode' => 'required|string|max:7',
        'montant_collectee' => 'required|numeric|min:0',
        'montant_deductible' => 'required|numeric|min:0',
        'montant_du' => 'required|numeric|min:0',
        'statut' => 'required|string|in:BROUILLON,VALIDE,ANNULE',
        'date_declaration' => 'required|date',
    ];

    #[On('openCreateDeclarationTva')]
    public function openCreate(): void
    {
        $this->resetForm();
        $this->showModal = true;
    }

    #[On('openEditDeclarationTva')]
    public function openEdit($id): void
    {
        $declaration = DeclarationTva::findOrFail($id);
        $this->declaration_id = $declaration->id;
        $this->periode = $declaration->periode;
        $this->montant_collectee = (string) $declaration->montant_collectee;
        $this->montant_deductible = (string) $declaration->montant_deductible;
        $this->montant_du = (string) $declaration->montant_du;
        $this->statut = $declaration->statut;
        $this->date_declaration = $declaration->date_declaration?->format('Y-m-d') ?? '';
        $this->resetErrorBag();
        $this->showModal = true;
    }

    public function resetForm(): void
    {
        $this->declaration_id = null;
        $this->periode = now()->format('Y-m');
        $this->montant_collectee = '';
        $this->montant_deductible = '';
        $this->montant_du = '';
        $this->statut = 'BROUILLON';
        $this->date_declaration = now()->toDateString();
        $this->resetErrorBag();
    }

    /**
     * Calcule la TVA collectée (4451) et déductible (4452) depuis les écritures
     * comptabilisées de la période, conformément au référentiel SYSCOHADA.
     */
    public function calculerDepuisEcritures(): void
    {
        $from = $this->periode ? $this->periode . '-01' : null;
        $to = $this->periode ? date('Y-m-t', strtotime($this->periode . '-01')) : null;

        $tva = app(\App\Services\ComptabiliteService::class)->tva(null, $from, $to);

        $this->montant_collectee = number_format($tva['collectee'], 2, '.', '');
        $this->montant_deductible = number_format($tva['deductible'], 2, '.', '');
        $this->montant_du = number_format($tva['a_payer'], 2, '.', '');

        $this->dispatch('notify', type: 'success', message: 'TVA calculée depuis les écritures comptabilisées de la période.');
    }

    public function save(): void
    {
        $this->validate();

        $data = [
            'periode' => $this->periode,
            'montant_collectee' => $this->montant_collectee,
            'montant_deductible' => $this->montant_deductible,
            'montant_du' => $this->montant_du,
            'statut' => $this->statut,
            'date_declaration' => $this->date_declaration,
            'entite_id' => auth()->user()?->entite_id ?? 1,
        ];

        if ($this->declaration_id) {
            $declaration = DeclarationTva::findOrFail($this->declaration_id);
            $declaration->update($data);
            $message = 'Déclaration TVA mise à jour avec succès.';
        } else {
            DeclarationTva::create($data);
            $message = 'Déclaration TVA créée avec succès.';
        }

        $this->showModal = false;
        $this->dispatch('declaration-tva-saved');
        $this->dispatch('notify', type: 'success', message: $message);
    }

    public function render()
    {
        return view('livewire.comptabilite.declaration-tva-form');
    }
}
