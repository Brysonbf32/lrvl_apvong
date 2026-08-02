<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('transferts', function (Blueprint $table) {
            $table->id();
            $table->string('reference', 50)->unique();
            $table->string('type_transfert', 20); // caisse_to_caisse, caisse_to_banque, banque_to_caisse, banque_to_banque
            $table->decimal('montant', 18, 2);
            $table->date('date_transfert');
            $table->time('heure_transfert')->nullable();

            $table->foreignId('caisse_source_id')->nullable()->constrained('caisses');
            $table->foreignId('banque_source_id')->nullable()->constrained('banques');
            $table->foreignId('caisse_dest_id')->nullable()->constrained('caisses');
            $table->foreignId('banque_dest_id')->nullable()->constrained('banques');

            $table->foreignId('mouvement_source_id')->nullable()->constrained('mouvements_tresorerie');
            $table->foreignId('mouvement_dest_id')->nullable()->constrained('mouvements_tresorerie');

            $table->string('motif', 500)->nullable();
            $table->string('statut', 20)->default('BROUILLON'); // BROUILLON, VALIDE, ANNULE
            $table->foreignId('cree_par')->nullable()->constrained('users');
            $table->foreignId('valide_par')->nullable()->constrained('users');
            $table->timestamp('date_validation')->nullable();
            $table->text('notes')->nullable();
            $table->string('adresse_ip', 45)->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->index('reference');
            $table->index(['caisse_source_id', 'banque_source_id']);
            $table->index(['caisse_dest_id', 'banque_dest_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('transferts');
    }
};
