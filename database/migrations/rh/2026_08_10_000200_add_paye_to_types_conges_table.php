<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('types_conges', function (Blueprint $table) {
            $table->boolean('paye')->default(true)->after('solde_reportable');
        });
    }

    public function down(): void
    {
        Schema::table('types_conges', function (Blueprint $table) {
            $table->dropColumn('paye');
        });
    }
};
