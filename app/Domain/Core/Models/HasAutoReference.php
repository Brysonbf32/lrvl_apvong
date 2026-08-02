<?php

declare(strict_types=1);

namespace App\Domain\Core\Models;

use App\Services\ReferenceGeneratorService;

/**
 * Génère automatiquement une référence sur la création d'un enregistrement.
 *
 * Configuration :
 *     protected string $referenceEntity = 'encaissement';  // entité dans code_sequences
 *     protected string $referenceColumn = 'reference';      // colonne à remplir
 *     protected ?string $referenceScopeKey = null;          // clé de portée optionnelle
 *
 * Variante dynamique : définir une méthode `referenceEntityName()` sur le modèle
 * pour choisir l'entité selon le contexte (ex : type_mouvement).
 */
trait HasAutoReference
{
    public static function bootHasAutoReference(): void
    {
        static::creating(function ($model) {
            $column = $model->referenceColumn ?? 'reference';

            if (empty($model->{$column})) {
                $entity = method_exists($model, 'referenceEntityName')
                    ? $model->referenceEntityName()
                    : ($model->referenceEntity ?? $model->getTable());

                $scopeKey = method_exists($model, 'referenceScopeKey')
                    ? $model->referenceScopeKey()
                    : ($model->referenceScopeKey ?? null);

                $generator = app(ReferenceGeneratorService::class);

                $model->{$column} = $generator->next($entity, $scopeKey);
            }
        });
    }
}
