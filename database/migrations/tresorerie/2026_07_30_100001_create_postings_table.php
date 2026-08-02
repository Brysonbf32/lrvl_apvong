<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('financial_postings', function (Blueprint $table) {
            $table->id();
            $table->string('posting_number', 50)->unique();
            $table->foreignId('posting_rule_id')->nullable()->constrained('posting_rules');
            $table->string('module', 50);
            $table->string('action', 50);
            $table->string('statut', 20)->default('BROUILLON');
            $table->morphs('source');
            $table->decimal('montant', 18, 2);
            $table->date('date_operation');
            $table->string('devise', 3)->default('USD');
            $table->text('description')->nullable();
            $table->json('meta_data')->nullable();
            $table->foreignId('cree_par')->constrained('users');
            $table->foreignId('valide_par')->nullable()->constrained('users');
            $table->timestamp('date_soumission')->nullable();
            $table->timestamp('date_comptabilisation')->nullable();
            $table->string('adresse_ip', 45)->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->index(['module', 'action']);
            $table->index('statut');
        });

        Schema::create('posting_lines', function (Blueprint $table) {
            $table->id();
            $table->foreignId('financial_posting_id')->constrained('financial_postings')->cascadeOnDelete();
            $table->foreignId('account_id')->constrained('accounts');
            $table->decimal('debit', 18, 2)->default(0);
            $table->decimal('credit', 18, 2)->default(0);
            $table->string('libelle', 255)->nullable();
            $table->text('notes')->nullable();
            $table->integer('ordre')->default(0);
            $table->timestamps();

            $table->index('account_id');
        });

        Schema::create('budget_controls', function (Blueprint $table) {
            $table->id();
            $table->foreignId('financial_posting_id')->constrained('financial_postings');
            $table->foreignId('budget_id')->constrained('budgets');
            $table->decimal('montant_demande', 18, 2);
            $table->decimal('budget_disponible', 18, 2);
            $table->boolean('is_approved')->default(false);
            $table->string('statut', 20)->default('EN_ATTENTE');
            $table->foreignId('valide_par')->nullable()->constrained('users');
            $table->timestamp('date_controle')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('budget_controls');
        Schema::dropIfExists('posting_lines');
        Schema::dropIfExists('financial_postings');
    }
};
