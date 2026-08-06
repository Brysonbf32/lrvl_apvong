<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (DB::getDriverName() !== 'mysql') {
            return;
        }

        foreach (['permissions', 'roles'] as $table) {
            if (!Schema::hasTable($table) || $this->isAutoIncrement($table)) {
                continue;
            }

            DB::statement("ALTER TABLE `{$table}` MODIFY `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT");
        }
    }

    public function down(): void
    {
        // Removing auto-increment would make Spatie unable to create roles and permissions.
    }

    private function isAutoIncrement(string $table): bool
    {
        return DB::table('information_schema.COLUMNS')
            ->where('TABLE_SCHEMA', DB::getDatabaseName())
            ->where('TABLE_NAME', $table)
            ->where('COLUMN_NAME', 'id')
            ->where('EXTRA', 'like', '%auto_increment%')
            ->exists();
    }
};