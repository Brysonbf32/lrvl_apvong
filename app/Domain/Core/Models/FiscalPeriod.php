<?php

declare(strict_types=1);

namespace App\Domain\Core\Models;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class FiscalPeriod extends Model
{
    protected $fillable = [
        'fiscal_year_id', 'mois', 'date_debut', 'date_fin',
        'statut', 'is_cloture', 'date_cloture', 'cloture_par',
    ];

    protected function casts(): array
    {
        return [
            'date_debut' => 'date',
            'date_fin' => 'date',
            'date_cloture' => 'datetime',
            'is_cloture' => 'boolean',
        ];
    }

    public function fiscalYear(): BelongsTo
    {
        return $this->belongsTo(FiscalYear::class);
    }

    public function cloturePar(): BelongsTo
    {
        return $this->belongsTo(User::class, 'cloture_par');
    }

    public function estOuvert(): bool
    {
        return ! $this->is_cloture && $this->statut === 'OUVERT';
    }
}
