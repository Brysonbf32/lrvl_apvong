<?php

declare(strict_types=1);

namespace App\Http\Livewire\Immobilisations;

use App\Domain\Immobilisations\Models\Immobilisation;
use App\Domain\Immobilisations\Models\ImmobilisationHistorique;
use App\Events\AssetDisposed;
use App\Models\Document;
use App\Services\AuditService;
use App\Services\DepreciationService;
use Illuminate\Support\Facades\Storage;
use Livewire\Attributes\Computed;
use Livewire\Attributes\On;
use Livewire\Component;
use Livewire\WithFileUploads;
use Livewire\WithPagination;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ImmobilisationDetail extends Component
{
    use WithFileUploads;
    use WithPagination;

    public Immobilisation $immobilisation;

    public string $onglet = 'resume';

    public string $commentaire = '';

    public string $justification_maintien = '';

    public bool $showMaintienForm = false;

    public $fichier = null;

    protected $queryString = ['onglet'];

    protected const ONGLETS = [
        'resume', 'informations', 'affectation', 'reparations',
        'amortissement', 'cession', 'documents', 'historique', 'audit',
    ];

    public function mount(Immobilisation $immobilisation): void
    {
        $this->setImmobilisation($immobilisation);
    }

    private function setImmobilisation(Immobilisation $immobilisation): void
    {
        $this->immobilisation = $immobilisation->loadMissing([
            'categorie', 'responsable', 'departement', 'chefDepartement',
            'employeAffecte', 'projet', 'bailleur',
        ]);
    }

    #[On('immobilisation-refresh')]
    public function refreshDetail(): void
    {
        $this->setImmobilisation($this->immobilisation->fresh());
        unset($this->calcul, $this->coutReparations);
    }

    public function setOnglet(string $onglet): void
    {
        $this->onglet = in_array($onglet, self::ONGLETS, true) ? $onglet : 'resume';
        $this->resetPage();
    }

    #[Computed(persist: false)]
    public function calcul(): array
    {
        return app(DepreciationService::class)->calculer($this->immobilisation->fresh());
    }

    #[Computed(persist: false)]
    public function coutReparations(): float
    {
        return $this->immobilisation->coutReparations();
    }

    #[Computed(persist: false)]
    public function alerteCoutExcede(): bool
    {
        return $this->coutReparations >= $this->immobilisation->valeurAcquisition();
    }

    #[Computed(persist: false)]
    public function amortissementTermine(): bool
    {
        return $this->calcul['statut'] === 'TERME'
            && ! $this->immobilisation->estFinalise();
    }

    public function maintenirEnService(): void
    {
        $this->authorize('immobilisation.modifier');

        $this->validate(['justification_maintien' => 'required|string|min:5|max:2000']);

        $this->tracer(
            'MAINTIEN_SERVICE',
            'Maintien en service justifié au-delà de la durée d\'amortissement',
            null,
            ['justification' => $this->justification_maintien],
            null,
            $this->justification_maintien,
        );
        app(AuditService::class)->logCustom(
            action: 'MAINTIEN_SERVICE',
            table: 'immobilisations',
            recordId: $this->immobilisation->id,
            newValues: ['justification' => $this->justification_maintien],
        );

        $this->justification_maintien = '';
        $this->showMaintienForm = false;
        $this->dispatch('notify', type: 'success', message: 'Maintien en service enregistré avec justification.');
    }

    public function ajouterCommentaire(AuditService $audit): void
    {
        $this->validate(['commentaire' => 'required|string|max:2000']);

        $audit->logCustom(
            action: 'COMMENT',
            table: 'immobilisations',
            recordId: $this->immobilisation->id,
            newValues: ['commentaire' => $this->commentaire],
        );

        $this->commentaire = '';
        $this->dispatch('notify', type: 'success', message: 'Commentaire ajouté.');
    }

    public function ajouterDocument(): void
    {
        $this->authorize('immobilisation.document');

        $this->validate([
            'fichier' => 'required|file|max:10240|mimes:pdf,doc,docx,xls,xlsx,csv,png,jpg,jpeg,zip',
        ]);

        $fichier = $this->fichier;
        $chemin = $fichier->store('immobilisations/'.$this->immobilisation->id, 'local');

        $document = Document::create([
            'table_cible' => 'immobilisations',
            'enregistrement_id' => $this->immobilisation->id,
            'nom_fichier' => $fichier->getClientOriginalName(),
            'chemin_stockage' => $chemin,
            'type_mime' => $fichier->getMimeType(),
            'taille_octets' => $fichier->getSize(),
            'uploaded_by' => auth()->id(),
        ]);

        $this->tracer('DOCUMENT', 'Document ajouté : '.$document->nom_fichier, null, ['nom_fichier' => $document->nom_fichier], $document->id);
        app(AuditService::class)->logCustom(
            action: 'DOCUMENT_AJOUT',
            table: 'immobilisations',
            recordId: $this->immobilisation->id,
            newValues: ['nom_fichier' => $document->nom_fichier],
        );

        $this->fichier = null;
        $this->dispatch('notify', type: 'success', message: 'Document ajouté au matériel.');
    }

    public function telechargerDocument(int $id): StreamedResponse
    {
        $document = Document::where('table_cible', 'immobilisations')
            ->where('enregistrement_id', $this->immobilisation->id)
            ->findOrFail($id);

        if (! Storage::disk('local')->exists($document->chemin_stockage)) {
            $this->dispatch('notify', type: 'error', message: 'Fichier introuvable sur le stockage.');

            return response()->streamDownload(function () {}, 'vide');
        }

        return Storage::disk('local')->download($document->chemin_stockage, $document->nom_fichier);
    }

    public function supprimerDocument(int $id): void
    {
        $this->authorize('immobilisation.document');

        $document = Document::where('table_cible', 'immobilisations')
            ->where('enregistrement_id', $this->immobilisation->id)
            ->findOrFail($id);

        Storage::disk('local')->delete($document->chemin_stockage);
        $document->delete();

        $this->tracer('DOCUMENT', 'Document supprimé : '.$document->nom_fichier, ['nom_fichier' => $document->nom_fichier], null);
        app(AuditService::class)->logCustom(
            action: 'DOCUMENT_SUPPRESSION',
            table: 'immobilisations',
            recordId: $this->immobilisation->id,
            oldValues: ['nom_fichier' => $document->nom_fichier],
        );

        $this->dispatch('notify', type: 'success', message: 'Document supprimé.');
    }

    public function regenererCalendrier(): void
    {
        $this->authorize('immobilisation.amortissement.calculer');

        app(DepreciationService::class)->genererCalendrier($this->immobilisation->fresh());
        $this->tracer('AMORTISSEMENT', 'Calendrier d\'amortissement régénéré automatiquement', null, null);
        app(AuditService::class)->logCustom(action: 'REGEN_CALENDRIER', table: 'immobilisations', recordId: $this->immobilisation->id);
        unset($this->calcul);
        $this->dispatch('notify', type: 'success', message: 'Calendrier d\'amortissement régénéré.');
    }

    public function validerCession(int $id): void
    {
        $this->authorize('immobilisation.cession.valider');

        $cession = $this->immobilisation->cessions()->findOrFail($id);
        if ($cession->statut !== 'EN_ATTENTE') {
            return;
        }

        $avant = $cession->toArray();
        $cession->update([
            'statut' => 'VALIDEE',
            'valide_par' => auth()->id(),
        ]);

        $this->immobilisation->update(['statut' => 'CEDE']);

        app(DepreciationService::class)->arreterAuCessation($this->immobilisation->fresh(), $cession->date_cession);

        $calcul = app(DepreciationService::class)->calculer($this->immobilisation->fresh(), $cession->date_cession);
        AssetDisposed::dispatch(
            salePrice: (float) $cession->valeur_cession,
            netBookValue: (float) $calcul['vnc'],
            description: $this->immobilisation->designation.' ('.$this->immobilisation->code_qr.')',
            assetId: $this->immobilisation->id,
            date: $cession->date_cession->toDateString(),
            userId: auth()->id(),
        );

        $this->tracer('VALIDATION_CESSION', 'Cession n°'.$cession->id.' validée — amortissement arrêté au '.$cession->date_cession->format('d/m/Y'), null, null);
        app(AuditService::class)->logUpdate($cession->fresh(), $avant, $cession->fresh()->toArray());
        $this->dispatch('notify', type: 'success', message: 'Cession validée. L\'amortissement est arrêté automatiquement.');
    }

    public function refuserCession(int $id): void
    {
        $this->authorize('immobilisation.cession.valider');

        $cession = $this->immobilisation->cessions()->findOrFail($id);
        if ($cession->statut !== 'EN_ATTENTE') {
            return;
        }

        $avant = $cession->toArray();
        $cession->update(['statut' => 'REFUSEE']);

        if (! $this->immobilisation->cessions()->where('statut', 'VALIDEE')->exists()
            && ! in_array($this->immobilisation->statut, ['CEDE', 'MIS_AU_REBUT'], true)) {
            $this->immobilisation->update(['statut' => 'EN_SERVICE']);
        }

        $this->tracer('REFUS_CESSION', 'Cession n°'.$cession->id.' refusée', null, null);
        app(AuditService::class)->logUpdate($cession->fresh(), $avant, $cession->fresh()->toArray());
        $this->dispatch('notify', type: 'success', message: 'Cession refusée.');
    }

    public function mettreAuRebut(): void
    {
        $this->authorize('immobilisation.modifier');

        if ($this->immobilisation->estFinalise()) {
            return;
        }

        $avant = $this->immobilisation->statut;
        $this->immobilisation->update(['statut' => 'MIS_AU_REBUT']);

        $this->tracer('MISE_AU_REBUT', 'Matériel mis au rebut', null, null);
        app(AuditService::class)->logUpdate($this->immobilisation->fresh(), ['statut' => $avant], ['statut' => 'MIS_AU_REBUT']);
        $this->dispatch('notify', type: 'success', message: 'Matériel marqué comme mis au rebut.');
    }

    private function tracer(string $action, string $libelle, ?array $avant, ?array $apres, ?int $documentId = null, ?string $commentaire = null): void
    {
        ImmobilisationHistorique::create([
            'immobilisation_id' => $this->immobilisation->id,
            'user_id' => auth()->id(),
            'action' => $action,
            'libelle' => $libelle,
            'ancienne_valeur' => $avant,
            'nouvelle_valeur' => $apres,
            'document_id' => $documentId,
            'commentaire' => $commentaire,
            'date_evenement' => now(),
        ]);
    }

    public function render()
    {
        $immo = $this->immobilisation;

        $amortissements = $immo->amortissements()->orderByDesc('annee')->orderByDesc('mois')->paginate(13);
        $affectations = $immo->affectations()->with(['departement', 'employe', 'projet', 'creePar'])->get();
        $reparations = $immo->reparations()->with(['creePar'])->get();
        $cessions = $immo->cessions()->with(['validePar', 'creePar'])->get();
        $historique = $immo->historique()->with(['user', 'document'])->paginate(10);
        $audits = $immo->auditTrails()->with('user')->get();

        return view('livewire.immobilisations.immobilisation-detail', compact(
            'amortissements', 'affectations', 'reparations', 'cessions', 'historique', 'audits',
        ));
    }
}
