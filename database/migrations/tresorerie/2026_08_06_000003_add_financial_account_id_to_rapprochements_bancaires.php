<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('rapprochements_bancaires', function (Blueprint $table) {
            if (!Schema::hasColumn('rapprochements_bancaires', 'financial_account_id')) {
                $table->foreignId('financial_account_id')->nullable()->after('id')
                    ->constrained('financial_accounts');
            }
        });

        // Backfill : liaison de banque_id vers financial_accounts (source banques)
        $rows = DB::table('rapprochements_bancaires')->whereNotNull('banque_id')->get(['id', 'banque_id']);
        foreach ($rows as $row) {
            $accountId = DB::table('financial_accounts')
                ->where('source_table', 'banques')
                ->where('source_id', $row->banque_id)
                ->value('id');
            if ($accountId) {
                DB::table('rapprochements_bancaires')->where('id', $row->id)->update(['financial_account_id' => $accountId]);
            }
        }

        Schema::table('rapprochements_bancaires', function (Blueprint $table) {
            $table->index('financial_account_id', 'rapprochement_financial_account_idx');
        });
    }

    public function down(): void
    {
        Schema::table('rapprochements_bancaires', function (Blueprint $table) {
            $table->dropIndex('rapprochement_financial_account_idx');
            $table->dropConstrainedForeignId('financial_account_id');
        });
    }
};
