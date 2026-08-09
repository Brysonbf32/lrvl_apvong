<?php

declare(strict_types=1);

namespace App\Http\Controllers\Tresorerie;

use App\Domain\Tresorerie\Models\ActiviteAgr;
use App\Services\DocumentPdfService;
use App\Services\ExportExcelService;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\StreamedResponse;

class AgrExportController
{
    public function __construct(
        private readonly DocumentPdfService $pdf,
        private readonly ExportExcelService $excel,
    ) {}

    /**
     * Fiche PDF traçable d'une activité AGR (affichage en ligne pour impression).
     */
    public function fiche(Request $request, int $id): StreamedResponse
    {
        $activite = ActiviteAgr::with([
            'responsable', 'entite',
            'transactions' => fn ($q) => $q->with('mouvement')->orderByDesc('date_transaction'),
            'mouvements' => fn ($q) => $q->with('financialAccount'),
        ])->findOrFail($id);

        $audit = $activite->auditTrails()->with('user')->orderBy('created_at')->get();

        return $this->pdf->afficher(
            'pdf.tresorerie.fiche-agr',
            [
                'activite' => $activite,
                'audit' => $audit,
            ],
            ['filename' => sprintf('Fiche-AGR-%s.pdf', $activite->id)],
        );
    }

    /**
     * Export PDF de la liste (filtrée ou sélection).
     */
    public function exportPdf(Request $request): StreamedResponse
    {
        [$query, $filtres] = $this->requeteFiltree($request);
        $activites = $query->get();

        $totaux = [
            'nombre' => $activites->count(),
            'actives' => $activites->where('statut', 'ACTIVE')->count(),
            'terminees' => $activites->where('statut', 'TERMINE')->count(),
            'ventes' => (float) $activites->sum(fn ($a) => $a->totalVentes()),
            'nbVentes' => $activites->sum(fn ($a) => $a->nbVentes()),
        ];

        return $this->pdf->telecharger(
            'pdf.tresorerie.liste-agr',
            [
                'activites' => $activites,
                'totaux' => $totaux,
                'filtres' => $this->resumeFiltres($filtres),
                'document' => [
                    'reference' => 'AGR-LISTE-'.now()->format('Ymd-His'),
                    'type' => 'liste_agr',
                ],
            ],
            [
                'orientation' => 'landscape',
                'filename' => 'activites-agr-'.now()->format('Y-m-d').'.pdf',
            ],
        );
    }

    /**
     * Export Excel de la liste (filtrée ou sélection).
     */
    public function exportExcel(Request $request): StreamedResponse
    {
        [$query, $filtres] = $this->requeteFiltree($request);
        $activites = $query->get();

        $headers = [
            ['label' => 'Nom', 'width' => 30, 'type' => 'string'],
            ['label' => 'Type AGR', 'width' => 14, 'type' => 'string'],
            ['label' => 'Responsable', 'width' => 24, 'type' => 'string'],
            ['label' => 'Ventes', 'width' => 14, 'type' => 'number'],
            ['label' => 'Nb ventes', 'width' => 10, 'type' => 'number'],
            ['label' => 'Panier moyen', 'width' => 14, 'type' => 'number'],
            ['label' => 'Description', 'width' => 40, 'type' => 'string'],
            ['label' => 'Statut', 'width' => 14, 'type' => 'string'],
            ['label' => 'Créé le', 'width' => 12, 'type' => 'date'],
        ];

        $rows = $activites->map(function (ActiviteAgr $a) {
            return [
                $a->nom,
                $a->type_agr,
                $a->responsable ? (($a->responsable->prenom ?? '').' '.($a->responsable->nom ?? '')) : '—',
                $a->totalVentes(),
                $a->nbVentes(),
                $a->nbVentes() > 0 ? $a->totalVentes() / $a->nbVentes() : 0,
                $a->description,
                $a->statutLabel(),
                $a->created_at?->format('d/m/Y'),
            ];
        })->all();

        return $this->excel->telecharger(
            'Activités AGR',
            $headers,
            $rows,
            'activites-agr-'.now()->format('Y-m-d-Hi'),
        );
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
            'selectedType' => (string) $request->query('selectedType', ''),
            'selectedStatut' => (string) $request->query('selectedStatut', ''),
            'ids' => $request->query('ids') ? (array) array_filter(array_map('intval', explode(',', (string) $request->query('ids')))) : null,
        ];

        $query = ActiviteAgr::with(['responsable', 'transactions']);

        if ($filtres['search']) {
            $query->where('nom', 'like', '%'.$filtres['search'].'%');
        }
        if ($filtres['selectedType']) {
            $query->where('type_agr', $filtres['selectedType']);
        }
        if ($filtres['selectedStatut']) {
            $query->where('statut', $filtres['selectedStatut']);
        }
        if ($filtres['ids']) {
            $query->whereIn('activites_agr.id', $filtres['ids']);
        }

        $query->orderBy('nom');

        return [$query, $filtres];
    }

    /**
     * Résumé lisible des filtres appliqués pour l'export.
     */
    private function resumeFiltres(array $filtres): string
    {
        $parts = [];

        if (! empty($filtres['selectedType'])) {
            $parts[] = 'Type : '.ucfirst($filtres['selectedType']);
        }
        if (! empty($filtres['selectedStatut'])) {
            $parts[] = 'Statut : '.$filtres['selectedStatut'];
        }

        return $parts ? implode(' · ', $parts) : 'Toutes les activités AGR';
    }
}
