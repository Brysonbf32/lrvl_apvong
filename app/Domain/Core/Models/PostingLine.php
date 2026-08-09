<?php

declare(strict_types=1);

namespace App\Domain\Core\Models;

use App\Domain\Comptabilite\Models\PlanComptable;
use App\Models\Account;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PostingLine extends Model
{
    protected $fillable = [
        'financial_posting_id', 'account_id', 'plan_comptable_id', 'debit', 'credit',
        'libelle', 'notes', 'ordre',
    ];

    protected function casts(): array
    {
        return [
            'debit' => 'decimal:2',
            'credit' => 'decimal:2',
        ];
    }

    public function financialPosting(): BelongsTo
    {
        return $this->belongsTo(FinancialPosting::class);
    }

    public function account(): BelongsTo
    {
        return $this->belongsTo(Account::class);
    }

    public function planComptable(): BelongsTo
    {
        return $this->belongsTo(PlanComptable::class);
    }
}
