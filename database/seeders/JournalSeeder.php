<?php

namespace Database\Seeders;

use App\Domain\Comptabilite\Models\Journal;
use Illuminate\Database\Seeder;

class JournalSeeder extends Seeder
{
    public function run(): void
    {
        $entiteId = \App\Domain\Core\Models\Entite::firstOrFail()->id;

        $journaux = [
            ['code' => 'VENTE', 'libelle' => 'Journal des Ventes', 'type_journal' => 'VENTES'],
            ['code' => 'ACHAT', 'libelle' => 'Journal des Achats', 'type_journal' => 'ACHAT'],
            ['code' => 'AGR', 'libelle' => 'Journal AGR', 'type_journal' => 'AGR'],
            ['code' => 'FIN', 'libelle' => 'Journal des Financements', 'type_journal' => 'FINANCEMENT'],
            ['code' => 'STOCK', 'libelle' => 'Journal des Stocks', 'type_journal' => 'STOCK'],
            ['code' => 'TVA', 'libelle' => 'Journal de TVA', 'type_journal' => 'TVA'],
            ['code' => 'OD', 'libelle' => 'Journal des Opérations Diverses', 'type_journal' => 'OD'],
            ['code' => 'BQ', 'libelle' => 'Journal de Banque', 'type_journal' => 'BANQUE'],
            ['code' => 'CAISSE', 'libelle' => 'Journal de Caisse', 'type_journal' => 'CAISSE'],
            ['code' => 'PAIE', 'libelle' => 'Journal de Paie', 'type_journal' => 'PAIE'],
            ['code' => 'ACQ', 'libelle' => 'Journal des Acquisitions/Immobilisations', 'type_journal' => 'IMMOBILISATION'],
            ['code' => 'ADJ', 'libelle' => 'Journal des Ajustements', 'type_journal' => 'AJUSTEMENT'],
            ['code' => 'GENERAL', 'libelle' => 'Journal Général', 'type_journal' => 'GENERAL'],
            ['code' => 'CLOTURE', 'libelle' => 'Journal de Clôture', 'type_journal' => 'CLOTURE'],
        ];

        foreach ($journaux as $journal) {
            Journal::updateOrCreate(
                ['code' => $journal['code']],
                [
                    'entite_id' => $entiteId,
                    'libelle' => $journal['libelle'],
                    'type_journal' => $journal['type_journal'],
                    'statut' => 'actif',
                ]
            );
        }
    }
}
