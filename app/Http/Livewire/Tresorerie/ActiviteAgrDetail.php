<?php

namespace App\Http\Livewire\Tresorerie;

use App\Domain\Tresorerie\Models\ActiviteAgr;
use App\Models\AuditTrail;
use App\Models\Document;
use App\Services\AuditService;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Storage;
use Livewire\Component;
use Livewire\WithFileUploads;
use Livewire\WithPagination;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ActiviteAgrDetail extends Component
{
    use WithFileUploads;
    use WithPagination;

    public ActiviteAgr $activite;

    public string $onglet = 'resume';

    public string $commentaire = '';

    public $fichier = null;

    protected $queryString = ['onglet'];

    public function mount(ActiviteAgr $activite): void
    {
        $this->activite = $activite;
    }

    public function setOnglet(string $onglet): void
    {
        $this->onglet = in_array($onglet, ['resume', 'transactions', 'audit', 'documents', 'commentaires'])
            ? $onglet
            : 'resume';
        $this->resetPage();
    }

    public function ajouterCommentaire(AuditService $audit): void
    {
        $this->validate(['commentaire' => 'required|string|max:2000']);

        $audit->logCustom(
            action: 'COMMENT',
            table: 'activites_agr',
            recordId: $this->activite->id,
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
        $chemin = $fichier->store('agr/'.$this->activite->id, 'local');

        $document = Document::create([
            'table_cible' => 'activites_agr',
            'enregistrement_id' => $this->activite->id,
            'nom_fichier' => $fichier->getClientOriginalName(),
            'chemin_stockage' => $chemin,
            'type_mime' => $fichier->getMimeType(),
            'taille_octets' => $fichier->getSize(),
            'uploaded_by' => auth()->id(),
        ]);

        app(AuditService::class)->logCustom(
            action: 'DOCUMENT_AJOUT',
            table: 'activites_agr',
            recordId: $this->activite->id,
            newValues: ['nom_fichier' => $document->nom_fichier, 'taille_octets' => $document->taille_octets],
        );

        $this->fichier = null;
        $this->dispatch('notify', type: 'success', message: 'Document ajouté à l\'activité.');
    }

    public function telechargerDocument(int $documentId): StreamedResponse
    {
        $document = Document::where('table_cible', 'activites_agr')
            ->where('enregistrement_id', $this->activite->id)
            ->findOrFail($documentId);

        return response()->streamDownload(function () use ($document) {
            echo Storage::disk('local')->get($document->chemin_stockage);
        }, $document->nom_fichier, ['Content-Type' => $document->type_mime ?? 'application/octet-stream']);
    }

    public function supprimerDocument(int $documentId): void
    {
        $document = Document::where('table_cible', 'activites_agr')
            ->where('enregistrement_id', $this->activite->id)
            ->findOrFail($documentId);

        Storage::disk('local')->delete($document->chemin_stockage);

        app(AuditService::class)->logCustom(
            action: 'DOCUMENT_SUPPRESSION',
            table: 'activites_agr',
            recordId: $this->activite->id,
            newValues: ['nom_fichier' => $document->nom_fichier],
        );

        $document->delete();
        $this->dispatch('notify', type: 'success', message: 'Document supprimé.');
    }

    public function render()
    {
        $activite = $this->activite->load([
            'responsable',
            'transactions' => fn ($q) => $q->with('mouvement')->orderByDesc('date_transaction'),
            'mouvements' => fn ($q) => $q->with('financialAccount'),
        ]);

        $chronologie = $this->chronologie($activite);

        $audit = $activite->auditTrails()->with('user')->limit(80)->get();

        $commentaires = $audit->where('action', 'COMMENT')->values();

        $documents = $activite->documents()->with('uploadedBy')->get();

        $stats = [
            'ventes' => $activite->totalVentes(),
            'nbVentes' => $activite->nbVentes(),
            'moyenne' => $activite->nbVentes() > 0 ? $activite->totalVentes() / $activite->nbVentes() : 0,
            'nbMouvements' => $activite->mouvements->count(),
        ];

        return view('livewire.tresorerie.activite-agr-detail', compact(
            'activite', 'chronologie', 'audit', 'commentaires', 'documents', 'stats',
        ))->layout('layouts.erp');
    }

    private function chronologie(ActiviteAgr $activite): array
    {
        $steps = [];

        $steps[] = [
            'type' => 'creation',
            'label' => 'Création de l\'activité',
            'detail' => 'Activité génératrice de revenus',
            'date' => $activite->created_at,
            'user' => null,
            'montant' => null,
        ];

        foreach ($activite->transactions as $tx) {
            $steps[] = [
                'type' => 'vente',
                'label' => 'Vente AGR enregistrée',
                'detail' => 'Mode : '.strtoupper($tx->mode_paiement).($tx->tiers ? ' · '.$tx->tiers : ''),
                'date' => $tx->date_transaction,
                'user' => null,
                'montant' => (float) $tx->montant,
                'mouvement' => $tx->mouvement,
            ];
        }

        $statutChanges = AuditTrail::where('table_cible', 'activites_agr')
            ->where('enregistrement_id', $activite->id)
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
                'montant' => null,
            ];
        }

        usort($steps, fn ($a, $b) => ($a['date'] ? Carbon::parse($a['date'])->timestamp : 0)
            <=> ($b['date'] ? Carbon::parse($b['date'])->timestamp : 0));

        return $steps;
    }
}
