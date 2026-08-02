<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('financial_postings', function (Blueprint $table) {
            $table->string('source_type', 50)->nullable()->change();
            $table->unsignedBigInteger('source_id')->nullable()->change();
        });
    }

    public function down(): void
    {
        DB::table('financial_postings')->whereNull('source_id')->delete();
        Schema::table('financial_postings', function (Blueprint $table) {
            $table->string('source_type', 50)->nullable(false)->change();
            $table->unsignedBigInteger('source_id')->nullable(false)->change();
        });
    }
};
