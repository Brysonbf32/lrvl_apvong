<?php

namespace App\Http\Livewire\Tresorerie;

use App\Domain\Tresorerie\Models\Financement;
use App\Models\AuditTrail;
use App\Models\Document;
use App\Services\AuditService;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Storage;
use Livewire\Component;
use Livewire\WithFileUploads;
use Livewire\WithPagination;
use Symfony\Component\HttpFoundation\StreamedResponse;

class FinancementDetail extends Component
{
    use WithFileUploads;
    use WithPagination;

    public Financement $financement;

    public string $onglet = 'resume';

    public string $commentaire = '';

    public $fichier = null;

    protected $queryString = ['onglet'];

    public function mount(Financement $financement): void
    {
        $this->financement = $financement;
    }

    public function setOnglet(string $onglet): void
    {
        $this->onglet = in_array($onglet, ['resume', 'tranches', 'audit', 'documents', 'commentaires'])
            ? $onglet
            : 'resume';
        $this->resetPage();
    }

    public function ajouterCommentaire(AuditService $audit): void
    {
        $this->validate(['commentaire' => 'required|string|max:2000']);

        $audit->logCustom(
            action: 'COMMENT',
            table: 'financements',
            recordId: $this->financement->id,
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
        $chemin = $fichier->store('financements/'.$this->financement->id, 'local');

        $document = Document::create([
            'table_cible' => 'financements',
            'enregistrement_id' => $this->financement->id,
            'nom_fichier' => $fichier->getClientOriginalName(),
            'chemin_stockage' => $chemin,
            'type_mime' => $fichier->getMimeType(),
            'taille_octets' => $fichier->getSize(),
            'uploaded_by' => auth()->id(),
        ]);

        app(AuditService::class)->logCustom(
            action: 'DOCUMENT_AJOUT',
            table: 'financements',
            recordId: $this->financement->id,
            newValues: ['nom_fichier' => $document->nom_fichier, 'taille_octets' => $document->taille_octets],
        );

        $this->fichier = null;
        $this->dispatch('notify', type: 'success', message: 'Document ajouté au financement.');
    }

    public function telechargerDocument(int $documentId): StreamedResponse
    {
        $document = Document::where('table_cible', 'financements')
            ->where('enregistrement_id', $this->financement->id)
            ->findOrFail($documentId);

        return response()->streamDownload(function () use ($document) {
            echo Storage::disk('local')->get($document->chemin_stockage);
        }, $document->nom_fichier, ['Content-Type' => $document->type_mime ?? 'application/octet-stream']);
    }

    public function supprimerDocument(int $documentId): void
    {
        $document = Document::where('table_cible', 'financements')
            ->where('enregistrement_id', $this->financement->id)
            ->findOrFail($documentId);

        Storage::disk('local')->delete($document->chemin_stockage);

        app(AuditService::class)->logCustom(
            action: 'DOCUMENT_SUPPRESSION',
            table: 'financements',
            recordId: $this->financement->id,
            newValues: ['nom_fichier' => $document->nom_fichier],
        );

        $document->delete();
        $this->dispatch('notify', type: 'success', message: 'Document supprimé.');
    }

    public function render()
    {
        $financement = $this->financement->load([
            'bailleur', 'devise', 'entite', 'creePar',
            'tranches' => fn ($q) => $q->with('mouvement')->orderBy('numero_tranche'),
            'mouvements' => fn ($q) => $q->with('financialAccount'),
        ]);

        $chronologie = $this->chronologie($financement);

        $audit = $financement->auditTrails()->with('user')->limit(60)->get();

        $commentaires = $audit->where('action', 'COMMENT')->values();

        $documents = $financement->documents()->with('uploadedBy')->get();

        $stats = [
            'accorde' => (float) $financement->montant_accorde,
            'debloque' => $financement->montantDebloque(),
            'restant' => $financement->montantRestant(),
            'consomme' => $financement->pourcentageConsomme(),
            'tranches' => $financement->tranches->count(),
            'debloquees' => $financement->tranches->where('statut', 'debloque')->count(),
        ];

        return view('livewire.tresorerie.financement-detail', compact(
            'financement', 'chronologie', 'audit', 'commentaires', 'documents', 'stats',
        ))->layout('layouts.erp');
    }

    private function chronologie(Financement $financement): array
    {
        $steps = [];

        $steps[] = [
            'type' => 'creation',
            'label' => 'Création du financement',
            'detail' => $financement->reference_contrat ?: null,
            'date' => $financement->created_at ?? $financement->date_debut,
            'user' => $financement->creePar,
            'montant' => (float) $financement->montant_accorde,
        ];

        foreach ($financement->tranches as $tranche) {
            $steps[] = [
                'type' => $tranche->statut === 'debloque' ? 'debloquee' : 'prevue',
                'label' => 'Tranche '.$tranche->numero_tranche.($tranche->statut === 'debloque' ? ' débloquée' : ' prévue'),
                'detail' => $tranche->statut === 'debloque'
                    ? 'Montant reçu le '.($tranche->date_reception?->format('d/m/Y') ?? '—')
                    : 'Date prévue : '.($tranche->date_prevue?->format('d/m/Y') ?? '—'),
                'date' => $tranche->statut === 'debloque' ? $tranche->date_reception : $tranche->date_prevue,
                'user' => null,
                'montant' => (float) ($tranche->montant_recu ?? $tranche->montant_prevu),
                'mouvement' => $tranche->statut === 'debloque' ? $tranche->mouvement : null,
            ];
        }

        $statutChanges = AuditTrail::where('table_cible', 'financements')
            ->where('enregistrement_id', $financement->id)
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
