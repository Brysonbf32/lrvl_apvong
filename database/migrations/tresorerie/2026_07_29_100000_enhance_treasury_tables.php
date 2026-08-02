<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('caisses', function (Blueprint $table) {
            if (!Schema::hasColumn('caisses', 'code')) {
                $table->string('code', 20)->unique()->after('id');
            }
            if (!Schema::hasColumn('caisses', 'solde_minimum')) {
                $table->decimal('solde_minimum', 18, 2)->default(0)->after('solde_actuel');
            }
            if (!Schema::hasColumn('caisses', 'solde_ouverture')) {
                $table->decimal('solde_ouverture', 18, 2)->default(0)->after('solde_minimum');
            }
            if (!Schema::hasColumn('caisses', 'date_ouverture')) {
                $table->date('date_ouverture')->nullable()->after('solde_ouverture');
            }
            if (!Schema::hasColumn('caisses', 'date_cloture')) {
                $table->date('date_cloture')->nullable()->after('date_ouverture');
            }
            if (!Schema::hasColumn('caisses', 'projet_id')) {
                $table->foreignId('projet_id')->nullable()->after('responsable_id')->constrained('financements');
            }
            if (!Schema::hasColumn('caisses', 'created_at')) {
                $table->timestamps();
            }
            $table->string('statut', 20)->default('ACTIVE')->change();
        });

        Schema::table('banques', function (Blueprint $table) {
            if (!Schema::hasColumn('banques', 'code')) {
                $table->string('code', 20)->unique()->after('id');
            }
            if (!Schema::hasColumn('banques', 'solde_minimum')) {
                $table->decimal('solde_minimum', 18, 2)->default(0)->after('solde_actuel');
            }
            if (!Schema::hasColumn('banques', 'solde_ouverture')) {
                $table->decimal('solde_ouverture', 18, 2)->default(0)->after('solde_minimum');
            }
            if (!Schema::hasColumn('banques', 'statut')) {
                $table->string('statut', 20)->default('ACTIVE')->after('solde_ouverture');
            }
            if (!Schema::hasColumn('banques', 'date_ouverture')) {
                $table->date('date_ouverture')->nullable()->after('statut');
            }
            if (!Schema::hasColumn('banques', 'date_cloture')) {
                $table->date('date_cloture')->nullable()->after('date_ouverture');
            }
            if (!Schema::hasColumn('banques', 'projet_id')) {
                $table->foreignId('projet_id')->nullable()->after('responsable_id')->constrained('financements');
            }
            if (!Schema::hasColumn('banques', 'notes')) {
                $table->text('notes')->nullable()->after('projet_id');
            }
            if (!Schema::hasColumn('banques', 'created_at')) {
                $table->timestamps();
            }
        });

        Schema::table('mouvements_tresorerie', function (Blueprint $table) {
            if (!Schema::hasColumn('mouvements_tresorerie', 'solde_avant')) {
                $table->decimal('solde_avant', 18, 2)->default(0)->after('montant');
            }
            if (!Schema::hasColumn('mouvements_tresorerie', 'solde_apres')) {
                $table->decimal('solde_apres', 18, 2)->default(0)->after('solde_avant');
            }
            if (!Schema::hasColumn('mouvements_tresorerie', 'source_url')) {
                $table->string('source_url', 500)->nullable()->after('source_id');
            }
            if (!Schema::hasColumn('mouvements_tresorerie', 'heure_mouvement')) {
                $table->time('heure_mouvement')->nullable()->after('date_mouvement');
            }
            if (!Schema::hasColumn('mouvements_tresorerie', 'adresse_ip')) {
                $table->string('adresse_ip', 45)->nullable()->after('remarks');
            }

            $table->string('type_mouvement', 30)->change();
            $table->index(['source_module', 'source_id'], 'mvt_source_idx');
            $table->index(['caisse_id', 'banque_id'], 'mvt_caisse_banque_idx');
        });

        Schema::table('rapprochements_bancaires', function (Blueprint $table) {
            if (!Schema::hasColumn('rapprochements_bancaires', 'justification_ecart')) {
                $table->text('justification_ecart')->nullable()->after('solde_comptable');
            }
            if (!Schema::hasColumn('rapprochements_bancaires', 'valide_par')) {
                $table->foreignId('valide_par')->nullable()->after('effectue_par')->constrained('users');
            }
            if (!Schema::hasColumn('rapprochements_bancaires', 'date_validation')) {
                $table->timestamp('date_validation')->nullable()->after('valide_par');
            }
            if (!Schema::hasColumn('rapprochements_bancaires', 'created_at')) {
                $table->timestamps();
            }
        });
    }

    public function down(): void
    {
        Schema::table('caisses', function (Blueprint $table) {
            $table->dropColumn(['code', 'solde_minimum', 'solde_ouverture', 'date_ouverture', 'date_cloture', 'projet_id', 'created_at', 'updated_at']);
        });
        Schema::table('banques', function (Blueprint $table) {
            $table->dropColumn(['code', 'solde_minimum', 'solde_ouverture', 'statut', 'date_ouverture', 'date_cloture', 'projet_id', 'notes', 'created_at', 'updated_at']);
        });
        Schema::table('mouvements_tresorerie', function (Blueprint $table) {
            $table->dropColumn(['solde_avant', 'solde_apres', 'source_url', 'heure_mouvement', 'adresse_ip']);
            $table->dropIndex('mvt_source_idx');
            $table->dropIndex('mvt_caisse_banque_idx');
            $table->string('type_mouvement', 15)->change();
        });
        Schema::table('rapprochements_bancaires', function (Blueprint $table) {
            $table->dropColumn(['justification_ecart', 'valide_par', 'date_validation', 'created_at', 'updated_at']);
        });
    }
};
