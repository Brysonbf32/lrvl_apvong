<?php

declare(strict_types=1);

namespace App\Http\Controllers\RH;

use App\Domain\RH\Models\Conge;
use App\Domain\RH\Models\Departement;
use App\Domain\RH\Models\Employe;
use App\Domain\RH\Models\Evaluation;
use App\Domain\RH\Models\ParticipationFormation;
use App\Domain\RH\Models\TypeConge;
use App\Models\AuditTrail;
use App\Services\AuditService;
use App\Services\DocumentPdfService;
use App\Services\ExportExcelService;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\StreamedResponse;

class RhExportController
{
    public function __construct(
        private readonly DocumentPdfService $pdf,
        private readonly ExportExcelService $excel,
    ) {}

    /**
     * Liste des employés (filtrée) en PDF.
     */
    public function employesPdf(Request $request): StreamedResponse
    {
        [$query, $filtres] = $this->requeteEmployes($request);
        $employes = $query->get();

        $stats = [
            'total' => $employes->count(),
            'actifs' => $employes->where('statut', 'ACTIF')->count(),
            'conges' => $employes->where('statut', 'CONGE')->count(),
            'sortis' => $employes->where('statut', 'SORTIE')->count(),
        ];

        return $this->pdf->telecharger(
            'pdf.rh.liste-employes',
            [
                'employes' => $employes,
                'stats' => $stats,
                'filtres' => $this->resumeFiltres($filtres),
                'document' => [
                    'reference' => 'RH-EMP-LISTE-'.now()->format('Ymd-His'),
                    'type' => 'liste_employes',
                ],
            ],
            [
                'orientation' => 'landscape',
                'filename' => 'employes-'.now()->format('Y-m-d').'.pdf',
            ],
        );
    }

    /**
     * Liste des employés (filtrée) en Excel.
     */
    public function employesExcel(Request $request): StreamedResponse
    {
        [$query, $filtres] = $this->requeteEmployes($request);
        $employes = $query->get();

        $headers = [
            ['label' => 'Matricule', 'width' => 26, 'type' => 'string'],
            ['label' => 'Nom & Prénom', 'width' => 28, 'type' => 'string'],
            ['label' => 'Email', 'width' => 28, 'type' => 'string'],
            ['label' => 'Téléphone', 'width' => 18, 'type' => 'string'],
            ['label' => 'Poste', 'width' => 26, 'type' => 'string'],
            ['label' => 'Département', 'width' => 22, 'type' => 'string'],
            ['label' => 'Date embauche', 'width' => 14, 'type' => 'date'],
            ['label' => 'Mode de paiement', 'width' => 16, 'type' => 'string'],
            ['label' => 'Statut', 'width' => 12, 'type' => 'string'],
        ];

        $rows = $employes->map(fn (Employe $e) => [
            $e->matricule,
            trim(($e->prenom ?? '').' '.$e->nom),
            $e->email,
            $e->telephone,
            $e->poste?->titre ?? '—',
            $e->departement?->nom ?? '—',
            $e->date_embauche?->format('d/m/Y'),
            $this->libelleModePaiement($e->mode_paiement),
            $e->statut,
        ])->all();

        return $this->excel->telecharger(
            'Employés',
            $headers,
            $rows,
            'employes-'.now()->format('Y-m-d-Hi'),
        );
    }

    /**
     * Fiche PDF complète d'un employé (dossier).
     */
    public function employeFichePdf(Request $request, int $id): StreamedResponse
    {
        $employe = Employe::with([
            'poste.departement',
            'departement',
            'user',
            'contrats',
            'conges' => fn ($q) => $q->with('typeConge')->orderByDesc('date_debut'),
            'evaluations' => fn ($q) => $q->with('evaluateur')->orderByDesc('date_evaluation'),
            'presences' => fn ($q) => $q->orderByDesc('date_jour')->limit(30),
        ])->findOrFail($id);

        $participations = ParticipationFormation::with('formation')
            ->where('employe_id', $id)
            ->orderByDesc('created_at')
            ->get();

        $audit = app(AuditService::class) instanceof AuditService
            ? AuditTrail::where('table_cible', 'employes')
                ->where('enregistrement_id', $id)
                ->with('user')
                ->orderBy('created_at')
                ->get()
            : collect();

        $stats = [
            'conges_annee' => (float) $employe->conges()
                ->whereYear('date_debut', now()->year)
                ->where('statut', 'APPROUVE')
                ->sum('nb_jours'),
            'evaluations' => $employe->evaluations()->count(),
            'note_moyenne' => $employe->evaluations()->whereNotNull('note_globale')->avg('note_globale') ?? 0,
            'presences' => $employe->presences()->count(),
        ];

        return $this->pdf->afficher(
            'pdf.rh.fiche-employe',
            [
                'employe' => $employe,
                'participations' => $participations,
                'audit' => $audit,
                'stats' => $stats,
                'document' => [
                    'reference' => 'FICHE-'.$employe->matricule,
                    'type' => 'fiche_employe',
                ],
            ],
            ['filename' => sprintf('Fiche-%s-%s.pdf', $employe->matricule, now()->format('Ymd'))],
        );
    }

    /**
     * Liste des congés (filtrée) en PDF.
     */
    public function congesPdf(Request $request): StreamedResponse
    {
        [$query, $filtres] = $this->requeteConges($request);
        $conges = $query->get();

        $stats = [
            'total' => $conges->count(),
            'en_attente' => $conges->where('statut', 'EN_ATTENTE')->count(),
            'approuves' => $conges->where('statut', 'APPROUVE')->count(),
            'refuses' => $conges->where('statut', 'REFUSE')->count(),
            'jours' => (float) $conges->where('statut', 'APPROUVE')->sum('nb_jours'),
        ];

        return $this->pdf->telecharger(
            'pdf.rh.liste-conges',
            [
                'conges' => $conges,
                'stats' => $stats,
                'filtres' => $this->resumeFiltres($filtres),
                'document' => [
                    'reference' => 'RH-CONGE-LISTE-'.now()->format('Ymd-His'),
                    'type' => 'liste_conges',
                ],
            ],
            [
                'orientation' => 'landscape',
                'filename' => 'conges-'.now()->format('Y-m-d').'.pdf',
            ],
        );
    }

    /**
     * Liste des congés (filtrée) en Excel.
     */
    public function congesExcel(Request $request): StreamedResponse
    {
        [$query, $filtres] = $this->requeteConges($request);
        $conges = $query->get();

        $headers = [
            ['label' => 'Employé', 'width' => 26, 'type' => 'string'],
            ['label' => 'Type de congé', 'width' => 22, 'type' => 'string'],
            ['label' => 'Début', 'width' => 12, 'type' => 'date'],
            ['label' => 'Fin', 'width' => 12, 'type' => 'date'],
            ['label' => 'Jours', 'width' => 8, 'type' => 'number'],
            ['label' => 'Statut', 'width' => 12, 'type' => 'string'],
            ['label' => 'Validé par', 'width' => 24, 'type' => 'string'],
            ['label' => 'Date validation', 'width' => 14, 'type' => 'date'],
        ];

        $rows = $conges->map(fn (Conge $c) => [
            trim(($c->employe?->prenom ?? '').' '.($c->employe?->nom ?? '')),
            $c->typeConge?->nom ?? '—',
            $c->date_debut?->format('d/m/Y'),
            $c->date_fin?->format('d/m/Y'),
            $c->nb_jours,
            $this->libelleStatutConge($c->statut),
            $c->validePar ? trim(($c->validePar->prenom ?? '').' '.($c->validePar->nom ?? '')) : '—',
            $c->date_validation?->format('d/m/Y H:i'),
        ])->all();

        return $this->excel->telecharger(
            'Congés',
            $headers,
            $rows,
            'conges-'.now()->format('Y-m-d-Hi'),
        );
    }

    /**
     * Fiche PDF d'un congé (dossier / workflow).
     */
    public function congeFichePdf(Request $request, int $id): StreamedResponse
    {
        $conge = Conge::with(['employe.poste.departement', 'typeConge', 'validePar'])->findOrFail($id);

        $audit = AuditTrail::where('table_cible', 'conges')
            ->where('enregistrement_id', $id)
            ->with('user')
            ->orderBy('created_at')
            ->get();

        return $this->pdf->afficher(
            'pdf.rh.fiche-conge',
            [
                'conge' => $conge,
                'audit' => $audit,
                'document' => [
                    'reference' => 'CONGE-'.str_pad((string) $conge->id, 6, '0', STR_PAD_LEFT),
                    'type' => 'fiche_conge',
                ],
            ],
            ['filename' => sprintf('Fiche-Conge-%d.pdf', $conge->id)],
        );
    }

    /**
     * Liste des évaluations (filtrée) en PDF.
     */
    public function evaluationsPdf(Request $request): StreamedResponse
    {
        [$query, $filtres] = $this->requeteEvaluations($request);
        $evaluations = $query->get();

        $stats = [
            'total' => $evaluations->count(),
            'note_moyenne' => round((float) $evaluations->avg('note_globale') ?? 0, 2),
            'avec_note' => $evaluations->whereNotNull('note_globale')->count(),
        ];

        return $this->pdf->telecharger(
            'pdf.rh.liste-evaluations',
            [
                'evaluations' => $evaluations,
                'stats' => $stats,
                'filtres' => $this->resumeFiltres($filtres),
                'document' => [
                    'reference' => 'RH-EVAL-LISTE-'.now()->format('Ymd-His'),
                    'type' => 'liste_evaluations',
                ],
            ],
            [
                'orientation' => 'landscape',
                'filename' => 'evaluations-'.now()->format('Y-m-d').'.pdf',
            ],
        );
    }

    /**
     * Liste des évaluations (filtrée) en Excel.
     */
    public function evaluationsExcel(Request $request): StreamedResponse
    {
        [$query, $filtres] = $this->requeteEvaluations($request);
        $evaluations = $query->get();

        $headers = [
            ['label' => 'Employé', 'width' => 26, 'type' => 'string'],
            ['label' => 'Période', 'width' => 16, 'type' => 'string'],
            ['label' => 'Évaluateur', 'width' => 26, 'type' => 'string'],
            ['label' => 'Note globale', 'width' => 12, 'type' => 'number'],
            ['label' => 'Date', 'width' => 14, 'type' => 'date'],
            ['label' => 'Commentaire', 'width' => 40, 'type' => 'string'],
        ];

        $rows = $evaluations->map(fn (Evaluation $e) => [
            trim(($e->employe?->prenom ?? '').' '.($e->employe?->nom ?? '')),
            $e->periode,
            $e->evaluateur ? trim(($e->evaluateur->prenom ?? '').' '.($e->evaluateur->nom ?? '')) : '—',
            $e->note_globale,
            $e->date_evaluation?->format('d/m/Y'),
            $e->commentaire,
        ])->all();

        return $this->excel->telecharger(
            'Évaluations',
            $headers,
            $rows,
            'evaluations-'.now()->format('Y-m-d-Hi'),
        );
    }

    /**
     * Rapport RH global (PDF) — organisation, effectifs, congés, évaluations.
     */
    public function rapportPdf(Request $request): StreamedResponse
    {
        $data = $this->donneesRapport();

        return $this->pdf->telecharger(
            'pdf.rh.rapport-rh',
            [
                ...$data,
                'document' => [
                    'reference' => 'RH-RAPPORT-'.now()->format('Ymd-His'),
                    'type' => 'rapport_rh',
                ],
            ],
            [
                'orientation' => 'landscape',
                'filename' => 'rapport-rh-'.now()->format('Y-m-d').'.pdf',
            ],
        );
    }

    /**
     * Rapport RH global (Excel).
     */
    public function rapportExcel(Request $request): StreamedResponse
    {
        $employes = Employe::with(['poste', 'departement'])->orderBy('nom')->get();

        $headers = [
            ['label' => 'Matricule', 'width' => 26, 'type' => 'string'],
            ['label' => 'Nom & Prénom', 'width' => 26, 'type' => 'string'],
            ['label' => 'Poste', 'width' => 26, 'type' => 'string'],
            ['label' => 'Département', 'width' => 22, 'type' => 'string'],
            ['label' => 'Date embauche', 'width' => 14, 'type' => 'date'],
            ['label' => 'Ancienneté (ans)', 'width' => 14, 'type' => 'number'],
            ['label' => 'Statut', 'width' => 12, 'type' => 'string'],
            ['label' => 'Mode de paiement', 'width' => 16, 'type' => 'string'],
        ];

        $rows = $employes->map(fn (Employe $e) => [
            $e->matricule,
            trim(($e->prenom ?? '').' '.$e->nom),
            $e->poste?->titre ?? '—',
            $e->departement?->nom ?? '—',
            $e->date_embauche?->format('d/m/Y'),
            $e->date_embauche?->diffInYears(now()),
            $e->statut,
            $this->libelleModePaiement($e->mode_paiement),
        ])->all();

        return $this->excel->telecharger(
            'Rapport RH',
            $headers,
            $rows,
            'rapport-rh-'.now()->format('Y-m-d-Hi'),
        );
    }

    /**
     * Données consolidées du rapport RH.
     */
    private function donneesRapport(): array
    {
        $employes = Employe::with(['poste.departement', 'departement'])
            ->orderBy('nom')
            ->get();

        $congesAnnee = Conge::with('employe')
            ->whereYear('date_debut', now()->year)
            ->get();

        $evaluations = Evaluation::with(['employe', 'evaluateur'])
            ->whereYear('date_evaluation', now()->year)
            ->get();

        return [
            'employes' => $employes,
            'conges' => $congesAnnee,
            'evaluations' => $evaluations,
            'stats' => [
                'effectif' => $employes->count(),
                'actifs' => $employes->where('statut', 'ACTIF')->count(),
                'par_statut' => $employes->groupBy('statut')->map->count(),
                'par_departement' => $employes->groupBy(fn ($e) => $e->departement?->nom ?? 'Sans département')->map->count(),
                'conges_total' => $congesAnnee->count(),
                'conges_approuves' => $congesAnnee->where('statut', 'APPROUVE')->count(),
                'conges_en_attente' => $congesAnnee->where('statut', 'EN_ATTENTE')->count(),
                'conges_jours' => (float) $congesAnnee->where('statut', 'APPROUVE')->sum('nb_jours'),
                'evaluations_total' => $evaluations->count(),
                'evaluations_moyenne' => round((float) $evaluations->avg('note_globale') ?? 0, 2),
            ],
        ];
    }

    private function requeteEmployes(Request $request): array
    {
        $filtres = [
            'search' => (string) $request->query('search', ''),
            'selectedDepartement' => (string) $request->query('selectedDepartement', ''),
            'selectedStatut' => (string) $request->query('selectedStatut', ''),
            'ids' => $request->query('ids') ? (array) array_filter(array_map('intval', explode(',', (string) $request->query('ids')))) : null,
        ];

        $query = Employe::with(['poste', 'departement'])
            ->when($filtres['search'], fn ($q) => $q->where(function ($q) use ($filtres) {
                $q->where('matricule', 'like', '%'.$filtres['search'].'%')
                    ->orWhere('nom', 'like', '%'.$filtres['search'].'%')
                    ->orWhere('prenom', 'like', '%'.$filtres['search'].'%')
                    ->orWhere('email', 'like', '%'.$filtres['search'].'%');
            }))
            ->when($filtres['selectedDepartement'], fn ($q) => $q->where('departement_id', $filtres['selectedDepartement']))
            ->when($filtres['selectedStatut'], fn ($q) => $q->where('statut', $filtres['selectedStatut']))
            ->when($filtres['ids'], fn ($q) => $q->whereIn('employes.id', $filtres['ids']))
            ->orderBy('nom');

        return [$query, $filtres];
    }

    private function requeteConges(Request $request): array
    {
        $filtres = [
            'search' => (string) $request->query('search', ''),
            'selectedStatut' => (string) $request->query('selectedStatut', ''),
            'selectedTypeConge' => (string) $request->query('selectedTypeConge', ''),
            'ids' => $request->query('ids') ? (array) array_filter(array_map('intval', explode(',', (string) $request->query('ids')))) : null,
        ];

        $query = Conge::with(['employe', 'typeConge', 'validePar'])
            ->when($filtres['search'], fn ($q) => $q->whereHas('employe', fn ($q) => $q->where('nom', 'like', '%'.$filtres['search'].'%')->orWhere('prenom', 'like', '%'.$filtres['search'].'%')))
            ->when($filtres['selectedStatut'], fn ($q) => $q->where('statut', $filtres['selectedStatut']))
            ->when($filtres['selectedTypeConge'], fn ($q) => $q->where('type_conge_id', $filtres['selectedTypeConge']))
            ->when($filtres['ids'], fn ($q) => $q->whereIn('conges.id', $filtres['ids']))
            ->orderBy('created_at', 'desc');

        return [$query, $filtres];
    }

    private function requeteEvaluations(Request $request): array
    {
        $filtres = [
            'search' => (string) $request->query('search', ''),
            'ids' => $request->query('ids') ? (array) array_filter(array_map('intval', explode(',', (string) $request->query('ids')))) : null,
        ];

        $query = Evaluation::with(['employe', 'evaluateur'])
            ->when($filtres['search'], fn ($q) => $q->whereHas('employe', fn ($q) => $q->where('nom', 'like', '%'.$filtres['search'].'%')->orWhere('prenom', 'like', '%'.$filtres['search'].'%')))
            ->when($filtres['ids'], fn ($q) => $q->whereIn('evaluations.id', $filtres['ids']))
            ->orderBy('date_evaluation', 'desc');

        return [$query, $filtres];
    }

    private function resumeFiltres(array $filtres): string
    {
        $parts = [];

        if (! empty($filtres['search'])) {
            $parts[] = 'Recherche : '.$filtres['search'];
        }
        if (! empty($filtres['selectedDepartement'])) {
            $parts[] = 'Département : '.Departement::find($filtres['selectedDepartement'])?->nom;
        }
        if (! empty($filtres['selectedStatut']) && in_array($filtres['selectedStatut'], ['ACTIF', 'CONGE', 'SUSPENDU', 'SORTIE', 'EN_ATTENTE', 'APPROUVE', 'REFUSE'], true)) {
            $parts[] = 'Statut : '.$filtres['selectedStatut'];
        }
        if (! empty($filtres['selectedTypeConge'])) {
            $parts[] = 'Type de congé : '.TypeConge::find($filtres['selectedTypeConge'])?->nom;
        }

        return $parts ? implode(' · ', $parts) : 'Tous les enregistrements';
    }

    private function libelleModePaiement(?string $mode): string
    {
        return match ($mode) {
            'BANQUE' => 'Banque',
            'MOBILE_MONEY' => 'Mobile Money',
            default => 'Espèces',
        };
    }

    private function libelleStatutConge(string $statut): string
    {
        return match ($statut) {
            'APPROUVE' => 'Approuvé',
            'REFUSE' => 'Refusé',
            default => 'En attente',
        };
    }
}
