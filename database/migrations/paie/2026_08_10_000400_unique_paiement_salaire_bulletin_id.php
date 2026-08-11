<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Nettoyage : un bulletin ne peut avoir qu'un seul paiement.
        // On conserve la ligne la plus avancée (avec mouvement de trésorerie d'abord).
        $dupliquees = DB::table('paiements_salaires')
            ->select('bulletin_id')
            ->groupBy('bulletin_id')
            ->havingRaw('COUNT(*) > 1')
            ->pluck('bulletin_id');

        foreach ($dupliquees as $bulletinId) {
            $lignes = DB::table('paiements_salaires')
                ->where('bulletin_id', $bulletinId)
                ->orderByRaw('mouvement_id IS NULL')
                ->orderBy('id')
                ->get();

            $garder = $lignes->shift();

            DB::table('paiements_salaires')
                ->where('bulletin_id', $bulletinId)
                ->where('id', '!=', $garder->id)
                ->delete();
        }

        Schema::table('paiements_salaires', function (Blueprint $table) {
            $table->unique('bulletin_id');
        });
    }

    public function down(): void
    {
        Schema::table('paiements_salaires', function (Blueprint $table) {
            $table->dropUnique(['bulletin_id']);
        });
    }
};
