<?php

declare(strict_types=1);

namespace App\Domain\Immobilisations\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Amortissement extends Model
{
    protected $table = 'amortissements';

    protected $fillable = [
        'immobilisation_id',
        'exercice_id',
        'annuite',
        'valeur_nette_comptable',
        'date_calcul',
    ];

    protected function casts(): array
    {
        return [
            'annuite' => 'decimal:2',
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
        return $this->belongsTo(\App\Domain\Comptabilite\Models\ExerciceComptable::class, 'exercice_id');
    }
}
