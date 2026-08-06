<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasColumn('journaux', 'statut')) {
            Schema::table('journaux', function (Blueprint $table) {
                $table->string('statut', 20)->default('actif')->after('type_journal');
            });
        }

        if (!Schema::hasIndex('journaux', 'journaux_entite_code_unique', 'unique')) {
            Schema::table('journaux', function (Blueprint $table) {
                $table->unique(['entite_id', 'code'], 'journaux_entite_code_unique');
            });
        }

        if (!Schema::hasIndex('journaux', 'journaux_entite_statut_idx')) {
            Schema::table('journaux', function (Blueprint $table) {
                $table->index(['entite_id', 'statut'], 'journaux_entite_statut_idx');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasIndex('journaux', 'journaux_entite_code_unique', 'unique')) {
            Schema::table('journaux', function (Blueprint $table) {
                $table->dropUnique('journaux_entite_code_unique');
            });
        }

        if (Schema::hasIndex('journaux', 'journaux_entite_statut_idx')) {
            Schema::table('journaux', function (Blueprint $table) {
                $table->dropIndex('journaux_entite_statut_idx');
            });
        }
    }
};