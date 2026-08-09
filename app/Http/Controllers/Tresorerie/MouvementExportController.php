<?php

declare(strict_types=1);

namespace App\Http\Controllers\Tresorerie;

use App\Domain\Tresorerie\Enums\SourceModule;
use App\Domain\Tresorerie\Models\MouvementTresorerie;
use App\Services\DocumentPdfService;
use App\Services\ExportExcelService;
use App\Services\TreasuryService;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Symfony\Component\HttpFoundation\StreamedResponse;

class MouvementExportController
{
    public function __construct(
        private readonly TreasuryService $treasury,
        private readonly DocumentPdfService $pdf,
        private readonly ExportExcelService $excel,
    ) {}

    /**
     * Bulletin professionnel d'un mouvement (affichage en ligne pour impression).
     */
    public function bulletin(Request $request, int $id): StreamedResponse
    {
        $mouvement = MouvementTresorerie::with([
            'financialAccount', 'financialAccountDest', 'caisse', 'banque', 'creePar', 'validePar',
            'compteComptable', 'employe', 'bailleur', 'projet', 'ecriture',
        ])->findOrFail($id);

        $reference = $mouvement->reference_number ?? ($mouvement->reference ?? ('MVT-'.$mouvement->id));

        return $this->pdf->afficher(
            'pdf.tresorerie.bulletin-mouvement',
            ['mouvement' => $mouvement, 'reference' => $reference],
            ['filename' => sprintf('Bulletin-%s-%s.pdf', $mouvement->type_mouvement, $reference)],
        );
    }

    /**
     * Export PDF de la liste (filtrée ou sélection).
     */
    public function exportPdf(Request $request): StreamedResponse
    {
        $filters = $this->filtresDepuisRequest($request);
        $mouvements = $this->treasury->mouvementsQuery($filters)->get();

        $totaux = $this->totaux($mouvements);

        return $this->pdf->telecharger(
            'pdf.tresorerie.liste-mouvements',
            [
                'mouvements' => $mouvements,
                'totaux' => $totaux,
                'filtres' => $this->resumeFiltres($filters),
                'document' => [
                    'reference' => 'MVT-LISTE-'.now()->format('Ymd-His'),
                    'type' => 'liste_mouvements',
                ],
            ],
            [
                'orientation' => 'landscape',
                'filename' => 'mouvements-tresorerie-'.now()->format('Y-m-d').'.pdf',
            ],
        );
    }

    /**
     * Export Excel de la liste (filtrée ou sélection).
     */
    public function exportExcel(Request $request): StreamedResponse
    {
        $filters = $this->filtresDepuisRequest($request);
        $mouvements = $this->treasury->mouvementsQuery($filters)->get();

        $headers = [
            ['label' => 'Référence', 'width' => 18, 'type' => 'string'],
            ['label' => 'Date', 'width' => 12, 'type' => 'date'],
            ['label' => 'Type', 'width' => 15, 'type' => 'string'],
            ['label' => 'Projet', 'width' => 30, 'type' => 'string'],
            ['label' => 'Compte financier', 'width' => 34, 'type' => 'string'],
            ['label' => 'Provenance', 'width' => 24, 'type' => 'string'],
            ['label' => 'Montant', 'width' => 14, 'type' => 'number'],
            ['label' => 'Solde avant', 'width' => 14, 'type' => 'number'],
            ['label' => 'Solde après', 'width' => 14, 'type' => 'number'],
            ['label' => 'Utilisateur', 'width' => 22, 'type' => 'string'],
            ['label' => 'Statut', 'width' => 14, 'type' => 'string'],
        ];

        $rows = $mouvements->map(function (MouvementTresorerie $m) {
            $compte = $m->estTransfert()
                ? $m->compteSourceLabel().' → '.$m->compteDestLabel()
                : $m->compteSourceLabel();

            return [
                $m->reference_number ?? ($m->reference ?? ('MVT-'.$m->id)),
                $m->date_mouvement?->format('d/m/Y'),
                $m->typeLabel(),
                $m->projetLabel(),
                $compte,
                $m->sourceLabel(),
                (float) $m->montant,
                (float) ($m->solde_avant ?? 0),
                (float) ($m->solde_apres ?? 0),
                $m->creePar ? ($m->creePar->prenom.' '.$m->creePar->nom) : '—',
                $m->statutLabel(),
            ];
        })->all();

        return $this->excel->telecharger(
            'Mouvements de trésorerie',
            $headers,
            $rows,
            'mouvements-tresorerie-'.now()->format('Y-m-d-Hi'),
        );
    }

    /**
     * Construit le tableau de filtres à partir de la requête HTTP.
     */
    private function filtresDepuisRequest(Request $request): array
    {
        $ids = $request->query('ids');
        $filters = [
            'search' => (string) $request->query('search', ''),
            'type' => (string) $request->query('type', ''),
            'statut' => (string) $request->query('statut', ''),
            'source_module' => (string) $request->query('source_module', ''),
            'financial_account_id' => $request->integer('financial_account_id'),
            'banque_id' => $request->integer('banque_id'),
            'caisse_id' => $request->integer('caisse_id'),
            'project_id' => $request->integer('project_id'),
            'cree_par' => $request->integer('cree_par'),
            'date_from' => (string) $request->query('date_from', ''),
            'date_to' => (string) $request->query('date_to', ''),
            'sort' => (string) $request->query('sort', 'date_desc'),
            'ids' => $ids ? (array) array_filter(array_map('intval', explode(',', (string) $ids))) : null,
        ];

        return array_filter($filters, fn ($v) => $v !== '' && $v !== null && $v !== 0);
    }

    /**
     * Totaux de la liste exportée.
     */
    private function totaux(Collection $mouvements): array
    {
        return [
            'nombre' => $mouvements->count(),
            'encaissements' => (float) $mouvements->filter(fn ($m) => $m->estEncaissement())->sum('montant'),
            'decaissements' => (float) $mouvements->filter(fn ($m) => $m->estDecaissement())->sum('montant'),
            'transferts' => (float) $mouvements->filter(fn ($m) => $m->estTransfert())->sum('montant'),
        ];
    }

    /**
     * Résumé lisible des filtres appliqués pour l'export.
     */
    private function resumeFiltres(array $filters): string
    {
        $parts = [];

        if (! empty($filters['type'])) {
            $parts[] = match ($filters['type']) {
                MouvementTresorerie::TYPE_ENCASHMENT => 'Encaissements',
                MouvementTresorerie::TYPE_DISBURSEMENT => 'Décaissements',
                MouvementTresorerie::TYPE_TRANSFER => 'Transferts',
                default => $filters['type'],
            };
        }
        if (! empty($filters['statut'])) {
            $parts[] = 'Statut : '.ucfirst((string) $filters['statut']);
        }
        if (! empty($filters['source_module'])) {
            $parts[] = 'Provenance : '.(SourceModule::tryFrom($filters['source_module'])?->label() ?? $filters['source_module']);
        }
        if (! empty($filters['date_from']) && ! empty($filters['date_to'])) {
            $parts[] = 'Du '.$filters['date_from'].' au '.$filters['date_to'];
        } elseif (! empty($filters['date_from'])) {
            $parts[] = 'À partir du '.$filters['date_from'];
        } elseif (! empty($filters['date_to'])) {
            $parts[] = 'Jusqu\'au '.$filters['date_to'];
        }

        return $parts ? implode(' · ', $parts) : 'Tous les mouvements';
    }
}
