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
     *   - lignes avec compte_code (code accounts) OU compte_id (id plan_comptable)
     *   - statut (BROUILLON par défaut, COMPTABILISE poste au Grand Livre)
     *   - exercice_id (int, optionnel sinon exercice OUVERT couvrant la date)
     *
     * @param array $data
     */
    public function createEntry(array $data): EcritureComptable
    {
        return DB::transaction(function () use ($data) {
            $journal = isset($data['journal_code'])
                ? Journal::where('code', $data['journal_code'])->firstOrFail()
                : Journal::findOrFail($data['journal_id'] ?? 0);

            $date = $data['date'] ?? $data['date_ecriture'] ?? now()->toDateString();

            $exercice = isset($data['exercice_id'])
                ? ExerciceComptable::find($data['exercice_id'])
                : ExerciceComptable::where('statut', 'OUVERT')
                    ->whereDate('date_debut', '<=', $date)
                    ->whereDate('date_fin', '>=', $date)
                    ->first();

            if (!$exercice) {
                throw new \RuntimeException("Aucun exercice comptable ouvert pour la date $date.");
            }

            $user = $data['user'] ?? auth()->user();

            $totalDebit = collect($data['lignes'])->sum('debit');
            $totalCredit = collect($data['lignes'])->sum('credit');

            if (abs($totalDebit - $totalCredit) > 0.01) {
                throw new \RuntimeException(
                    "Écriture non équilibrée : Débit=" . number_format($totalDebit, 2) . ", Crédit=" . number_format($totalCredit, 2)
                );
            }

            $numero = $this->nextNumber($exercice->id, $journal->id);

            $ecriture = EcritureComptable::create([
                'numero_ecriture' => $numero,
                'journal_id' => $journal->id,
                'exercice_id' => $exercice->id,
                'date_ecriture' => $date,
                'libelle' => $data['libelle'],
                'reference_piece' => $data['reference_type'] ?? $data['reference_piece'] ?? null,
                'statut' => $data['statut'] ?? 'BROUILLON',
                'cree_par' => $user?->id,
            ]);

            foreach ($data['lignes'] as $i => $ligne) {
                $compteId = $ligne['compte_id'] ?? $this->resolveCompteId($ligne['compte_code'] ?? null);
                if (!$compteId) {
                    throw new \RuntimeException(
                        "Compte comptable introuvable pour le code '" . ($ligne['compte_code'] ?? '?') . "'."
                    );
                }
                LigneEcriture::create([
                    'ecriture_id' => $ecriture->id,
                    'compte_id' => $compteId,
                    'libelle' => $ligne['libelle'],
                    'debit' => $ligne['debit'] ?? 0,
                    'credit' => $ligne['credit'] ?? 0,
                    'devise_id' => $this->usdDeviseId,
                    'ordre' => $i + 1,
                ]);
            }

            if (isset($data['reference_type'], $data['reference_id'])) {
                $ecriture->update([
                    'reference_piece' => "{$data['reference_type']}#{$data['reference_id']}",
                ]);
            }

            if (($data['statut'] ?? 'BROUILLON') === 'COMPTABILISE') {
                $this->postEntry($ecriture->id, $user);
            }

            return $ecriture;
        });
    }

    private function accountIdPourLigne(LigneEcriture $ligne): int
    {
        $pc = $ligne->compte;
        $code = $pc?->code;

        if ($code) {
            $account = Account::where('code', $code)->first();
            if ($account) return (int) $account->id;
        }

        throw new \RuntimeException(
            "Aucun compte du grand livre (accounts) pour le compte '" . ($pc?->code ?? '?') . "'."
        );
    }

    private function resolveCompteId(?string $compteCode): ?int
    {
        if (!$compteCode) return null;
        $pc = PlanComptable::where('code', $compteCode)->first();
        if ($pc) return $pc->id;

        $account = Account::where('code', $compteCode)->first();
        if (!$account) return null;

        $entite = \App\Domain\Core\Models\Entite::first();
        if (!$entite) return null;

        $classe = substr($compteCode, 0, 1);
        $type = match (true) {
            in_array($classe, ['1', '2', '3']) => 'ACTIF',
            $classe === '4' => 'PRODUIT',
            $classe === '5' => 'CHARGE',
            default => 'PASSIF',
        };

        return PlanComptable::create([
            'entite_id' => $entite->id,
            'code' => $compteCode,
            'libelle' => $account->label,
            'classe' => $classe,
            'type_compte' => $type,
            'is_active' => true,
        ])->id;
    }

    public function postEntry(int $ecritureId, ?User $user = null): void
    {
        DB::transaction(function () use ($ecritureId, $user) {
            $ecriture = EcritureComptable::with('lignes')->findOrFail($ecritureId);
            $user = $user ?? auth()->user();

            $ecriture->update([
                'statut' => 'COMPTABILISE',
                'valide_par' => $user?->id,
                'date_validation' => now(),
            ]);

            foreach ($ecriture->lignes as $ligne) {
                $this->ledgerService->post(
                    accountId: $this->accountIdPourLigne($ligne),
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

    public function voidEntry(int $ecritureId, ?User $user = null): void
    {
        DB::transaction(function () use ($ecritureId, $user) {
            $ecriture = EcritureComptable::findOrFail($ecritureId);
            $user = $user ?? auth()->user();

            // Contre-passation : créer une écriture inverse
            $lignes = $ecriture->lignes->map(fn($l) => [
                'compte_code' => $l->compte->code,
                'libelle' => 'Annulation: ' . $l->libelle,
                'debit' => $l->credit,
                'credit' => $l->debit,
            ])->toArray();

            $annulation = $this->createEntry([
                'journal_code' => $ecriture->journal->code,
                'date' => now()->format('Y-m-d'),
                'libelle' => 'Annulation écriture ' . $ecriture->numero_ecriture,
                'lignes' => $lignes,
                'user' => $user,
            ]);

            $this->postEntry($annulation->id, $user);

            $ecriture->update(['statut' => 'ANNULE']);
        });
    }
}
