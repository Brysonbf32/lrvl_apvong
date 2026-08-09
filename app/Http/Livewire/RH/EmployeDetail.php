<?php

namespace App\Http\Livewire\RH;

use App\Domain\RH\Models\Employe;
use App\Models\AuditTrail;
use App\Models\Document;
use App\Services\AuditService;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Storage;
use Livewire\Component;
use Livewire\WithFileUploads;
use Symfony\Component\HttpFoundation\StreamedResponse;

class EmployeDetail extends Component
{
    use WithFileUploads;

    public Employe $employe;

    public string $onglet = 'resume';

    public string $commentaire = '';

    public $fichier = null;

    protected $queryString = ['onglet'];

    public function mount(Employe $employe): void
    {
        $this->employe = $employe;
    }

    public function setOnglet(string $onglet): void
    {
        $this->onglet = in_array($onglet, ['resume', 'contrats', 'presences', 'conges', 'evaluations', 'documents', 'audit'])
            ? $onglet
            : 'resume';
    }

    public function ajouterCommentaire(AuditService $audit): void
    {
        $this->validate(['commentaire' => 'required|string|max:2000']);

        $audit->logCustom(
            action: 'COMMENT',
            table: 'employes',
            recordId: $this->employe->id,
            newValues: ['commentaire' => $this->commentaire],
        );

        $this->commentaire = '';
        $this->dispatch('notify', type: 'success', message: 'Commentaire ajouté.');
    }

    public function ajouterDocument(): void
    {
        $this->validate([
            'fichier' => 'required|file|max:10240|mimes:pdf,doc,docx,xls,xlsx,csv,png,jpg,jpeg,zip',
        ]);

        $fichier = $this->fichier;
        $chemin = $fichier->store('employes/'.$this->employe->id, 'local');

        $document = Document::create([
            'table_cible' => 'employes',
            'enregistrement_id' => $this->employe->id,
            'nom_fichier' => $fichier->getClientOriginalName(),
            'chemin_stockage' => $chemin,
            'type_mime' => $fichier->getMimeType(),
            'taille_octets' => $fichier->getSize(),
            'uploaded_by' => auth()->id(),
        ]);

        app(AuditService::class)->logCustom(
            action: 'DOCUMENT_AJOUT',
            table: 'employes',
            recordId: $this->employe->id,
            newValues: ['nom_fichier' => $document->nom_fichier, 'taille_octets' => $document->taille_octets],
        );

        $this->fichier = null;
        $this->dispatch('notify', type: 'success', message: 'Document ajouté au dossier.');
    }

    public function telechargerDocument(int $documentId): StreamedResponse
    {
        $document = Document::where('table_cible', 'employes')
            ->where('enregistrement_id', $this->employe->id)
            ->findOrFail($documentId);

        return response()->streamDownload(function () use ($document) {
            echo Storage::disk('local')->get($document->chemin_stockage);
        }, $document->nom_fichier, ['Content-Type' => $document->type_mime ?? 'application/octet-stream']);
    }

    public function supprimerDocument(int $documentId): void
    {
        $document = Document::where('table_cible', 'employes')
            ->where('enregistrement_id', $this->employe->id)
            ->findOrFail($documentId);

        Storage::disk('local')->delete($document->chemin_stockage);

        app(AuditService::class)->logCustom(
            action: 'DOCUMENT_SUPPRESSION',
            table: 'employes',
            recordId: $this->employe->id,
            newValues: ['nom_fichier' => $document->nom_fichier],
        );

        $document->delete();
        $this->dispatch('notify', type: 'success', message: 'Document supprimé.');
    }

    public function render()
    {
        $employe = $this->employe->load([
            'user',
            'poste.departement',
            'departement',
            'compteFinancier',
            'contrats',
            'conges' => fn ($q) => $q->with('typeConge')->orderByDesc('date_debut'),
            'evaluations' => fn ($q) => $q->with('evaluateur')->orderByDesc('date_evaluation'),
            'presences' => fn ($q) => $q->orderByDesc('date_jour')->limit(30),
            'participations' => fn ($q) => $q->with('formation')->orderByDesc('created_at'),
        ]);

        $audit = $employe->auditTrails()->with('user')->limit(80)->get();
        $commentaires = $audit->where('action', 'COMMENT')->values();
        $documents = $employe->documents()->with('uploadedBy')->get();

        $chronologie = $this->chronologie($employe);

        $stats = [
            'conges_annee' => $employe->nbCongesAnnee(now()->year),
            'conges_en_attente' => $employe->conges()->where('statut', 'EN_ATTENTE')->count(),
            'evaluations' => $employe->evaluations()->count(),
            'note_moyenne' => round((float) ($employe->evaluations()->whereNotNull('note_globale')->avg('note_globale') ?? 0), 2),
            'presences' => $employe->presences()->count(),
            'anciennete' => $employe->ancienneteAnnees() ?? 0,
        ];

        return view('livewire.rh.employe-detail', compact(
            'employe', 'audit', 'commentaires', 'documents', 'chronologie', 'stats',
        ))->layout('layouts.erp');
    }

    private function chronologie(Employe $employe): array
    {
        $steps = [];

        $steps[] = [
            'type' => 'creation',
            'label' => 'Création du dossier employé',
            'detail' => 'Matricule '.$employe->matricule,
            'date' => $employe->created_at,
            'user' => null,
        ];

        foreach ($employe->conges as $conge) {
            $steps[] = [
                'type' => 'conge',
                'label' => 'Congé '.strtolower($conge->statutLabel()),
                'detail' => $conge->typeConge?->nom.' · '.$conge->date_debut?->format('d/m/Y').' → '.$conge->date_fin?->format('d/m/Y'),
                'date' => $conge->created_at,
                'user' => null,
            ];
        }

        $statutChanges = AuditTrail::where('table_cible', 'employes')
            ->where('enregistrement_id', $employe->id)
            ->where('action', 'UPDATE')
            ->orderBy('created_at')
            ->get()
            ->filter(fn (AuditTrail $a) => ! empty($a->valeur_apres['statut']))
            ->values();

        foreach ($statutChanges as $change) {
            $steps[] = [
                'type' => 'statut',
                'label' => 'Statut → '.($change->valeur_apres['statut'] ?? ''),
                'detail' => null,
                'date' => $change->created_at,
                'user' => $change->user,
            ];
        }

        usort($steps, fn ($a, $b) => ($a['date'] ? Carbon::parse($a['date'])->timestamp : 0)
            <=> ($b['date'] ? Carbon::parse($b['date'])->timestamp : 0));

        return $steps;
    }
}
