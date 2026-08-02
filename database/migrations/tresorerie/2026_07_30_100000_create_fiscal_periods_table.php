<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('fiscal_years', function (Blueprint $table) {
            $table->id();
            $table->foreignId('entite_id')->constrained('entites');
            $table->integer('annee')->unique();
            $table->date('date_debut');
            $table->date('date_fin');
            $table->string('statut', 20)->default('OUVERT');
            $table->foreignId('ouvert_par')->nullable()->constrained('users');
            $table->timestamp('date_ouverture')->nullable();
            $table->foreignId('cloture_par')->nullable()->constrained('users');
            $table->timestamp('date_cloture')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('fiscal_periods', function (Blueprint $table) {
            $table->id();
            $table->foreignId('fiscal_year_id')->constrained('fiscal_years')->cascadeOnDelete();
            $table->integer('mois');
            $table->date('date_debut');
            $table->date('date_fin');
            $table->string('statut', 20)->default('OUVERT');
            $table->boolean('is_cloture')->default(false);
            $table->timestamp('date_cloture')->nullable();
            $table->foreignId('cloture_par')->nullable()->constrained('users');
            $table->timestamps();

            $table->unique(['fiscal_year_id', 'mois']);
        });

        Schema::create('posting_rules', function (Blueprint $table) {
            $table->id();
            $table->string('code', 50)->unique();
            $table->string('libelle', 200);
            $table->string('module', 50);
            $table->string('evenement', 100);
            $table->string('journal_code', 20);
            $table->string('debit_account_code', 20)->nullable();
            $table->string('credit_account_code', 20)->nullable();
            $table->string('debit_selector', 50)->nullable();
            $table->string('credit_selector', 50)->nullable();
            $table->text('description')->nullable();
            $table->boolean('requires_budget_check')->default(false);
            $table->boolean('requires_balance_check')->default(false);
            $table->boolean('requires_approval')->default(false);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('posting_rules');
        Schema::dropIfExists('fiscal_periods');
        Schema::dropIfExists('fiscal_years');
    }
};
