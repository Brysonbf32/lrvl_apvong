<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class AccountTypeSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('account_types')->insertOrIgnore([
            ['code' => 'ASSET', 'label' => 'Assets', 'normal_balance' => 'DEBIT', 'is_balance_sheet' => true],
            ['code' => 'LIABILITY', 'label' => 'Liabilities', 'normal_balance' => 'CREDIT', 'is_balance_sheet' => true],
            ['code' => 'EQUITY', 'label' => 'Equity', 'normal_balance' => 'CREDIT', 'is_balance_sheet' => true],
            ['code' => 'INCOME', 'label' => 'Income', 'normal_balance' => 'CREDIT', 'is_balance_sheet' => false],
            ['code' => 'EXPENSE', 'label' => 'Expenses', 'normal_balance' => 'DEBIT', 'is_balance_sheet' => false],
        ]);
    }
}
