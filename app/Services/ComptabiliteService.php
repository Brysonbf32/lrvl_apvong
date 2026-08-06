<?php

declare(strict_types=1);

namespace App\Services;

use App\Domain\Comptabilite\Models\EcritureComptable;
use App\Domain\Comptabilite\Models\ExerciceComptable;
use App\Domain\Comptabilite\Models\LigneEcriture;
use App\Domain\Comptabilite\Models\PlanComptable;
use Illuminate\Support\Collection;

/**
 * Service comptable central SYSCOHADA.
 *
 * Tous les états comptables (Grand Livre, Balance, Bilan, Compte de Résultat,
 * Flux de Trésorerie) sont calculés EXCLUSIVEMENT à partir des écritures
 * comptables (lignes_ecritures -> plan_comptable). Ce service constitue le
 * référentiel unique du module Comptabilité : aucun état ne repose sur le
 * référentiel legacy `accounts` / `general_ledger`.
 */
class ComptabiliteService
{
    private const STATUTS_COMPTABILISES = ['VALIDE', 'COMPTABILISE'];

    /**
     * Écritures comptabilisées (source de vérité).
     */
    public function ecritures(?int $exerciceId = null, ?string $from = null, ?string $to = null)
    {
        $entiteId = $this->entiteId();
        $query = EcritureComptable::with(['journal', 'lignes', 'lignes.compte'])
            ->whereIn('statut', self::STATUTS_COMPTABILISES)
            ->when($entiteId, fn ($q) => $q->whereHas('journal', fn ($journal) => $journal->where('entite_id', $entiteId)));

        if ($exerciceId) {
            $query->where('exercice_id', $exerciceId);
        }
        if ($from) {
            $query->where('date_ecriture', '>=', $from);
        }
        if ($to) {
            $query->where('date_ecriture', '<=', $to);
        }

        return $query->orderBy('date_ecriture')->orderBy('id')->get();
    }

    /**
     * Lignes d'écritures comptabilisées pour une période donnée.
     */
    public function lignes(?int $exerciceId = null, ?string $from = null, ?string $to = null): Collection
    {
        $entiteId = $this->entiteId();
        return LigneEcriture::query()
            ->join('ecritures_comptables', 'lignes_ecritures.ecriture_id', '=', 'ecritures_comptables.id')
            ->join('journaux', 'journaux.id', '=', 'ecritures_comptables.journal_id')
            ->with('compte')
            ->whereIn('ecritures_comptables.statut', self::STATUTS_COMPTABILISES)
            ->when($entiteId, fn ($q) => $q->where('journaux.entite_id', $entiteId))
            ->when($exerciceId, fn ($q) => $q->where('ecritures_comptables.exercice_id', $exerciceId))
            ->when($from, fn ($q) => $q->where('ecritures_comptables.date_ecriture', '>=', $from))
            ->when($to, fn ($q) => $q->where('ecritures_comptables.date_ecriture', '<=', $to))
            ->select(
                'lignes_ecritures.*',
                'ecritures_comptables.date_ecriture',
                'ecritures_comptables.numero_ecriture',
                'ecritures_comptables.reference_piece',
                'ecritures_comptables.module_source',
                'ecritures_comptables.journal_id',
                'ecritures_comptables.statut',
            )
            ->get();
    }

    /**
     * Total Débit et Crédit des lignes comptabilisées (contrôle d'équilibre global).
     */
    public function totaux(?int $exerciceId = null, ?string $from = null, ?string $to = null): array
    {
        $entiteId = $this->entiteId();
        $row = LigneEcriture::query()
            ->join('ecritures_comptables', 'lignes_ecritures.ecriture_id', '=', 'ecritures_comptables.id')
            ->join('journaux', 'journaux.id', '=', 'ecritures_comptables.journal_id')
            ->whereIn('ecritures_comptables.statut', self::STATUTS_COMPTABILISES)
            ->when($entiteId, fn ($q) => $q->where('journaux.entite_id', $entiteId))
            ->when($exerciceId, fn ($q) => $q->where('ecritures_comptables.exercice_id', $exerciceId))
            ->when($from, fn ($q) => $q->where('ecritures_comptables.date_ecriture', '>=', $from))
            ->when($to, fn ($q) => $q->where('ecritures_comptables.date_ecriture', '<=', $to))
            ->selectRaw(
                'SUM(COALESCE(lignes_ecritures.debit,0)) as total_debit, SUM(COALESCE(lignes_ecritures.credit,0)) as total_credit'
            )
            ->first();

        return [
            'debit' => (float) ($row->total_debit ?? 0),
            'credit' => (float) ($row->total_credit ?? 0),
        ];
    }

    /**
     * Soldes par compte (débit/crédit cumulés) pour une période.
     * Clé : compte_id.
     */
    public function soldesParCompte(?int $exerciceId = null, ?string $from = null, ?string $to = null): Collection
    {
        return $this->lignes($exerciceId, $from, $to)
            ->groupBy('compte_id')
            ->map(fn (Collection $lignes) => [
                'debit' => (float) $lignes->sum('debit'),
                'credit' => (float) $lignes->sum('credit'),
                'solde' => (float) $lignes->sum('debit') - (float) $lignes->sum('credit'),
            ]);
    }

    /**
     * Balance Générale : solde par compte du plan comptable avec hiérarchie.
     */
    public function balanceGenerale(?int $exerciceId = null, ?string $from = null, ?string $to = null): Collection
    {
        $soldes = $this->soldesParCompte($exerciceId, $from, $to);
        $entiteId = $this->entiteId();

        return PlanComptable::when($entiteId, fn ($q) => $q->where('entite_id', $entiteId))
            ->orderBy('code')->get()->map(function (PlanComptable $compte) use ($soldes) {
            $s = $soldes[$compte->id] ?? ['debit' => 0.0, 'credit' => 0.0, 'solde' => 0.0];

            return [
                'compte' => $compte,
                'debit' => $s['debit'],
                'credit' => $s['credit'],
                'solde' => $s['solde'],
            ];
        });
    }

    /**
     * Balance auxiliaire : ventilée par tiers (collectif -> auxiliaire).
     */
    public function balanceAuxiliaire(string $compteCollectif, ?int $exerciceId = null, ?string $from = null, ?string $to = null): Collection
    {
        $lignes = $this->lignes($exerciceId, $from, $to)
            ->filter(fn ($l) => $l->compte && str_starts_with($l->compte->code, $compteCollectif));

        return $lignes->groupBy(fn ($l) => $l->tiers_type ? ($l->tiers_type . '#' . $l->tiers_id) : 'général')
            ->map(function (Collection $group) use ($compteCollectif) {
                $first = $group->first();
                $debit = (float) $group->sum('debit');
                $credit = (float) $group->sum('credit');

                return (object) [
                    'tiers_label' => $this->tiersLabel($first->tiers_type, $first->tiers_id),
                    'compte' => $compteCollectif,
                    'debit' => $debit,
                    'credit' => $credit,
                    'solde' => $debit - $credit,
                ];
            })
            ->values();
    }

    /**
     * Grand Livre d'un compte : mouvements chronologiques avec soldes cumulés.
     */
    public function grandLivre(int $compteId, ?int $exerciceId = null, ?string $from = null, ?string $to = null): Collection
    {
        $lignes = $this->lignes($exerciceId, $from, $to)
            ->where('compte_id', $compteId)
            ->sortBy([fn ($a, $b) => $a->date_ecriture <=> $b->date_ecriture, fn ($a, $b) => $a->id <=> $b->id]);

        $compte = PlanComptable::when($this->entiteId(), fn ($q, $entiteId) => $q->where('entite_id', $entiteId))
            ->find($compteId);
        $normalDebit = !$compte || in_array($compte->classe, ['2', '3', '5'], true);

        $solde = 0.0;
        $result = $lignes->map(function ($ligne) use (&$solde, $normalDebit) {
            $solde += $normalDebit ? ((float) $ligne->debit - (float) $ligne->credit)
                                   : ((float) $ligne->credit - (float) $ligne->debit);

            return (object) [
                'date' => $ligne->date_ecriture,
                'numero_ecriture' => $ligne->numero_ecriture,
                'reference_piece' => $ligne->reference_piece,
                'libelle' => $ligne->libelle,
                'journal_id' => $ligne->journal_id,
                'module_source' => $ligne->module_source,
                'debit' => (float) $ligne->debit,
                'credit' => (float) $ligne->credit,
                'solde' => $solde,
            ];
        });

        return $result->values();
    }

    /**
     * Bilan SYSCOHADA : classes 1 à 5 depuis les écritures.
     */
    public function bilan(?int $exerciceId = null, ?string $date = null): array
    {
        $soldes = $this->soldesParCompte($exerciceId, null, $date);

        $actif = $this->sommeClasses($soldes, ['2', '3', '5']);
        $passif = $this->sommeClasses($soldes, ['1', '4']);

        return [
            'actif' => $actif,
            'passif' => $passif,
            'equilibre' => abs($actif - $passif) < 0.01,
            'ecart' => $actif - $passif,
            'date' => $date,
        ];
    }

    /**
     * Compte de Résultat SYSCOHADA : classes 6 et 7.
     */
    public function compteResultat(?int $exerciceId = null, ?string $from = null, ?string $to = null): array
    {
        $soldes = $this->soldesParCompte($exerciceId, $from, $to);

        $charges = $this->sommeClasses($soldes, ['6']);
        $produits = $this->sommeClasses($soldes, ['7']);

        return [
            'charges' => $charges,
            'produits' => $produits,
            'resultat' => $produits - $charges,
        ];
    }

    /**
     * Flux de Trésorerie : mouvements sur les comptes de classe 5.
     */
    public function fluxTresorerie(?int $exerciceId = null, ?string $from = null, ?string $to = null): array
    {
        $lignes = $this->lignes($exerciceId, $from, $to)
            ->filter(fn ($l) => $l->compte && $l->compte->classe === '5');

        return [
            'encaissements' => (float) $lignes->sum('debit'),
            'decaissements' => (float) $lignes->sum('credit'),
            'flux_net' => (float) $lignes->sum('debit') - (float) $lignes->sum('credit'),
        ];
    }

    /**
     * Décomposition de la TVA depuis les comptes 4451 (collectée) et 4452 (déductible).
     */
    public function tva(?int $exerciceId = null, ?string $from = null, ?string $to = null): array
    {
        $soldes = $this->soldesParCompte($exerciceId, $from, $to);

        $collectee = $this->sommePrefixes($soldes, '4451');
        $deductible = $this->sommePrefixes($soldes, '4452');

        return [
            'collectee' => $collectee,
            'deductible' => $deductible,
            'a_payer' => max(0.0, $collectee - $deductible),
            'credit' => max(0.0, $deductible - $collectee),
        ];
    }

    /** Cache du plan comptable (code par compte_id) pour éviter les N+1. */
    private ?Collection $comptesCache = null;

    private function comptes(): Collection
    {
        $entiteId = $this->entiteId();

        return $this->comptesCache ??= PlanComptable::when($entiteId, fn ($q) => $q->where('entite_id', $entiteId))
            ->orderBy('code')
            ->get()
            ->keyBy('id');
    }

    private function entiteId(): ?int
    {
        return auth()->user()?->entite_id ? (int) auth()->user()->entite_id : null;
    }

    private function compte(int $id): ?PlanComptable
    {
        return $this->comptes()->get($id);
    }

    /**
     * Réalisé d'un compte pour un budget : pour un compte de charge ou de
     * produit (classe 6/7) on retient le solde ; le montant prévisionnel d'un
     * plan de trésorerie repose sur les mouvements de classe 5.
     */
    public function reelBudget(int $compteId, ?int $exerciceId = null, ?string $from = null, ?string $to = null, ?Collection $soldes = null): float
    {
        $soldes = $soldes ?? $this->soldesParCompte($exerciceId, $from, $to);

        $solde = $soldes[$compteId]['solde'] ?? 0.0;
        $compte = $this->compte($compteId);

        if (!$compte) {
            return 0.0;
        }

        // Les budgets de charges/produits suivent le sens du compte :
        // - classe 6 (charges) : débit
        // - classe 7 (produits) : crédit
        // - classe 5 (trésorerie) : solde net des mouvements.
        return match ($compte->classe) {
            '7' => max(0.0, $soldes[$compteId]['credit'] ?? 0.0),
            '6' => max(0.0, $soldes[$compteId]['debit'] ?? 0.0),
            default => $solde,
        };
    }

    private function sommeClasses(Collection $soldes, array $classes): float
    {
        $comptes = $this->comptes();

        return $soldes->filter(fn ($s, $compteId) => $comptes->has($compteId)
                && in_array($comptes[$compteId]->classe, $classes, true))
            ->sum(fn ($s) => $s['solde']);
    }

    private function sommePrefixes(Collection $soldes, string $prefix): float
    {
        $comptes = $this->comptes();

        return $soldes->filter(fn ($s, $compteId) => $comptes->has($compteId)
                && str_starts_with($comptes[$compteId]->code, $prefix))
            ->sum(fn ($s) => $s['solde']);
    }

    private function tiersLabel(?string $type, $id): string
    {
        if (!$type || !$id) {
            return 'Compte général';
        }

        $map = [
            'fournisseur' => \App\Domain\Tresorerie\Models\Bailleur::class,
            'client' => \App\Domain\Tresorerie\Models\Bailleur::class,
            'employe' => \App\Domain\RH\Models\Employe::class,
        ];

        $class = $map[$type] ?? null;
        if ($class && class_exists($class)) {
            $model = $class::find($id);
            if ($model) {
                return $model->nom ?? $model->libelle ?? ($model->prenom . ' ' . $model->nom) ?? ('#' . $id);
            }
        }

        return 'Tiers #' . $id;
    }
}
