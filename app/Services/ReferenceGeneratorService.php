<?php

declare(strict_types=1);

namespace App\Services;

use App\Domain\Core\Models\CodeSequence;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

/**
 * Service centralisé de génération des références, matricules et numéros.
 *
 * Aucun module ne doit générer son propre code : toute référence passe par
 * ce service, adossé à la table `code_sequences` (formats dynamiques,
 * reset annuel/mensuel, concurrence multi-utilisateurs).
 */
class ReferenceGeneratorService
{
    public const LOCK_CACHE_TTL = 10;

    /**
     * Génère la prochaine référence pour une entité.
     *
     * @param string     $entity    Identifiant métier (ex : 'encaissement', 'employe')
     * @param string|null $scopeKey Portée optionnelle (ex : entite_id) pour isoler les séquences
     */
    public function next(string $entity, ?string $scopeKey = null): string
    {
        $lockKey = $this->lockKey($entity, $scopeKey);

        return Cache::lock($lockKey, self::LOCK_CACHE_TTL)->block(10, function () use ($entity, $scopeKey) {
            return DB::transaction(function () use ($entity, $scopeKey) {
                $sequence = $this->sequence($entity, $scopeKey, lockForUpdate: true);

                $this->applyResetIfNeeded($sequence);

                $value = $sequence->nextValue();

                return $this->format($sequence, $value);
            });
        });
    }

    /**
     * Prévisualise la prochaine référence sans consommer la séquence.
     */
    public function preview(string $entity, ?string $scopeKey = null): string
    {
        $sequence = $this->sequence($entity, $scopeKey, lockForUpdate: false);

        $value = $this->currentValueAfterReset($sequence) + 1;

        return $this->format($sequence, $value);
    }

    /**
     * Force le reset d'une séquence.
     */
    public function reset(string $entity, ?string $scopeKey = null): void
    {
        $lockKey = $this->lockKey($entity, $scopeKey);

        Cache::lock($lockKey, self::LOCK_CACHE_TTL)->block(10, function () use ($entity, $scopeKey) {
            DB::transaction(function () use ($entity, $scopeKey) {
                $sequence = $this->sequence($entity, $scopeKey, lockForUpdate: true);

                $sequence->update([
                    'current_value' => max(0, $sequence->start_value - 1),
                    'last_reset_at' => now(),
                ]);
            });
        });
    }

    /**
     * Récupère la séquence configurée, ou la crée avec des valeurs par défaut.
     */
    protected function sequence(string $entity, ?string $scopeKey = null, bool $lockForUpdate = false): CodeSequence
    {
        $query = CodeSequence::query()->for($entity, $scopeKey);

        if ($lockForUpdate) {
            $query->lockForUpdate();
        }

        $sequence = $query->first();

        if ($sequence) {
            return $sequence;
        }

        $template = CodeSequence::query()->for($entity, null)->first();

        return CodeSequence::create([
            'entity' => $entity,
            'scope_key' => $scopeKey,
            'prefix' => $template?->prefix ?? Str::upper(Str::substr($entity, 0, 3)),
            'separator' => $template?->separator ?? '-',
            'format_pattern' => $template?->format_pattern,
            'pad_length' => $template?->pad_length ?? 6,
            'year_digits' => $template?->year_digits ?? 4,
            'include_month' => $template?->include_month ?? false,
            'reset_period' => $template?->reset_period ?? 'yearly',
            'auto_reset' => $template?->auto_reset ?? true,
            'current_value' => 0,
            'start_value' => $template?->start_value ?? 1,
            'is_active' => true,
        ]);
    }

    /**
     * Réinitialise la séquence si la période le demande (année/mois).
     */
    protected function applyResetIfNeeded(CodeSequence $sequence): void
    {
        if (!$sequence->auto_reset || !$sequence->last_reset_at) {
            return;
        }

        $now = now();

        $needsReset = match ($sequence->reset_period) {
            'yearly' => $now->format('Y') !== $sequence->last_reset_at->format('Y'),
            'monthly' => $now->format('Y-m') !== $sequence->last_reset_at->format('Y-m'),
            default => false,
        };

        if ($needsReset) {
            $sequence->update([
                'current_value' => max(0, $sequence->start_value - 1),
                'last_reset_at' => $now,
            ]);
        }
    }

    protected function currentValueAfterReset(CodeSequence $sequence): int
    {
        if (!$sequence->auto_reset || !$sequence->last_reset_at) {
            return $sequence->current_value;
        }

        $now = now();

        $needsReset = match ($sequence->reset_period) {
            'yearly' => $now->format('Y') !== $sequence->last_reset_at->format('Y'),
            'monthly' => $now->format('Y-m') !== $sequence->last_reset_at->format('Y-m'),
            default => false,
        };

        return $needsReset ? $sequence->start_value - 1 : $sequence->current_value;
    }

    /**
     * Compose la référence selon le modèle libre ou le format par défaut.
     */
    public function format(CodeSequence $sequence, int $value): string
    {
        if ($sequence->format_pattern) {
            return $this->applyPattern($sequence, $value);
        }

        $year = $sequence->year_digits === 2
            ? now()->format('y')
            : now()->format('Y');

        $seq = Str::padLeft((string) $value, $sequence->pad_length, '0');

        if ($sequence->include_month) {
            return $sequence->prefix
                . $sequence->separator . $year
                . $sequence->separator . now()->format('m')
                . $sequence->separator . $seq;
        }

        return $sequence->prefix
            . $sequence->separator . $year
            . $sequence->separator . $seq;
    }

    protected function applyPattern(CodeSequence $sequence, int $value): string
    {
        $year = $sequence->year_digits === 2
            ? now()->format('y')
            : now()->format('Y');

        $seq = Str::padLeft((string) $value, $sequence->pad_length, '0');

        return Str::of($sequence->format_pattern)
            ->replace('{PREFIX}', $sequence->prefix)
            ->replace('{SEP}', $sequence->separator)
            ->replace('{YEAR}', (string) $year)
            ->replace('{MONTH}', now()->format('m'))
            ->replace('{SEQ}', $seq)
            ->toString();
    }

    protected function lockKey(string $entity, ?string $scopeKey): string
    {
        return 'code_sequence_lock_' . $entity . '_' . ($scopeKey ?? 'global');
    }

    /**
     * Génère un code de compte OHADA, hiérarchique (selon un compte parent) ou
     * libre (selon la classe).
     *
     * Règle SYSCOHADA :
     *  - sans parent : 1 chiffre = classe, puis complété à 3 chiffres (ex 401).
     *  - avec parent : code parent suivi du prochain numéro à 2 chiffres (ex 401 → 4011).
     */
    public function prochainCodeCompte(string $classe, ?int $parentId = null): string
    {
        $parent = $parentId
            ? DB::table('plan_comptable')->where('id', $parentId)->first()
            : null;

        if ($parent) {
            $base = (string) $parent->code;
            $max = DB::table('plan_comptable')
                ->where('compte_parent_id', $parentId)
                ->max('code');

            $last = $max
                ? (int) Str::afterLast((string) $max, $base)
                : 0;

            return $base . str_pad((string) ($last + 1), 2, '0', STR_PAD_LEFT);
        }

        $prefix = $classe;
        $max = DB::table('plan_comptable')
            ->where('classe', $classe)
            ->max('code');

        $last = $max
            ? (int) Str::substr((string) $max, 1)
            : 0;

        return $classe . str_pad((string) ($last + 1), 2, '0', STR_PAD_LEFT);
    }
}
