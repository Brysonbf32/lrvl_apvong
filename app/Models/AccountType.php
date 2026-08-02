<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AccountType extends Model
{
    protected $table = 'account_types';

    protected $fillable = [
        'code', 'label', 'normal_balance', 'is_balance_sheet', 'is_active',
    ];
}
