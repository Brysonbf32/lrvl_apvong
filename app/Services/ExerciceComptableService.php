<?php

declare(strict_types=1);

namespace App\Services;

use App\Domain\Comptabilite\Models\EcritureComptable;
use App\Domain\Comptabilite\Models\ExerciceComptable;
use App\Domain\Comptabilite\Models\LigneEcriture;
use App\Models\User;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\DB;

class ExerciceComptableService
{
    public function cloturer(int $exerciceId, ?User $user = null): ExerciceComptable
    {
        $this->authorize($user, 'compabilite.exercice.cloturer');

        return DB::transaction(function () use ($exerciceId, $user) {
            $exercice = $this->forCurrentEntite($user)->lockForUpdate()->findOrFail($exerciceId);

            if ($exercice->statut !== 'OUVERT') {
                throw new \RuntimeException('Seul un exercice ouvert peut être clôturé.');
            }

            $ecrituresNonFinalisees = EcritureComptable::where('exercice_id', $exercice->id)
                ->whereNotIn('statut', ['COMPTABILISE', 'ANNULE'])
                ->count();

            if ($ecrituresNonFinalisees > 0) {
                throw new \RuntimeException("Clôture impossible : {$ecrituresNonFinalisees} écriture(s) doivent être comptabilisées ou annulées.");
            }

            $totaux = LigneEcriture::query()
                ->join('ecritures_comptables', 'lignes_ecritures.ecriture_id', '=', 'ecritures_comptables.id')
                ->where('ecritures_comptables.exercice_id', $exercice->id)
                ->where('ecritures_comptables.statut', 'COMPTABILISE')
                ->selectRaw('SUM(lignes_ecritures.debit) as debit, SUM(lignes_ecritures.credit) as credit')
                ->first();

            $debit = (float) ($totaux->debit ?? 0);
            $credit = (float) ($totaux->credit ?? 0);

            if (abs($debit - $credit) > 0.01) {
                throw new \RuntimeException('Clôture impossible : les totaux Débit et Crédit de l\'exercice ne sont pas équilibrés.');
            }

            $avant = $exercice->only(['statut', 'cloture_par', 'date_cloture']);
            $exercice->update([
                'statut' => 'CLOTURE',
                'cloture_par' => $user?->id,
                'date_cloture' => now(),
            ]);

            app(AuditService::class)->logUpdate($exercice, $avant, $exercice->only(['statut', 'cloture_par', 'date_cloture']), $user?->id);

            return $exercice->refresh();
        });
    }

    public function reouvrir(int $exerciceId, ?User $user = null): ExerciceComptable
    {
        $this->authorize($user, 'compabilite.exercice.reouvrir');

        return DB::transaction(function () use ($exerciceId, $user) {
            $exercice = $this->forCurrentEntite($user)->lockForUpdate()->findOrFail($exerciceId);

            if ($exercice->statut !== 'CLOTURE') {
                throw new \RuntimeException('Seul un exercice clôturé peut être rouvert.');
            }

            $avant = $exercice->only(['statut', 'cloture_par', 'date_cloture']);
            $exercice->update([
                'statut' => 'OUVERT',
                'cloture_par' => null,
                'date_cloture' => null,
            ]);

            app(AuditService::class)->logCustom(
                action: 'REOPEN',
                table: $exercice->getTable(),
                recordId: $exercice->id,
                oldValues: $avant,
                newValues: $exercice->only(['statut', 'cloture_par', 'date_cloture']),
                userId: $user?->id,
            );

            return $exercice->refresh();
        });
    }

    public function supprimer(int $exerciceId, ?User $user = null): void
    {
        $this->authorize($user, 'compabilite.exercice.supprimer');

        DB::transaction(function () use ($exerciceId, $user) {
            $exercice = $this->forCurrentEntite($user)->lockForUpdate()->findOrFail($exerciceId);

            if ($exercice->statut !== 'OUVERT') {
                throw new \RuntimeException('Un exercice clôturé ne peut jamais être supprimé.');
            }

            if (EcritureComptable::where('exercice_id', $exercice->id)->exists()) {
                throw new \RuntimeException('Un exercice contenant des écritures ne peut pas être supprimé.');
            }

            app(AuditService::class)->logDelete($exercice, $user?->id);
            $exercice->delete();
        });
    }

    public function assertDateDansExerciceOuvert(string $date): void
    {
        $ouvert = $this->forCurrentEntite()
            ->where('statut', 'OUVERT')
            ->whereDate('date_debut', '<=', $date)
            ->whereDate('date_fin', '>=', $date)
            ->exists();

        if (! $ouvert) {
            throw new \RuntimeException("Aucun exercice comptable ouvert ne couvre la date {$date}.");
        }
    }

    private function authorize(?User $user, string $permission): void
    {
        $user ??= auth()->user();

        if (! $user || ! $user->can($permission)) {
            throw new AuthorizationException('Vous n\'avez pas l\'autorisation nécessaire pour cette opération comptable.');
        }
    }

    private function forCurrentEntite(?User $user = null): Builder
    {
        $user ??= auth()->user();

        if (! $user?->entite_id) {
            throw new AuthorizationException('Une entité active est requise pour cette opération comptable.');
        }

        return ExerciceComptable::query()->where('entite_id', $user->entite_id);
    }
}
