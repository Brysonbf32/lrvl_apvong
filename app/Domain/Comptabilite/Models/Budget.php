<?php

declare(strict_types=1);

namespace App\Domain\Comptabilite\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Budget extends Model
{
    protected $table = 'budgets';

    protected $fillable = [
        'exercice_id',
        'compte_id',
        'departement_id',
        'periode',
        'montant_prevu',
        'montant_engage',
        'montant_realise',
    ];

    protected function casts(): array
    {
        return [
            'montant_prevu' => 'decimal:2',
            'montant_engage' => 'decimal:2',
            'montant_realise' => 'decimal:2',
        ];
    }

    public function exercice(): BelongsTo
    {
        return $this->belongsTo(ExerciceComptable::class);
    }

    public function compte(): BelongsTo
    {
        return $this->belongsTo(PlanComptable::class);
    }
}
