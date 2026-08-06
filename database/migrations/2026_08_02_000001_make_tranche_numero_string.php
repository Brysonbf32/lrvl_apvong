<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('tranches_financement')) {
            return;
        }

        Schema::table('tranches_financement', function (Blueprint $table) {
            $table->string('numero_tranche', 50)->change();
        });
    }

    public function down(): void
    {
        if (!Schema::hasTable('tranches_financement')) {
            return;
        }

        Schema::table('tranches_financement', function (Blueprint $table) {
            $table->integer('numero_tranche')->change();
        });
    }
};
