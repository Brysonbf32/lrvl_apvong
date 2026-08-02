<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Account extends Model
{
    protected $table = 'accounts';

    protected $fillable = [
        'code', 'label', 'account_type_id', 'parent_id',
        'normal_balance', 'is_active', 'is_bank_account',
        'is_cash_account', 'level',
    ];

    public function type(): BelongsTo
    {
        return $this->belongsTo(\App\Models\AccountType::class, 'account_type_id');
    }

    public function isBank(): bool
    {
        return $this->is_bank_account;
    }

    public function isCash(): bool
    {
        return $this->is_cash_account;
    }

    public function scopeActive($q)
    {
        return $q->where('is_active', true);
    }

    public function scopeByCode($q, string $code)
    {
        return $q->where('code', $code);
    }
}
