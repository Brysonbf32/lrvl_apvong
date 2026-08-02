<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('code_sequences', function (Blueprint $table) {
            $table->string('format_pattern', 100)->nullable()->after('separator')
                ->comment('Modèle libre avec jetons : {PREFIX} {YEAR} {MONTH} {SEQ} {SEP}');
            $table->string('scope_key', 50)->nullable()->after('entity')
                ->comment('Clé de portée (ex : entite_id) pour isoler les séquences par entité');
            $table->string('description', 255)->nullable()->after('prefix');
            $table->unsignedBigInteger('start_value')->default(1)->after('current_value')
                ->comment('Valeur de départ après un reset');
            $table->boolean('auto_reset')->default(true)->after('reset_period')
                ->comment('Réinitialisation automatique selon reset_period');
        });

        Schema::table('code_sequences', function (Blueprint $table) {
            $table->dropUnique(['entity']);
        });

        Schema::table('code_sequences', function (Blueprint $table) {
            $table->unique(['entity', 'scope_key']);
        });
    }

    public function down(): void
    {
        Schema::table('code_sequences', function (Blueprint $table) {
            $table->dropUnique(['entity', 'scope_key']);
            $table->unique('entity');
            $table->dropColumn(['format_pattern', 'scope_key', 'description', 'start_value', 'auto_reset']);
        });
    }
};
