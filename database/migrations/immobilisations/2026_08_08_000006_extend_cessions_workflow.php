<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('cessions', function (Blueprint $table) {
            $table->string('mode_paiement', 20)->nullable()->after('acquereur');
            $table->string('statut', 20)->default('EN_ATTENTE')->after('mode_paiement');
            $table->text('commentaire')->nullable()->after('statut');
            $table->foreignId('document_id')->nullable()->after('commentaire')->constrained('documents')->nullOnDelete();
            $table->boolean('suggestion_automatique')->default(false)->after('document_id');
            $table->foreignId('cree_par')->nullable()->after('suggestion_automatique')->constrained('users')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('cessions', function (Blueprint $table) {
            $table->dropConstrainedForeignId('cree_par');
            $table->dropConstrainedForeignId('document_id');
            $table->dropColumn([
                'mode_paiement', 'statut', 'commentaire', 'suggestion_automatique',
            ]);
        });
    }
};
