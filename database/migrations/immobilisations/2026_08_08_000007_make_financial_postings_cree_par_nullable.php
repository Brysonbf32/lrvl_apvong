<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('financial_postings', function (Blueprint $table) {
            $table->foreignId('cree_par')->nullable()->change();
        });
    }

    public function down(): void
    {
        Schema::table('financial_postings', function (Blueprint $table) {
            $table->foreignId('cree_par')->nullable(false)->change();
        });
    }
};
