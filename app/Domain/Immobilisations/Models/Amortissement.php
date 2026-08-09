<?php

declare(strict_types=1);

namespace App\Domain\Immobilisations\Models;

use App\Domain\Comptabilite\Models\ExerciceComptable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Amortissement extends Model
{
    protected $table = 'amortissements';

    protected $fillable = [
        'immobilisation_id',
        'exercice_id',
        'periode',
        'annee',
        'mois',
        'annuite',
        'amortissement_periode',
        'amortissement_cumule',
        'base_amortissable',
        'duree_mois',
        'valeur_nette_comptable',
        'date_calcul',
        'statut',
    ];

    protected function casts(): array
    {
        return [
            'annee' => 'integer',
            'mois' => 'integer',
            'duree_mois' => 'integer',
            'annuite' => 'decimal:2',
            'amortissement_periode' => 'decimal:2',
            'amortissement_cumule' => 'decimal:2',
            'base_amortissable' => 'decimal:2',
            'valeur_nette_comptable' => 'decimal:2',
            'date_calcul' => 'date',
        ];
    }

    public function immobilisation(): BelongsTo
    {
        return $this->belongsTo(Immobilisation::class);
    }

    public function exercice(): BelongsTo
    {
        return $this->belongsTo(ExerciceComptable::class, 'exercice_id');
    }
}
