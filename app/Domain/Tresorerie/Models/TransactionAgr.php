<?php

declare(strict_types=1);

namespace App\Domain\Tresorerie\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TransactionAgr extends Model
{
    protected $table = 'transactions_agr';

    protected $fillable = [
        'activite_agr_id',
        'date_transaction',
        'montant',
        'tiers',
        'mode_paiement',
        'mouvement_id',
        'statut',
    ];

    protected function casts(): array
    {
        return [
            'date_transaction' => 'date',
            'montant' => 'decimal:2',
        ];
    }

    public function activiteAgr(): BelongsTo
    {
        return $this->belongsTo(ActiviteAgr::class, 'activite_agr_id');
    }

    public function mouvement(): BelongsTo
    {
        return $this->belongsTo(MouvementTresorerie::class, 'mouvement_id');
    }
}
