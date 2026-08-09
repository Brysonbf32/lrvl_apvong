<?php

namespace App\Http\Livewire\Tresorerie;

use App\Domain\Tresorerie\Models\DemandePaiement;
use App\Models\AuditTrail;
use App\Models\Document;
use App\Services\AuditService;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Storage;
use Livewire\Component;
use Livewire\WithFileUploads;
use Livewire\WithPagination;
use Symfony\Component\HttpFoundation\StreamedResponse;

class DemandePaiementDetail extends Component
{
    use WithFileUploads;
    use WithPagination;

    public DemandePaiement $demande;

    public string $onglet = 'resume';

    public string $commentaire = '';

    public $fichier = null;

    protected $queryString = ['onglet'];

    public function mount(DemandePaiement $demande): void
    {
        $this->demande = $demande;
    }

    public function setOnglet(string $onglet): void
    {
        $this->onglet = in_array($onglet, ['resume', 'audit', 'documents', 'commentaires'])
            ? $onglet
            : 'resume';
        $this->resetPage();
    }

    public function ajouterCommentaire(AuditService $audit): void
    {
        $this->validate(['commentaire' => 'required|string|max:2000']);

        $audit->logCustom(
            action: 'COMMENT',
            table: 'demandes_paiement',
            recordId: $this->demande->id,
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
        $chemin = $fichier->store('demandes-paiement/'.$this->demande->id, 'local');

        $document = Document::create([
            'table_cible' => 'demandes_paiement',
            'enregistrement_id' => $this->demande->id,
            'nom_fichier' => $fichier->getClientOriginalName(),
            'chemin_stockage' => $chemin,
            'type_mime' => $fichier->getMimeType(),
            'taille_octets' => $fichier->getSize(),
            'uploaded_by' => auth()->id(),
        ]);

        app(AuditService::class)->logCustom(
            action: 'DOCUMENT_AJOUT',
            table: 'demandes_paiement',
            recordId: $this->demande->id,
            newValues: ['nom_fichier' => $document->nom_fichier, 'taille_octets' => $document->taille_octets],
        );

        $this->fichier = null;
        $this->dispatch('notify', type: 'success', message: 'Document ajouté à la demande.');
    }

    public function telechargerDocument(int $documentId): StreamedResponse
    {
        $document = Document::where('table_cible', 'demandes_paiement')
            ->where('enregistrement_id', $this->demande->id)
            ->findOrFail($documentId);

        return response()->streamDownload(function () use ($document) {
            echo Storage::disk('local')->get($document->chemin_stockage);
        }, $document->nom_fichier, ['Content-Type' => $document->type_mime ?? 'application/octet-stream']);
    }

    public function supprimerDocument(int $documentId): void
    {
        $document = Document::where('table_cible', 'demandes_paiement')
            ->where('enregistrement_id', $this->demande->id)
            ->findOrFail($documentId);

        Storage::disk('local')->delete($document->chemin_stockage);

        app(AuditService::class)->logCustom(
            action: 'DOCUMENT_SUPPRESSION',
            table: 'demandes_paiement',
            recordId: $this->demande->id,
            newValues: ['nom_fichier' => $document->nom_fichier],
        );

        $document->delete();
        $this->dispatch('notify', type: 'success', message: 'Document supprimé.');
    }

    public function render()
    {
        $demande = $this->demande->load([
            'financialAccount', 'mouvement', 'projet', 'compteComptable',
            'soumisPar', 'valideResponsablePar', 'valideFinancePar', 'valideDirectionPar',
        ]);

        $etapes = $this->etapesWorkflow($demande);

        $audit = $demande->auditTrails()->with('user')->limit(60)->get();

        $commentaires = $audit->where('action', 'COMMENT')->values();

        $documents = $demande->documents()->with('uploadedBy')->get();

        return view('livewire.tresorerie.demande-paiement-detail', compact(
            'demande', 'etapes', 'audit', 'commentaires', 'documents',
        ))->layout('layouts.erp');
    }

    private function etapesWorkflow(DemandePaiement $demande): array
    {
        $timestamps = AuditTrail::where('table_cible', 'demandes_paiement')
            ->where('enregistrement_id', $demande->id)
            ->where('action', 'UPDATE')
            ->orderBy('created_at')
            ->get()
            ->pluck('created_at', 'valeur_apres.statut')
            ->map(fn ($d) => $d ? Carbon::parse($d) : null)
            ->all();

        $steps = [
            [
                'cle' => 'SOUMIS', 'label' => 'Soumission', 'icon' => 'M12 19l9 2-9-18-9 18 9-2zm0 0v-8',
                'date' => $demande->date_soumission, 'user' => $demande->soumisPar, 'commentaire' => null,
            ],
            [
                'cle' => 'VALIDE_RESPONSABLE', 'label' => 'Validation responsable', 'icon' => 'M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z',
                'date' => $demande->date_validation_responsable, 'user' => $demande->valideResponsablePar, 'commentaire' => $demande->commentaire_responsable,
            ],
            [
                'cle' => 'VALIDE_FINANCE', 'label' => 'Validation finances', 'icon' => 'M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z',
                'date' => $demande->date_validation_finance, 'user' => $demande->valideFinancePar, 'commentaire' => $demande->commentaire_finance,
            ],
            [
                'cle' => 'VALIDE_DIRECTION', 'label' => 'Validation direction', 'icon' => 'M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z',
                'date' => $demande->date_validation_direction, 'user' => $demande->valideDirectionPar, 'commentaire' => $demande->commentaire_direction,
            ],
            [
                'cle' => 'DECAISSE', 'label' => 'Décaissement', 'icon' => 'M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z',
                'date' => $demande->mouvement?->date_mouvement ?? ($timestamps['DECAISSE'] ?? null),
                'user' => $demande->mouvement?->creePar, 'commentaire' => null,
            ],
            [
                'cle' => 'COMPTABILISE', 'label' => 'Comptabilisation', 'icon' => 'M3 10h18M7 15h2m4 0h2M5 5h14a2 2 0 012 2v10a2 2 0 01-2 2H5a2 2 0 01-2-2V7a2 2 0 012-2z',
                'date' => $timestamps['COMPTABILISE'] ?? null, 'user' => null, 'commentaire' => null,
            ],
            [
                'cle' => 'CLOTURE', 'label' => 'Clôture', 'icon' => 'M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z',
                'date' => $timestamps['CLOTURE'] ?? null, 'user' => null, 'commentaire' => null,
            ],
        ];

        $ordre = ['BROUILLON', 'SOUMIS', 'VALIDE_RESPONSABLE', 'VALIDE_FINANCE', 'VALIDE_DIRECTION', 'DECAISSE', 'COMPTABILISE', 'CLOTURE'];
        $index = array_search($demande->statut, $ordre);
        $index = $index === false ? 0 : $index;

        foreach ($steps as $i => &$step) {
            $step['statut'] = $i < $index ? 'fait' : ($i === $index ? 'actuel' : 'en_attente');
            if ($demande->estRejetee() && $i >= $index) {
                $step['statut'] = 'en_attente';
            }
        }
        unset($step);

        if ($demande->estRejetee()) {
            $steps[] = [
                'cle' => 'REJETE', 'label' => 'Rejet', 'icon' => 'M6 18L18 6M6 6l12 12',
                'date' => null, 'user' => null, 'commentaire' => $demande->motif_rejet,
                'statut' => 'rejete',
            ];
        }

        return $steps;
    }
}
