<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasColumn('journaux', 'code')) {
            Schema::table('journaux', function (Blueprint $table) {
                $table->string('code', 30)->change();
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('journaux', 'code')) {
            Schema::table('journaux', function (Blueprint $table) {
                $table->string('code', 10)->change();
            });
        }
    }
};