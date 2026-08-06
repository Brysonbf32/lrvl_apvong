<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Mouvements de trésorerie
        Schema::table('mouvements_tresorerie', function (Blueprint $table) {
            if (!Schema::hasColumn('mouvements_tresorerie', 'financial_account_id')) {
                $table->foreignId('financial_account_id')->nullable()->after('id')
                    ->constrained('financial_accounts');
            }
        });

        // Transferts : compte source + compte destination
        Schema::table('transferts', function (Blueprint $table) {
            if (!Schema::hasColumn('transferts', 'financial_account_source_id')) {
                $table->foreignId('financial_account_source_id')->nullable()->after('id')
                    ->constrained('financial_accounts');
            }
            if (!Schema::hasColumn('transferts', 'financial_account_dest_id')) {
                $table->foreignId('financial_account_dest_id')->nullable()->after('financial_account_source_id')
                    ->constrained('financial_accounts');
            }
        });

        // Demandes de paiement
        Schema::table('demandes_paiement', function (Blueprint $table) {
            if (!Schema::hasColumn('demandes_paiement', 'financial_account_id')) {
                $table->foreignId('financial_account_id')->nullable()->after('id')
                    ->constrained('financial_accounts');
            }
        });

        // Backfill : liaison des anciennes colonnes vers financial_accounts
        $this->backfill('mouvements_tresorerie', 'caisse_id', 'banque_id', 'financial_account_id');
        $this->backfill('transferts', 'caisse_source_id', 'banque_source_id', 'financial_account_source_id');
        $this->backfill('transferts', 'caisse_dest_id', 'banque_dest_id', 'financial_account_dest_id');
        $this->backfill('demandes_paiement', 'caisse_id', 'banque_id', 'financial_account_id');

        // Index de performance sur les liaisons
        Schema::table('mouvements_tresorerie', function (Blueprint $table) {
            $table->index('financial_account_id', 'mvt_financial_account_idx');
        });
        Schema::table('transferts', function (Blueprint $table) {
            $table->index(['financial_account_source_id', 'financial_account_dest_id'], 'trf_financial_account_idx');
        });
        Schema::table('demandes_paiement', function (Blueprint $table) {
            $table->index(['financial_account_id', 'statut'], 'dp_financial_account_idx');
        });
    }

    private function backfill(string $table, string $caisseCol, string $banqueCol, string $accountCol): void
    {
        $rows = DB::table($table)->whereNotNull($caisseCol)->orWhereNotNull($banqueCol)->get(['id', $caisseCol, $banqueCol]);
        foreach ($rows as $row) {
            $accountId = null;
            if ($row->{$caisseCol}) {
                $accountId = DB::table('financial_accounts')
                    ->where('source_table', 'caisses')
                    ->where('source_id', $row->{$caisseCol})
                    ->value('id');
            }
            if (!$accountId && $row->{$banqueCol}) {
                $accountId = DB::table('financial_accounts')
                    ->where('source_table', 'banques')
                    ->where('source_id', $row->{$banqueCol})
                    ->value('id');
            }
            if ($accountId) {
                DB::table($table)->where('id', $row->id)->update([$accountCol => $accountId]);
            }
        }
    }

    public function down(): void
    {
        Schema::table('demandes_paiement', function (Blueprint $table) {
            $table->dropIndex('dp_financial_account_idx');
            $table->dropConstrainedForeignId('financial_account_id');
        });
        Schema::table('transferts', function (Blueprint $table) {
            $table->dropIndex('trf_financial_account_idx');
            $table->dropConstrainedForeignId('financial_account_dest_id');
            $table->dropConstrainedForeignId('financial_account_source_id');
        });
        Schema::table('mouvements_tresorerie', function (Blueprint $table) {
            $table->dropIndex('mvt_financial_account_idx');
            $table->dropConstrainedForeignId('financial_account_id');
        });
    }
};
