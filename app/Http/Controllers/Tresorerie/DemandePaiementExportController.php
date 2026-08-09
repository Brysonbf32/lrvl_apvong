<?php

declare(strict_types=1);

namespace App\Http\Controllers\Tresorerie;

use App\Domain\Tresorerie\Models\DemandePaiement;
use App\Models\AuditTrail;
use App\Services\DocumentPdfService;
use App\Services\ExportExcelService;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Symfony\Component\HttpFoundation\StreamedResponse;

class DemandePaiementExportController
{
    public function __construct(
        private readonly DocumentPdfService $pdf,
        private readonly ExportExcelService $excel,
    ) {}

    /**
     * Fiche PDF traçable d'une demande de paiement (affichage en ligne pour impression).
     */
    public function fiche(Request $request, int $id): StreamedResponse
    {
        $demande = DemandePaiement::with([
            'financialAccount', 'mouvement', 'projet', 'compteComptable',
            'soumisPar', 'valideResponsablePar', 'valideFinancePar', 'valideDirectionPar',
        ])->findOrFail($id);

        $audit = AuditTrail::where('table_cible', 'demandes_paiement')
            ->where('enregistrement_id', $id)
            ->with('user')
            ->orderBy('created_at')
            ->get();

        return $this->pdf->afficher(
            'pdf.tresorerie.fiche-demande-paiement',
            [
                'demande' => $demande,
                'audit' => $audit,
                'etapes' => $this->etapesWorkflow($demande),
            ],
            ['filename' => sprintf('Fiche-%s.pdf', $demande->reference ?? 'DP-'.$demande->id)],
        );
    }

    /**
     * Export PDF de la liste (filtrée ou sélection).
     */
    public function exportPdf(Request $request): StreamedResponse
    {
        [$query, $filtres] = $this->requeteFiltree($request);
        $demandes = $query->get();

        $totaux = [
            'nombre' => $demandes->count(),
            'montant' => (float) $demandes->sum('montant'),
            'en_attente' => (float) $demandes->whereIn('statut', ['BROUILLON', 'SOUMIS', 'VALIDE_RESPONSABLE', 'VALIDE_FINANCE', 'VALIDE_DIRECTION'])->sum('montant'),
            'payees' => (float) $demandes->whereIn('statut', ['DECAISSE', 'COMPTABILISE', 'CLOTURE'])->sum('montant'),
            'rejetees' => (float) $demandes->filter(fn ($d) => $d->estRejetee())->sum('montant'),
        ];

        return $this->pdf->telecharger(
            'pdf.tresorerie.liste-demandes-paiement',
            [
                'demandes' => $demandes,
                'totaux' => $totaux,
                'filtres' => $this->resumeFiltres($filtres),
                'document' => [
                    'reference' => 'DP-LISTE-'.now()->format('Ymd-His'),
                    'type' => 'liste_demandes_paiement',
                ],
            ],
            [
                'orientation' => 'landscape',
                'filename' => 'demandes-paiement-'.now()->format('Y-m-d').'.pdf',
            ],
        );
    }

    /**
     * Export Excel de la liste (filtrée ou sélection).
     */
    public function exportExcel(Request $request): StreamedResponse
    {
        [$query, $filtres] = $this->requeteFiltree($request);
        $demandes = $query->get();

        $headers = [
            ['label' => 'Référence', 'width' => 18, 'type' => 'string'],
            ['label' => 'Date', 'width' => 12, 'type' => 'date'],
            ['label' => 'Intitulé', 'width' => 34, 'type' => 'string'],
            ['label' => 'Type', 'width' => 20, 'type' => 'string'],
            ['label' => 'Bénéficiaire', 'width' => 24, 'type' => 'string'],
            ['label' => 'Compte financier', 'width' => 32, 'type' => 'string'],
            ['label' => 'Projet', 'width' => 28, 'type' => 'string'],
            ['label' => 'Montant', 'width' => 14, 'type' => 'number'],
            ['label' => 'Statut', 'width' => 18, 'type' => 'string'],
            ['label' => 'Créé par', 'width' => 22, 'type' => 'string'],
        ];

        $rows = $demandes->map(function (DemandePaiement $d) {
            return [
                $d->reference ?? ('DP-'.$d->id),
                $d->date_demande?->format('d/m/Y'),
                $d->intitule,
                DemandePaiement::typesPaiement()[$d->type_paiement] ?? $d->type_paiement,
                $d->beneficiaire ?? '—',
                $d->financialAccount?->displayName() ?? '—',
                $d->projet?->intitule ?? '—',
                (float) $d->montant,
                $d->etapeWorkflow(),
                $d->soumisPar ? (($d->soumisPar->prenom ?? '').' '.($d->soumisPar->nom ?? $d->soumisPar->name ?? '')) : '—',
            ];
        })->all();

        return $this->excel->telecharger(
            'Demandes de paiement',
            $headers,
            $rows,
            'demandes-paiement-'.now()->format('Y-m-d-Hi'),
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
            'selectedType' => (string) $request->query('selectedType', ''),
            'dateFrom' => (string) $request->query('dateFrom', ''),
            'dateTo' => (string) $request->query('dateTo', ''),
            'ids' => $request->query('ids') ? (array) array_filter(array_map('intval', explode(',', (string) $request->query('ids')))) : null,
        ];

        $query = DemandePaiement::with(['financialAccount', 'projet', 'soumisPar']);

        if ($filtres['search']) {
            $query->where(function ($q) use ($filtres) {
                $q->where('reference', 'like', '%'.$filtres['search'].'%')
                    ->orWhere('intitule', 'like', '%'.$filtres['search'].'%')
                    ->orWhere('beneficiaire', 'like', '%'.$filtres['search'].'%');
            });
        }
        if ($filtres['selectedStatut']) {
            $query->where('statut', $filtres['selectedStatut']);
        }
        if ($filtres['selectedType']) {
            $query->where('type_paiement', $filtres['selectedType']);
        }
        if ($filtres['dateFrom']) {
            $query->whereDate('date_demande', '>=', $filtres['dateFrom']);
        }
        if ($filtres['dateTo']) {
            $query->whereDate('date_demande', '<=', $filtres['dateTo']);
        }
        if ($filtres['ids']) {
            $query->whereIn('demandes_paiement.id', $filtres['ids']);
        }

        $query->orderByDesc('date_demande')->orderByDesc('demandes_paiement.id');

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
        if (! empty($filtres['selectedType'])) {
            $parts[] = 'Type : '.(DemandePaiement::typesPaiement()[$filtres['selectedType']] ?? $filtres['selectedType']);
        }
        if (! empty($filtres['dateFrom']) && ! empty($filtres['dateTo'])) {
            $parts[] = 'Du '.$filtres['dateFrom'].' au '.$filtres['dateTo'];
        } elseif (! empty($filtres['dateFrom'])) {
            $parts[] = 'À partir du '.$filtres['dateFrom'];
        } elseif (! empty($filtres['dateTo'])) {
            $parts[] = 'Jusqu\'au '.$filtres['dateTo'];
        }

        return $parts ? implode(' · ', $parts) : 'Toutes les demandes';
    }

    private function etapesWorkflow(DemandePaiement $demande): array
    {
        $timestamps = AuditTrail::where('table_cible', 'demandes_paiement')
            ->where('enregistrement_id', $demande->id)
            ->where('action', 'UPDATE')
            ->orderBy('created_at')
            ->get()
            ->pluck('created_at', 'valeur_apres.statut')
            ->map(fn ($d) => $d ? Carbon::parse($d) : null)
            ->all();

        $steps = [
            ['cle' => 'SOUMIS', 'label' => 'Soumission', 'date' => $demande->date_soumission, 'user' => $demande->soumisPar],
            ['cle' => 'VALIDE_RESPONSABLE', 'label' => 'Validation responsable', 'date' => $demande->date_validation_responsable, 'user' => $demande->valideResponsablePar],
            ['cle' => 'VALIDE_FINANCE', 'label' => 'Validation finances', 'date' => $demande->date_validation_finance, 'user' => $demande->valideFinancePar],
            ['cle' => 'VALIDE_DIRECTION', 'label' => 'Validation direction', 'date' => $demande->date_validation_direction, 'user' => $demande->valideDirectionPar],
            ['cle' => 'DECAISSE', 'label' => 'Décaissement', 'date' => $demande->mouvement?->date_mouvement ?? ($timestamps['DECAISSE'] ?? null), 'user' => $demande->mouvement?->creePar],
            ['cle' => 'COMPTABILISE', 'label' => 'Comptabilisation', 'date' => $timestamps['COMPTABILISE'] ?? null, 'user' => null],
            ['cle' => 'CLOTURE', 'label' => 'Clôture', 'date' => $timestamps['CLOTURE'] ?? null, 'user' => null],
        ];

        $ordre = ['BROUILLON', 'SOUMIS', 'VALIDE_RESPONSABLE', 'VALIDE_FINANCE', 'VALIDE_DIRECTION', 'DECAISSE', 'COMPTABILISE', 'CLOTURE'];
        $index = array_search($demande->statut, $ordre);
        $index = $index === false ? 0 : $index;

        foreach ($steps as $i => &$step) {
            $step['statut'] = $i < $index ? 'fait' : ($i === $index ? 'actuel' : 'en_attente');
        }
        unset($step);

        return $steps;
    }
}
