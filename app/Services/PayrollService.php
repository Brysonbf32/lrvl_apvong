<?php

declare(strict_types=1);

namespace App\Services;

use App\Domain\Paie\Models\AvancePret;
use App\Domain\Paie\Models\BulletinPaie;
use App\Domain\Paie\Models\CloturePaie;
use App\Domain\Paie\Models\Deduction;
use App\Domain\Paie\Models\LigneBulletin;
use App\Domain\Paie\Models\PaiementSalaire;
use App\Domain\Paie\Models\ParametrePaie;
use App\Domain\Paie\Models\PeriodePaie;
use App\Domain\Paie\Models\Prime;
use App\Domain\Paie\Models\RubriquePaie;
use App\Domain\RH\Models\Conge;
use App\Domain\RH\Models\Employe;
use App\Domain\RH\Models\Presence;
use App\Domain\Tresorerie\Enums\SourceModule;
use App\Domain\Tresorerie\Models\FinancialAccount;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class PayrollService
{
    public function __construct(
        private readonly FinancialPostingEngine $postingEngine,
    ) {}
    public const RUBRIQUES_DEFAUT = [
        ['code' => 'SAL_BASE', 'libelle' => 'Salaire de base', 'type_rubrique' => 'GAIN'],
        ['code' => 'HEURE_SUP', 'libelle' => 'Heures supplémentaires', 'type_rubrique' => 'GAIN'],
        ['code' => 'PRIME_ANCIENNETE', 'libelle' => "Prime d'ancienneté", 'type_rubrique' => 'GAIN'],
        ['code' => 'PRIME_MANUELLE', 'libelle' => 'Primes diverses', 'type_rubrique' => 'GAIN'],
        ['code' => 'RETENUE_ABSENCE', 'libelle' => 'Absences non payées', 'type_rubrique' => 'DEDUCTION'],
        ['code' => 'CONGE_NON_PAYE', 'libelle' => 'Congés non payés', 'type_rubrique' => 'DEDUCTION'],
        ['code' => 'IMPOT', 'libelle' => 'Impôt sur le revenu', 'type_rubrique' => 'DEDUCTION'],
        ['code' => 'COTISATION_SAL', 'libelle' => 'Cotisation sociale (salarié)', 'type_rubrique' => 'DEDUCTION'],
        ['code' => 'AVANCE_PRET', 'libelle' => 'Avances et prêts', 'type_rubrique' => 'DEDUCTION'],
        ['code' => 'DEDUCTION_MANUELLE', 'libelle' => 'Retenues diverses', 'type_rubrique' => 'DEDUCTION'],
        ['code' => 'CHARGE_PATRONALE', 'libelle' => 'Charges patronales', 'type_rubrique' => 'CHARGE'],
    ];

    /**
     * Calcul complet d'un bulletin pour un employé sur une période.
     */
    public function calculerPourEmploye(Employe $employe, string $periode, ?PeriodePaie $periodePaie = null): array
    {
        [$dateDebut, $dateFin] = $this->bornesPeriode($periode, $periodePaie);

        $parametres = $this->parametres();
        $contrat = $this->contratActif($employe);

        $salaireBase = $contrat ? (float) $contrat->salaire : 0.0;
        $tempsTravail = $contrat?->temps_travail ? (float) $contrat->temps_travail : $parametres['heures_semaine'];
        $heuresParJour = $tempsTravail > 0 ? $tempsTravail / 5 : 8;
        $salaireJournalier = $parametres['jours_travailles_mois'] > 0
            ? $salaireBase / $parametres['jours_travailles_mois']
            : 0;
        $tauxHoraire = $heuresParJour > 0 ? $salaireJournalier / $heuresParJour : 0;

        $gains = [];
        $deductions = [];

        // Salaire de base
        $gains[] = ['rubrique' => 'SAL_BASE', 'montant' => round($salaireBase, 2)];

        // Heures supplémentaires (majorations configurables)
        [$montantHS, $nbHeuresSup] = $this->montantHeuresSup($employe, $dateDebut, $dateFin, $tauxHoraire, $parametres);
        if ($montantHS > 0) {
            $gains[] = ['rubrique' => 'HEURE_SUP', 'montant' => round($montantHS, 2)];
        }

        // Prime d'ancienneté automatique
        $primeAnciennete = $this->primeAnciennete($employe, $salaireBase, $parametres);
        if ($primeAnciennete > 0) {
            $gains[] = ['rubrique' => 'PRIME_ANCIENNETE', 'montant' => round($primeAnciennete, 2)];
        }

        // Primes manuelles saisies pour la période
        $primes = Prime::where('employe_id', $employe->id)
            ->where('periode', $periode)
            ->get();
        $montantPrimes = (float) $primes->sum('montant');
        if ($montantPrimes > 0) {
            $gains[] = ['rubrique' => 'PRIME_MANUELLE', 'montant' => round($montantPrimes, 2)];
        }

        $totalGains = (float) collect($gains)->sum('montant');

        // Absences et congés (payés / non payés)
        $trame = $this->absencesEtConges($employe, $dateDebut, $dateFin, $salaireJournalier, $parametres);

        if ($trame['retenue_absence'] > 0) {
            $deductions[] = ['rubrique' => 'RETENUE_ABSENCE', 'montant' => $trame['retenue_absence']];
        }

        if ($trame['retenue_conge_non_paye'] > 0) {
            $deductions[] = ['rubrique' => 'CONGE_NON_PAYE', 'montant' => $trame['retenue_conge_non_paye']];
        }

        // Assiette imposable = gains bruts (hors retenues)
        $assiette = $totalGains;

        // Impôt progressif simple au-delà du seuil
        $impot = $assiette > $parametres['seuil_impot']
            ? ($assiette - $parametres['seuil_impot']) * $parametres['taux_impot']
            : 0;
        if ($impot > 0) {
            $deductions[] = ['rubrique' => 'IMPOT', 'montant' => round($impot, 2)];
        }

        // Cotisation sociale salariale
        $cotisation = $assiette * $parametres['taux_cotisation_salariale'];
        if ($cotisation > 0) {
            $deductions[] = ['rubrique' => 'COTISATION_SAL', 'montant' => round($cotisation, 2)];
        }

        // Retenues manuelles saisies pour la période
        $deductionsManuelles = Deduction::where('employe_id', $employe->id)
            ->where('periode', $periode)
            ->get();
        $montantDeductions = (float) $deductionsManuelles->sum('montant');
        if ($montantDeductions > 0) {
            $deductions[] = ['rubrique' => 'DEDUCTION_MANUELLE', 'montant' => round($montantDeductions, 2)];
        }

        // Avances et prêts en cours
        $retenuesAvances = $this->montantAvancesPrets($employe, $periode);
        if ($retenuesAvances > 0) {
            $deductions[] = ['rubrique' => 'AVANCE_PRET', 'montant' => round($retenuesAvances, 2)];
        }

        $totalDeductions = (float) collect($deductions)->sum('montant');
        $salaireNet = max(0, $totalGains - $totalDeductions);
        $chargesPatronales = $assiette * $parametres['taux_cotisation_patronale'];

        // Répartition des coûts par financement (historisation du snapshot)
        $repartition = $employe->repartitionEffective($dateFin);
        $repartitionData = collect($repartition)
            ->map(fn (array $r) => [
                'financement_id' => $r['financement_id'],
                'financement' => $r['financement'],
                'pourcentage' => $r['pourcentage'],
                'montant' => round($salaireNet * $r['pourcentage'] / 100, 2),
            ])
            ->values()
            ->all();

        $precision = $parametres['precision'];

        return [
            'employe' => $employe,
            'periode' => $periode,
            'contrat' => $contrat,
            'salaire_base' => round($salaireBase, $precision),
            'salaire_journalier' => round($salaireJournalier, $precision),
            'taux_horaire' => round($tauxHoraire, $precision),
            'heures_sup' => round($montantHS, $precision),
            'nb_heures_sup' => $nbHeuresSup,
            'nb_absences' => $trame['nb_absences'],
            'nb_retards' => $trame['nb_retards'],
            'jours_conge_non_paye' => $trame['jours_conge_non_paye'],
            'retenues_avances' => round($retenuesAvances, $precision),
            'repartition_data' => $repartitionData,
            'gains' => $gains,
            'deductions' => $deductions,
            'total_gains' => round($totalGains, $precision),
            'total_deductions' => round($totalDeductions, $precision),
            'charges_patronales' => round($chargesPatronales, $precision),
            'salaire_net' => round($salaireNet, $precision),
            'anomalies' => $this->controlerAnomalies($employe, $periode, $dateFin),
        ];
    }

    /**
     * Génère les bulletins de toute une période (batch) et réactualise les totaux.
     *
     * @return array{bulletins: array, employes: int, anomalie_count: int}
     */
    public function genererPeriode(PeriodePaie $periode): array
    {
        $this->ensureRubriques();

        $bulletins = [];
        $avecAnomalies = 0;

        DB::transaction(function () use ($periode, &$bulletins, &$avecAnomalies) {
            $employes = Employe::where('statut', 'ACTIF')
                ->whereHas('contrats', fn ($q) => $q->where('statut', 'ACTIF'))
                ->orderBy('nom')
                ->orderBy('prenom')
                ->get();

            foreach ($employes as $employe) {
                $bulletin = $this->enregistrerBulletin($employe, $periode->periode, $periode->id);

                if ($bulletin === null) {
                    continue;
                }

                $bulletins[] = $bulletin->id;

                if ($this->aAnomaliesBloquantes($bulletin->anomalies)) {
                    $avecAnomalies++;
                }
            }

            $periode->total_brut = (float) BulletinPaie::where('periode_paie_id', $periode->id)->sum('salaire_brut');
            $periode->total_charges_patronales = (float) BulletinPaie::where('periode_paie_id', $periode->id)->sum('charges_patronales');
            $periode->total_net = (float) BulletinPaie::where('periode_paie_id', $periode->id)->sum('salaire_net');
            $periode->save();
        });

        return [
            'bulletins' => $bulletins,
            'employes' => count($bulletins),
            'anomalie_count' => $avecAnomalies,
        ];
    }

    /**
     * Enregistre (crée ou met à jour) le bulletin calculé d'un employé.
     */
    public function enregistrerBulletin(Employe $employe, string $periode, ?int $periodePaieId = null): ?BulletinPaie
    {
        if (CloturePaie::periodeFermee($periode)) {
            return null;
        }

        $calcul = $this->calculerPourEmploye($employe, $periode, $periodePaieId ? PeriodePaie::find($periodePaieId) : null);

        if (! $calcul['contrat']) {
            return null;
        }

        $bulletin = BulletinPaie::where('employe_id', $employe->id)
            ->where('periode', $periode)
            ->first();

        // Un bulletin validé ou payé n'est jamais rétrogradé par un recalcul :
        // les montants restent verrouillés une fois le workflow engagé.
        $statut = in_array($bulletin?->statut, ['VALIDE', 'PAYE'], true)
            ? $bulletin->statut
            : 'CALCULE';

        $data = [
            'employe_id' => $employe->id,
            'periode' => $periode,
            'periode_paie_id' => $periodePaieId,
            'salaire_brut' => $calcul['total_gains'],
            'total_gains' => $calcul['total_gains'],
            'total_deductions' => $calcul['total_deductions'],
            'charges_patronales' => $calcul['charges_patronales'],
            'salaire_net' => $calcul['salaire_net'],
            'repartition_data' => $calcul['repartition_data'],
            'anomalies' => $calcul['anomalies'],
            'nb_absences' => $calcul['nb_absences'],
            'nb_heures_sup' => $calcul['nb_heures_sup'],
            'jours_conge_non_paye' => $calcul['jours_conge_non_paye'],
            'retenues_avances' => $calcul['retenues_avances'],
            'statut' => $statut,
        ];

        if ($bulletin) {
            $bulletin->update($data);
        } else {
            $data['cree_par'] = auth()->id();
            $bulletin = BulletinPaie::create($data);
        }

        $this->sauvegarderLignes($bulletin, $calcul);

        return $bulletin;
    }

    /**
     * Anomalies bloquantes et avertissements empêchant ou signalant la validation.
     *
     * @return array<int, array{message: string, bloquante: bool}>
     */
    public function controlerAnomalies(Employe $employe, string $periode, ?string $dateFin = null): array
    {
        $anomalies = [];
        [$dateDebut, $fin] = $this->bornesPeriode($periode);
        $fin = Carbon::parse($dateFin ?: $fin);
        $finJour = $fin->toDateString();

        $contrat = $this->contratActif($employe);

        if (! $contrat) {
            $anomalies[] = [
                'message' => "Aucun contrat actif pour la période $periode.",
                'bloquante' => true,
            ];

            return $anomalies;
        }

        if ($contrat->date_fin && $contrat->date_fin->lt($finJour)) {
            $anomalies[] = [
                'message' => 'Contrat expiré le '.$contrat->date_fin->format('d/m/Y').'.',
                'bloquante' => true,
            ];
        }

        if (! $contrat->salaire || (float) $contrat->salaire <= 0) {
            $anomalies[] = [
                'message' => 'Salaire de base manquant ou nul.',
                'bloquante' => true,
            ];
        }

        if (empty($employe->mode_paiement)) {
            $anomalies[] = [
                'message' => 'Mode de paiement non renseigné.',
                'bloquante' => true,
            ];
        } elseif ($employe->mode_paiement === 'BANQUE') {
            if (empty($employe->compte_financier_id)) {
                $anomalies[] = [
                    'message' => 'Compte financier de paiement (banque) manquant.',
                    'bloquante' => true,
                ];
            }

            if (empty($employe->numero_compte) && empty($employe->banque)) {
                $anomalies[] = [
                    'message' => 'Coordonnées bancaires manquantes (n° de compte).',
                    'bloquante' => true,
                ];
            }
        } elseif ($employe->mode_paiement === 'MOBILE_MONEY' && empty($employe->numero_mobile)) {
            $anomalies[] = [
                'message' => 'Numéro mobile money manquant.',
                'bloquante' => true,
            ];
        }

        $repartition = $employe->repartitionEffective($finJour);

        if ($employe->repartitions()->exists() && ! $employe->repartitionComplete($finJour)) {
            $anomalies[] = [
                'message' => 'Répartition de coûts incomplète (total < 100 %).',
                'bloquante' => true,
            ];
        } elseif (empty($repartition)) {
            $anomalies[] = [
                'message' => 'Répartition de coûts absente pour la période.',
                'bloquante' => true,
            ];
        }

        $congesEnAttente = Conge::where('employe_id', $employe->id)
            ->where('statut', 'EN_ATTENTE')
            ->where('date_debut', '<=', $finJour)
            ->where('date_fin', '>=', $dateDebut)
            ->count();

        if ($congesEnAttente > 0) {
            $anomalies[] = [
                'message' => "{$congesEnAttente} congé(s) en attente de validation sur la période.",
                'bloquante' => false,
            ];
        }

        return $anomalies;
    }

    public function aAnomaliesBloquantes(array $anomalies): bool
    {
        return collect($anomalies)->contains('bloquante', true);
    }

    /**
     * Enregistre le paiement d'un bulletin : décaissement Trésorerie (SourceModule::PAIE)
     * + écriture comptable (dette salariale 421 → compte de sortie 5011/502).
     */
    public function payerBulletin(PaiementSalaire $paiement, ?int $userId = null): PaiementSalaire
    {
        $bulletin = $paiement->bulletin()->with('employe')->first();

        if (! $bulletin) {
            throw new \RuntimeException('Bulletin de paie introuvable.');
        }

        if ($paiement->mouvement_id) {
            return $paiement;
        }

        $financialAccountId = (int) ($paiement->financial_account_id ?: $bulletin->employe?->compte_financier_id);

        if (! $financialAccountId) {
            throw new \RuntimeException(
                'Aucun compte financier de paiement pour '.($bulletin->employe?->nomComplet() ?? 'l\'employé').'.'
            );
        }

        $account = FinancialAccount::find($financialAccountId);
        $postingRuleCode = $account?->type === 'CASH' ? 'PAIE_PAIEMENT_CAISSE' : 'PAIE_PAIEMENT';

        $montant = (float) ($paiement->montant ?: $bulletin->salaire_net);
        $date = $paiement->date_paiement?->toDateString() ?? now()->toDateString();
        $periode = $bulletin->periode;
        $employeNom = $bulletin->employe?->nomComplet() ?? ('#'.$bulletin->employe_id);

        $result = $this->postingEngine->process([
            'posting_rule_code' => $postingRuleCode,
            'module' => 'PAIE',
            'action' => 'PAIEMENT_SALAIRE',
            'description' => "Paiement salaire $employeNom ($periode)",
            'montant' => $montant,
            'date_operation' => $date,
            'financial_account_id' => $financialAccountId,
            'sens' => 'sortie',
            'source_type' => 'paie',
            'source_id' => $paiement->id,
            'source_module' => SourceModule::PAIE->value,
            'account_id' => $bulletin->employe?->compte_financier_id,
            'project_id' => $paiement->project_id,
            'payment_method' => $paiement->mode_paiement,
            'tiers' => $employeNom,
            'user_id' => $userId ?? auth()->id(),
            'meta_data' => [
                'module' => SourceModule::PAIE->value,
                'reference' => $paiement->reference,
                'periode' => $periode,
            ],
        ]);

        $paiement->update([
            'financial_account_id' => $financialAccountId,
            'montant' => $montant,
            'mouvement_id' => $result->mouvementId,
        ]);

        return $paiement->fresh();
    }

    public function anomaliesBloquantes(array $anomalies): array
    {
        return collect($anomalies)->where('bloquante', true)->values()->all();
    }

    /**
     * @return array{nb_absences: int, nb_retards: int, jours_conge_non_paye: float, retenue_absence: float, retenue_conge_non_paye: float}
     */
    private function absencesEtConges(Employe $employe, string $dateDebut, string $dateFin, float $salaireJournalier, array $p): array
    {
        $datesAbsences = Presence::where('employe_id', $employe->id)
            ->whereBetween('date_jour', [$dateDebut, $dateFin])
            ->where('statut', 'ABSENT')
            ->pluck('date_jour')
            ->map(fn ($d) => $d instanceof Carbon ? $d->toDateString() : Carbon::parse($d)->toDateString())
            ->flip();

        $nbRetards = Presence::where('employe_id', $employe->id)
            ->whereBetween('date_jour', [$dateDebut, $dateFin])
            ->where('statut', 'RETARD')
            ->count();

        $conges = $employe->conges()
            ->where('statut', 'APPROUVE')
            ->where('date_debut', '<=', $dateFin)
            ->where('date_fin', '>=', $dateDebut)
            ->with('typeConge')
            ->get();

        $joursCongeNonPaye = 0;

        foreach ($conges as $conge) {
            $debut = max(Carbon::parse($conge->date_debut)->toDateString(), $dateDebut);
            $fin = min(Carbon::parse($conge->date_fin)->toDateString(), $dateFin);

            // Les jours couverts par un congé approuvé ne sont pas des absences.
            foreach ($this->joursOuvresEntre($debut, $fin) as $jour) {
                $datesAbsences->forget($jour);
            }

            if (! $conge->typeConge?->paye) {
                $joursCongeNonPaye += count($this->joursOuvresEntre($debut, $fin));
            }
        }

        $nbAbsences = $datesAbsences->count();

        return [
            'nb_absences' => $nbAbsences,
            'nb_retards' => $nbRetards,
            'jours_conge_non_paye' => round($joursCongeNonPaye, 2),
            'retenue_absence' => round($nbAbsences * $salaireJournalier * $p['retenue_absence_jour'], 2),
            'retenue_conge_non_paye' => round(
                ($p['deduire_conge_non_paye'] ? $joursCongeNonPaye * $salaireJournalier : 0),
                2
            ),
        ];
    }

    private function joursOuvresEntre(string $debut, string $fin): array
    {
        $start = Carbon::parse($debut)->startOfDay();
        $end = Carbon::parse($fin)->startOfDay();

        if ($end->lt($start)) {
            return [];
        }

        $feries = [];

        foreach (range($start->year, $end->year) as $annee) {
            $feries = array_merge($feries, Conge::joursFeriesGabon($annee));
        }

        $feries = array_flip($feries);
        $jours = [];
        $cursor = clone $start;

        while ($cursor->lte($end)) {
            $jour = $cursor->format('Y-m-d');

            if (! $cursor->isWeekend() && ! isset($feries[$jour])) {
                $jours[] = $jour;
            }

            $cursor->addDay();
        }

        return $jours;
    }

    private function montantAvancesPrets(Employe $employe, string $periode): float
    {
        return (float) AvancePret::where('employe_id', $employe->id)
            ->where('statut', 'VALIDE')
            ->where('solde_restant', '>', 0)
            ->get()
            ->sum(fn (AvancePret $avance) => $avance->montantRetenuePeriode($periode));
    }

    private function contratActif(Employe $employe): mixed
    {
        return $employe->contrats()
            ->where('statut', 'ACTIF')
            ->orderByDesc('id')
            ->first();
    }

    /**
     * @return array{0: float, 1: float} [montant, nb_heures]
     */
    private function montantHeuresSup(Employe $employe, string $dateDebut, string $dateFin, float $tauxHoraire, array $p): array
    {
        if ($tauxHoraire <= 0) {
            return [0, 0];
        }

        $total = 0;
        $nbHeures = 0;

        $presences = Presence::where('employe_id', $employe->id)
            ->whereBetween('date_jour', [$dateDebut, $dateFin])
            ->where('heures_sup', '>', 0)
            ->get(['date_jour', 'heures_sup']);

        foreach ($presences as $presence) {
            $jour = Carbon::parse($presence->date_jour);
            $majoration = $jour->isSunday()
                ? $p['taux_heure_sup_200']
                : ($jour->isSaturday() ? $p['taux_heure_sup_150'] : $p['taux_heure_sup_125']);

            $nbHeures += (float) $presence->heures_sup;
            $total += (float) $presence->heures_sup * $tauxHoraire * $majoration;
        }

        return [$total, $nbHeures];
    }

    private function primeAnciennete(Employe $employe, float $salaireBase, array $p): float
    {
        if ($salaireBase <= 0) {
            return 0;
        }

        $annees = $employe->ancienneteAnnees();
        if ($annees === null || $annees <= 0) {
            return 0;
        }

        $taux = min($p['taux_prime_anciennete_an'] * $annees, $p['plafond_prime_anciennete']);

        return $salaireBase * $taux;
    }

    private function parametres(): array
    {
        return [
            'heures_semaine' => (float) ParametrePaie::valeur('heures_semaine', 40),
            'jours_travailles_mois' => (float) ParametrePaie::valeur('jours_travailles_mois', 26),
            'taux_heure_sup_125' => (float) ParametrePaie::taux('taux_heure_sup_125', 1.25),
            'taux_heure_sup_150' => (float) ParametrePaie::taux('taux_heure_sup_150', 1.50),
            'taux_heure_sup_200' => (float) ParametrePaie::taux('taux_heure_sup_200', 2.00),
            'taux_prime_anciennete_an' => (float) ParametrePaie::taux('taux_prime_anciennete_an', 0.01),
            'plafond_prime_anciennete' => (float) ParametrePaie::taux('plafond_prime_anciennete', 0.25),
            'seuil_impot' => (float) ParametrePaie::valeur('seuil_impot', 100),
            'taux_impot' => (float) ParametrePaie::taux('taux_impot', 0.10),
            'taux_cotisation_salariale' => (float) ParametrePaie::taux('taux_cotisation_salariale', 0.06),
            'taux_cotisation_patronale' => (float) ParametrePaie::taux('taux_cotisation_patronale', 0.15),
            'precision' => (int) ParametrePaie::valeur('arrondi_precision', 2),
            'retenue_absence_jour' => (float) ParametrePaie::taux('retenue_absence_jour', 1.0),
            'deduire_conge_non_paye' => (bool) ParametrePaie::valeur('deduire_conge_non_paye', true),
        ];
    }

    private function bornesPeriode(string $periode, ?PeriodePaie $periodePaie = null): array
    {
        if ($periodePaie?->date_debut && $periodePaie?->date_fin) {
            return [
                $periodePaie->date_debut->toDateString(),
                $periodePaie->date_fin->toDateString(),
            ];
        }

        $debut = Carbon::createFromFormat('Y-m', $periode)->startOfMonth();

        return [$debut->toDateString(), $debut->copy()->endOfMonth()->toDateString()];
    }

    private function ensureRubriques(): void
    {
        foreach (self::RUBRIQUES_DEFAUT as $rubrique) {
            RubriquePaie::firstOrCreate(
                ['code' => $rubrique['code']],
                ['libelle' => $rubrique['libelle'], 'type_rubrique' => $rubrique['type_rubrique'], 'is_active' => true],
            );
        }
    }

    private function sauvegarderLignes(BulletinPaie $bulletin, array $calcul): void
    {
        LigneBulletin::where('bulletin_id', $bulletin->id)->delete();

        $lignes = array_merge($calcul['gains'], $calcul['deductions']);

        if ($calcul['charges_patronales'] > 0) {
            $lignes[] = ['rubrique' => 'CHARGE_PATRONALE', 'montant' => $calcul['charges_patronales']];
        }

        foreach ($lignes as $ligne) {
            $rubrique = RubriquePaie::where('code', $ligne['rubrique'])->first();

            if (! $rubrique) {
                continue;
            }

            LigneBulletin::create([
                'bulletin_id' => $bulletin->id,
                'rubrique_id' => $rubrique->id,
                'montant' => $ligne['montant'],
            ]);
        }
    }
}
