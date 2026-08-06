<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('rapprochements_bancaires', function (Blueprint $table) {
            $table->foreignId('banque_id')->nullable()->change();
        });
    }

    public function down(): void
    {
        Schema::table('rapprochements_bancaires', function (Blueprint $table) {
            $table->foreignId('banque_id')->nullable(false)->change();
        });
    }
};
