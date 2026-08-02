<?php

namespace App\Http\Livewire\Immobilisations;

use App\Domain\Immobilisations\Models\Amortissement;
use App\Domain\Immobilisations\Models\Immobilisation;
use App\Domain\Comptabilite\Models\ExerciceComptable;
use App\Events\AssetDepreciated;
use Livewire\Attributes\On;
use Livewire\Component;

class AmortissementForm extends Component
{
    public ?int $amortissement_id = null;

    public string $immobilisation_id = '';
    public string $exercice_id = '';
    public string $annuite = '';
    public string $valeur_nette_comptable = '';
    public string $date_calcul = '';

    public bool $showModal = false;

    protected $rules = [
        'immobilisation_id' => 'required|exists:immobilisations,id',
        'exercice_id' => 'required|exists:exercices_comptables,id',
        'annuite' => 'required|numeric|min:0',
        'valeur_nette_comptable' => 'required|numeric|min:0',
        'date_calcul' => 'required|date',
    ];

    #[On('openCreateAmortissement')]
    public function openCreate(): void
    {
        $this->resetForm();
        $this->showModal = true;
    }

    #[On('openEditAmortissement')]
    public function openEdit($id): void
    {
        $item = Amortissement::findOrFail($id);
        $this->amortissement_id = $item->id;
        $this->immobilisation_id = (string) $item->immobilisation_id;
        $this->exercice_id = (string) $item->exercice_id;
        $this->annuite = (string) $item->annuite;
        $this->valeur_nette_comptable = (string) $item->valeur_nette_comptable;
        $this->date_calcul = $item->date_calcul?->format('Y-m-d') ?? '';
        $this->resetErrorBag();
        $this->showModal = true;
    }

    public function resetForm(): void
    {
        $this->amortissement_id = null;
        $this->immobilisation_id = '';
        $this->exercice_id = '';
        $this->annuite = '';
        $this->valeur_nette_comptable = '';
        $this->date_calcul = '';
        $this->resetErrorBag();
    }

    public function save(): void
    {
        $this->validate();

        $data = [
            'immobilisation_id' => $this->immobilisation_id,
            'exercice_id' => $this->exercice_id,
            'annuite' => $this->annuite,
            'valeur_nette_comptable' => $this->valeur_nette_comptable,
            'date_calcul' => $this->date_calcul,
        ];

        if ($this->amortissement_id) {
            $item = Amortissement::findOrFail($this->amortissement_id);
            $item->update($data);
            $message = 'Amortissement mis à jour avec succès.';
        } else {
            $item = Amortissement::create($data);

            $immobilisation = Immobilisation::find($this->immobilisation_id);
            $assetLabel = $immobilisation?->designation ?? 'Immobilisation #' . $this->immobilisation_id;
            $exercice = ExerciceComptable::find($this->exercice_id);
            $periode = $exercice ? (string) $exercice->annee : now()->format('Y');

            AssetDepreciated::dispatch(
                amount: (float) $this->annuite,
                description: $assetLabel,
                assetId: (int) $this->immobilisation_id,
                period: $periode,
                date: $this->date_calcul,
                userId: auth()->id(),
            );

            $message = 'Amortissement créé avec succès.';
        }

        $this->showModal = false;
        $this->dispatch('amortissement-saved');
        $this->dispatch('notify', type: 'success', message: $message);
    }

    public function render()
    {
        $immobilisations = Immobilisation::orderBy('designation')->get();
        $exercices = ExerciceComptable::orderBy('annee', 'desc')->get();

        return view('livewire.immobilisations.amortissement-form', compact('immobilisations', 'exercices'));
    }
}
