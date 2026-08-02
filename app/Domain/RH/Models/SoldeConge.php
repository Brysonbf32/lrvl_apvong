<?php

namespace App\Domain\RH\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SoldeConge extends Model
{
    protected $table = 'soldes_conges';

    protected $fillable = [
        'employe_id',
        'type_conge_id',
        'annee',
        'solde_jours',
    ];

    protected function casts(): array
    {
        return [
            'solde_jours' => 'decimal:2',
        ];
    }

    public function employe(): BelongsTo
    {
        return $this->belongsTo(Employe::class);
    }

    public function typeConge(): BelongsTo
    {
        return $this->belongsTo(TypeConge::class);
    }
}
