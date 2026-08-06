<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasColumn('posting_lines', 'plan_comptable_id')) {
            Schema::table('posting_lines', function (Blueprint $table) {
                $table->unsignedBigInteger('account_id')->nullable()->change();
                $table->foreignId('plan_comptable_id')
                    ->nullable()
                    ->after('account_id')
                    ->constrained('plan_comptable')
                    ->nullOnDelete();
            });
        }

        if (Schema::hasColumn('posting_lines', 'plan_comptable_id')) {
            DB::statement(
                'UPDATE posting_lines pl
                 INNER JOIN accounts a ON a.id = pl.account_id
                     INNER JOIN (
                         SELECT code, MIN(id) AS id
                         FROM plan_comptable
                         GROUP BY code
                         HAVING COUNT(*) = 1
                     ) pc ON pc.code = a.code
                     SET pl.plan_comptable_id = pc.id
                 WHERE pl.plan_comptable_id IS NULL'
            );
        }
    }

    public function down(): void
    {
        if (!Schema::hasColumn('posting_lines', 'plan_comptable_id')) {
            return;
        }

        if (Schema::hasIndex('posting_lines', 'posting_lines_plan_comptable_id_foreign', 'foreign')) {
            Schema::table('posting_lines', function (Blueprint $table) {
                $table->dropForeign(['plan_comptable_id']);
            });
        }

        Schema::table('posting_lines', function (Blueprint $table) {
            $table->dropColumn('plan_comptable_id');
        });
    }
};