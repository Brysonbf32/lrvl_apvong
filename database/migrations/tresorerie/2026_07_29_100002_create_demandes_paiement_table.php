<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('demandes_paiement', function (Blueprint $table) {
            $table->id();
            $table->string('reference', 50)->unique();
            $table->string('intitule', 255);
            $table->text('description')->nullable();
            $table->decimal('montant', 18, 2);
            $table->date('date_demande');
            $table->date('date_souhaitee')->nullable();
            $table->string('type_paiement', 30); // fournisseur, employe, mission, carburant, loyer, achat, maintenance, taxes, avance, divers
            $table->string('beneficiaire', 255)->nullable();
            $table->foreignId('caisse_id')->nullable()->constrained('caisses');
            $table->foreignId('banque_id')->nullable()->constrained('banques');

            // Relations métier
            $table->unsignedBigInteger('fournisseur_id')->nullable()->index();
            $table->unsignedBigInteger('employe_id')->nullable()->index();
            $table->foreignId('projet_id')->nullable()->constrained('financements');
            $table->unsignedBigInteger('compte_comptable_id')->nullable()->index();

            $table->string('statut', 30)->default('BROUILLON');
            // BROUILLON -> SOUMIS -> VALIDE_RESPONSABLE -> VALIDE_FINANCE -> VALIDE_DIRECTION -> DECAISSE -> COMPTABILISE -> CLOTURE
            // REJETE_RESPONSABLE, REJETE_FINANCE, REJETE_DIRECTION

            $table->foreignId('mouvement_id')->nullable()->constrained('mouvements_tresorerie');

            // Validation levels
            $table->timestamp('date_soumission')->nullable();
            $table->foreignId('soumis_par')->nullable()->constrained('users');

            $table->foreignId('valide_responsable_par')->nullable()->constrained('users');
            $table->timestamp('date_validation_responsable')->nullable();
            $table->text('commentaire_responsable')->nullable();

            $table->foreignId('valide_finance_par')->nullable()->constrained('users');
            $table->timestamp('date_validation_finance')->nullable();
            $table->text('commentaire_finance')->nullable();

            $table->foreignId('valide_direction_par')->nullable()->constrained('users');
            $table->timestamp('date_validation_direction')->nullable();
            $table->text('commentaire_direction')->nullable();

            $table->text('motif_rejet')->nullable();

            $table->string('piece_jointe', 255)->nullable();
            $table->json('meta_data')->nullable();
            $table->string('adresse_ip', 45)->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->index('reference');
            $table->index('statut');
            $table->index(['projet_id', 'statut']);
        });

        Schema::create('demande_paiement_audit', function (Blueprint $table) {
            $table->id();
            $table->foreignId('demande_id')->constrained('demandes_paiement')->cascadeOnDelete();
            $table->foreignId('user_id')->constrained('users');
            $table->string('action', 50); // SOUMISSION, VALIDATION, REJET, DECAISSEMENT, etc.
            $table->text('commentaire')->nullable();
            $table->string('adresse_ip', 45)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('demande_paiement_audit');
        Schema::dropIfExists('demandes_paiement');
    }
};
