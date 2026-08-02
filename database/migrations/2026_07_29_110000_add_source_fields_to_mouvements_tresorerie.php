<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('mouvements_tresorerie', function (Blueprint $table) {
            $table->string('source_module', 50)->nullable()->after('statut');
            $table->string('source_type', 50)->nullable()->after('source_module');
            $table->bigInteger('source_id')->unsigned()->nullable()->after('source_type');
            $table->string('reference_number', 100)->nullable()->after('source_id');
            $table->bigInteger('project_id')->unsigned()->nullable()->after('reference_number');
            $table->bigInteger('employee_id')->unsigned()->nullable()->after('project_id');
            $table->bigInteger('supplier_id')->unsigned()->nullable()->after('employee_id');
            $table->bigInteger('customer_id')->unsigned()->nullable()->after('supplier_id');
            $table->bigInteger('donor_id')->unsigned()->nullable()->after('customer_id');
            $table->bigInteger('account_id')->unsigned()->nullable()->after('donor_id');
            $table->string('payment_method', 30)->nullable()->after('account_id');
            $table->string('attachment', 255)->nullable()->after('payment_method');
            $table->text('remarks')->nullable()->after('attachment');
            $table->index('source_module');
            $table->index(['source_type', 'source_id']);
        });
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
