<?php

namespace App\Http\Livewire\Tresorerie;

use App\Domain\RH\Models\Employe;
use App\Domain\Tresorerie\Models\ActiviteAgr;
use App\Services\AuditService;
use Livewire\Attributes\On;
use Livewire\Component;

class ActiviteAgrForm extends Component
{
    public ?int $activite_id = null;

    public string $nom = '';

    public string $type_agr = '';

    public string $description = '';

    public ?int $responsable_id = null;

    public string $statut = 'ACTIVE';

    public bool $showModal = false;

    protected $rules = [
        'nom' => 'required|string|max:255',
        'type_agr' => 'required|string|max:50',
        'description' => 'nullable|string|max:1000',
        'responsable_id' => 'nullable|exists:employes,id',
        'statut' => 'required|string|in:ACTIVE,INACTIVE,TERMINE',
    ];

    #[On('openCreateActivite')]
    public function openCreate(): void
    {
        $this->resetForm();
        $this->showModal = true;
    }

    #[On('openEditActivite')]
    public function openEdit($id): void
    {
        $activite = ActiviteAgr::findOrFail($id);
        $this->activite_id = $activite->id;
        $this->nom = $activite->nom;
        $this->type_agr = $activite->type_agr;
        $this->description = $activite->description;
        $this->responsable_id = $activite->responsable_id;
        $this->statut = $activite->statut;
        $this->resetErrorBag();
        $this->showModal = true;
    }

    public function resetForm(): void
    {
        $this->activite_id = null;
        $this->nom = '';
        $this->type_agr = '';
        $this->description = '';
        $this->responsable_id = null;
        $this->statut = 'ACTIVE';
        $this->resetErrorBag();
    }

    public function save(AuditService $audit): void
    {
        $this->validate();

        $data = [
            'nom' => $this->nom,
            'type_agr' => $this->type_agr,
            'description' => $this->description ?: null,
            'responsable_id' => $this->responsable_id ?: null,
            'statut' => $this->statut,
            'entite_id' => auth()->user()?->entite_id ?? 1,
        ];

        if ($this->activite_id) {
            $activite = ActiviteAgr::findOrFail($this->activite_id);
            $oldValues = $activite->only(['nom', 'type_agr', 'description', 'responsable_id', 'statut']);
            $activite->update($data);
            $audit->logUpdate($activite, $oldValues, $activite->only(['nom', 'type_agr', 'description', 'responsable_id', 'statut']));
            $message = 'Activité mise à jour avec succès.';
        } else {
            $activite = ActiviteAgr::create($data);
            $audit->logCreate($activite, $activite->only(['nom', 'type_agr', 'description', 'responsable_id', 'statut', 'entite_id']));
            $message = 'Activité créée avec succès.';
        }

        $this->showModal = false;
        $this->dispatch('activite-saved');
        $this->dispatch('notify', type: 'success', message: $message);
    }

    public function render()
    {
        $typesBase = ['agriculture', 'elevage', 'commerce', 'artisanat', 'service'];

        $typesBase = collect($typesBase)
            ->merge(ActiviteAgr::query()->whereNotNull('type_agr')->where('type_agr', '!=', '')->distinct()->pluck('type_agr'))
            ->unique()
            ->values()
            ->all();

        return view('livewire.tresorerie.activite-agr-form', [
            'responsables' => Employe::orderBy('nom')->get(),
            'types' => $typesBase,
        ]);
    }
}
