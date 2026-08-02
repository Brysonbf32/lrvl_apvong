<?php

declare(strict_types=1);

namespace App\Domain\Immobilisations\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Assurance extends Model
{
    protected $table = 'assurances';

    protected $fillable = [
        'immobilisation_id',
        'compagnie',
        'numero_police',
        'date_debut',
        'date_fin',
        'montant_prime',
    ];

    protected function casts(): array
    {
        return [
            'date_debut' => 'date',
            'date_fin' => 'date',
            'montant_prime' => 'decimal:2',
        ];
    }

    public function immobilisation(): BelongsTo
    {
        return $this->belongsTo(Immobilisation::class);
    }
}
