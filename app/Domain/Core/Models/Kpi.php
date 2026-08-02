<?php

declare(strict_types=1);

namespace App\Domain\Core\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Kpi extends Model
{
    protected $table = 'kpis';

    protected $fillable = [
        'nom',
        'description',
        'module',
        'formule_calcul',
        'valeur_cible',
    ];

    protected function casts(): array
    {
        return [
            'valeur_cible' => 'decimal:2',
        ];
    }

    public function valeurs(): HasMany
    {
        return $this->hasMany(KpiValeur::class, 'kpi_id');
    }
}
