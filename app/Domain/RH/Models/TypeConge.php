<?php

namespace App\Domain\RH\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class TypeConge extends Model
{
    protected $table = 'types_conges';

    protected $fillable = [
        'nom',
        'nb_jours_par_an',
        'solde_reportable',
        'paye',
    ];

    protected function casts(): array
    {
        return [
            'solde_reportable' => 'boolean',
            'paye' => 'boolean',
        ];
    }

    public function soldes(): HasMany
    {
        return $this->hasMany(SoldeConge::class);
    }

    public function conges(): HasMany
    {
        return $this->hasMany(Conge::class);
    }
}
