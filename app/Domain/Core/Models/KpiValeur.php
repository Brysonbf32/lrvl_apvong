<?php

declare(strict_types=1);

namespace App\Domain\Core\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class KpiValeur extends Model
{
    protected $table = 'kpi_valeurs';

    protected $fillable = [
        'kpi_id',
        'periode',
        'valeur',
        'date_calcul',
    ];

    protected function casts(): array
    {
        return [
            'valeur' => 'decimal:2',
            'date_calcul' => 'datetime',
        ];
    }

    public function kpi(): BelongsTo
    {
        return $this->belongsTo(Kpi::class, 'kpi_id');
    }
}
