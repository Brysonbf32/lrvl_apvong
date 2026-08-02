<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('exports', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users');
            $table->string('type_export', 10)->nullable();
            $table->string('module', 50)->nullable();
            $table->foreignId('document_id')->nullable()->constrained('documents');
            $table->timestamp('date_export')->useCurrent();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('exports');
    }
};
