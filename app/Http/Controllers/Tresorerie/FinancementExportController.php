<?php

declare(strict_types=1);

namespace App\Http\Controllers\Tresorerie;

use App\Domain\Tresorerie\Models\Bailleur;
use App\Domain\Tresorerie\Models\Financement;
use App\Services\DocumentPdfService;
use App\Services\ExportExcelService;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\StreamedResponse;

class FinancementExportController
{
    public function __construct(
        private readonly DocumentPdfService $pdf,
        private readonly ExportExcelService $excel,
    ) {}

    /**
     * Fiche PDF traçable d'un financement (affichage en ligne pour impression).
     */
    public function fiche(Request $request, int $id): StreamedResponse
    {
        $financement = Financement::with([
            'bailleur', 'devise', 'entite', 'creePar',
            'tranches' => fn ($q) => $q->orderBy('numero_tranche'),
            'mouvements' => fn ($q) => $q->with('financialAccount'),
        ])->findOrFail($id);

        $audit = $financement->auditTrails()->with('user')->orderBy('created_at')->get();

        return $this->pdf->afficher(
            'pdf.tresorerie.fiche-financement',
            [
                'financement' => $financement,
                'audit' => $audit,
            ],
            ['filename' => sprintf('Fiche-Financement-%s.pdf', $financement->reference_contrat ?? 'F-'.$financement->id)],
        );
    }

    /**
     * Export PDF de la liste (filtrée ou sélection).
     */
    public function exportPdf(Request $request): StreamedResponse
    {
        [$query, $filtres] = $this->requeteFiltree($request);
        $financements = $query->get();

        $totaux = [
            'nombre' => $financements->count(),
            'accorde' => (float) $financements->sum('montant_accorde'),
            'debloque' => (float) $financements->sum(fn ($f) => $f->montantDebloque()),
            'restant' => (float) $financements->sum(fn ($f) => $f->montantRestant()),
            'actifs' => $financements->where('statut', 'ACTIF')->count(),
            'termines' => $financements->where('statut', 'TERMINE')->count(),
        ];

        return $this->pdf->telecharger(
            'pdf.tresorerie.liste-financements',
            [
                'financements' => $financements,
                'totaux' => $totaux,
                'filtres' => $this->resumeFiltres($filtres),
                'document' => [
                    'reference' => 'FIN-LISTE-'.now()->format('Ymd-His'),
                    'type' => 'liste_financements',
                ],
            ],
            [
                'orientation' => 'landscape',
                'filename' => 'financements-'.now()->format('Y-m-d').'.pdf',
            ],
        );
    }

    /**
     * Export Excel de la liste (filtrée ou sélection).
     */
    public function exportExcel(Request $request): StreamedResponse
    {
        [$query, $filtres] = $this->requeteFiltree($request);
        $financements = $query->get();

        $headers = [
            ['label' => 'Référence', 'width' => 18, 'type' => 'string'],
            ['label' => 'Intitulé', 'width' => 34, 'type' => 'string'],
            ['label' => 'Bailleur', 'width' => 26, 'type' => 'string'],
            ['label' => 'Devise', 'width' => 10, 'type' => 'string'],
            ['label' => 'Montant accordé', 'width' => 16, 'type' => 'number'],
            ['label' => 'Débloqué', 'width' => 14, 'type' => 'number'],
            ['label' => 'Restant', 'width' => 14, 'type' => 'number'],
            ['label' => 'Début', 'width' => 12, 'type' => 'date'],
            ['label' => 'Fin', 'width' => 12, 'type' => 'date'],
            ['label' => 'Statut', 'width' => 14, 'type' => 'string'],
            ['label' => 'Créé par', 'width' => 22, 'type' => 'string'],
        ];

        $rows = $financements->map(function (Financement $f) {
            return [
                $f->reference_contrat ?? ('F-'.$f->id),
                $f->intitule,
                $f->bailleur?->nom ?? '—',
                $f->devise?->code ?? '—',
                (float) $f->montant_accorde,
                $f->montantDebloque(),
                $f->montantRestant(),
                $f->date_debut?->format('d/m/Y'),
                $f->date_fin?->format('d/m/Y'),
                $f->statutLabel(),
                $f->creePar ? (($f->creePar->prenom ?? '').' '.($f->creePar->nom ?? $f->creePar->name ?? '')) : '—',
            ];
        })->all();

        return $this->excel->telecharger(
            'Financements',
            $headers,
            $rows,
            'financements-'.now()->format('Y-m-d-Hi'),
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
            'selectedStatut' => (string) $request->query('selectedStatut', ''),
            'bailleurId' => (int) $request->query('bailleurId', 0),
            'ids' => $request->query('ids') ? (array) array_filter(array_map('intval', explode(',', (string) $request->query('ids')))) : null,
        ];

        $query = Financement::with(['bailleur', 'devise', 'entite', 'tranches', 'creePar']);

        if ($filtres['search']) {
            $query->where(function ($q) use ($filtres) {
                $q->where('reference_contrat', 'like', '%'.$filtres['search'].'%')
                    ->orWhere('intitule', 'like', '%'.$filtres['search'].'%');
            });
        }
        if ($filtres['selectedStatut']) {
            $query->where('statut', $filtres['selectedStatut']);
        }
        if ($filtres['bailleurId']) {
            $query->where('bailleur_id', $filtres['bailleurId']);
        }
        if ($filtres['ids']) {
            $query->whereIn('financements.id', $filtres['ids']);
        }

        $query->orderByDesc('date_debut')->orderByDesc('financements.id');

        return [$query, $filtres];
    }

    /**
     * Résumé lisible des filtres appliqués pour l'export.
     */
    private function resumeFiltres(array $filtres): string
    {
        $parts = [];

        if (! empty($filtres['selectedStatut'])) {
            $parts[] = 'Statut : '.$filtres['selectedStatut'];
        }
        if (! empty($filtres['bailleurId'])) {
            $bailleur = Bailleur::find($filtres['bailleurId']);
            if ($bailleur) {
                $parts[] = 'Bailleur : '.$bailleur->nom;
            }
        }

        return $parts ? implode(' · ', $parts) : 'Tous les financements';
    }
}
