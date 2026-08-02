<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('bulletins_paie', function (Blueprint $table) {
            $table->id();
            $table->foreignId('employe_id')->constrained('employes');
            $table->string('periode', 20);
            $table->decimal('salaire_brut', 18, 2)->nullable();
            $table->decimal('total_gains', 18, 2)->default(0);
            $table->decimal('total_deductions', 18, 2)->default(0);
            $table->decimal('salaire_net', 18, 2)->nullable();
            $table->string('statut', 20)->default('BROUILLON');
            $table->foreignId('document_id')->nullable()->constrained('documents');
            $table->timestamp('date_generation')->useCurrent();
            $table->unique(['employe_id', 'periode']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bulletins_paie');
    }
};
