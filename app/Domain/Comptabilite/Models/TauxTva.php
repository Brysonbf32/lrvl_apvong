<?php

declare(strict_types=1);

namespace App\Domain\Comptabilite\Models;

use Illuminate\Database\Eloquent\Model;

class TauxTva extends Model
{
    protected $table = 'taux_tva';

    protected $fillable = [
        'libelle',
        'taux',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'taux' => 'decimal:2',
            'is_active' => 'boolean',
        ];
    }
}
