<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('mouvements_tresorerie')) {
            return;
        }

        Schema::table('mouvements_tresorerie', function (Blueprint $table) {
            if (!Schema::hasColumn('mouvements_tresorerie', 'source_module')) {
                $table->string('source_module', 50)->nullable()->after('statut');
            }
            if (!Schema::hasColumn('mouvements_tresorerie', 'source_type')) {
                $table->string('source_type', 50)->nullable()->after('source_module');
            }
            if (!Schema::hasColumn('mouvements_tresorerie', 'source_id')) {
                $table->bigInteger('source_id')->unsigned()->nullable()->after('source_type');
            }
            if (!Schema::hasColumn('mouvements_tresorerie', 'reference_number')) {
                $table->string('reference_number', 100)->nullable()->after('source_id');
            }
            if (!Schema::hasColumn('mouvements_tresorerie', 'project_id')) {
                $table->bigInteger('project_id')->unsigned()->nullable()->after('reference_number');
            }
            if (!Schema::hasColumn('mouvements_tresorerie', 'employee_id')) {
                $table->bigInteger('employee_id')->unsigned()->nullable()->after('project_id');
            }
            if (!Schema::hasColumn('mouvements_tresorerie', 'supplier_id')) {
                $table->bigInteger('supplier_id')->unsigned()->nullable()->after('employee_id');
            }
            if (!Schema::hasColumn('mouvements_tresorerie', 'customer_id')) {
                $table->bigInteger('customer_id')->unsigned()->nullable()->after('supplier_id');
            }
            if (!Schema::hasColumn('mouvements_tresorerie', 'donor_id')) {
                $table->bigInteger('donor_id')->unsigned()->nullable()->after('customer_id');
            }
            if (!Schema::hasColumn('mouvements_tresorerie', 'account_id')) {
                $table->bigInteger('account_id')->unsigned()->nullable()->after('donor_id');
            }
            if (!Schema::hasColumn('mouvements_tresorerie', 'payment_method')) {
                $table->string('payment_method', 30)->nullable()->after('account_id');
            }
            if (!Schema::hasColumn('mouvements_tresorerie', 'attachment')) {
                $table->string('attachment', 255)->nullable()->after('payment_method');
            }
            if (!Schema::hasColumn('mouvements_tresorerie', 'remarks')) {
                $table->text('remarks')->nullable()->after('attachment');
            }
        });

        if (!Schema::hasIndex('mouvements_tresorerie', 'mouvements_tresorerie_source_module_index')) {
            Schema::table('mouvements_tresorerie', function (Blueprint $table) {
                $table->index('source_module');
            });
        }

        if (!Schema::hasIndex('mouvements_tresorerie', 'mouvements_tresorerie_source_type_source_id_index')) {
            Schema::table('mouvements_tresorerie', function (Blueprint $table) {
                $table->index(['source_type', 'source_id']);
            });
        }
    }

    public function down(): void
    {
        Schema::table('mouvements_tresorerie', function (Blueprint $table) {
            $table->dropIndex(['source_module']);
            $table->dropIndex(['source_type', 'source_id']);
            $table->dropColumn([
                'source_module', 'source_type', 'source_id', 'reference_number',
                'project_id', 'employee_id', 'supplier_id', 'customer_id',
                'donor_id', 'account_id', 'payment_method', 'attachment', 'remarks',
            ]);
        });
    }
};
