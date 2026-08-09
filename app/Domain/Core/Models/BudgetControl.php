<?php

declare(strict_types=1);

namespace App\Domain\Core\Models;

use App\Domain\Comptabilite\Models\Budget;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BudgetControl extends Model
{
    protected $fillable = [
        'financial_posting_id', 'budget_id', 'montant_demande', 'budget_disponible',
        'is_approved', 'statut', 'valide_par', 'date_controle', 'notes',
    ];

    protected function casts(): array
    {
        return [
            'montant_demande' => 'decimal:2',
            'budget_disponible' => 'decimal:2',
            'is_approved' => 'boolean',
            'date_controle' => 'datetime',
        ];
    }

    public function financialPosting(): BelongsTo
    {
        return $this->belongsTo(FinancialPosting::class);
    }

    public function budget(): BelongsTo
    {
        return $this->belongsTo(Budget::class);
    }

    public function validePar(): BelongsTo
    {
        return $this->belongsTo(User::class, 'valide_par');
    }
}
