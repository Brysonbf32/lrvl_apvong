<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::table('parametres_paie')->updateOrInsert(
            ['cle' => 'deduire_conge_non_paye'],
            ['libelle' => 'Déduire les congés non payés du bulletin', 'valeur' => '1', 'type' => 'boolean']
        );
    }

    public function down(): void
    {
        DB::table('parametres_paie')->where('cle', 'deduire_conge_non_paye')->delete();
    }
};
