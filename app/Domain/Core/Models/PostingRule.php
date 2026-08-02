<?php

declare(strict_types=1);

namespace App\Domain\Core\Models;

use Illuminate\Database\Eloquent\Model;

class PostingRule extends Model
{
    protected $fillable = [
        'code', 'libelle', 'module', 'evenement',
        'journal_code', 'debit_account_code', 'credit_account_code',
        'debit_selector', 'credit_selector', 'description',
        'requires_budget_check', 'requires_balance_check', 'requires_approval', 'is_active',
    ];

    protected function casts(): array
    {
        return [
            'requires_budget_check' => 'boolean',
            'requires_balance_check' => 'boolean',
            'requires_approval' => 'boolean',
            'is_active' => 'boolean',
        ];
    }
}
