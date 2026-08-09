<?php

declare(strict_types=1);

namespace App\Services;

use App\Domain\Immobilisations\Models\Amortissement;
use App\Domain\Immobilisations\Models\Immobilisation;
use Illuminate\Support\Carbon;

/**
 * Calcul automatique des amortissements (méthode linéaire) et de la durée
 * de vie des immobilisations.
 *
 * Aucun montant d'amortissement n'est saisi manuellement : tout est dérivé
 * du matériel (prix d'acquisition, valeur résiduelle, date de mise en service,
 * durée d'utilisation, statut, date de cession éventuelle).
 */
class DepreciationService
{
    public const DUREE_PAR_DEFAUT_ANNES = 5;

    /**
     * Durée totale d'amortissement en mois.
     */
    public function dureeEnMois(Immobilisation $immo): int
    {
        $annees = $immo->duree_utilisation_annees
            ?? $immo->categorie?->duree_amortissement_annees
            ?? self::DUREE_PAR_DEFAUT_ANNES;

        return max(1, (int) $annees) * 12;
    }

    /**
     * Date de départ de l'amortissement (mise en service, sinon acquisition).
     */
    public function dateDebut(Immobilisation $immo): Carbon
    {
        return ($immo->date_mise_en_service ?? $immo->date_acquisition)?->copy();
    }

    /**
     * Date prévue de fin de vie (fin de la durée d'amortissement).
     */
    public function dateFinVie(Immobilisation $immo): Carbon
    {
        return $this->dateDebut($immo)->copy()->addMonths($this->dureeEnMois($immo));
    }

    /**
     * Nombre de mois entièrement écoulés entre deux dates.
     */
    public function moisEcoules(Carbon $debut, Carbon $ref): int
    {
        $mois = ($ref->year - $debut->year) * 12 + ($ref->month - $debut->month);
        if ($ref->day < $debut->day) {
            $mois--;
        }

        return max(0, $mois);
    }

    /**
     * Durée écoulée détaillée (années / mois / jours) entre deux dates.
     */
    public function dureeDetaillee(Carbon $debut, Carbon $ref): array
    {
        if ($ref->lt($debut)) {
            $ref = $debut->copy();
        }

        $a = $debut->year;
        $b = $ref->year;
        $m = $debut->month;
        $n = $ref->month;
        $j = $debut->day;
        $k = $ref->day;

        $mois = $b - $a;
        if ($k < $j) {
            $jours = $this->joursDansMoisPrecedent($ref) - $j + $k;
            $mois--;
        } else {
            $jours = $k - $j;
        }
        if ($n < $m || ($n === $m && $mois < 0)) {
            $mois += 12;
        }
        if ($n < $m) {
            $mois = ($b - $a - 1) * 12 + (12 - $m) + $n;
        }

        $annees = intdiv($mois, 12);
        $moisRestants = $mois % 12;

        return [
            'annees' => $annees,
            'mois' => $moisRestants,
            'jours' => $jours,
            'mois_totaux' => $mois,
            'label' => $this->libelleDuree($annees, $moisRestants, $jours),
        ];
    }

    private function joursDansMoisPrecedent(Carbon $date): int
    {
        return $date->copy()->subMonth()->daysInMonth;
    }

    private function libelleDuree(int $annees, int $mois, int $jours): string
    {
        $parts = [];
        if ($annees > 0) {
            $parts[] = $annees.' an'.($annees > 1 ? 's' : '');
        }
        if ($mois > 0) {
            $parts[] = $mois.' mois';
        }
        if ($jours > 0) {
            $parts[] = $jours.' jour'.($jours > 1 ? 's' : '');
        }

        return $parts ? implode(', ', $parts) : '0 jour';
    }

    /**
     * Calcule l'amortissement d'un matériel à une date de référence.
     *
     * @return array{
     *     base_amortissable: float, duree_mois: int, amortissement_mensuel: float,
     *     amortissement_cumule: float, vnc: float, date_debut: Carbon,
     *     date_fin_vie: Carbon, duree_ecoulee_mois: int, duree_restante_mois: int,
     *     pourcentage_amorti: float, statut: string, arrete: bool, date_arret: ?Carbon,
     *     duree_detaillee: array
     * }
     */
    public function calculer(Immobilisation $immo, ?Carbon $dateReference = null): array
    {
        $ref = $dateReference ?? now();
        $debut = $this->dateDebut($immo);
        $dureeMois = $this->dureeEnMois($immo);
        $base = $immo->baseAmortissable();
        $mensuel = $dureeMois > 0 ? round($base / $dureeMois, 2) : 0;

        // Arrêt à la date de cession validée.
        $arret = null;
        if ($immo->statut === 'CEDE') {
            $arret = $immo->cessionValidee()?->date_cession;
        }

        if ($arret && $ref->gt($arret)) {
            $ref = $arret->copy();
        }

        $moisEcoules = $this->moisEcoules($debut, $ref);
        $moisEcoules = min($moisEcoules, $dureeMois);

        $cumule = round($mensuel * $moisEcoules, 2);
        if ($moisEcoules >= $dureeMois || $cumule >= $base) {
            $cumule = round($base, 2);
            $moisEcoules = $dureeMois;
        }

        $vnc = round($immo->valeurAcquisition() - $cumule, 2);
        $pourcentage = $base > 0 ? round(($cumule / $base) * 100, 1) : 0;

        // Si le calendrier existe déjà, on s'appuie sur la dernière ligne calculée.
        $derniere = $immo->amortissements()->orderByDesc('annee')->orderByDesc('mois')->first();
        if ($derniere) {
            $cumule = (float) $derniere->amortissement_cumule;
            $vnc = (float) $derniere->valeur_nette_comptable;
            $mensuel = (float) $derniere->amortissement_periode;
            $moisEcoules = min($dureeMois, $moisEcoules);
            $pourcentage = $base > 0 ? round(($cumule / $base) * 100, 1) : 0;
        }

        $auTerme = $moisEcoules >= $dureeMois || ($arret && ! $ref->lt($debut));

        return [
            'base_amortissable' => round($base, 2),
            'duree_mois' => $dureeMois,
            'amortissement_mensuel' => $mensuel,
            'amortissement_cumule' => $cumule,
            'vnc' => $vnc,
            'date_debut' => $debut,
            'date_fin_vie' => $this->dateFinVie($immo),
            'duree_ecoulee_mois' => $moisEcoules,
            'duree_restante_mois' => max(0, $dureeMois - $moisEcoules),
            'pourcentage_amorti' => $pourcentage,
            'statut' => $auTerme ? 'TERME' : 'EN_COURS',
            'arrete' => $arret !== null,
            'date_arret' => $arret,
            'duree_detaillee' => $this->dureeDetaillee($immo->date_acquisition, $arret ?? $ref),
        ];
    }

    /**
     * Génère automatiquement le calendrier d'amortissement mensuel.
     * Les lignes sont recalculées et remplacées à chaque génération.
     */
    public function genererCalendrier(Immobilisation $immo): void
    {
        $debut = $this->dateDebut($immo);
        $dureeMois = $this->dureeEnMois($immo);
        $base = $immo->baseAmortissable();
        $mensuel = $dureeMois > 0 ? round($base / $dureeMois, 2) : 0;

        $arret = null;
        $cession = $immo->cessionValidee();
        if ($immo->statut === 'CEDE' && $cession) {
            $arret = $cession->date_cession;
        }

        $immo->amortissements()->delete();

        $cumule = 0.0;
        $date = $debut->copy();
        $lignes = 0;

        for ($i = 0; $i < $dureeMois; $i++) {
            if ($arret && $date->gt($arret)) {
                break;
            }

            $periodeMois = $mensuel;
            $cumule += $mensuel;
            if ($cumule > $base) {
                $periodeMois = round($base - ($cumule - $mensuel), 2);
                $cumule = $base;
            }

            $statut = ($arret && $date->month === $arret->month && $date->year === $arret->year)
                ? 'ARRETE'
                : 'CALCULE';

            Amortissement::create([
                'immobilisation_id' => $immo->id,
                'periode' => $date->format('Y-m'),
                'annee' => $date->year,
                'mois' => $date->month,
                'amortissement_periode' => round($periodeMois, 2),
                'amortissement_cumule' => round($cumule, 2),
                'base_amortissable' => round($base, 2),
                'duree_mois' => $dureeMois,
                'valeur_nette_comptable' => round($immo->valeurAcquisition() - $cumule, 2),
                'date_calcul' => now()->toDateString(),
                'statut' => $statut,
            ]);

            $lignes++;
            $date->addMonth();
        }

        // Si aucune ligne générée (acquisition très ancienne), on conserve au moins la dernière période.
        if ($lignes === 0 && $immo->id) {
            $cumule = $base;
            Amortissement::create([
                'immobilisation_id' => $immo->id,
                'periode' => $date->format('Y-m'),
                'annee' => $date->year,
                'mois' => $date->month,
                'amortissement_periode' => 0,
                'amortissement_cumule' => round($base, 2),
                'base_amortissable' => round($base, 2),
                'duree_mois' => $dureeMois,
                'valeur_nette_comptable' => round($immo->valeurAcquisition() - $base, 2),
                'date_calcul' => now()->toDateString(),
                'statut' => 'CALCULE',
            ]);
        }
    }

    /**
     * Arrête l'amortissement à la date de cession (statut CEDE).
     */
    public function arreterAuCessation(Immobilisation $immo, Carbon $dateCession): void
    {
        Amortissement::where('immobilisation_id', $immo->id)
            ->where(function ($q) use ($dateCession) {
                $q->where('annee', '>', $dateCession->year)
                    ->orWhere(function ($q) use ($dateCession) {
                        $q->where('annee', $dateCession->year)->where('mois', '>', $dateCession->month);
                    });
            })
            ->delete();

        Amortissement::where('immobilisation_id', $immo->id)
            ->orderByDesc('annee')
            ->orderByDesc('mois')
            ->first()?->update(['statut' => 'ARRETE']);
    }
}
