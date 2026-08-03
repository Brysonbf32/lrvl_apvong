<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Domain\Core\Models\CodeSequence;
use Illuminate\Database\Seeder;

class CodeSequenceSeeder extends Seeder
{
    public function run(): void
    {
        $sequences = [
            // ============ TRÉSORERIE ============
            // Les références des mouvements/transferts sont portées par le numéro de
            // comptabilisation (posting/TRESORERIE → TRS-) : les séquences dédiées ci-dessous
            // ne sont PAS utilisées par le flux réel.
            ['entity' => 'encaissement', 'prefix' => 'ENC', 'reset_period' => 'yearly', 'pad_length' => 6, 'is_active' => false, 'description' => 'Référence encaissement (non utilisé : voir posting/TRESORERIE)'],
            ['entity' => 'decaissement', 'prefix' => 'DEC', 'reset_period' => 'yearly', 'pad_length' => 6, 'is_active' => false, 'description' => 'Référence décaissement (non utilisé : voir posting/TRESORERIE)'],
            ['entity' => 'mouvement_tresorerie', 'prefix' => 'MVT', 'reset_period' => 'yearly', 'pad_length' => 6, 'is_active' => false, 'description' => 'Référence mouvement de trésorerie (non utilisé : voir posting/TRESORERIE)'],
            ['entity' => 'transfert', 'prefix' => 'TRF', 'reset_period' => 'yearly', 'pad_length' => 6, 'is_active' => false, 'description' => 'Référence transfert de fonds (non utilisé : voir posting/TRESORERIE)'],
            ['entity' => 'demande_paiement', 'prefix' => 'DP', 'reset_period' => 'yearly', 'pad_length' => 6, 'description' => 'Référence demande de paiement'],
            ['entity' => 'financement', 'prefix' => 'FIN', 'reset_period' => 'yearly', 'pad_length' => 6, 'description' => 'Référence financement (non utilisé : reference_contrat manuelle)'],
            ['entity' => 'tranche_financement', 'prefix' => 'TRH', 'reset_period' => 'none', 'pad_length' => 2, 'format_pattern' => 'T{SEQ}', 'description' => 'Numéro de tranche de financement (séquence par financement)'],
            ['entity' => 'transaction_agr', 'prefix' => 'AGR', 'reset_period' => 'yearly', 'pad_length' => 6, 'description' => 'Référence transaction AGR'],
            ['entity' => 'bailleur', 'prefix' => 'BAI', 'reset_period' => 'none', 'pad_length' => 6, 'description' => 'Référence bailleur'],
            // Comptabilisation (posting) par module — le FPE y fait appel
            ['entity' => 'posting', 'scope_key' => 'TRESORERIE', 'prefix' => 'TRS', 'reset_period' => 'yearly', 'pad_length' => 6, 'description' => 'Numéro de comptabilisation trésorerie'],
            ['entity' => 'posting', 'scope_key' => 'FINANCEMENT', 'prefix' => 'FNC', 'reset_period' => 'yearly', 'pad_length' => 6, 'description' => 'Numéro de comptabilisation financement'],
            ['entity' => 'posting', 'scope_key' => 'AGR', 'prefix' => 'AGR', 'reset_period' => 'yearly', 'pad_length' => 6, 'description' => 'Numéro de comptabilisation AGR'],
            ['entity' => 'posting', 'scope_key' => 'PAIE', 'prefix' => 'PAI', 'reset_period' => 'yearly', 'pad_length' => 6, 'description' => 'Numéro de comptabilisation paie'],
            ['entity' => 'posting', 'scope_key' => 'IMMOBILISATION', 'prefix' => 'IMM', 'reset_period' => 'yearly', 'pad_length' => 6, 'description' => 'Numéro de comptabilisation immobilisation'],
            ['entity' => 'posting', 'scope_key' => 'ACHAT', 'prefix' => 'ACH', 'reset_period' => 'yearly', 'pad_length' => 6, 'description' => 'Numéro de comptabilisation achat'],
            ['entity' => 'posting', 'scope_key' => 'BUDGET', 'prefix' => 'BDG', 'reset_period' => 'yearly', 'pad_length' => 6, 'description' => 'Numéro de comptabilisation budget'],
            ['entity' => 'posting', 'scope_key' => 'GENERAL', 'prefix' => 'FIN', 'reset_period' => 'yearly', 'pad_length' => 6, 'description' => 'Numéro de comptabilisation général'],
            // ============ RH ============
            ['entity' => 'employe', 'prefix' => 'EMP', 'reset_period' => 'yearly', 'pad_length' => 6, 'description' => 'Matricule employé'],
            ['entity' => 'utilisateur', 'prefix' => 'USR', 'reset_period' => 'none', 'pad_length' => 6, 'description' => 'Matricule utilisateur'],
            ['entity' => 'recrutement', 'prefix' => 'REC', 'reset_period' => 'yearly', 'pad_length' => 6, 'description' => 'Référence recrutement'],
            ['entity' => 'formation', 'prefix' => 'FOR', 'reset_period' => 'yearly', 'pad_length' => 6, 'description' => 'Référence formation'],
            ['entity' => 'evaluation', 'prefix' => 'EVA', 'reset_period' => 'yearly', 'pad_length' => 6, 'description' => 'Référence évaluation'],
            ['entity' => 'conge', 'prefix' => 'CON', 'reset_period' => 'yearly', 'pad_length' => 6, 'description' => 'Référence congé'],
            ['entity' => 'presence', 'prefix' => 'PRE', 'reset_period' => 'monthly', 'pad_length' => 6, 'description' => 'Référence présence'],
            // ============ PAIE ============
            ['entity' => 'paiement_salaire', 'prefix' => 'PST', 'reset_period' => 'monthly', 'pad_length' => 6, 'description' => 'Référence paiement de salaire'],
            ['entity' => 'bulletin_paie', 'prefix' => 'BUL', 'reset_period' => 'monthly', 'pad_length' => 6, 'description' => 'Référence bulletin de paie'],
            ['entity' => 'cloture_paie', 'prefix' => 'CLP', 'reset_period' => 'yearly', 'pad_length' => 6, 'description' => 'Référence clôture de paie'],
            // ============ COMPTABILITÉ ============
            ['entity' => 'ecriture_comptable', 'prefix' => 'ECR', 'reset_period' => 'none', 'pad_length' => 6, 'description' => 'Numéro d\'écriture comptable (séquence par exercice:journal)'],
            ['entity' => 'journal', 'prefix' => 'JRN', 'reset_period' => 'yearly', 'pad_length' => 6, 'description' => 'Code du journal comptable'],
            ['entity' => 'plan_compte', 'prefix' => 'CPT', 'reset_period' => 'none', 'pad_length' => 4, 'description' => 'Code de compte OHADA (généré selon la classe)'],
            ['entity' => 'budget', 'prefix' => 'BUD', 'reset_period' => 'yearly', 'pad_length' => 6, 'description' => 'Référence budgétaire'],
            ['entity' => 'declaration_tva', 'prefix' => 'TVA', 'reset_period' => 'yearly', 'pad_length' => 6, 'description' => 'Référence déclaration TVA'],
            ['entity' => 'exercice_comptable', 'prefix' => 'EXE', 'reset_period' => 'none', 'pad_length' => 6, 'description' => 'Référence exercice comptable'],
            // ============ IMMOBILISATIONS ============
            ['entity' => 'immobilisation', 'prefix' => 'IMM', 'reset_period' => 'yearly', 'pad_length' => 6, 'description' => 'Code patrimonial (code_qr) de l\'immobilisation'],
            ['entity' => 'categorie_immobilisation', 'prefix' => 'CAT', 'reset_period' => 'none', 'pad_length' => 4, 'description' => 'Code catégorie d\'immobilisation'],
            // ============ PAIE ============
            ['entity' => 'rubrique_paie', 'prefix' => 'RUB', 'reset_period' => 'none', 'pad_length' => 4, 'description' => 'Code rubrique de paie'],
            // ============ CORE ============
            ['entity' => 'entite', 'prefix' => 'ENT', 'reset_period' => 'none', 'pad_length' => 4, 'description' => 'Code entité'],
        ];

        foreach ($sequences as $data) {
            $attributes = array_merge([
                'separator' => '-',
                'format_pattern' => null,
                'year_digits' => 4,
                'include_month' => false,
                'auto_reset' => true,
                'start_value' => 1,
                'is_active' => true,
            ], $data);

            unset($attributes['current_value']);

            CodeSequence::updateOrCreate(
                ['entity' => $data['entity'], 'scope_key' => $data['scope_key'] ?? null],
                $attributes
            );
        }
    }
}
