<?php

declare(strict_types=1);

namespace App\Http\Controllers\Tresorerie;

use App\Domain\Tresorerie\Models\FinancialAccount;
use App\Domain\Tresorerie\Models\MouvementTresorerie;
use App\Services\DocumentPdfService;
use App\Services\ExportExcelService;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\StreamedResponse;

class CompteFinancierExportController
{
    public function __construct(
        private readonly DocumentPdfService $pdf,
        private readonly ExportExcelService $excel,
    ) {}

    /**
     * Export PDF de la liste des comptes financiers (filtrée ou sélection).
     */
    public function exportPdf(Request $request): StreamedResponse
    {
        $filters = $this->filtresDepuisRequest($request);
        $comptes = $this->comptesQuery($filters)->get();

        $totaux = $this->totaux($comptes);

        return $this->pdf->telecharger(
            'pdf.tresorerie.liste-comptes',
            [
                'comptes' => $comptes,
                'totaux' => $totaux,
                'filtres' => $this->resumeFiltres($filters),
                'document' => [
                    'reference' => 'COMPTES-LISTE-' . now()->format('Ymd-His'),
                    'type' => 'liste_comptes',
                ],
            ],
            [
                'orientation' => 'landscape',
                'filename' => 'comptes-financiers-' . now()->format('Y-m-d') . '.pdf',
            ],
        );
    }

    /**
     * Export Excel de la liste des comptes financiers (filtrée ou sélection).
     */
    public function exportExcel(Request $request): StreamedResponse
    {
        $filters = $this->filtresDepuisRequest($request);
        $comptes = $this->comptesQuery($filters)->get();

        $headers = [
            ['label' => 'Code', 'width' => 12, 'type' => 'string'],
            ['label' => 'Compte', 'width' => 30, 'type' => 'string'],
            ['label' => 'Type', 'width' => 10, 'type' => 'string'],
            ['label' => 'Devise', 'width' => 10, 'type' => 'string'],
            ['label' => 'Solde ouverture', 'width' => 16, 'type' => 'number'],
            ['label' => 'Solde actuel', 'width' => 16, 'type' => 'number'],
            ['label' => 'Solde disponible', 'width' => 16, 'type' => 'number'],
            ['label' => 'Responsable', 'width' => 22, 'type' => 'string'],
            ['label' => 'Projet', 'width' => 28, 'type' => 'string'],
            ['label' => 'Ouverture', 'width' => 12, 'type' => 'date'],
            ['label' => 'Statut', 'width' => 12, 'type' => 'string'],
        ];

        $rows = $comptes->map(function (FinancialAccount $compte) {
            return [
                $compte->code,
                $compte->displayName(),
                $compte->typeLabel(),
                $compte->devise?->code ?? 'USD',
                (float) ($compte->solde_ouverture ?? 0),
                (float) ($compte->solde_actuel ?? 0),
                $compte->soldeDisponible(),
                $compte->responsable ? ($compte->responsable->prenom . ' ' . $compte->responsable->nom) : '—',
                $compte->projet?->intitule ?? '—',
                $compte->date_ouverture?->format('d/m/Y'),
                ucfirst((string) $compte->statut),
            ];
        })->all();

        return $this->excel->telecharger(
            'Comptes financiers',
            $headers,
            $rows,
            'comptes-financiers-' . now()->format('Y-m-d-Hi'),
        );
    }

    /**
     * Relevé de compte PDF (mouvements validés + soldes progressifs).
     */
    public function releve(Request $request, FinancialAccount $compte): StreamedResponse
    {
        $compte->load(['responsable', 'devise', 'projet']);

        $mouvements = MouvementTresorerie::with(['financialAccount', 'financialAccountDest', 'creePar'])
            ->where(fn ($q) => $q->where('financial_account_id', $compte->id)
                ->orWhere('financial_account_dest_id', $compte->id))
            ->valides()
            ->orderBy('date_mouvement')->orderBy('id')
            ->get();

        $solde = (float) ($compte->solde_ouverture ?? 0);
        $entrees = 0.0;
        $sorties = 0.0;
        $lignes = [];

        foreach ($mouvements as $mvt) {
            [$entree, $sortie] = $this->effetSurCompte($mvt, $compte->id);
            $solde += $entree + $sortie;
            $entrees += $entree;
            $sorties += $sortie;

            $lignes[] = [
                'mouvement' => $mvt,
                'entree' => $entree,
                'sortie' => $sortie,
                'solde' => $solde,
            ];
        }

        $totaux = [
            'nombre' => $mouvements->count(),
            'entrees' => $entrees,
            'sorties' => $sorties,
            'solde_ouverture' => (float) ($compte->solde_ouverture ?? 0),
            'solde_cloture' => $solde,
        ];

        $reference = 'RELEVE-' . ($compte->code ?? 'COMPTE-' . $compte->id);

        return $this->pdf->afficher(
            'pdf.tresorerie.releve-compte',
            [
                'compte' => $compte,
                'lignes' => $lignes,
                'totaux' => $totaux,
                'reference' => $reference,
                'document' => ['reference' => $reference, 'type' => 'releve_compte'],
            ],
            ['filename' => sprintf('%s-%s.pdf', $reference, now()->format('Ymd'))],
        );
    }

    /**
     * Effet d'un mouvement sur le solde d'un compte donné.
     *
     * @return array{0: float, 1: float} [entrée, sortie]
     */
    private function effetSurCompte(MouvementTresorerie $mvt, int $compteId): array
    {
        if ($mvt->estTransfert()) {
            if ((int) $mvt->financial_account_id === $compteId) {
                return [0.0, -1 * (float) $mvt->montant];
            }
            if ((int) $mvt->financial_account_dest_id === $compteId) {
                return [(float) $mvt->montant, 0.0];
            }
        }

        if ($mvt->estEncaissement()) {
            return [(float) $mvt->montant, 0.0];
        }

        if ($mvt->estDecaissement()) {
            return [0.0, -1 * (float) $mvt->montant];
        }

        return [0.0, 0.0];
    }

    /**
     * Construit le tableau de filtres à partir de la requête HTTP.
     */
    private function filtresDepuisRequest(Request $request): array
    {
        $ids = $request->query('ids');
        $filters = [
            'search' => (string) $request->query('search', ''),
            'selectedType' => (string) $request->query('selectedType', ''),
            'selectedStatut' => (string) $request->query('selectedStatut', ''),
            'selectedResponsable' => $request->integer('selectedResponsable'),
            'selectedProjet' => $request->integer('selectedProjet'),
            'sort' => (string) $request->query('sort', 'nom_asc'),
            'ids' => $ids ? (array) array_filter(array_map('intval', explode(',', (string) $ids))) : null,
        ];

        return array_filter($filters, fn ($v) => $v !== '' && $v !== null && $v !== 0);
    }

    /**
     * Requête des comptes financiers selon les filtres (miroir du composant liste).
     */
    private function comptesQuery(array $filters)
    {
        $query = FinancialAccount::with(['responsable', 'devise', 'projet']);

        if (!empty($filters['selectedType'])) {
            $query->where('type', $filters['selectedType']);
        }

        if (!empty($filters['search'])) {
            $query->where(function ($q) use ($filters) {
                $q->where('nom', 'like', '%' . $filters['search'] . '%')
                  ->orWhere('code', 'like', '%' . $filters['search'] . '%')
                  ->orWhere('nom_banque', 'like', '%' . $filters['search'] . '%')
                  ->orWhere('numero_compte', 'like', '%' . $filters['search'] . '%');
            });
        }

        if (!empty($filters['selectedStatut'])) {
            $query->where('statut', $filters['selectedStatut']);
        }

        if (!empty($filters['selectedResponsable'])) {
            $query->where('responsable_id', $filters['selectedResponsable']);
        }

        if (!empty($filters['selectedProjet'])) {
            $query->where('projet_id', $filters['selectedProjet']);
        }

        if (!empty($filters['ids'])) {
            $query->whereIn('id', $filters['ids']);
        }

        [$column, $direction] = match ($filters['sort'] ?? 'nom_asc') {
            'nom_desc' => ['nom', 'desc'],
            'solde_desc' => ['solde_actuel', 'desc'],
            'solde_asc' => ['solde_actuel', 'asc'],
            'date_desc' => ['date_ouverture', 'desc'],
            default => ['nom', 'asc'],
        };

        return $query->orderBy($column, $direction);
    }

    /**
     * Totaux de la liste exportée.
     */
    private function totaux(\Illuminate\Support\Collection $comptes): array
    {
        $devise = $this->pdf->organisation()['devise'] ?? 'USD';

        return [
            'nombre' => $comptes->count(),
            'caisses' => (float) $comptes->filter(fn ($c) => $c->estCaisse())->sum('solde_actuel'),
            'banques' => (float) $comptes->filter(fn ($c) => $c->estBanque())->sum('solde_actuel'),
            'total' => (float) $comptes->sum('solde_actuel'),
            'devise' => $devise,
        ];
    }

    /**
     * Résumé lisible des filtres appliqués pour l'export.
     */
    private function resumeFiltres(array $filters): string
    {
        $parts = [];

        if (!empty($filters['selectedType'])) {
            $parts[] = $filters['selectedType'] === FinancialAccount::TYPE_BANK ? 'Banques' : 'Caisses';
        }
        if (!empty($filters['selectedStatut'])) {
            $parts[] = 'Statut : ' . ucfirst((string) $filters['selectedStatut']);
        }
        if (!empty($filters['search'])) {
            $parts[] = 'Recherche : ' . $filters['search'];
        }

        return $parts ? implode(' · ', $parts) : 'Tous les comptes financiers';
    }
}
