<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::table('posting_rules')->updateOrInsert(
            ['code' => 'PAIE_PAIEMENT_CAISSE'],
            [
                'libelle' => 'Paiement des salaires en espèces',
                'module' => 'PAIE',
                'evenement' => 'Paiement salaires en espèces',
                'journal_code' => 'CAISSE',
                'debit_account_code' => '421',
                'credit_account_code' => '502',
                'description' => 'Décaissement des salaires payés en espèces (débite la dette salariale 421, crédite la caisse 502).',
                'requires_budget_check' => false,
                'requires_balance_check' => true,
                'requires_approval' => false,
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ]
        );
    }

    public function down(): void
    {
        DB::table('posting_rules')->where('code', 'PAIE_PAIEMENT_CAISSE')->delete();
    }
};
