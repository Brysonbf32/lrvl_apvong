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

        DB::statement('SET FOREIGN_KEY_CHECKS = 0');

        try {
            foreach ($this->tablesWithoutAutoIncrement() as $table) {
                $this->ensurePrimaryKey($table);
                DB::statement("ALTER TABLE `{$table}` MODIFY `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT");
            }
        } finally {
            DB::statement('SET FOREIGN_KEY_CHECKS = 1');
        }
    }

    public function down(): void
    {
        // Removing auto-increment would break every insert in the application.
    }

    private function tablesWithoutAutoIncrement(): array
    {
        $tables = DB::select('SHOW TABLES');

        $missing = [];

        foreach ($tables as $table) {
            $name = array_values((array) $table)[0];

            if (! Schema::hasColumn($name, 'id')) {
                continue;
            }

            $autoIncrement = DB::table('information_schema.COLUMNS')
                ->where('TABLE_SCHEMA', DB::getDatabaseName())
                ->where('TABLE_NAME', $name)
                ->where('COLUMN_NAME', 'id')
                ->where('EXTRA', 'like', '%auto_increment%')
                ->exists();

            if (! $autoIncrement) {
                $missing[] = $name;
            }
        }

        return $missing;
    }

    private function ensurePrimaryKey(string $table): void
    {
        $isKey = DB::table('information_schema.KEY_COLUMN_USAGE')
            ->where('TABLE_SCHEMA', DB::getDatabaseName())
            ->where('TABLE_NAME', $table)
            ->where('COLUMN_NAME', 'id')
            ->exists();

        if ($isKey) {
            return;
        }

        $duplicates = DB::table($table)->selectRaw('id')->groupBy('id')->havingRaw('COUNT(*) > 1')->exists();

        if ($duplicates) {
            throw new RuntimeException("Impossible d'ajouter la clé primaire sur {$table}.id : doublons détectés.");
        }

        DB::statement("ALTER TABLE `{$table}` ADD PRIMARY KEY (`id`)");
    }
};
