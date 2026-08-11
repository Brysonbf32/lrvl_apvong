<?php

namespace App\Http\Livewire\RH;

use App\Domain\RH\Models\Contrat;
use App\Domain\RH\Models\Employe;
use App\Models\Document;
use App\Services\AuditService;
use Livewire\Attributes\Computed;
use Livewire\Attributes\On;
use Livewire\Component;
use Livewire\WithFileUploads;

class ContratForm extends Component
{
    use WithFileUploads;

    public ?int $contrat_id = null;

    public string $employe_id = '';

    public string $type_contrat = '';

    public string $date_debut = '';

    public string $date_fin = '';

    public string $salaire = '';

    public string $temps_travail = '';

    public string $statut = 'ACTIF';

    public $fichier = null;

    public bool $showModal = false;

    protected function rules(): array
    {
        return [
            'employe_id' => 'required|exists:employes,id',
            'type_contrat' => 'required|string|max:50',
            'date_debut' => 'required|date',
            'date_fin' => 'nullable|date|after_or_equal:date_debut',
            'salaire' => 'required|numeric|min:0',
            'temps_travail' => 'nullable|numeric|min:0|max:168',
            'statut' => 'required|in:ACTIF,TERMINE,RESILIE',
            'fichier' => 'nullable|file|max:10240|mimes:pdf,doc,docx',
        ];
    }

    protected $validationAttributes = [
        'employe_id' => 'employé',
        'type_contrat' => 'type de contrat',
        'date_debut' => 'date de début',
        'date_fin' => 'date de fin',
        'salaire' => 'salaire',
        'temps_travail' => 'temps de travail',
    ];

    #[Computed(persist: false)]
    public function employes()
    {
        return Employe::orderBy('nom')->orderBy('prenom')->get();
    }

    #[On('openContratForm')]
    public function openCreate(): void
    {
        $this->resetForm();
        $this->showModal = true;
    }

    #[On('openEditContrat')]
    public function openEdit($id): void
    {
        $contrat = Contrat::findOrFail($id);
        $this->contrat_id = $contrat->id;
        $this->employe_id = (string) $contrat->employe_id;
        $this->type_contrat = $contrat->type_contrat;
        $this->date_debut = $contrat->date_debut?->format('Y-m-d') ?? '';
        $this->date_fin = $contrat->date_fin?->format('Y-m-d') ?? '';
        $this->salaire = (string) $contrat->salaire;
        $this->temps_travail = $contrat->temps_travail !== null ? (string) $contrat->temps_travail : '';
        $this->statut = $contrat->statut;
        $this->resetErrorBag();
        $this->showModal = true;
    }

    public function resetForm(): void
    {
        $this->contrat_id = null;
        $this->employe_id = '';
        $this->type_contrat = '';
        $this->date_debut = '';
        $this->date_fin = '';
        $this->salaire = '';
        $this->temps_travail = '';
        $this->statut = 'ACTIF';
        $this->fichier = null;
        $this->resetErrorBag();
    }

    public function save(): void
    {
        $this->validate();

        $data = [
            'employe_id' => $this->employe_id,
            'type_contrat' => $this->type_contrat,
            'date_debut' => $this->date_debut,
            'date_fin' => $this->date_fin ?: null,
            'salaire' => $this->salaire,
            'temps_travail' => $this->temps_travail !== '' ? $this->temps_travail : null,
            'statut' => $this->statut,
        ];

        if ($this->fichier) {
            $document = Document::create([
                'table_cible' => 'contrats',
                'enregistrement_id' => 0,
                'nom_fichier' => $this->fichier->getClientOriginalName(),
                'chemin_stockage' => $this->fichier->store('contrats', 'local'),
                'type_mime' => $this->fichier->getMimeType(),
                'taille_octets' => $this->fichier->getSize(),
                'uploaded_by' => auth()->id(),
            ]);
            $data['document_id'] = $document->id;
        }

        if ($this->contrat_id) {
            $contrat = Contrat::findOrFail($this->contrat_id);
            $old = $contrat->toArray();
            $contrat->update($data);
            app(AuditService::class)->logUpdate($contrat, $old, $contrat->fresh()->toArray());
            $message = 'Contrat mis à jour avec succès.';
        } else {
            $contrat = Contrat::create($data);
            app(AuditService::class)->logCreate($contrat);
            $message = 'Contrat créé avec succès.';
        }

        if ($contrat->document_id && $contrat->document) {
            $contrat->document()->update(['enregistrement_id' => $contrat->id]);
        }

        $this->showModal = false;
        $this->resetForm();
        $this->dispatch('contratSaved');
        $this->dispatch('notify', type: 'success', message: $message);
    }

    public function render()
    {
        return view('livewire.rh.contrat-form');
    }
}
