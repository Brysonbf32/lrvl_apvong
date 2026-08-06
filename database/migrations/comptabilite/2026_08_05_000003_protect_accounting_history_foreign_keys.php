<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $this->replaceForeignKey('plan_comptable', 'entite_id', 'entites');
        $this->replaceForeignKey('journaux', 'entite_id', 'entites');
        $this->replaceForeignKey('exercices_comptables', 'entite_id', 'entites');
        $this->replaceForeignKey('ecritures_comptables', 'journal_id', 'journaux');
        $this->replaceForeignKey('ecritures_comptables', 'exercice_id', 'exercices_comptables');
        $this->replaceForeignKey('lignes_ecritures', 'ecriture_id', 'ecritures_comptables');
        $this->replaceForeignKey('lignes_ecritures', 'compte_id', 'plan_comptable');
        $this->replaceForeignKey('budgets', 'exercice_id', 'exercices_comptables');
        $this->replaceForeignKey('budgets', 'compte_id', 'plan_comptable');
        $this->replaceForeignKey('declarations_tva', 'entite_id', 'entites');
    }

    public function down(): void
    {
        // A rollback must not restore destructive cascade rules on accounting history.
    }

    private function replaceForeignKey(string $tableName, string $column, string $referencedTable): void
    {
        $foreignKey = "{$tableName}_{$column}_foreign";

        if (!Schema::hasColumn($tableName, $column) || !Schema::hasIndex($tableName, $foreignKey, 'foreign')) {
            return;
        }

        Schema::table($tableName, function (Blueprint $table) use ($column, $referencedTable) {
            $table->dropForeign([$column]);
            $table->foreign($column)->references('id')->on($referencedTable)->restrictOnDelete();
        });
    }
};