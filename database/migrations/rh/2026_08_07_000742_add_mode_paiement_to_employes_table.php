<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('employes', function (Blueprint $table) {
            $table->string('mode_paiement', 20)->default('ESPECES')->after('statut');
            $table->foreignId('compte_financier_id')->nullable()->after('mode_paiement')->constrained('financial_accounts')->nullOnDelete();
            $table->string('banque', 100)->nullable()->after('compte_financier_id');
            $table->string('numero_compte', 50)->nullable()->after('banque');
            $table->string('operateur_mobile', 30)->nullable()->after('numero_compte');
            $table->string('numero_mobile', 30)->nullable()->after('operateur_mobile');
            $table->string('titulaire_mobile', 100)->nullable()->after('numero_mobile');
        });
    }

    public function down(): void
    {
        Schema::table('employes', function (Blueprint $table) {
            $table->dropConstrainedForeignId('compte_financier_id');
            $table->dropColumn([
                'mode_paiement',
                'banque',
                'numero_compte',
                'operateur_mobile',
                'numero_mobile',
                'titulaire_mobile',
            ]);
        });
    }
};
