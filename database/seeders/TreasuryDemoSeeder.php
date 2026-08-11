<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Domain\Tresorerie\Models\Bailleur;
use App\Domain\Tresorerie\Models\Banque;
use App\Domain\Tresorerie\Models\Caisse;
use App\Domain\Tresorerie\Models\Financement;
use App\Domain\Tresorerie\Models\FinancialAccount;
use App\Domain\Tresorerie\Models\TrancheFinancement;
use Illuminate\Database\Seeder;

class TreasuryDemoSeeder extends Seeder
{
    public function run(): void
    {
        $entiteId = 1;
        $usdId = \App\Domain\Core\Models\Devise::where('code', 'USD')->value('id') ?? 2;
        $creePar = \App\Models\User::where('email', 'df@apvong.org')->value('id') ?? 1;

        // Responsables (employés) disponibles
        $tresorier = \App\Domain\RH\Models\Employe::where('email', 'tresorier@apvong.org')->value('id') ?? null;
        $comptable = \App\Domain\RH\Models\Employe::where('email', 'comptable@apvong.org')->value('id') ?? null;
        $df = \App\Domain\RH\Models\Employe::where('email', 'df@apvong.org')->value('id') ?? null;

        // ===== CAISSES =====
        $caisses = [
            [
                'code' => 'CAISSE-0001', 'nom' => 'Caisse Principale', 'responsable_id' => $tresorier,
                'devise_id' => $usdId, 'solde_ouverture' => 1500.00, 'solde_actuel' => 1500.00,
                'solde_minimum' => 100.00, 'statut' => 'ACTIVE',
            ],
            [
                'code' => 'CAISSE-0002', 'nom' => 'Petite Caisse', 'responsable_id' => $comptable,
                'devise_id' => $usdId, 'solde_ouverture' => 350.00, 'solde_actuel' => 350.00,
                'solde_minimum' => 50.00, 'statut' => 'ACTIVE',
            ],
            [
                'code' => 'CAISSE-0003', 'nom' => 'Caisse AGR', 'responsable_id' => $df,
                'devise_id' => $usdId, 'solde_ouverture' => 200.00, 'solde_actuel' => 200.00,
                'solde_minimum' => 0.00, 'statut' => 'ACTIVE',
            ],
        ];

        foreach ($caisses as $data) {
            Caisse::firstOrCreate(['code' => $data['code']], array_merge(['entite_id' => $entiteId], $data));
        }

        // ===== BANQUES =====
        $banques = [
            [
                'code' => 'BQ-0001', 'nom_banque' => 'Banque Internationale pour le Commerce et l\'Industrie du Gabon (BICIG)',
                'numero_compte' => 'GA00 20001 00010 0000 0000 123', 'iban' => 'GA00200010001000000000123',
                'swift' => 'BICIGAL', 'responsable_id' => $tresorier, 'devise_id' => $usdId,
                'solde_ouverture' => 25000.00, 'solde_actuel' => 25000.00, 'solde_minimum' => 500.00,
                'statut' => 'ACTIVE',
            ],
            [
                'code' => 'BQ-0002', 'nom_banque' => 'Ecobank Gabon',
                'numero_compte' => 'GA00 20001 00010 0000 0000 456', 'iban' => 'GA00200010001000000000456',
                'swift' => 'ECOGAAL', 'responsable_id' => $comptable, 'devise_id' => $usdId,
                'solde_ouverture' => 18000.00, 'solde_actuel' => 18000.00, 'solde_minimum' => 500.00,
                'statut' => 'ACTIVE',
            ],
            [
                'code' => 'BQ-0003', 'nom_banque' => 'United Bank for Africa (UBA) Gabon',
                'numero_compte' => 'GA00 20001 00010 0000 0000 789', 'iban' => 'GA00200010001000000000789',
                'swift' => 'UNAFGA', 'responsable_id' => $df, 'devise_id' => $usdId,
                'solde_ouverture' => 42000.00, 'solde_actuel' => 42000.00, 'solde_minimum' => 1000.00,
                'statut' => 'ACTIVE',
            ],
        ];

        foreach ($banques as $data) {
            Banque::firstOrCreate(['code' => $data['code']], array_merge(['entite_id' => $entiteId], $data));
        }

        // ===== COMPTES FINANCIERS (caisse + banque) =====
        foreach ($caisses as $data) {
            FinancialAccount::firstOrCreate(['code' => $data['code']], [
                'entite_id' => $entiteId,
                'nom' => $data['nom'],
                'type' => FinancialAccount::TYPE_CASH,
                'devise_id' => $data['devise_id'],
                'responsable_id' => $data['responsable_id'],
                'solde_ouverture' => $data['solde_ouverture'],
                'solde_actuel' => $data['solde_actuel'],
                'solde_minimum' => $data['solde_minimum'],
                'statut' => $data['statut'],
                'source_table' => 'caisses',
                'source_id' => Caisse::where('code', $data['code'])->value('id'),
            ]);
        }

        foreach ($banques as $data) {
            FinancialAccount::firstOrCreate(['code' => $data['code']], [
                'entite_id' => $entiteId,
                'nom' => $data['nom_banque'],
                'type' => FinancialAccount::TYPE_BANK,
                'devise_id' => $data['devise_id'],
                'responsable_id' => $data['responsable_id'],
                'solde_ouverture' => $data['solde_ouverture'],
                'solde_actuel' => $data['solde_actuel'],
                'solde_minimum' => $data['solde_minimum'],
                'statut' => $data['statut'],
                'nom_banque' => $data['nom_banque'],
                'numero_compte' => $data['numero_compte'],
                'iban' => $data['iban'],
                'swift' => $data['swift'],
                'source_table' => 'banques',
                'source_id' => Banque::where('code', $data['code'])->value('id'),
            ]);
        }

        // ===== BAILLEURS =====
        $bailleurs = [
            ['code' => 'BM', 'nom' => 'Banque Mondiale', 'type_bailleur' => 'Institution financière internationale', 'pays_siege' => 'États-Unis', 'contact_nom' => 'John Smith', 'contact_email' => 'jsmith@worldbank.org', 'contact_telephone' => '+1 202 473 1000', 'is_active' => true],
            ['code' => 'GEF', 'nom' => 'Fonds pour l\'Environnement Mondial', 'type_bailleur' => 'Fonds multilatéral', 'pays_siege' => 'États-Unis', 'contact_nom' => 'Jane Doe', 'contact_email' => 'jdoe@thegef.org', 'contact_telephone' => '+1 202 473 0508', 'is_active' => true],
            ['code' => 'UE', 'nom' => 'Union Européenne', 'type_bailleur' => 'Organisation internationale', 'pays_siege' => 'Belgique', 'contact_nom' => 'Pierre Durand', 'contact_email' => 'pierre.durand@ec.europa.eu', 'contact_telephone' => '+32 2 299 1111', 'is_active' => true],
            ['code' => 'ONU', 'nom' => 'Nations Unies', 'type_bailleur' => 'Organisation internationale', 'pays_siege' => 'États-Unis', 'contact_nom' => 'Marie Laurent', 'contact_email' => 'marie.laurent@un.org', 'contact_telephone' => '+1 212 963 1234', 'is_active' => true],
            ['code' => 'GOUV', 'nom' => 'État Gabonais', 'type_bailleur' => 'Gouvernement', 'pays_siege' => 'Gabon', 'contact_nom' => 'Alain Moussavou', 'contact_email' => 'amoussavou@finance.gouv.ga', 'contact_telephone' => '+241 11 76 54 32', 'is_active' => true],
        ];

        foreach ($bailleurs as $data) {
            Bailleur::firstOrCreate(['code' => $data['code']], $data);
        }

        // ===== FINANCEMENTS + TRANCHES =====
        $financements = [
            [
                'bailleur_code' => 'BM',
                'reference_contrat' => 'P159469-GE-2023',
                'intitule' => 'Projet de Développement Communautaire',
                'montant_accorde' => 250000.00,
                'date_debut' => now()->subMonths(10)->toDateString(),
                'date_fin' => now()->addMonths(14)->toDateString(),
                'statut' => 'ACTIF',
                'tranches' => [
                    ['numero_tranche' => 'T01', 'montant_prevu' => 80000.00, 'date_prevue' => now()->subMonths(9)->toDateString(), 'montant_recu' => 80000.00, 'date_reception' => now()->subMonths(9)->toDateString(), 'statut' => 'debloque'],
                    ['numero_tranche' => 'T02', 'montant_prevu' => 90000.00, 'date_prevue' => now()->subMonths(3)->toDateString(), 'montant_recu' => 90000.00, 'date_reception' => now()->subMonths(3)->toDateString(), 'statut' => 'debloque'],
                    ['numero_tranche' => 'T03', 'montant_prevu' => 80000.00, 'date_prevue' => now()->addMonths(6)->toDateString(), 'montant_recu' => null, 'date_reception' => null, 'statut' => 'prevu'],
                ],
            ],
            [
                'bailleur_code' => 'UE',
                'reference_contrat' => 'ENV-GAB-2024-001',
                'intitule' => 'Programme de Protection de la Biodiversité',
                'montant_accorde' => 180000.00,
                'date_debut' => now()->subMonths(6)->toDateString(),
                'date_fin' => now()->addMonths(18)->toDateString(),
                'statut' => 'ACTIF',
                'tranches' => [
                    ['numero_tranche' => 'T01', 'montant_prevu' => 60000.00, 'date_prevue' => now()->subMonths(5)->toDateString(), 'montant_recu' => 60000.00, 'date_reception' => now()->subMonths(5)->toDateString(), 'statut' => 'debloque'],
                    ['numero_tranche' => 'T02', 'montant_prevu' => 60000.00, 'date_prevue' => now()->addMonths(1)->toDateString(), 'montant_recu' => null, 'date_reception' => null, 'statut' => 'prevu'],
                    ['numero_tranche' => 'T03', 'montant_prevu' => 60000.00, 'date_prevue' => now()->addMonths(7)->toDateString(), 'montant_recu' => null, 'date_reception' => null, 'statut' => 'prevu'],
                ],
            ],
            [
                'bailleur_code' => 'GEF',
                'reference_contrat' => 'GEF-AGRI-2023-015',
                'intitule' => 'Projet Agroforesterie et Sécurité Alimentaire',
                'montant_accorde' => 120000.00,
                'date_debut' => now()->subMonths(4)->toDateString(),
                'date_fin' => now()->addMonths(8)->toDateString(),
                'statut' => 'ACTIF',
                'tranches' => [
                    ['numero_tranche' => 'T01', 'montant_prevu' => 50000.00, 'date_prevue' => now()->subMonths(3)->toDateString(), 'montant_recu' => 50000.00, 'date_reception' => now()->subMonths(3)->toDateString(), 'statut' => 'debloque'],
                    ['numero_tranche' => 'T02', 'montant_prevu' => 70000.00, 'date_prevue' => now()->addMonths(4)->toDateString(), 'montant_recu' => null, 'date_reception' => null, 'statut' => 'prevu'],
                ],
            ],
            [
                'bailleur_code' => 'ONU',
                'reference_contrat' => 'UN-FEM-2024-008',
                'intitule' => 'Projet Autonomisation des Femmes',
                'montant_accorde' => 95000.00,
                'date_debut' => now()->subMonths(2)->toDateString(),
                'date_fin' => now()->addMonths(10)->toDateString(),
                'statut' => 'ACTIF',
                'tranches' => [
                    ['numero_tranche' => 'T01', 'montant_prevu' => 45000.00, 'date_prevue' => now()->subMonths(1)->toDateString(), 'montant_recu' => 45000.00, 'date_reception' => now()->subMonths(1)->toDateString(), 'statut' => 'debloque'],
                    ['numero_tranche' => 'T02', 'montant_prevu' => 50000.00, 'date_prevue' => now()->addMonths(5)->toDateString(), 'montant_recu' => null, 'date_reception' => null, 'statut' => 'prevu'],
                ],
            ],
            [
                'bailleur_code' => 'GOUV',
                'reference_contrat' => 'ETAT-SANTE-2023-002',
                'intitule' => 'Appui au Système de Santé de Proximité',
                'montant_accorde' => 75000.00,
                'date_debut' => now()->subMonths(8)->toDateString(),
                'date_fin' => now()->addMonths(4)->toDateString(),
                'statut' => 'ACTIF',
                'tranches' => [
                    ['numero_tranche' => 'T01', 'montant_prevu' => 75000.00, 'date_prevue' => now()->subMonths(7)->toDateString(), 'montant_recu' => 75000.00, 'date_reception' => now()->subMonths(7)->toDateString(), 'statut' => 'debloque'],
                ],
            ],
        ];

        foreach ($financements as $data) {
            $bailleur = Bailleur::where('code', $data['bailleur_code'])->first();
            if (!$bailleur) {
                continue;
            }

            $financement = Financement::firstOrCreate(
                ['reference_contrat' => $data['reference_contrat']],
                [
                    'entite_id' => $entiteId,
                    'bailleur_id' => $bailleur->id,
                    'intitule' => $data['intitule'],
                    'montant_accorde' => $data['montant_accorde'],
                    'devise_id' => $usdId,
                    'date_debut' => $data['date_debut'],
                    'date_fin' => $data['date_fin'],
                    'statut' => $data['statut'],
                    'cree_par' => $creePar,
                ]
            );

            foreach ($data['tranches'] as $trancheData) {
                TrancheFinancement::firstOrCreate(
                    ['financement_id' => $financement->id, 'numero_tranche' => $trancheData['numero_tranche']],
                    $trancheData
                );
            }
        }
    }
}
