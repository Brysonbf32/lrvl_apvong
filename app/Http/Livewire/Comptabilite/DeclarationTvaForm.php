<?php

namespace App\Http\Livewire\Comptabilite;

use App\Domain\Comptabilite\Models\DeclarationTva;
use App\Services\ComptabiliteService;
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
        'periode' => 'required|date_format:Y-m',
        'montant_collectee' => 'required|numeric|min:0',
        'montant_deductible' => 'required|numeric|min:0',
        'montant_du' => 'required|numeric|min:0',
        'date_declaration' => 'required|date',
    ];

    #[On('openCreateDeclarationTva')]
    public function openCreate(): void
    {
        abort_unless(auth()->user()?->can('compabilite.tva.declarer') && auth()->user()->entite_id, 403);

        $this->resetForm();
        $this->showModal = true;
    }

    #[On('openEditDeclarationTva')]
    public function openEdit($id): void
    {
        $user = auth()->user();
        abort_unless($user?->can('compabilite.tva.declarer') && $user->entite_id, 403);

        $declaration = DeclarationTva::where('entite_id', $user->entite_id)->findOrFail($id);
        if ($declaration->statut !== 'BROUILLON') {
            $this->dispatch('notify', type: 'error', message: 'Seule une déclaration brouillon peut être modifiée.');

            return;
        }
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
        abort_unless(auth()->user()?->can('compabilite.tva.declarer') && auth()->user()->entite_id, 403);

        $from = $this->periode ? $this->periode.'-01' : null;
        $to = $this->periode ? date('Y-m-t', strtotime($this->periode.'-01')) : null;

        $tva = app(ComptabiliteService::class)->tva(null, $from, $to);

        $this->montant_collectee = number_format($tva['collectee'], 2, '.', '');
        $this->montant_deductible = number_format($tva['deductible'], 2, '.', '');
        $this->montant_du = number_format($tva['a_payer'], 2, '.', '');

        $this->dispatch('notify', type: 'success', message: 'TVA calculée depuis les écritures comptabilisées de la période.');
    }

    public function save(): void
    {
        $user = auth()->user();
        abort_unless($user?->can('compabilite.tva.declarer') && $user->entite_id, 403);

        $this->validate();

        $montantDu = max(0, (float) $this->montant_collectee - (float) $this->montant_deductible);

        $data = [
            'periode' => $this->periode,
            'montant_collectee' => $this->montant_collectee,
            'montant_deductible' => $this->montant_deductible,
            'montant_du' => $montantDu,
            'statut' => 'BROUILLON',
            'date_declaration' => $this->date_declaration,
            'entite_id' => $user->entite_id,
        ];

        if ($this->declaration_id) {
            $declaration = DeclarationTva::where('entite_id', $user->entite_id)->findOrFail($this->declaration_id);
            if ($declaration->statut !== 'BROUILLON') {
                $this->dispatch('notify', type: 'error', message: 'Seule une déclaration brouillon peut être modifiée.');

                return;
            }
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
