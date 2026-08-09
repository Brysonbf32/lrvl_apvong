<?php

declare(strict_types=1);

namespace App\Http\Controllers\Immobilisations;

use App\Domain\Immobilisations\Models\CategorieImmobilisation;
use App\Domain\Immobilisations\Models\Cession;
use App\Domain\Immobilisations\Models\Immobilisation;
use App\Domain\Immobilisations\Models\Maintenance;
use App\Domain\RH\Models\Departement;
use App\Models\Document;
use App\Services\DepreciationService;
use App\Services\DocumentPdfService;
use App\Services\ExportExcelService;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ImmobilisationExportController
{
    public function __construct(
        private readonly DocumentPdfService $pdf,
        private readonly ExportExcelService $excel,
        private readonly DepreciationService $depreciation,
    ) {}

    /**
     * Fiche PDF traçable d'un matériel.
     */
    public function fichePdf(Request $request, int $id): StreamedResponse
    {
        $immo = Immobilisation::with([
            'categorie', 'responsable', 'departement', 'chefDepartement', 'employeAffecte',
            'projet', 'bailleur',
            'amortissements' => fn ($q) => $q->orderBy('annee')->orderBy('mois'),
            'affectations' => fn ($q) => $q->with('departement', 'employe', 'projet'),
            'reparations' => fn ($q) => $q->with('creePar'),
            'cessions' => fn ($q) => $q->with('validePar'),
            'historique' => fn ($q) => $q->with('user'),
            'auditTrails' => fn ($q) => $q->with('user'),
        ])->findOrFail($id);

        $calcul = $this->depreciation->calculer($immo);

        return $this->pdf->afficher(
            'pdf.immobilisations.fiche-immobilisation',
            [
                'immobilisation' => $immo,
                'calcul' => $calcul,
                'document' => [
                    'reference' => $immo->code_qr,
                    'type' => 'fiche_immobilisation',
                ],
            ],
            ['filename' => sprintf('Fiche-%s.pdf', $immo->code_qr)],
        );
    }

    /**
     * Export PDF de la liste des matériels (filtrée).
     */
    public function listePdf(Request $request): StreamedResponse
    {
        [$query, $filtres] = $this->requeteFiltree($request);
        $items = $query->get();

        $totaux = [
            'nombre' => $items->count(),
            'valeur_brute' => (float) $items->sum('valeur_acquisition'),
            'valeur_residuelle' => (float) $items->sum('valeur_residuelle'),
            'en_service' => $items->where('statut', 'EN_SERVICE')->count(),
            'en_reparation' => $items->where('statut', 'EN_REPARATION')->count(),
            'cedes' => $items->where('statut', 'CEDE')->count(),
        ];

        return $this->pdf->telecharger(
            'pdf.immobilisations.liste-immobilisations',
            [
                'items' => $items,
                'totaux' => $totaux,
                'filtres' => $this->resumeFiltres($filtres),
                'document' => [
                    'reference' => 'IMM-LISTE-'.now()->format('Ymd-His'),
                    'type' => 'liste_immobilisations',
                ],
            ],
            [
                'orientation' => 'landscape',
                'filename' => 'inventaire-immobilisations-'.now()->format('Y-m-d').'.pdf',
            ],
        );
    }

    /**
     * Export Excel de la liste des matériels.
     */
    public function listeExcel(Request $request): StreamedResponse
    {
        [$query, $filtres] = $this->requeteFiltree($request);
        $items = $query->get();

        $headers = [
            ['label' => 'Code', 'width' => 18, 'type' => 'string'],
            ['label' => 'Désignation', 'width' => 32, 'type' => 'string'],
            ['label' => 'Catégorie', 'width' => 18, 'type' => 'string'],
            ['label' => 'Marque', 'width' => 14, 'type' => 'string'],
            ['label' => 'N° série', 'width' => 16, 'type' => 'string'],
            ['label' => 'Valeur brute', 'width' => 14, 'type' => 'number'],
            ['label' => 'Valeur résiduelle', 'width' => 14, 'type' => 'number'],
            ['label' => 'Date acquisition', 'width' => 14, 'type' => 'date'],
            ['label' => 'Département', 'width' => 20, 'type' => 'string'],
            ['label' => 'Employé', 'width' => 24, 'type' => 'string'],
            ['label' => 'Localisation', 'width' => 20, 'type' => 'string'],
            ['label' => 'Statut', 'width' => 16, 'type' => 'string'],
        ];

        $rows = $items->map(fn (Immobilisation $i) => [
            $i->code_qr,
            $i->designation,
            $i->categorie?->nom ?? '—',
            $i->marque ?? '—',
            $i->numero_serie ?? '—',
            $i->valeurAcquisition(),
            $i->valeurResiduelle(),
            $i->date_acquisition?->format('d/m/Y'),
            $i->departement?->nom ?? '—',
            $i->employeAffecte?->nomComplet() ?? '—',
            $i->localisation ?? '—',
            $i->statutLabel(),
        ])->all();

        return $this->excel->telecharger(
            'Inventaire immobilisations',
            $headers,
            $rows,
            'immobilisations-'.now()->format('Y-m-d-Hi'),
        );
    }

    /**
     * Rapport PDF des réparations et maintenances.
     */
    public function reparationsPdf(): StreamedResponse
    {
        $maintenances = Maintenance::with(['immobilisation.categorie'])
            ->where('type_maintenance', 'REPARATION')
            ->orderByDesc('date_maintenance')
            ->get();

        $totaux = [
            'nombre' => $maintenances->count(),
            'en_cours' => $maintenances->where('statut', 'EN_COURS')->count(),
            'terminees' => $maintenances->where('statut', 'TERMINEE')->count(),
            'cout_estime' => (float) $maintenances->sum('cout_estime'),
            'cout_reel' => (float) $maintenances->sum(fn ($m) => $m->coutEffectif()),
        ];

        return $this->pdf->telecharger(
            'pdf.immobilisations.rapport-reparations',
            [
                'maintenances' => $maintenances,
                'totaux' => $totaux,
                'document' => [
                    'reference' => 'IMM-REP-'.now()->format('Ymd-His'),
                    'type' => 'rapport_reparations',
                ],
            ],
            [
                'orientation' => 'landscape',
                'filename' => 'rapport-reparations-'.now()->format('Y-m-d').'.pdf',
            ],
        );
    }

    /**
     * Rapport PDF des cessions.
     */
    public function cessionsPdf(): StreamedResponse
    {
        $cessions = Cession::with(['immobilisation.categorie'])
            ->orderByDesc('date_cession')
            ->get();

        $totaux = [
            'nombre' => $cessions->count(),
            'en_attente' => $cessions->where('statut', 'EN_ATTENTE')->count(),
            'validees' => $cessions->where('statut', 'VALIDEE')->count(),
            'refusees' => $cessions->where('statut', 'REFUSEE')->count(),
            'produit' => (float) $cessions->where('statut', 'VALIDEE')->sum('valeur_cession'),
        ];

        return $this->pdf->telecharger(
            'pdf.immobilisations.rapport-cessions',
            [
                'cessions' => $cessions,
                'totaux' => $totaux,
                'document' => [
                    'reference' => 'IMM-CES-'.now()->format('Ymd-His'),
                    'type' => 'rapport_cessions',
                ],
            ],
            [
                'orientation' => 'landscape',
                'filename' => 'rapport-cessions-'.now()->format('Y-m-d').'.pdf',
            ],
        );
    }

    /**
     * Inventaire physique PDF (fiche matériel simplifiée).
     */
    public function inventairePdf(): StreamedResponse
    {
        $items = Immobilisation::with(['categorie', 'departement', 'employeAffecte'])
            ->orderBy('code_qr')
            ->get();

        $totaux = [
            'nombre' => $items->count(),
            'valeur_brute' => (float) $items->sum('valeur_acquisition'),
        ];

        return $this->pdf->telecharger(
            'pdf.immobilisations.inventaire',
            [
                'items' => $items,
                'totaux' => $totaux,
                'document' => [
                    'reference' => 'IMM-INV-'.now()->format('Ymd-His'),
                    'type' => 'inventaire_immobilisations',
                ],
            ],
            ['filename' => 'inventaire-physique-'.now()->format('Y-m-d').'.pdf'],
        );
    }

    /**
     * Téléchargement d'un document rattaché au matériel.
     */
    public function telechargerDocument(int $immobilisation, int $document): StreamedResponse
    {
        $doc = Document::where('table_cible', 'immobilisations')
            ->where('enregistrement_id', $immobilisation)
            ->findOrFail($document);

        abort_unless(Storage::disk('local')->exists($doc->chemin_stockage), 404, 'Fichier introuvable.');

        return Storage::disk('local')->download($doc->chemin_stockage, $doc->nom_fichier);
    }

    /**
     * Requête filtrée + filtres résolus depuis la requête HTTP.
     *
     * @return array{0: Builder, 1: array}
     */
    private function requeteFiltree(Request $request): array
    {
        $filtres = [
            'search' => (string) $request->query('search', ''),
            'selectedCategorie' => (string) $request->query('selectedCategorie', ''),
            'selectedStatut' => (string) $request->query('selectedStatut', ''),
            'selectedDepartement' => (string) $request->query('selectedDepartement', ''),
        ];

        $query = Immobilisation::with(['categorie', 'departement', 'employeAffecte']);

        if ($filtres['search']) {
            $query->where(function ($q) use ($filtres) {
                $q->where('code_qr', 'like', '%'.$filtres['search'].'%')
                    ->orWhere('designation', 'like', '%'.$filtres['search'].'%')
                    ->orWhere('fournisseur', 'like', '%'.$filtres['search'].'%')
                    ->orWhere('numero_serie', 'like', '%'.$filtres['search'].'%');
            });
        }
        if ($filtres['selectedCategorie']) {
            $query->where('categorie_id', $filtres['selectedCategorie']);
        }
        if ($filtres['selectedStatut']) {
            $query->where('statut', $filtres['selectedStatut']);
        }
        if ($filtres['selectedDepartement']) {
            $query->where('departement_id', $filtres['selectedDepartement']);
        }

        $query->orderBy('code_qr');

        return [$query, $filtres];
    }

    private function resumeFiltres(array $filtres): string
    {
        $parts = [];

        if (! empty($filtres['search'])) {
            $parts[] = 'Recherche : '.$filtres['search'];
        }
        if (! empty($filtres['selectedCategorie'])) {
            $categorie = CategorieImmobilisation::find($filtres['selectedCategorie']);
            if ($categorie) {
                $parts[] = 'Catégorie : '.$categorie->nom;
            }
        }
        if (! empty($filtres['selectedStatut'])) {
            $parts[] = 'Statut : '.(Immobilisation::STATUTS[$filtres['selectedStatut']] ?? $filtres['selectedStatut']);
        }
        if (! empty($filtres['selectedDepartement'])) {
            $departement = Departement::find($filtres['selectedDepartement']);
            if ($departement) {
                $parts[] = 'Département : '.$departement->nom;
            }
        }

        return $parts ? implode(' · ', $parts) : 'Tous les matériels';
    }
}
