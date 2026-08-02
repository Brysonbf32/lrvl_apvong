<?php

declare(strict_types=1);

namespace App\Domain\Comptabilite\Models;

use App\Domain\Core\Models\Devise;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LigneEcriture extends Model
{
    protected $table = 'lignes_ecritures';

    protected $fillable = [
        'ecriture_id',
        'compte_id',
        'libelle',
        'debit',
        'credit',
        'devise_id',
        'taux_change',
        'ordre',
    ];

    protected function casts(): array
    {
        return [
            'debit' => 'decimal:2',
            'credit' => 'decimal:2',
            'taux_change' => 'decimal:6',
        ];
    }

    public function ecriture(): BelongsTo
    {
        return $this->belongsTo(EcritureComptable::class, 'ecriture_id');
    }

    public function compte(): BelongsTo
    {
        return $this->belongsTo(PlanComptable::class);
    }

    public function devise(): BelongsTo
    {
        return $this->belongsTo(Devise::class);
    }
}
