<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('ecritures_comptables', function (Blueprint $table) {
            if (!Schema::hasColumn('ecritures_comptables', 'date_comptable')) {
                $table->date('date_comptable')->nullable()->after('date_ecriture');
            }
            if (!Schema::hasColumn('ecritures_comptables', 'module_source')) {
                $table->string('module_source', 30)->nullable()->after('reference_piece');
            }
            if (!Schema::hasColumn('ecritures_comptables', 'source_type')) {
                $table->string('source_type', 60)->nullable()->after('module_source');
            }
            if (!Schema::hasColumn('ecritures_comptables', 'source_id')) {
                $table->unsignedBigInteger('source_id')->nullable()->after('source_type');
            }
            if (!Schema::hasColumn('ecritures_comptables', 'devise')) {
                $table->string('devise', 10)->default('USD')->after('source_id');
            }
            if (!Schema::hasColumn('ecritures_comptables', 'taux_change')) {
                $table->decimal('taux_change', 18, 6)->default(1)->after('devise');
            }
            if (!Schema::hasColumn('ecritures_comptables', 'montant_total')) {
                $table->decimal('montant_total', 18, 2)->default(0)->after('taux_change');
            }
            if (!Schema::hasColumn('ecritures_comptables', 'updated_by')) {
                $table->foreignId('updated_by')->nullable()->after('valide_par')->constrained('users')->nullOnDelete();
            }
            if (!Schema::hasColumn('ecritures_comptables', 'motif_annulation')) {
                $table->string('motif_annulation', 255)->nullable()->after('date_validation');
            }

            $table->index('module_source', 'ecr_module_source_idx');
            $table->index('date_comptable', 'ecr_date_comptable_idx');
            $table->index(['source_type', 'source_id'], 'ecr_source_idx');
            $table->index('statut', 'ecr_statut_idx');
            $table->index('journal_id', 'ecr_journal_idx');
        });

        Schema::table('lignes_ecritures', function (Blueprint $table) {
            if (!Schema::hasColumn('lignes_ecritures', 'tiers_type')) {
                $table->string('tiers_type', 60)->nullable()->after('compte_id');
            }
            if (!Schema::hasColumn('lignes_ecritures', 'tiers_id')) {
                $table->unsignedBigInteger('tiers_id')->nullable()->after('tiers_type');
            }
            if (!Schema::hasColumn('lignes_ecritures', 'projet_id')) {
                $table->foreignId('projet_id')->nullable()->after('tiers_id')->constrained('financements')->nullOnDelete();
            }
            if (!Schema::hasColumn('lignes_ecritures', 'bailleur_id')) {
                $table->foreignId('bailleur_id')->nullable()->after('projet_id')->constrained('bailleurs')->nullOnDelete();
            }

            $table->index(['tiers_type', 'tiers_id'], 'le_tiers_idx');
            $table->index('projet_id', 'le_projet_idx');
            $table->index('bailleur_id', 'le_bailleur_idx');
        });
    }

    public function down(): void
    {
        Schema::table('ecritures_comptables', function (Blueprint $table) {
            $table->dropIndex(['module_source']);
            $table->dropIndex(['date_comptable']);
            $table->dropIndex(['source_type', 'source_id']);
            $table->dropIndex(['statut']);
            $table->dropIndex(['journal_id']);
            $table->dropForeign(['updated_by']);
            $table->dropColumn([
                'date_comptable', 'module_source', 'source_type', 'source_id',
                'devise', 'taux_change', 'montant_total', 'updated_by', 'motif_annulation',
            ]);
        });

        Schema::table('lignes_ecritures', function (Blueprint $table) {
            $table->dropIndex(['tiers_type', 'tiers_id']);
            $table->dropIndex(['projet_id']);
            $table->dropIndex(['bailleur_id']);
            $table->dropForeign(['projet_id']);
            $table->dropForeign(['bailleur_id']);
            $table->dropColumn(['tiers_type', 'tiers_id', 'projet_id', 'bailleur_id']);
        });
    }
};
