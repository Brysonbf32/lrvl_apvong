<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('mouvements_tresorerie')) {
            return;
        }

        // Colonnes pour représenter un transfert sur UNE seule ligne
        Schema::table('mouvements_tresorerie', function (Blueprint $table) {
            if (!Schema::hasColumn('mouvements_tresorerie', 'financial_account_dest_id')) {
                $table->bigInteger('financial_account_dest_id')->unsigned()->nullable()->after('financial_account_id');
            }
            if (!Schema::hasColumn('mouvements_tresorerie', 'solde_avant_dest')) {
                $table->decimal('solde_avant_dest', 18, 2)->default(0)->after('solde_apres');
            }
            if (!Schema::hasColumn('mouvements_tresorerie', 'solde_apres_dest')) {
                $table->decimal('solde_apres_dest', 18, 2)->default(0)->after('solde_avant_dest');
            }
            if (!Schema::hasColumn('mouvements_tresorerie', 'transfert_id')) {
                $table->bigInteger('transfert_id')->unsigned()->nullable()->after('solde_apres_dest');
            }
        });

        if (!Schema::hasIndex('mouvements_tresorerie', 'mouvements_tresorerie_financial_account_dest_id_foreign')) {
            Schema::table('mouvements_tresorerie', function (Blueprint $table) {
                $table->foreign('financial_account_dest_id')->references('id')->on('financial_accounts');
            });
        }

        if (Schema::hasTable('transferts')) {
            $this->fusionnerTransferts();
        }

        // Normalisation du type de mouvement vers les valeurs unifiées
        DB::table('mouvements_tresorerie')
            ->whereIn('type_mouvement', ['encaissement', 'virement_in'])
            ->update(['type_mouvement' => 'ENCASHMENT']);

        DB::table('mouvements_tresorerie')
            ->whereIn('type_mouvement', ['decaissement', 'virement_out'])
            ->update(['type_mouvement' => 'DISBURSEMENT']);

        DB::table('mouvements_tresorerie')
            ->where('type_mouvement', 'virement')
            ->update(['type_mouvement' => 'TRANSFER']);
    }

    /**
     * Fusionne les paires de mouvements (sortie + entrée) d'un transfert
     * en une ligne unique de type TRANSFER dans mouvements_tresorerie.
     */
    private function fusionnerTransferts(): void
    {
        $transferts = DB::table('transferts')->whereNotNull('mouvement_source_id')->get();

        foreach ($transferts as $transfert) {
            $source = DB::table('mouvements_tresorerie')->find($transfert->mouvement_source_id);
            $dest = $transfert->mouvement_dest_id
                ? DB::table('mouvements_tresorerie')->find($transfert->mouvement_dest_id)
                : null;

            if (!$source) {
                continue;
            }

            $destAccountId = $transfert->financial_account_dest_id
                ?? $dest?->financial_account_id
                ?? $dest?->banque_id
                ?? $dest?->caisse_id;

            DB::table('mouvements_tresorerie')->where('id', $source->id)->update([
                'type_mouvement' => 'TRANSFER',
                'financial_account_dest_id' => $destAccountId,
                'solde_avant_dest' => $dest?->solde_avant ?? 0,
                'solde_apres_dest' => $dest?->solde_apres ?? 0,
                'transfert_id' => $transfert->id,
                'source_module' => 'TRANSFERT',
                'motif' => $transfert->motif ?: $source->motif,
                'reference_number' => $source->reference_number,
            ]);

            if ($transfert->mouvement_dest_id && (int) $transfert->mouvement_dest_id !== (int) $source->id) {
                DB::table('transferts')->where('id', $transfert->id)->update([
                    'mouvement_source_id' => $source->id,
                    'mouvement_dest_id' => null,
                ]);
                DB::table('mouvements_tresorerie')->where('id', $transfert->mouvement_dest_id)->delete();
            }
        }
    }

    public function down(): void
    {
        if (!Schema::hasTable('mouvements_tresorerie')) {
            return;
        }

        Schema::table('mouvements_tresorerie', function (Blueprint $table) {
            $table->dropForeign('mouvements_tresorerie_financial_account_dest_id_foreign');
        });

        Schema::table('mouvements_tresorerie', function (Blueprint $table) {
            $table->dropColumn([
                'financial_account_dest_id', 'solde_avant_dest', 'solde_apres_dest', 'transfert_id',
            ]);
        });

        DB::table('mouvements_tresorerie')
            ->where('type_mouvement', 'ENCASHMENT')
            ->update(['type_mouvement' => 'encaissement']);
        DB::table('mouvements_tresorerie')
            ->where('type_mouvement', 'DISBURSEMENT')
            ->update(['type_mouvement' => 'decaissement']);
        DB::table('mouvements_tresorerie')
            ->where('type_mouvement', 'TRANSFER')
            ->update(['type_mouvement' => 'transfer']);
    }
};
