<?php

namespace App\Http\Livewire\Comptabilite;

use App\Domain\Comptabilite\Models\PlanComptable;
use App\Services\ReferenceGeneratorService;
use Livewire\Attributes\On;
use Livewire\Component;

class PlanComptableForm extends Component
{
    public ?int $compte_id = null;

    public string $code = '';

    public string $libelle = '';

    public string $classe = '';

    public string $type_compte = 'ACTIF';

    public ?int $compte_parent_id = null;

    public bool $is_active = true;

    public bool $showModal = false;

    protected $rules = [
        'code' => 'required|string|max:20',
        'libelle' => 'required|string|max:200',
        'classe' => 'required|string|max:5',
        'type_compte' => 'required|string|in:ACTIF,PASSIF,CHARGE,PRODUIT',
        'compte_parent_id' => 'nullable|exists:plan_comptable,id',
        'is_active' => 'boolean',
    ];

    #[On('openCreateCompte')]
    public function openCreate(): void
    {
        abort_unless(auth()->user()?->can('compabilite.plan-comptable.creer') && auth()->user()->entite_id, 403);

        $this->resetForm();
        $this->showModal = true;
    }

    public function updatedClasse($value): void
    {
        if (! $this->compte_id && $value) {
            $this->code = app(ReferenceGeneratorService::class)->prochainCodeCompte($value, $this->compte_parent_id);
        }
    }

    public function updatedCompteParentId($value): void
    {
        if (! $this->compte_id) {
            $this->code = app(ReferenceGeneratorService::class)->prochainCodeCompte($this->classe ?: '1', $value ?: null);
        }
    }

    #[On('openEditCompte')]
    public function openEdit($id): void
    {
        abort_unless(auth()->user()?->can('compabilite.plan-comptable.modifier') && auth()->user()->entite_id, 403);

        $compte = PlanComptable::where('entite_id', auth()->user()->entite_id)->findOrFail($id);
        $this->compte_id = $compte->id;
        $this->code = $compte->code;
        $this->libelle = $compte->libelle;
        $this->classe = $compte->classe;
        $this->type_compte = $compte->type_compte;
        $this->compte_parent_id = $compte->compte_parent_id;
        $this->is_active = $compte->is_active;
        $this->resetErrorBag();
        $this->showModal = true;
    }

    public function resetForm(): void
    {
        $this->compte_id = null;
        $this->code = '';
        $this->libelle = '';
        $this->classe = '';
        $this->type_compte = 'ACTIF';
        $this->compte_parent_id = null;
        $this->is_active = true;
        $this->resetErrorBag();
    }

    public function save(): void
    {
        $user = auth()->user();
        abort_unless($user?->can($this->compte_id ? 'compabilite.plan-comptable.modifier' : 'compabilite.plan-comptable.creer') && $user->entite_id, 403);

        $this->validate();

        if ($this->compte_parent_id && ! PlanComptable::where('entite_id', $user->entite_id)->whereKey($this->compte_parent_id)->exists()) {
            $this->addError('compte_parent_id', 'Le compte parent doit appartenir à votre entité.');

            return;
        }

        $data = [
            'code' => $this->code,
            'libelle' => $this->libelle,
            'classe' => $this->classe,
            'type_compte' => $this->type_compte,
            'compte_parent_id' => $this->compte_parent_id ?: null,
            'is_active' => $this->is_active,
            'entite_id' => $user->entite_id,
        ];

        if ($this->compte_id) {
            $compte = PlanComptable::where('entite_id', $user->entite_id)->findOrFail($this->compte_id);
            $compte->update($data);
            $message = 'Compte mis à jour avec succès.';
        } else {
            // Code OHADA généré automatiquement selon la classe et le parent.
            $data['code'] = app(ReferenceGeneratorService::class)
                ->prochainCodeCompte($this->classe, $this->compte_parent_id);
            PlanComptable::create($data);
            $message = 'Compte créé avec succès.';
        }

        $this->showModal = false;
        $this->dispatch('compte-saved');
        $this->dispatch('notify', type: 'success', message: $message);
    }

    public function render()
    {
        return view('livewire.comptabilite.plan-comptable-form', [
            'comptesParents' => PlanComptable::where('entite_id', auth()->user()?->entite_id)
                ->where(function ($q) {
                    $q->whereNull('compte_parent_id')
                        ->orWhere('id', $this->compte_parent_id);
                })->orderBy('code')->get(),
        ]);
    }
}
