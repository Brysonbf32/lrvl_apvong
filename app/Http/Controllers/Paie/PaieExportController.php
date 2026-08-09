<?php

declare(strict_types=1);

namespace App\Http\Controllers\Paie;

use App\Domain\Paie\Models\BulletinPaie;
use App\Domain\Paie\Models\PaiementSalaire;
use App\Services\DocumentPdfService;
use App\Services\ExportExcelService;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\StreamedResponse;

class PaieExportController
{
    public function __construct(
        private readonly DocumentPdfService $pdf,
        private readonly ExportExcelService $excel,
    ) {}

    /**
     * Fiche de paie PDF d'un bulletin.
     */
    public function bulletinPdf(Request $request, int $id): StreamedResponse
    {
        $bulletin = BulletinPaie::with(['employe.departement', 'employe.poste', 'paiement'])
            ->findOrFail($id);

        return $this->pdf->afficher(
            'pdf.paie.fiche-bulletin',
            [
                'bulletin' => $bulletin,
                'document' => [
                    'reference' => sprintf('BUL-%s-%s', $bulletin->periode, $bulletin->id),
                    'type' => 'fiche_bulletin_paie',
                ],
            ],
            ['filename' => sprintf('Bulletin-paie-%s-%s.pdf', $bulletin->periode, $bulletin->id)],
        );
    }

    /**
     * Rapport PDF de la masse salariale (liste des bulletins filtrée).
     */
    public function listePdf(Request $request): StreamedResponse
    {
        [$query, $filtres] = $this->requeteBulletins($request);
        $bulletins = $query->get();

        $totaux = [
            'nombre' => $bulletins->count(),
            'brut' => (float) $bulletins->sum('salaire_brut'),
            'gains' => (float) $bulletins->sum('total_gains'),
            'deductions' => (float) $bulletins->sum('total_deductions'),
            'net' => (float) $bulletins->sum('salaire_net'),
            'payes' => $bulletins->where('statut', 'PAYE')->count(),
        ];

        return $this->pdf->telecharger(
            'pdf.paie.liste-bulletins',
            [
                'bulletins' => $bulletins,
                'totaux' => $totaux,
                'filtres' => $this->resumeFiltres($filtres),
                'document' => [
                    'reference' => 'PAIE-BUL-'.now()->format('Ymd-His'),
                    'type' => 'liste_bulletins_paie',
                ],
            ],
            [
                'orientation' => 'landscape',
                'filename' => 'bulletins-paie-'.now()->format('Y-m-d').'.pdf',
            ],
        );
    }

    /**
     * Export Excel de la liste des bulletins.
     */
    public function listeExcel(Request $request): StreamedResponse
    {
        [$query] = $this->requeteBulletins($request);
        $bulletins = $query->get();

        $headers = [
            ['label' => 'Employé', 'width' => 24, 'type' => 'string'],
            ['label' => 'Matricule', 'width' => 14, 'type' => 'string'],
            ['label' => 'Département', 'width' => 20, 'type' => 'string'],
            ['label' => 'Période', 'width' => 10, 'type' => 'string'],
            ['label' => 'Salaire brut', 'width' => 14, 'type' => 'number'],
            ['label' => 'Gains', 'width' => 14, 'type' => 'number'],
            ['label' => 'Déductions', 'width' => 14, 'type' => 'number'],
            ['label' => 'Salaire net', 'width' => 14, 'type' => 'number'],
            ['label' => 'Statut', 'width' => 12, 'type' => 'string'],
            ['label' => 'Date génération', 'width' => 14, 'type' => 'date'],
        ];

        $rows = $bulletins->map(fn (BulletinPaie $b) => [
            $b->employe?->nomComplet() ?? '—',
            $b->employe?->matricule ?? '—',
            $b->employe?->departement?->nom ?? '—',
            $b->periode,
            $b->salaire_brut ?? 0,
            $b->total_gains ?? 0,
            $b->total_deductions ?? 0,
            $b->salaire_net ?? 0,
            $b->statut,
            $b->date_generation?->format('d/m/Y') ?? '',
        ])->all();

        return $this->excel->telecharger(
            'Bulletins de paie',
            $headers,
            $rows,
            'bulletins-paie-'.now()->format('Y-m-d-Hi'),
        );
    }

    /**
     * Rapport PDF des paiements de salaires.
     */
    public function paiementsPdf(Request $request): StreamedResponse
    {
        $paiements = PaiementSalaire::with(['bulletin.employe'])
            ->orderByDesc('date_paiement')
            ->get();

        $totaux = [
            'nombre' => $paiements->count(),
            'effectues' => $paiements->where('statut', 'EFFECTUE')->count(),
            'en_attente' => $paiements->where('statut', 'EN_ATTENTE')->count(),
            'echoues' => $paiements->where('statut', 'ECHOUE')->count(),
            'montant' => (float) $paiements
                ->where('statut', 'EFFECTUE')
                ->sum(fn ($p) => (float) ($p->bulletin?->salaire_net ?? 0)),
        ];

        return $this->pdf->telecharger(
            'pdf.paie.liste-paiements',
            [
                'paiements' => $paiements,
                'totaux' => $totaux,
                'document' => [
                    'reference' => 'PAIE-PST-'.now()->format('Ymd-His'),
                    'type' => 'liste_paiements_salaires',
                ],
            ],
            [
                'orientation' => 'landscape',
                'filename' => 'paiements-salaires-'.now()->format('Y-m-d').'.pdf',
            ],
        );
    }

    /**
     * Export Excel des paiements de salaires.
     */
    public function paiementsExcel(Request $request): StreamedResponse
    {
        $paiements = PaiementSalaire::with(['bulletin.employe'])
            ->orderByDesc('date_paiement')
            ->get();

        $headers = [
            ['label' => 'Employé', 'width' => 24, 'type' => 'string'],
            ['label' => 'Période', 'width' => 10, 'type' => 'string'],
            ['label' => 'Date paiement', 'width' => 14, 'type' => 'date'],
            ['label' => 'Mode', 'width' => 12, 'type' => 'string'],
            ['label' => 'Référence', 'width' => 18, 'type' => 'string'],
            ['label' => 'Montant net', 'width' => 14, 'type' => 'number'],
            ['label' => 'Statut', 'width' => 12, 'type' => 'string'],
        ];

        $rows = $paiements->map(fn (PaiementSalaire $p) => [
            $p->bulletin?->employe?->nomComplet() ?? '—',
            $p->bulletin?->periode ?? '—',
            $p->date_paiement?->format('d/m/Y') ?? '',
            $p->mode_paiement,
            $p->reference ?? '—',
            (float) ($p->bulletin?->salaire_net ?? 0),
            $p->statut,
        ])->all();

        return $this->excel->telecharger(
            'Paiements de salaires',
            $headers,
            $rows,
            'paiements-salaires-'.now()->format('Y-m-d-Hi'),
        );
    }

    /**
     * Requête bulletins filtrée depuis la requête HTTP.
     *
     * @return array{0: Builder, 1: array}
     */
    private function requeteBulletins(Request $request): array
    {
        $filtres = [
            'periode' => (string) $request->query('periode', ''),
            'search' => (string) $request->query('search', ''),
            'selectedStatut' => (string) $request->query('selectedStatut', ''),
        ];

        $query = BulletinPaie::query()->with('employe.departement');

        if ($filtres['periode']) {
            $query->where('periode', $filtres['periode']);
        }
        if ($filtres['search']) {
            $query->where(function ($q) use ($filtres) {
                $q->where('periode', 'like', '%'.$filtres['search'].'%')
                    ->orWhereHas('employe', function ($eq) use ($filtres) {
                        $eq->where('nom', 'like', '%'.$filtres['search'].'%')
                            ->orWhere('prenom', 'like', '%'.$filtres['search'].'%');
                    });
            });
        }
        if ($filtres['selectedStatut']) {
            $query->where('statut', $filtres['selectedStatut']);
        }

        $query->orderBy('periode')->orderBy('id');

        return [$query, $filtres];
    }

    private function resumeFiltres(array $filtres): string
    {
        $parts = [];

        if (! empty($filtres['periode'])) {
            $parts[] = 'Période : '.$filtres['periode'];
        }
        if (! empty($filtres['search'])) {
            $parts[] = 'Recherche : '.$filtres['search'];
        }
        if (! empty($filtres['selectedStatut'])) {
            $parts[] = 'Statut : '.$filtres['selectedStatut'];
        }

        return $parts ? implode(' · ', $parts) : 'Tous les bulletins';
    }
}
