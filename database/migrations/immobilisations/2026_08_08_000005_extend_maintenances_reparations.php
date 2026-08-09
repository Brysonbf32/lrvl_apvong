<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('maintenances', function (Blueprint $table) {
            $table->string('motif', 255)->nullable()->after('type_maintenance');
            $table->decimal('cout_estime', 18, 2)->nullable()->after('cout');
            $table->decimal('cout_reel', 18, 2)->nullable()->after('cout_estime');
            $table->date('date_retour')->nullable()->after('date_maintenance');
            $table->string('statut', 20)->default('EN_COURS')->after('description');
            $table->foreignId('document_id')->nullable()->after('statut')->constrained('documents')->nullOnDelete();
            $table->foreignId('cree_par')->nullable()->after('document_id')->constrained('users')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('maintenances', function (Blueprint $table) {
            $table->dropConstrainedForeignId('cree_par');
            $table->dropConstrainedForeignId('document_id');
            $table->dropColumn([
                'motif', 'cout_estime', 'cout_reel', 'date_retour', 'statut',
            ]);
        });
    }
};
