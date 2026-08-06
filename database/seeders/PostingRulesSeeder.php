<?php

namespace Database\Seeders;

use App\Domain\Core\Models\PostingRule;
use Illuminate\Database\Seeder;

class PostingRulesSeeder extends Seeder
{
    public function run(): void
    {
        $rules = [
            // ====================================
            // TRÉSORERIE — Encaissements
            // ====================================
            ['code' => 'TRES_ENC_CAISSE', 'libelle' => 'Encaissement en caisse', 'module' => 'TRESORERIE', 'evenement' => 'encaissement.caisse',
             'journal_code' => 'CAISSE', 'debit_account_code' => '502', 'credit_account_code' => '758',
             'requires_balance_check' => false, 'requires_budget_check' => false, 'requires_approval' => false],

            ['code' => 'TRES_ENC_BANQUE', 'libelle' => 'Encaissement en banque', 'module' => 'TRESORERIE', 'evenement' => 'encaissement.banque',
             'journal_code' => 'BQ', 'debit_account_code' => '5011', 'credit_account_code' => '758',
             'requires_balance_check' => false, 'requires_budget_check' => false, 'requires_approval' => false],

            // ====================================
            // TRÉSORERIE — Décaissements
            // ====================================
            ['code' => 'TRES_DEC_CAISSE', 'libelle' => 'Décaissement en caisse', 'module' => 'TRESORERIE', 'evenement' => 'decaissement.caisse',
             'journal_code' => 'CAISSE', 'debit_account_code' => '602', 'credit_account_code' => '502',
             'requires_balance_check' => true, 'requires_budget_check' => true, 'requires_approval' => true],

            ['code' => 'TRES_DEC_BANQUE', 'libelle' => 'Décaissement en banque', 'module' => 'TRESORERIE', 'evenement' => 'decaissement.banque',
             'journal_code' => 'BQ', 'debit_account_code' => '602', 'credit_account_code' => '5011',
             'requires_balance_check' => true, 'requires_budget_check' => true, 'requires_approval' => true],

            // ====================================
            // VIREMENTS (Transferts entre comptes)
            // ====================================
            ['code' => 'TRES_VIREMENT_SORTIE', 'libelle' => 'Virement sortant', 'module' => 'TRESORERIE', 'evenement' => 'virement.sortie',
             'journal_code' => 'BQ', 'debit_account_code' => '581', 'credit_account_code' => '502',
             'requires_balance_check' => true, 'requires_budget_check' => false, 'requires_approval' => true],

            ['code' => 'TRES_VIREMENT_ENTREE', 'libelle' => 'Virement entrant', 'module' => 'TRESORERIE', 'evenement' => 'virement.entree',
             'journal_code' => 'BQ', 'debit_account_code' => '5011', 'credit_account_code' => '581',
             'requires_balance_check' => false, 'requires_budget_check' => false, 'requires_approval' => false],

            // ====================================
            // FINANCEMENTS / SUBVENTIONS
            // ====================================
            ['code' => 'FIN_RECEPTION', 'libelle' => 'Réception de financement', 'module' => 'FINANCEMENT', 'evenement' => 'financement.recu',
             'journal_code' => 'FIN', 'debit_account_code' => '5011', 'credit_account_code' => '711',
             'requires_balance_check' => false, 'requires_budget_check' => false, 'requires_approval' => false],

            ['code' => 'FIN_RECEPTION_CAISSE', 'libelle' => 'Réception de financement en caisse', 'module' => 'FINANCEMENT', 'evenement' => 'financement.recu.caisse',
             'journal_code' => 'FIN', 'debit_account_code' => '502', 'credit_account_code' => '711',
             'requires_balance_check' => false, 'requires_budget_check' => false, 'requires_approval' => false],

            ['code' => 'FIN_TRANCHE', 'libelle' => 'Réception de tranche de financement', 'module' => 'FINANCEMENT', 'evenement' => 'tranche.recue',
             'journal_code' => 'FIN', 'debit_account_code' => '5011', 'credit_account_code' => '711',
             'requires_balance_check' => false, 'requires_budget_check' => false, 'requires_approval' => false],

            ['code' => 'FIN_TRANCHE_CAISSE', 'libelle' => 'Tranche de financement en caisse', 'module' => 'FINANCEMENT', 'evenement' => 'tranche.recue.caisse',
             'journal_code' => 'FIN', 'debit_account_code' => '502', 'credit_account_code' => '711',
             'requires_balance_check' => false, 'requires_budget_check' => false, 'requires_approval' => false],

            // ====================================
            // AGR — Ventes
            // ====================================
            ['code' => 'AGR_VENTE_BANQUE', 'libelle' => 'Vente AGR (Banque)', 'module' => 'AGR', 'evenement' => 'vente.agr.banque',
             'journal_code' => 'AGR', 'debit_account_code' => '5011', 'credit_account_code' => '701',
             'requires_balance_check' => false, 'requires_budget_check' => false, 'requires_approval' => false],

            ['code' => 'AGR_VENTE_CAISSE', 'libelle' => 'Vente AGR (Caisse)', 'module' => 'AGR', 'evenement' => 'vente.agr.caisse',
             'journal_code' => 'AGR', 'debit_account_code' => '502', 'credit_account_code' => '701',
             'requires_balance_check' => false, 'requires_budget_check' => false, 'requires_approval' => false],

            // ====================================
            // PAIE — Salaires
            // ====================================
            ['code' => 'PAIE_BRUT', 'libelle' => 'Comptabilisation paie brute', 'module' => 'PAIE', 'evenement' => 'paie.brut',
             'journal_code' => 'PAIE', 'debit_account_code' => '6411', 'credit_account_code' => '421',
             'requires_balance_check' => false, 'requires_budget_check' => true, 'requires_approval' => true],

            ['code' => 'PAIE_CHARGES', 'libelle' => 'Charges sociales paie', 'module' => 'PAIE', 'evenement' => 'paie.charges',
             'journal_code' => 'PAIE', 'debit_account_code' => '6451', 'credit_account_code' => '4321',
             'requires_balance_check' => false, 'requires_budget_check' => true, 'requires_approval' => true],

            ['code' => 'PAIE_PAIEMENT', 'libelle' => 'Paiement des salaires', 'module' => 'PAIE', 'evenement' => 'paie.paiement',
             'journal_code' => 'BQ', 'debit_account_code' => '421', 'credit_account_code' => '5011',
             'requires_balance_check' => true, 'requires_budget_check' => true, 'requires_approval' => true],

            // ====================================
            // IMMOBILISATIONS
            // ====================================
            ['code' => 'IMMO_ACQUISITION', 'libelle' => 'Acquisition d\'immobilisation', 'module' => 'IMMOBILISATION', 'evenement' => 'immobilisation.acquisition',
             'journal_code' => 'ACQ', 'debit_account_code' => '231', 'credit_account_code' => '5011',
             'requires_balance_check' => true, 'requires_budget_check' => true, 'requires_approval' => true],

            ['code' => 'IMMO_ACQUISITION_CAISSE', 'libelle' => 'Acquisition immo (Caisse)', 'module' => 'IMMOBILISATION', 'evenement' => 'immobilisation.acquisition.caisse',
             'journal_code' => 'ACQ', 'debit_account_code' => '231', 'credit_account_code' => '502',
             'requires_balance_check' => true, 'requires_budget_check' => true, 'requires_approval' => true],

            ['code' => 'IMMO_AMORTISSEMENT', 'libelle' => 'Dotation aux amortissements', 'module' => 'IMMOBILISATION', 'evenement' => 'immobilisation.amortissement',
             'journal_code' => 'ACQ', 'debit_account_code' => '661', 'credit_account_code' => '281',
             'requires_balance_check' => false, 'requires_budget_check' => false, 'requires_approval' => true],

            ['code' => 'IMMO_CESSION', 'libelle' => 'Cession d\'immobilisation', 'module' => 'IMMOBILISATION', 'evenement' => 'immobilisation.cession',
             'journal_code' => 'ACQ', 'debit_account_code' => '5011', 'credit_account_code' => '231',
             'requires_balance_check' => false, 'requires_budget_check' => false, 'requires_approval' => true],

            // ====================================
            // AJUSTEMENTS
            // ====================================
            ['code' => 'ADJ_ENTREE', 'libelle' => 'Ajustement entrée de fonds', 'module' => 'TRESORERIE', 'evenement' => 'ajustement.entree',
             'journal_code' => 'ADJ', 'debit_account_code' => '502', 'credit_account_code' => '758',
             'requires_balance_check' => false, 'requires_budget_check' => false, 'requires_approval' => true],

            ['code' => 'ADJ_SORTIE', 'libelle' => 'Ajustement sortie de fonds', 'module' => 'TRESORERIE', 'evenement' => 'ajustement.sortie',
             'journal_code' => 'ADJ', 'debit_account_code' => '658', 'credit_account_code' => '502',
             'requires_balance_check' => true, 'requires_budget_check' => true, 'requires_approval' => true],
        ];

        foreach ($rules as $rule) {
            PostingRule::updateOrCreate(['code' => $rule['code']], $rule);
        }
    }
}
