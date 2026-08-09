<?php

namespace App\Http\Livewire\RH;

use App\Domain\RH\Models\Conge;
use App\Models\Document;
use App\Services\AuditService;
use Illuminate\Support\Facades\Storage;
use Livewire\Component;
use Livewire\WithFileUploads;
use Symfony\Component\HttpFoundation\StreamedResponse;

class CongeDetail extends Component
{
    use WithFileUploads;

    public Conge $conge;

    public string $commentaire = '';

    public $fichier = null;

    public function mount(Conge $conge): void
    {
        $this->conge = $conge;
    }

    public function approuver(): void
    {
        if ($this->conge->statut !== 'EN_ATTENTE') {
            $this->dispatch('notify', type: 'error', message: 'Seuls les congés en attente peuvent être approuvés.');

            return;
        }

        $this->conge->valider(statut: 'APPROUVE');
        app(AuditService::class)->logCustom(
            action: 'APPROUVE',
            table: 'conges',
            recordId: $this->conge->id,
            oldValues: ['statut' => 'EN_ATTENTE'],
            newValues: ['statut' => 'APPROUVE'],
        );

        $this->dispatch('notify', type: 'success', message: 'Congé approuvé.');
    }

    public function refuser(): void
    {
        if ($this->conge->statut !== 'EN_ATTENTE') {
            $this->dispatch('notify', type: 'error', message: 'Seuls les congés en attente peuvent être refusés.');

            return;
        }

        $this->conge->valider(statut: 'REFUSE');
        app(AuditService::class)->logCustom(
            action: 'REFUSE',
            table: 'conges',
            recordId: $this->conge->id,
            oldValues: ['statut' => 'EN_ATTENTE'],
            newValues: ['statut' => 'REFUSE'],
        );

        $this->dispatch('notify', type: 'success', message: 'Congé refusé.');
    }

    public function ajouterCommentaire(): void
    {
        $this->validate(['commentaire' => 'required|string|max:2000']);

        app(AuditService::class)->logCustom(
            action: 'COMMENT',
            table: 'conges',
            recordId: $this->conge->id,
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
        $chemin = $fichier->store('conges/'.$this->conge->id, 'local');

        $document = Document::create([
            'table_cible' => 'conges',
            'enregistrement_id' => $this->conge->id,
            'nom_fichier' => $fichier->getClientOriginalName(),
            'chemin_stockage' => $chemin,
            'type_mime' => $fichier->getMimeType(),
            'taille_octets' => $fichier->getSize(),
            'uploaded_by' => auth()->id(),
        ]);

        app(AuditService::class)->logCustom(
            action: 'DOCUMENT_AJOUT',
            table: 'conges',
            recordId: $this->conge->id,
            newValues: ['nom_fichier' => $document->nom_fichier],
        );

        $this->fichier = null;
        $this->dispatch('notify', type: 'success', message: 'Document ajouté au dossier du congé.');
    }

    public function telechargerDocument(int $documentId): StreamedResponse
    {
        $document = Document::where('table_cible', 'conges')
            ->where('enregistrement_id', $this->conge->id)
            ->findOrFail($documentId);

        return response()->streamDownload(function () use ($document) {
            echo Storage::disk('local')->get($document->chemin_stockage);
        }, $document->nom_fichier, ['Content-Type' => $document->type_mime ?? 'application/octet-stream']);
    }

    public function supprimerDocument(int $documentId): void
    {
        $document = Document::where('table_cible', 'conges')
            ->where('enregistrement_id', $this->conge->id)
            ->findOrFail($documentId);

        Storage::disk('local')->delete($document->chemin_stockage);

        app(AuditService::class)->logCustom(
            action: 'DOCUMENT_SUPPRESSION',
            table: 'conges',
            recordId: $this->conge->id,
            newValues: ['nom_fichier' => $document->nom_fichier],
        );

        $document->delete();
        $this->dispatch('notify', type: 'success', message: 'Document supprimé.');
    }

    public function render()
    {
        $conge = $this->conge->load([
            'employe.poste.departement',
            'typeConge',
            'validePar',
            'documents' => fn ($q) => $q->with('uploadedBy'),
            'auditTrails' => fn ($q) => $q->with('user')->limit(100),
        ]);

        $commentaires = $conge->auditTrails->where('action', 'COMMENT')->values();

        return view('livewire.rh.conge-detail', compact('conge', 'commentaires'))
            ->layout('layouts.erp');
    }
}
