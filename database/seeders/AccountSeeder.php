<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class AccountSeeder extends Seeder
{
    public function run(): void
    {
        $types = DB::table('account_types')->pluck('id', 'code');

        // N'ajouter que si la table accounts est vide
        if (DB::table('accounts')->count() > 0) return;

        $accounts = [
            // === ACTIF (ASSETS) ===
            ['code' => '1', 'label' => 'Actif', 'type' => 'ASSET', 'normal_balance' => 'DEBIT', 'parent' => null, 'level' => 1],
            ['code' => '10', 'label' => 'Caisse', 'type' => 'ASSET', 'normal_balance' => 'DEBIT', 'parent' => '1', 'level' => 2, 'is_cash' => true],
            ['code' => '101', 'label' => 'Caisse principale', 'type' => 'ASSET', 'normal_balance' => 'DEBIT', 'parent' => '10', 'level' => 3, 'is_cash' => true],
            ['code' => '102', 'label' => 'Caisse projet', 'type' => 'ASSET', 'normal_balance' => 'DEBIT', 'parent' => '10', 'level' => 3, 'is_cash' => true],
            ['code' => '11', 'label' => 'Banques', 'type' => 'ASSET', 'normal_balance' => 'DEBIT', 'parent' => '1', 'level' => 2, 'is_bank' => true],
            ['code' => '111', 'label' => 'Banque principale', 'type' => 'ASSET', 'normal_balance' => 'DEBIT', 'parent' => '11', 'level' => 3, 'is_bank' => true],
            ['code' => '112', 'label' => 'Banque projet', 'type' => 'ASSET', 'normal_balance' => 'DEBIT', 'parent' => '11', 'level' => 3, 'is_bank' => true],
            ['code' => '12', 'label' => 'Créances', 'type' => 'ASSET', 'normal_balance' => 'DEBIT', 'parent' => '1', 'level' => 2],
            ['code' => '121', 'label' => 'Créances clients', 'type' => 'ASSET', 'normal_balance' => 'DEBIT', 'parent' => '12', 'level' => 3],
            ['code' => '122', 'label' => 'Créances bailleurs', 'type' => 'ASSET', 'normal_balance' => 'DEBIT', 'parent' => '12', 'level' => 3],
            ['code' => '13', 'label' => 'Immobilisations', 'type' => 'ASSET', 'normal_balance' => 'DEBIT', 'parent' => '1', 'level' => 2],
            ['code' => '131', 'label' => 'Immobilisations corporelles', 'type' => 'ASSET', 'normal_balance' => 'DEBIT', 'parent' => '13', 'level' => 3],
            ['code' => '132', 'label' => 'Amortissements', 'type' => 'ASSET', 'normal_balance' => 'CREDIT', 'parent' => '13', 'level' => 3],
            ['code' => '14', 'label' => 'Autres actifs', 'type' => 'ASSET', 'normal_balance' => 'DEBIT', 'parent' => '1', 'level' => 2],

            // === PASSIF (LIABILITIES) ===
            ['code' => '2', 'label' => 'Passif', 'type' => 'LIABILITY', 'normal_balance' => 'CREDIT', 'parent' => null, 'level' => 1],
            ['code' => '20', 'label' => 'Dettes fournisseurs', 'type' => 'LIABILITY', 'normal_balance' => 'CREDIT', 'parent' => '2', 'level' => 2],
            ['code' => '201', 'label' => 'Fournisseurs', 'type' => 'LIABILITY', 'normal_balance' => 'CREDIT', 'parent' => '20', 'level' => 3],
            ['code' => '21', 'label' => 'Dettes sociales', 'type' => 'LIABILITY', 'normal_balance' => 'CREDIT', 'parent' => '2', 'level' => 2],
            ['code' => '211', 'label' => 'Salaires à payer', 'type' => 'LIABILITY', 'normal_balance' => 'CREDIT', 'parent' => '21', 'level' => 3],
            ['code' => '212', 'label' => 'Charges sociales à payer', 'type' => 'LIABILITY', 'normal_balance' => 'CREDIT', 'parent' => '21', 'level' => 3],
            ['code' => '22', 'label' => 'Autres dettes', 'type' => 'LIABILITY', 'normal_balance' => 'CREDIT', 'parent' => '2', 'level' => 2],

            // === FONDS PROPRES (EQUITY) ===
            ['code' => '3', 'label' => 'Fonds propres', 'type' => 'EQUITY', 'normal_balance' => 'CREDIT', 'parent' => null, 'level' => 1],
            ['code' => '30', 'label' => 'Capital / Fonds', 'type' => 'EQUITY', 'normal_balance' => 'CREDIT', 'parent' => '3', 'level' => 2],
            ['code' => '31', 'label' => 'Réserves', 'type' => 'EQUITY', 'normal_balance' => 'CREDIT', 'parent' => '3', 'level' => 2],
            ['code' => '32', 'label' => 'Résultat de l\'exercice', 'type' => 'EQUITY', 'normal_balance' => 'CREDIT', 'parent' => '3', 'level' => 2],

            // === PRODUITS (INCOME) ===
            ['code' => '4', 'label' => 'Produits', 'type' => 'INCOME', 'normal_balance' => 'CREDIT', 'parent' => null, 'level' => 1],
            ['code' => '40', 'label' => 'Subventions', 'type' => 'INCOME', 'normal_balance' => 'CREDIT', 'parent' => '4', 'level' => 2],
            ['code' => '401', 'label' => 'Subventions bailleurs', 'type' => 'INCOME', 'normal_balance' => 'CREDIT', 'parent' => '40', 'level' => 3],
            ['code' => '402', 'label' => 'Dons et legs', 'type' => 'INCOME', 'normal_balance' => 'CREDIT', 'parent' => '40', 'level' => 3],
            ['code' => '41', 'label' => 'Produits AGR', 'type' => 'INCOME', 'normal_balance' => 'CREDIT', 'parent' => '4', 'level' => 2],
            ['code' => '42', 'label' => 'Autres produits', 'type' => 'INCOME', 'normal_balance' => 'CREDIT', 'parent' => '4', 'level' => 2],

            // === CHARGES (EXPENSES) ===
            ['code' => '5', 'label' => 'Charges', 'type' => 'EXPENSE', 'normal_balance' => 'DEBIT', 'parent' => null, 'level' => 1],
            ['code' => '50', 'label' => 'Charges de personnel', 'type' => 'EXPENSE', 'normal_balance' => 'DEBIT', 'parent' => '5', 'level' => 2],
            ['code' => '501', 'label' => 'Salaires', 'type' => 'EXPENSE', 'normal_balance' => 'DEBIT', 'parent' => '50', 'level' => 3],
            ['code' => '502', 'label' => 'Charges sociales', 'type' => 'EXPENSE', 'normal_balance' => 'DEBIT', 'parent' => '50', 'level' => 3],
            ['code' => '51', 'label' => 'Charges de fonctionnement', 'type' => 'EXPENSE', 'normal_balance' => 'DEBIT', 'parent' => '5', 'level' => 2],
            ['code' => '511', 'label' => 'Fournitures et matériel', 'type' => 'EXPENSE', 'normal_balance' => 'DEBIT', 'parent' => '51', 'level' => 3],
            ['code' => '512', 'label' => 'Services extérieurs', 'type' => 'EXPENSE', 'normal_balance' => 'DEBIT', 'parent' => '51', 'level' => 3],
            ['code' => '513', 'label' => 'Loyer et charges locatives', 'type' => 'EXPENSE', 'normal_balance' => 'DEBIT', 'parent' => '51', 'level' => 3],
            ['code' => '52', 'label' => 'Charges de projet', 'type' => 'EXPENSE', 'normal_balance' => 'DEBIT', 'parent' => '5', 'level' => 2],
            ['code' => '521', 'label' => 'Dépenses directes projets', 'type' => 'EXPENSE', 'normal_balance' => 'DEBIT', 'parent' => '52', 'level' => 3],
            ['code' => '53', 'label' => 'Dotations aux amortissements', 'type' => 'EXPENSE', 'normal_balance' => 'DEBIT', 'parent' => '5', 'level' => 2],
            ['code' => '54', 'label' => 'Charges financières', 'type' => 'EXPENSE', 'normal_balance' => 'DEBIT', 'parent' => '5', 'level' => 2],
        ];

        foreach ($accounts as $acc) {
            $parentId = $acc['parent'] ? DB::table('accounts')->where('code', $acc['parent'])->value('id') : null;
            DB::table('accounts')->insert([
                'code' => $acc['code'],
                'label' => $acc['label'],
                'account_type_id' => $types[$acc['type']],
                'parent_id' => $parentId,
                'normal_balance' => $acc['normal_balance'],
                'is_active' => true,
                'is_bank_account' => $acc['is_bank'] ?? false,
                'is_cash_account' => $acc['is_cash'] ?? false,
                'level' => $acc['level'],
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}
