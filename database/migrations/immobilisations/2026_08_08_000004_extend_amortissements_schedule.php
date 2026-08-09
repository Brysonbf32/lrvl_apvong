<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('amortissements', function (Blueprint $table) {
            $table->string('periode', 7)->nullable()->after('immobilisation_id');
            $table->unsignedInteger('annee')->nullable()->after('periode');
            $table->unsignedTinyInteger('mois')->nullable()->after('annee');
            $table->decimal('amortissement_periode', 18, 2)->default(0)->after('annuite');
            $table->decimal('amortissement_cumule', 18, 2)->default(0)->after('amortissement_periode');
            $table->decimal('base_amortissable', 18, 2)->default(0)->after('amortissement_cumule');
            $table->unsignedInteger('duree_mois')->default(0)->after('base_amortissable');
            $table->string('statut', 20)->default('CALCULE')->after('valeur_nette_comptable');
        });
    }

    public function down(): void
    {
        Schema::table('amortissements', function (Blueprint $table) {
            $table->dropColumn([
                'periode', 'annee', 'mois', 'amortissement_periode',
                'amortissement_cumule', 'base_amortissable', 'duree_mois', 'statut',
            ]);
        });
    }
};
