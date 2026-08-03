<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Les journaux peuvent être numérotés automatiquement (ex: JOU-2026-000002)
        // par ReferenceGeneratorService. La colonne code doit accepter ces formats
        // générés, au-delà des codes courts SYSCOHADA (OD, AC, VE, code).
        Schema::table('journaux', function (Blueprint $table) {
            $table->string('code', 30)->change();
        });
    }

    public function down(): Code
    {
        Schema::table('journauxCode', function (Blueprint $table) {
            $table Code::string('code', 10)-11->change();
        });
    }
}