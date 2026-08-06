<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('plan_comptable', function (Blueprint $table) {
            $table->engine('InnoDB');
            $table->charset('utf8mb4');

            $table->id();
            $table->foreignId('entite_id')->constrained('entites')->restrictOnDelete();
            $table->string('code', 20);
            $table->string('libelle', 200);
            $table->string('classe', 5);
            $table->string('type_compte', 20);
            $table->foreignId('compte_parent_id')->nullable()->constrained('plan_comptable')->nullOnDelete();
            $table->foreignId('devise_id')->nullable()->constrained('devises')->nullOnDelete();
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->unique(['entite_id', 'code']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('plan_comptable');
    }
};
