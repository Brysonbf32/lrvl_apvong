<?php

namespace App\Http\Livewire\RH;

use App\Models\Document;
use App\Services\AuditService;
use Illuminate\Support\Facades\Storage;
use Livewire\Component;
use Livewire\WithPagination;
use Symfony\Component\HttpFoundation\StreamedResponse;

class RhDocumentList extends Component
{
    use WithPagination;

    public string $search = '';

    public string $selectedTable = '';

    public const TABLES_RH = [
        'employes' => 'Employé',
        'conges' => 'Congé',
        'contrats' => 'Contrat',
        'evaluations' => 'Évaluation',
    ];

    protected $queryString = ['search', 'selectedTable'];

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function updatingSelectedTable(): void
    {
        $this->resetPage();
    }

    public function telecharger(int $id): StreamedResponse
    {
        $document = Document::whereIn('table_cible', array_keys(self::TABLES_RH))->findOrFail($id);

        return response()->streamDownload(function () use ($document) {
            echo Storage::disk('local')->get($document->chemin_stockage);
        }, $document->nom_fichier, ['Content-Type' => $document->type_mime ?? 'application/octet-stream']);
    }

    public function supprimer(int $id): void
    {
        $document = Document::whereIn('table_cible', array_keys(self::TABLES_RH))->findOrFail($id);

        Storage::disk('local')->delete($document->chemin_stockage);

        app(AuditService::class)->logCustom(
            action: 'DOCUMENT_SUPPRESSION',
            table: 'documents',
            recordId: $document->id,
            newValues: ['nom_fichier' => $document->nom_fichier, 'table_cible' => $document->table_cible],
        );

        $document->delete();
        $this->dispatch('notify', type: 'success', message: 'Document supprimé.');
    }

    public function render()
    {
        $query = Document::with('uploadedBy')
            ->whereIn('table_cible', array_keys(self::TABLES_RH))
            ->when($this->search, fn ($q) => $q->where('nom_fichier', 'like', '%'.$this->search.'%'))
            ->when($this->selectedTable, fn ($q) => $q->where('table_cible', $this->selectedTable))
            ->orderByDesc('created_at');

        $documents = $query->paginate(10);

        $total = Document::whereIn('table_cible', array_keys(self::TABLES_RH))->count();
        $taille = (float) Document::whereIn('table_cible', array_keys(self::TABLES_RH))->sum('taille_octets');

        return view('livewire.rh.rh-document-list', compact('documents', 'total', 'taille'))
            ->layout('layouts.erp');
    }
}
