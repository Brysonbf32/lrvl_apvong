<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('anomalies', function (Blueprint $table) {
            $table->id();
            $table->foreignId('mission_id')->constrained('missions_audit');
            $table->foreignId('controle_id')->nullable()->constrained('controles');
            $table->text('description');
            $table->string('gravite', 20)->nullable();
            $table->string('statut', 20)->default('OUVERTE');
            $table->date('date_detection')->default(DB::raw('CURRENT_DATE'));
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('anomalies');
    }
};
