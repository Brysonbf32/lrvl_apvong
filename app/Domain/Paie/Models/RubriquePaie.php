<?php

declare(strict_types=1);

namespace App\Domain\Paie\Models;

use Illuminate\Database\Eloquent\Model;

class RubriquePaie extends Model
{
    protected $table = 'rubriques_paie';

    protected $fillable = [
        'code',
        'libelle',
        'type_rubrique',
        'formule',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }
}
