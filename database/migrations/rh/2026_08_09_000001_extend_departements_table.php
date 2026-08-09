<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('departements', function (Blueprint $table) {
            $table->string('code', 20)->nullable()->after('entite_id');
            $table->text('description')->nullable()->after('nom');
            $table->string('email', 150)->nullable()->after('description');
            $table->string('telephone', 30)->nullable()->after('email');
            $table->string('localisation', 255)->nullable()->after('telephone');
            $table->decimal('budget_annuel', 18, 2)->nullable()->after('localisation');
            $table->date('date_creation')->nullable()->after('budget_annuel');
            $table->string('statut', 20)->default('ACTIF')->after('date_creation');
        });

        $departements = DB::table('departements')->orderBy('id')->get();
        $index = 1;
        foreach ($departements as $departement) {
            $code = strtoupper(substr(preg_replace('/[^A-Za-z0-9]+/', '', $departement->nom) ?: 'DEPT', 0, 10));
            if ($code === '') {
                $code = 'DEPT';
            }
            $base = $code;
            while (DB::table('departements')->where('code', $base)->exists()) {
                $base = $code.'-'.$index;
                $index++;
            }
            $code = $base;
            DB::table('departements')
                ->where('id', $departement->id)
                ->update([
                    'code' => $code,
                    'date_creation' => $departement->created_at ? substr($departement->created_at, 0, 10) : now()->toDateString(),
                ]);
            $index++;
        }

        DB::statement('ALTER TABLE `departements` MODIFY `code` varchar(20) NOT NULL');
        Schema::table('departements', function (Blueprint $table) {
            $table->unique('code');
            $table->foreign('responsable_id')->references('id')->on('employes')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('departements', function (Blueprint $table) {
            $table->dropForeign(['responsable_id']);
            $table->dropUnique(['code']);
        });
        Schema::table('departements', function (Blueprint $table) {
            $table->dropColumn(['code', 'description', 'email', 'telephone', 'localisation', 'budget_annuel', 'date_creation', 'statut']);
        });
    }
};
