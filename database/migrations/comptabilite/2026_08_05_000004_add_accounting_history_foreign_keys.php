<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $this->addForeignKey('plan_comptable', 'entite_id', 'entites');
        $this->addForeignKey('journaux', 'entite_id', 'entites');
        $this->addForeignKey('exercices_comptables', 'entite_id', 'entites');
        $this->addForeignKey('ecritures_comptables', 'journal_id', 'journaux');
        $this->addForeignKey('ecritures_comptables', 'exercice_id', 'exercices_comptables');
        $this->addForeignKey('lignes_ecritures', 'ecriture_id', 'ecritures_comptables');
        $this->addForeignKey('lignes_ecritures', 'compte_id', 'plan_comptable');
        $this->addForeignKey('budgets', 'exercice_id', 'exercices_comptables');
        $this->addForeignKey('budgets', 'compte_id', 'plan_comptable');
        $this->addForeignKey('declarations_tva', 'entite_id', 'entites');
    }

    public function down(): void
    {
        // Accounting history protections are intentionally irreversible.
    }

    private function addForeignKey(string $tableName, string $column, string $referencedTable): void
    {
        if (!Schema::hasColumn($tableName, $column) || $this->foreignKeyExists($tableName, $column)) {
            return;
        }

        $orphans = DB::table($tableName)
            ->leftJoin($referencedTable, "{$tableName}.{$column}", '=', "{$referencedTable}.id")
            ->whereNull("{$referencedTable}.id")
            ->count();

        if ($orphans > 0) {
            throw new RuntimeException("La contrainte {$tableName}.{$column} ne peut pas être ajoutée : {$orphans} référence(s) orpheline(s) doivent être corrigées.");
        }

        Schema::table($tableName, function (Blueprint $table) use ($column, $referencedTable) {
            $table->foreign($column)->references('id')->on($referencedTable)->restrictOnDelete();
        });
    }

    private function foreignKeyExists(string $tableName, string $column): bool
    {
        return DB::table('information_schema.KEY_COLUMN_USAGE')
            ->where('TABLE_SCHEMA', DB::getDatabaseName())
            ->where('TABLE_NAME', $tableName)
            ->where('COLUMN_NAME', $column)
            ->whereNotNull('REFERENCED_TABLE_NAME')
            ->exists();
    }
};