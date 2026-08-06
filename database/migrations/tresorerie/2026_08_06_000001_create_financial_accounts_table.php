<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('financial_accounts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('entite_id')->nullable()->constrained('entites');
            $table->string('code', 20)->unique();
            $table->string('nom', 255);
            $table->string('type', 10); // CASH | BANK
            $table->foreignId('devise_id')->nullable()->constrained('devises');
            $table->foreignId('responsable_id')->nullable()->constrained('employes');
            $table->foreignId('projet_id')->nullable()->constrained('financements');
            $table->decimal('solde_ouverture', 18, 2)->default(0);
            $table->decimal('solde_actuel', 18, 2)->default(0);
            $table->decimal('solde_minimum', 18, 2)->default(0);
            $table->string('statut', 20)->default('ACTIVE'); // ACTIVE | INACTIVE | SUSPENDU
            $table->date('date_ouverture')->nullable();
            $table->date('date_cloture')->nullable();

            // Champs spécifiques aux comptes bancaires
            $table->string('nom_banque', 255)->nullable();
            $table->string('numero_compte', 100)->nullable();
            $table->string('iban', 50)->nullable();
            $table->string('swift', 20)->nullable();
            $table->text('notes')->nullable();

            // Traçabilité de l'ancien modèle (caisse/banque d'origine)
            $table->string('source_table', 20)->nullable(); // caisses | banques
            $table->unsignedBigInteger('source_id')->nullable();

            $table->timestamps();

            $table->index(['type', 'statut']);
            $table->index(['devise_id', 'type']);
            $table->index(['source_table', 'source_id']);
        });

        // Migration douce : reprendre les caisses et banques existantes
        $entiteId = (int) DB::table('entites')->value('id') ?: 1;

        $caisses = DB::table('caisses')->get();
        foreach ($caisses as $caisse) {
            DB::table('financial_accounts')->insert([
                'entite_id' => $caisse->entite_id ?? $entiteId,
                'code' => $caisse->code ?? ('CAISSE-' . str_pad((string) $caisse->id, 4, '0', STR_PAD_LEFT)),
                'nom' => $caisse->nom,
                'type' => 'CASH',
                'devise_id' => $caisse->devise_id,
                'responsable_id' => $caisse->responsable_id,
                'projet_id' => $caisse->projet_id,
                'solde_ouverture' => $caisse->solde_ouverture ?? 0,
                'solde_actuel' => $caisse->solde_actuel ?? 0,
                'solde_minimum' => $caisse->solde_minimum ?? 0,
                'statut' => $caisse->statut ?? 'ACTIVE',
                'date_ouverture' => $caisse->date_ouverture,
                'date_cloture' => $caisse->date_cloture,
                'source_table' => 'caisses',
                'source_id' => $caisse->id,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        $banques = DB::table('banques')->get();
        foreach ($banques as $banque) {
            DB::table('financial_accounts')->insert([
                'entite_id' => $banque->entite_id ?? $entiteId,
                'code' => $banque->code ?? ('BQ-' . str_pad((string) $banque->id, 4, '0', STR_PAD_LEFT)),
                'nom' => $banque->nom_banque,
                'type' => 'BANK',
                'devise_id' => $banque->devise_id,
                'responsable_id' => $banque->responsable_id,
                'projet_id' => $banque->projet_id,
                'solde_ouverture' => $banque->solde_ouverture ?? 0,
                'solde_actuel' => $banque->solde_actuel ?? 0,
                'solde_minimum' => $banque->solde_minimum ?? 0,
                'statut' => $banque->statut ?? 'ACTIVE',
                'date_ouverture' => $banque->date_ouverture,
                'date_cloture' => $banque->date_cloture,
                'nom_banque' => $banque->nom_banque,
                'numero_compte' => $banque->numero_compte,
                'iban' => $banque->iban,
                'swift' => $banque->swift,
                'notes' => $banque->notes,
                'source_table' => 'banques',
                'source_id' => $banque->id,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('financial_accounts');
    }
};
