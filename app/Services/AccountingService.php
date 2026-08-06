<?php

declare(strict_types=1);

namespace App\Services;

use App\Domain\Comptabilite\Models\EcritureComptable;
use App\Domain\Comptabilite\Models\LigneEcriture;
use App\Domain\Comptabilite\Models\Journal;
use App\Domain\Comptabilite\Models\ExerciceComptable;
use App\Domain\Comptabilite\Models\PlanComptable;
use App\Models\Account;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class AccountingService
{
    private ?int $usdDeviseId = null;

    public function __construct(
        private readonly LedgerService $ledgerService,
    ) {
        $this->usdDeviseId = (int) \Illuminate\Support\Facades\DB::table('devises')
            ->where('code', 'USD')
            ->value('id');
    }

    /**
     * Crée une écriture comptable avec validation de l'équilibre.
     *
     * Accepte indifféremment :
     *   - journal_code (string) OU journal_id (int)
     *   - date (string) OU date_ecriture (string)
    *   - lignes avec compte_code (code plan_comptable) OU compte_id (id plan_comptable)
     *   - statut (BROUILLON par défaut, COMPTABILISE poste au Grand Livre)
     *   - exercice_id (int, optionnel sinon exercice OUVERT couvrant la date)
     *
     * @param array $data
     */
    public function createEntry(array $data): EcritureComptable
    {
        return DB::transaction(function () use ($data) {
            $entiteId = $this->resolveEntiteId($data);
            $journal = $this->resolveJournal($data, $entiteId);

            $date = $data['date'] ?? $data['date_ecriture'] ?? now()->toDateString();
            $dateComptable = $data['date_comptable'] ?? now()->toDateString();

            $exercice = isset($data['exercice_id'])
                ? ExerciceComptable::find($data['exercice_id'])
                : ExerciceComptable::where('statut', 'OUVERT')
                    ->whereDate('date_debut', '<=', $date)
                    ->whereDate('date_fin', '>=', $date)
                    ->first();

            if (!$exercice) {
                throw new \RuntimeException("Aucun exercice comptable ouvert pour la date $date.");
            }

            $user = $data['user']
                ?? (isset($data['user_id']) ? User::find($data['user_id']) : null)
                ?? (isset($data['cree_par']) ? User::find($data['cree_par']) : null)
                ?? auth()->user();

            if (empty($data['lignes'])) {
                throw new \RuntimeException("Une écriture doit contenir au moins une ligne.");
            }

            if (blank($data['reference_piece'] ?? null) && !isset($data['reference_type'], $data['reference_id'])) {
                throw new \RuntimeException("Une pièce justificative est obligatoire pour chaque écriture.");
            }

            foreach ($data['lignes'] as $ligne) {
                $debit = (float) ($ligne['debit'] ?? 0);
                $credit = (float) ($ligne['credit'] ?? 0);
                if ($debit < 0 || $credit < 0) {
                    throw new \RuntimeException("Les montants d'une écriture ne peuvent pas être négatifs.");
                }
                if (($debit > 0) === ($credit > 0)) {
                    throw new \RuntimeException("Chaque ligne doit comporter un débit ou un crédit strictement positif, mais pas les deux.");
                }
            }

            $totalDebit = collect($data['lignes'])->sum(fn($l) => (float) ($l['debit'] ?? 0));
            $totalCredit = collect($data['lignes'])->sum(fn($l) => (float) ($l['credit'] ?? 0));

            if (abs($totalDebit - $totalCredit) > 0.01) {
                throw new \RuntimeException(
                    "Écriture non équilibrée : Débit=" . number_format($totalDebit, 2) . ", Crédit=" . number_format($totalCredit, 2)
                );
            }

            $numero = $this->nextNumber($exercice->id, $journal->id);

            // Une comptabilisation immédiate part toujours d'un brouillon :
            // postEntry() est seul autorisé à passer l'écriture à COMPTABILISE
            // (contrôle d'idempotence et validation de la pièce/l'équilibre).
            $statut = $data['statut'] ?? 'BROUILLON';

            $ecriture = EcritureComptable::create([
                'numero_ecriture' => $numero,
                'journal_id' => $journal->id,
                'exercice_id' => $exercice->id,
                'date_ecriture' => $date,
                'date_comptable' => $dateComptable,
                'libelle' => $data['libelle'],
                'reference_piece' => $data['reference_type'] ?? $data['reference_piece'] ?? null,
                'module_source' => $data['module_source'] ?? $this->moduleFromJournal($journal),
                'source_type' => $data['source_type'] ?? null,
                'source_id' => $data['source_id'] ?? null,
                'devise' => $data['devise'] ?? 'USD',
                'taux_change' => $data['taux_change'] ?? 1,
                'montant_total' => $totalDebit,
                'statut' => $statut === 'COMPTABILISE' ? 'BROUILLON' : $statut,
                'cree_par' => $user?->id,
                'updated_by' => $user?->id,
            ]);

            foreach ($data['lignes'] as $i => $ligne) {
                $compteId = $ligne['compte_id'] ?? $this->resolveCompteId($ligne['compte_code'] ?? null, $entiteId);
                if (!$compteId) {
                    throw new \RuntimeException(
                        "Compte comptable introuvable pour le code '" . ($ligne['compte_code'] ?? '?') . "'."
                    );
                }

                $compte = PlanComptable::where('entite_id', $entiteId)->find($compteId);
                if (!$compte) {
                    throw new \RuntimeException('Le compte comptable sélectionné n\'appartient pas à l\'entité de l\'écriture.');
                }
                if (!$compte->is_active) {
                    throw new \RuntimeException(
                        "Le compte comptable '" . $compte->code . " " . $compte->libelle . "' est inactif."
                    );
                }

                LigneEcriture::create([
                    'ecriture_id' => $ecriture->id,
                    'compte_id' => $compteId,
                    'tiers_type' => $ligne['tiers_type'] ?? null,
                    'tiers_id' => $ligne['tiers_id'] ?? null,
                    'projet_id' => $ligne['projet_id'] ?? null,
                    'bailleur_id' => $ligne['bailleur_id'] ?? null,
                    'libelle' => $ligne['libelle'],
                    'debit' => $ligne['debit'] ?? 0,
                    'credit' => $ligne['credit'] ?? 0,
                    'devise_id' => $data['devise_id'] ?? $this->usdDeviseId,
                    'taux_change' => $data['taux_change'] ?? 1,
                    'ordre' => $i + 1,
                ]);
            }

            if (isset($data['reference_type'], $data['reference_id'])) {
                $ecriture->update([
                    'reference_piece' => "{$data['reference_type']}#{$data['reference_id']}",
                ]);
            }

            if ($statut === 'COMPTABILISE') {
                $this->postEntry($ecriture->id, $user);
                $ecriture->refresh();
            }

            return $ecriture;
        });
    }

    /**
     * Résout le journal : journal explicite (code/id) sinon dérivation automatique depuis le module.
     */
    private function resolveJournal(array $data, int $entiteId): Journal
    {
        if (isset($data['journal_code'])) {
            return Journal::where('entite_id', $entiteId)
                ->where('code', $data['journal_code'])
                ->where('statut', 'actif')
                ->firstOrFail();
        }
        if (isset($data['journal_id'])) {
            return Journal::where('entite_id', $entiteId)->findOrFail($data['journal_id']);
        }

        $module = strtoupper((string) ($data['module_source'] ?? ''));

        $code = match ($module) {
            'VENTES' => 'VENTE',
            'ACHATS' => 'ACHAT',
            'TRESORERIE' => 'BQ',
            'RH', 'PAIE' => 'PAIE',
            'IMMOBILISATIONS' => 'ACQ',
            'AGR' => 'AGR',
            'FINANCEMENTS' => 'FIN',
            'BUDGETS' => 'GENERAL',
            'TVA' => 'TVA',
            'STOCKS' => 'STOCK',
            default => 'OD',
        };

        $journal = Journal::where('entite_id', $entiteId)
            ->where('code', $code)
            ->where('statut', 'actif')
            ->first();
        if ($journal) {
            return $journal;
        }

        throw new \RuntimeException(
            "Aucun journal actif trouvé pour le module '$module' (code attendu : $code)."
        );
    }

    private function moduleFromJournal(Journal $journal): string
    {
        return match (strtoupper($journal->code)) {
            'VENTE' => 'VENTES',
            'ACHAT' => 'ACHATS',
            'BQ', 'TRES', 'BANQUE' => 'TRESORERIE',
            'PAIE' => 'PAIE',
            'ACQ', 'ADJ', 'IMMO' => 'IMMOBILISATIONS',
            'AGR' => 'AGR',
            'FIN', 'FINANCEMENT' => 'FINANCEMENTS',
            'TVA' => 'TVA',
            'STOCK' => 'STOCKS',
            default => 'OD',
        };
    }

    /**
     * Résout l'identifiant du compte du grand livre legacy (accounts).
     *
     * Le référentiel unique du module Comptabilité est `plan_comptable`. La
     * table `accounts` est conservée uniquement pour la compatibilité avec les
     * modules qui s'y appuient (Trésorerie, reporting legacy). Si le compte
     * n'existe pas dans le grand livre legacy, on renvoie null : le Grand Livre
     * officiel est servi depuis les écritures comptables (ComptabiliteService).
     */
    private function accountIdPourLigne(LigneEcriture $ligne): ?int
    {
        $code = $ligne->compte?->code;

        if ($code) {
            $account = Account::where('code', $code)->first();
            if ($account) return (int) $account->id;
        }

        return null;
    }

    private function resolveCompteId(?string $compteCode, int $entiteId): ?int
    {
        if (!$compteCode) return null;

        return PlanComptable::where('entite_id', $entiteId)
            ->where('code', $compteCode)
            ->where('is_active', true)
            ->value('id');
    }

    private function resolveEntiteId(array $data): int
    {
        if (isset($data['entite_id'])) {
            return (int) $data['entite_id'];
        }

        $user = $data['user']
            ?? (isset($data['user_id']) ? User::find($data['user_id']) : null)
            ?? auth()->user();

        if ($user?->entite_id) {
            return (int) $user->entite_id;
        }

        return (int) \App\Domain\Core\Models\Entite::query()->value('id');
    }

    public function assertComptesAppartiennentEntite(array $compteIds, int $entiteId): void
    {
        $compteIds = array_values(array_unique(array_map('intval', $compteIds)));
        $count = PlanComptable::where('entite_id', $entiteId)
            ->whereIn('id', $compteIds)
            ->count();

        if ($count !== count($compteIds)) {
            throw new \RuntimeException('Un ou plusieurs comptes sélectionnés n\'appartiennent pas à l\'entité de l\'écriture.');
        }
    }

    public function postEntry(int $ecritureId, ?User $user = null): void
    {
        DB::transaction(function () use ($ecritureId, $user) {
            $ecriture = EcritureComptable::with('lignes')->findOrFail($ecritureId);
            $user = $user ?? auth()->user();

            // Idempotence : refus d'une double comptabilisation.
            if ($ecriture->statut === 'COMPTABILISE') {
                throw new \RuntimeException(
                    "L'écriture {$ecriture->numero_ecriture} est déjà comptabilisée (poste au Grand Livre)."
                );
            }
            if ($ecriture->statut === 'ANNULE') {
                throw new \RuntimeException(
                    "Impossible de comptabiliser une écriture annulée ({$ecriture->numero_ecriture})."
                );
            }

            if (blank($ecriture->reference_piece)) {
                throw new \RuntimeException(
                    "Impossible de comptabiliser l'écriture {$ecriture->numero_ecriture} sans pièce justificative."
                );
            }

            if ($ecriture->lignes->isEmpty() || !$ecriture->equilibre) {
                throw new \RuntimeException(
                    "Impossible de comptabiliser l'écriture {$ecriture->numero_ecriture} : Débit et Crédit doivent être équilibrés."
                );
            }

            foreach ($ecriture->lignes as $ligne) {
                $debit = (float) $ligne->debit;
                $credit = (float) $ligne->credit;

                if (($debit > 0) === ($credit > 0)) {
                    throw new \RuntimeException(
                        "Impossible de comptabiliser l'écriture {$ecriture->numero_ecriture} : chaque ligne doit avoir un seul sens."
                    );
                }
            }

            // Verrouillage de période : l'exercice doit être ouvert.
            if (!$this->exerciceOuvertPour($ecriture->date_ecriture)) {
                throw new \RuntimeException(
                    "Aucun exercice comptable ouvert pour la date {$ecriture->date_ecriture}. Contre-passation impossible sur une période clôturée."
                );
            }

            $ecriture->update([
                'statut' => 'COMPTABILISE',
                'valide_par' => $user?->id,
                'updated_by' => $user?->id,
                'date_validation' => now(),
            ]);

            foreach ($ecriture->lignes as $ligne) {
                $accountId = $this->accountIdPourLigne($ligne);

                // Compatibilité : on ne poste au grand livre legacy que si le
                // compte existe. Sinon on ne bloque pas (le Grand Livre officiel
                // est calculé depuis les écritures via ComptabiliteService).
                if (!$accountId) {
                    continue;
                }

                $this->ledgerService->post(
                    accountId: $accountId,
                    ecritureId: $ecriture->id,
                    entryDate: (string) $ecriture->date_ecriture,
                    label: $ligne->libelle,
                    debit: (float) $ligne->debit,
                    credit: (float) $ligne->credit,
                    referenceType: 'ecriture',
                    referenceId: $ecriture->id,
                    userId: $user?->id,
                );
            }
        });
    }

    private function nextNumber(int $exerciceId, int $journalId): string
    {
        return app(ReferenceGeneratorService::class)->next('ecriture_comptable', $exerciceId . ':' . $journalId);
    }

    /**
     * Vérifie qu'un exercice comptable OUVERT couvre la date donnée.
     */
    private function exerciceOuvertPour($date): bool
    {
        return ExerciceComptable::where('statut', 'OUVERT')
            ->whereDate('date_debut', '<=', $date)
            ->whereDate('date_fin', '>=', $date)
            ->exists();
    }

    public function voidEntry(int $ecritureId, ?User $user = null, ?string $motif = null): void
    {
        DB::transaction(function () use ($ecritureId, $user, $motif) {
            $ecriture = EcritureComptable::with('lignes')->findOrFail($ecritureId);
            $user = $user ?? auth()->user();

            if ($ecriture->statut === 'ANNULE') {
                throw new \RuntimeException(
                    "L'écriture {$ecriture->numero_ecriture} est déjà annulée."
                );
            }

            // La contre-passation doit se faire dans un exercice ouvert.
            $dateAnnulation = now()->format('Y-m-d');
            if (!$this->exerciceOuvertPour($dateAnnulation)) {
                throw new \RuntimeException(
                    "Aucun exercice comptable ouvert permettant d'annuler l'écriture {$ecriture->numero_ecriture} à la date {$dateAnnulation}."
                );
            }

            // Contre-passation : créer une écriture inverse
            $lignes = $ecriture->lignes->map(fn($l) => [
                'compte_code' => $l->compte->code,
                'libelle' => 'Annulation: ' . $l->libelle,
                'debit' => $l->credit,
                'credit' => $l->debit,
            ])->toArray();

            $annulation = $this->createEntry([
                'journal_code' => $ecriture->journal->code,
                'date' => $dateAnnulation,
                'libelle' => 'Annulation écriture ' . $ecriture->numero_ecriture,
                'reference_piece' => $ecriture->numero_ecriture,
                'lignes' => $lignes,
                'user' => $user,
                'module_source' => $ecriture->module_source,
            ]);

            $this->postEntry($annulation->id, $user);

            $ecriture->update([
                'statut' => 'ANNULE',
                'updated_by' => $user?->id,
                'motif_annulation' => $motif,
            ]);
        });
    }
}
