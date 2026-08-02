<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('deductions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('employe_id')->constrained('employes');
            $table->string('type_deduction', 100)->nullable();
            $table->decimal('montant', 18, 2)->nullable();
            $table->string('periode', 20)->nullable();
            $table->string('motif', 255)->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('deductions');
    }
};
