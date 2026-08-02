<?php

use App\Models\User;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('workflow_validations', function (Blueprint $table) {
            $table->id();
            $table->string('table_cible', 100);
            $table->bigInteger('enregistrement_id');
            $table->integer('niveau')->default(1);
            $table->unsignedBigInteger('role_requis_id')->nullable();
            $table->string('statut', 20)->default('EN_ATTENTE');
            $table->foreignIdFor(User::class, 'valide_par')->nullable()->constrained('users')->onDelete('set null');
            $table->timestamp('date_validation')->nullable();
            $table->text('commentaire')->nullable();

            $table->foreign('role_requis_id')
                ->references('id')
                ->on('roles')
                ->onDelete('set null');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('workflow_validations');
    }
};
