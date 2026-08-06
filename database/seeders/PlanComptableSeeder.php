<?php

namespace Database\Seeders;

use App\Domain\Comptabilite\Models\PlanComptable;
use Illuminate\Database\Seeder;

class PlanComptableSeeder extends Seeder
{
    public function run(): void
    {
        $entite = \App\Domain\Core\Models\Entite::firstOrCreate(
            ['code' => 'DEFAULT'],
            ['nom' => 'Entité par défaut', 'pays' => 'RDC', 'is_active' => true]
        );

        $accounts = [
            // ============ CLASSE 1 - RESSOURCES DURABLES (PASSIF) ============
            ['code' => '1', 'libelle' => 'Classe 1 - Comptes de Ressources Durables', 'classe' => '1', 'type_compte' => 'PASSIF', 'is_active' => true],
            ['code' => '101', 'libelle' => 'Capital social', 'classe' => '1', 'type_compte' => 'PASSIF', 'is_active' => true, 'parent' => '1'],
            ['code' => '102', 'libelle' => 'Fonds de dotation', 'classe' => '1', 'type_compte' => 'PASSIF', 'is_active' => true, 'parent' => '1'],
            ['code' => '106', 'libelle' => 'Réserves', 'classe' => '1', 'type_compte' => 'PASSIF', 'is_active' => true, 'parent' => '1'],
            ['code' => '11', 'libelle' => 'Report à nouveau', 'classe' => '1', 'type_compte' => 'PASSIF', 'is_active' => true, 'parent' => '1'],
            ['code' => '12', 'libelle' => 'Résultat net', 'classe' => '1', 'type_compte' => 'PASSIF', 'is_active' => true, 'parent' => '1'],
            ['code' => '13', 'libelle' => 'Subventions d\'investissement', 'classe' => '1', 'type_compte' => 'PASSIF', 'is_active' => true, 'parent' => '1'],
            ['code' => '14', 'libelle' => 'Provisions réglementées et fonds assimilés', 'classe' => '1', 'type_compte' => 'PASSIF', 'is_active' => true, 'parent' => '1'],

            // ============ CLASSE 2 - ACTIFS IMMOBILISÉS (ACTIF) ============
            ['code' => '2', 'libelle' => 'Classe 2 - Comptes d\'Actifs Immobilisés', 'classe' => '2', 'type_compte' => 'ACTIF', 'is_active' => true],
            ['code' => '201', 'libelle' => 'Frais de développement', 'classe' => '2', 'type_compte' => 'ACTIF', 'is_active' => true, 'parent' => '2'],
            ['code' => '203', 'libelle' => 'Brevets, licences et marques', 'classe' => '2', 'type_compte' => 'ACTIF', 'is_active' => true, 'parent' => '2'],
            ['code' => '21', 'libelle' => 'Terrains', 'classe' => '2', 'type_compte' => 'ACTIF', 'is_active' => true, 'parent' => '2'],
            ['code' => '211', 'libelle' => 'Terrains nus', 'classe' => '2', 'type_compte' => 'ACTIF', 'is_active' => true, 'parent' => '21'],
            ['code' => '22', 'libelle' => 'Constructions', 'classe' => '2', 'type_compte' => 'ACTIF', 'is_active' => true, 'parent' => '2'],
            ['code' => '23', 'libelle' => 'Matériels et outillages', 'classe' => '2', 'type_compte' => 'ACTIF', 'is_active' => true, 'parent' => '2'],
            ['code' => '231', 'libelle' => 'Matériel et mobilier de bureau', 'classe' => '2', 'type_compte' => 'ACTIF', 'is_active' => true, 'parent' => '23'],
            ['code' => '235', 'libelle' => 'Matériel et mobilier informatique', 'classe' => '2', 'type_compte' => 'ACTIF', 'is_active' => true, 'parent' => '23'],
            ['code' => '24', 'libelle' => 'Immobilisations corporelles (matériel de transport, ...)', 'classe' => '2', 'type_compte' => 'ACTIF', 'is_active' => true, 'parent' => '2'],
            ['code' => '241', 'libelle' => 'Matériel de transport', 'classe' => '2', 'type_compte' => 'ACTIF', 'is_active' => true, 'parent' => '24'],
            ['code' => '25', 'libelle' => 'Avances et acomptes versés sur immobilisations', 'classe' => '2', 'type_compte' => 'ACTIF', 'is_active' => true, 'parent' => '2'],
            ['code' => '26', 'libelle' => 'Titres de participation et immobilisations financières', 'classe' => '2', 'type_compte' => 'ACTIF', 'is_active' => true, 'parent' => '2'],
            ['code' => '27', 'libelle' => 'Créances immobilisées et comptes de liaison', 'classe' => '2', 'type_compte' => 'ACTIF', 'is_active' => true, 'parent' => '2'],

            // Amortissements (comptes de contrepartie - ACTIF, solde créditeur)
            ['code' => '281', 'libelle' => 'Amortissements des immobilisations incorporelles', 'classe' => '2', 'type_compte' => 'ACTIF', 'is_active' => true, 'parent' => '2'],
            ['code' => '282', 'libelle' => 'Amortissements du matériel et outillage', 'classe' => '2', 'type_compte' => 'ACTIF', 'is_active' => true, 'parent' => '2'],
            ['code' => '283', 'libelle' => 'Amortissements des immobilisations corporelles', 'classe' => '2', 'type_compte' => 'ACTIF', 'is_active' => true, 'parent' => '2'],
            ['code' => '284', 'libelle' => 'Amortissements des immobilisations de transport', 'classe' => '2', 'type_compte' => 'ACTIF', 'is_active' => true, 'parent' => '2'],
            ['code' => '291', 'libelle' => 'Dépréciations des immobilisations incorporelles', 'classe' => '2', 'type_compte' => 'ACTIF', 'is_active' => true, 'parent' => '2'],
            ['code' => '292', 'libelle' => 'Dépréciations des immobilisations corporelles', 'classe' => '2', 'type_compte' => 'ACTIF', 'is_active' => true, 'parent' => '2'],

            // ============ CLASSE 3 - STOCKS (ACTIF) ============
            ['code' => '3', 'libelle' => 'Classe 3 - Comptes de Stocks', 'classe' => '3', 'type_compte' => 'ACTIF', 'is_active' => true],
            ['code' => '31', 'libelle' => 'Marchandises', 'classe' => '3', 'type_compte' => 'ACTIF', 'is_active' => true, 'parent' => '3'],
            ['code' => '32', 'libelle' => 'Matières premières', 'classe' => '3', 'type_compte' => 'ACTIF', 'is_active' => true, 'parent' => '3'],
            ['code' => '33', 'libelle' => 'Produits finis', 'classe' => '3', 'type_compte' => 'ACTIF', 'is_active' => true, 'parent' => '3'],
            ['code' => '391', 'libelle' => 'Dépréciations des stocks', 'classe' => '3', 'type_compte' => 'ACTIF', 'is_active' => true, 'parent' => '3'],

            // ============ CLASSE 4 - TIERS ============
            ['code' => '4', 'libelle' => 'Classe 4 - Comptes de Tiers', 'classe' => '4', 'type_compte' => 'TIERS', 'is_active' => true],
            ['code' => '401', 'libelle' => 'Fournisseurs', 'classe' => '4', 'type_compte' => 'TIERS', 'is_active' => true, 'parent' => '4'],
            ['code' => '4011', 'libelle' => 'Fournisseurs locaux', 'classe' => '4', 'type_compte' => 'TIERS', 'is_active' => true, 'parent' => '401'],
            ['code' => '404', 'libelle' => 'Fournisseurs d\'immobilisations', 'classe' => '4', 'type_compte' => 'TIERS', 'is_active' => true, 'parent' => '4'],
            ['code' => '408', 'libelle' => 'Fournisseurs, factures non parvenues', 'classe' => '4', 'type_compte' => 'TIERS', 'is_active' => true, 'parent' => '4'],
            ['code' => '41', 'libelle' => 'Clients', 'classe' => '4', 'type_compte' => 'TIERS', 'is_active' => true, 'parent' => '4'],
            ['code' => '411', 'libelle' => 'Clients', 'classe' => '4', 'type_compte' => 'TIERS', 'is_active' => true, 'parent' => '41'],
            ['code' => '416', 'libelle' => 'Clients douteux ou litigieux', 'classe' => '4', 'type_compte' => 'TIERS', 'is_active' => true, 'parent' => '41'],
            ['code' => '42', 'libelle' => 'Personnel', 'classe' => '4', 'type_compte' => 'TIERS', 'is_active' => true, 'parent' => '4'],
            ['code' => '421', 'libelle' => 'Personnel rémunérations dues', 'classe' => '4', 'type_compte' => 'TIERS', 'is_active' => true, 'parent' => '42'],
            ['code' => '425', 'libelle' => 'Personnel avances et acomptes', 'classe' => '4', 'type_compte' => 'TIERS', 'is_active' => true, 'parent' => '42'],
            ['code' => '43', 'libelle' => 'Organismes sociaux', 'classe' => '4', 'type_compte' => 'TIERS', 'is_active' => true, 'parent' => '4'],
            ['code' => '431', 'libelle' => 'Organismes sociaux cotisations salariales', 'classe' => '4', 'type_compte' => 'TIERS', 'is_active' => true, 'parent' => '43'],
            ['code' => '4311', 'libelle' => 'CNSS - part salariale', 'classe' => '4', 'type_compte' => 'TIERS', 'is_active' => true, 'parent' => '431'],
            ['code' => '432', 'libelle' => 'Organismes sociaux cotisations patronales', 'classe' => '4', 'type_compte' => 'TIERS', 'is_active' => true, 'parent' => '43'],
            ['code' => '4321', 'libelle' => 'CNSS - part patronale', 'classe' => '4', 'type_compte' => 'TIERS', 'is_active' => true, 'parent' => '432'],
            ['code' => '44', 'libelle' => 'État', 'classe' => '4', 'type_compte' => 'TIERS', 'is_active' => true, 'parent' => '4'],
            ['code' => '441', 'libelle' => 'État - impôts sur les bénéfices', 'classe' => '4', 'type_compte' => 'TIERS', 'is_active' => true, 'parent' => '44'],
            ['code' => '442', 'libelle' => 'État - impôts sur traitements et salaires', 'classe' => '4', 'type_compte' => 'TIERS', 'is_active' => true, 'parent' => '44'],
            ['code' => '444', 'libelle' => 'État - taxes sur le chiffre d\'affaires', 'classe' => '4', 'type_compte' => 'TIERS', 'is_active' => true, 'parent' => '44'],
            ['code' => '445', 'libelle' => 'État - TVA', 'classe' => '4', 'type_compte' => 'TIERS', 'is_active' => true, 'parent' => '44'],
            ['code' => '4451', 'libelle' => 'État - TVA collectée', 'classe' => '4', 'type_compte' => 'TIERS', 'is_active' => true, 'parent' => '445'],
            ['code' => '4452', 'libelle' => 'État - TVA déductible', 'classe' => '4', 'type_compte' => 'TIERS', 'is_active' => true, 'parent' => '445'],
            ['code' => '4456', 'libelle' => 'État - crédit de TVA', 'classe' => '4', 'type_compte' => 'TIERS', 'is_active' => true, 'parent' => '445'],
            ['code' => '447', 'libelle' => 'État - autres impôts et taxes', 'classe' => '4', 'type_compte' => 'TIERS', 'is_active' => true, 'parent' => '44'],
            ['code' => '45', 'libelle' => 'Associés et fondateurs', 'classe' => '4', 'type_compte' => 'TIERS', 'is_active' => true, 'parent' => '4'],
            ['code' => '46', 'libelle' => 'Autres débiteurs et créditeurs', 'classe' => '4', 'type_compte' => 'TIERS', 'is_active' => true, 'parent' => '4'],
            ['code' => '461', 'libelle' => 'Autres débiteurs et créditeurs', 'classe' => '4', 'type_compte' => 'TIERS', 'is_active' => true, 'parent' => '46'],
            ['code' => '47', 'libelle' => 'Comptes transitoires ou d\'attente', 'classe' => '4', 'type_compte' => 'TIERS', 'is_active' => true, 'parent' => '4'],
            ['code' => '470', 'libelle' => 'Comptes d\'attente et comptes de régularisation', 'classe' => '4', 'type_compte' => 'TIERS', 'is_active' => true, 'parent' => '47'],
            ['code' => '47000', 'libelle' => 'Compte d\'attente général', 'classe' => '4', 'type_compte' => 'TIERS', 'is_active' => true, 'parent' => '470'],
            ['code' => '49', 'libelle' => 'Dépréciations des comptes de tiers', 'classe' => '4', 'type_compte' => 'TIERS', 'is_active' => true, 'parent' => '4'],
            ['code' => '491', 'libelle' => 'Dépréciations des comptes clients', 'classe' => '4', 'type_compte' => 'TIERS', 'is_active' => true, 'parent' => '49'],

            // ============ CLASSE 5 - TRÉSORERIE (ACTIF) ============
            ['code' => '5', 'libelle' => 'Classe 5 - Comptes de Trésorerie', 'classe' => '5', 'type_compte' => 'TRESORERIE', 'is_active' => true],
            ['code' => '501', 'libelle' => 'Banques', 'classe' => '5', 'type_compte' => 'TRESORERIE', 'is_active' => true, 'parent' => '5'],
            ['code' => '5011', 'libelle' => 'Banque principale', 'classe' => '5', 'type_compte' => 'TRESORERIE', 'is_active' => true, 'parent' => '501'],
            ['code' => '502', 'libelle' => 'Caisse', 'classe' => '5', 'type_compte' => 'TRESORERIE', 'is_active' => true, 'parent' => '5'],
            ['code' => '53', 'libelle' => 'Titres de placement', 'classe' => '5', 'type_compte' => 'TRESORERIE', 'is_active' => true, 'parent' => '5'],
            ['code' => '54', 'libelle' => 'Régies d\'avances et accréditifs', 'classe' => '5', 'type_compte' => 'TRESORERIE', 'is_active' => true, 'parent' => '5'],
            ['code' => '58', 'libelle' => 'Virements internes', 'classe' => '5', 'type_compte' => 'TRESORERIE', 'is_active' => true, 'parent' => '5'],
            ['code' => '581', 'libelle' => 'Virements de fonds', 'classe' => '5', 'type_compte' => 'TRESORERIE', 'is_active' => true, 'parent' => '58'],
            ['code' => '59', 'libelle' => 'Dépréciations des comptes de trésorerie', 'classe' => '5', 'type_compte' => 'TRESORERIE', 'is_active' => true, 'parent' => '5'],

            // ============ CLASSE 6 - CHARGES ============
            ['code' => '6', 'libelle' => 'Classe 6 - Comptes de Charges', 'classe' => '6', 'type_compte' => 'CHARGE', 'is_active' => true],
            ['code' => '60', 'libelle' => 'Achats', 'classe' => '6', 'type_compte' => 'CHARGE', 'is_active' => true, 'parent' => '6'],
            ['code' => '601', 'libelle' => 'Achats de matières premières', 'classe' => '6', 'type_compte' => 'CHARGE', 'is_active' => true, 'parent' => '60'],
            ['code' => '602', 'libelle' => 'Achats de fournitures', 'classe' => '6', 'type_compte' => 'CHARGE', 'is_active' => true, 'parent' => '60'],
            ['code' => '61', 'libelle' => 'Transports', 'classe' => '6', 'type_compte' => 'CHARGE', 'is_active' => true, 'parent' => '6'],
            ['code' => '62', 'libelle' => 'Services extérieurs', 'classe' => '6', 'type_compte' => 'CHARGE', 'is_active' => true, 'parent' => '6'],
            ['code' => '63', 'libelle' => 'Impôts et taxes', 'classe' => '6', 'type_compte' => 'CHARGE', 'is_active' => true, 'parent' => '6'],
            ['code' => '64', 'libelle' => 'Charges de personnel', 'classe' => '6', 'type_compte' => 'CHARGE', 'is_active' => true, 'parent' => '6'],
            ['code' => '641', 'libelle' => 'Rémunérations du personnel', 'classe' => '6', 'type_compte' => 'CHARGE', 'is_active' => true, 'parent' => '64'],
            ['code' => '6411', 'libelle' => 'Salaires bruts', 'classe' => '6', 'type_compte' => 'CHARGE', 'is_active' => true, 'parent' => '641'],
            ['code' => '645', 'libelle' => 'Charges sociales', 'classe' => '6', 'type_compte' => 'CHARGE', 'is_active' => true, 'parent' => '64'],
            ['code' => '6451', 'libelle' => 'Cotisations sociales (part patronale)', 'classe' => '6', 'type_compte' => 'CHARGE', 'is_active' => true, 'parent' => '645'],
            ['code' => '646', 'libelle' => 'Autres charges sociales', 'classe' => '6', 'type_compte' => 'CHARGE', 'is_active' => true, 'parent' => '64'],
            ['code' => '65', 'libelle' => 'Frais financiers', 'classe' => '6', 'type_compte' => 'CHARGE', 'is_active' => true, 'parent' => '6'],
            ['code' => '654', 'libelle' => 'Valeur comptable des cessions d\'immobilisations', 'classe' => '6', 'type_compte' => 'CHARGE', 'is_active' => true, 'parent' => '65'],
            ['code' => '66', 'libelle' => 'Dotations aux amortissements', 'classe' => '6', 'type_compte' => 'CHARGE', 'is_active' => true, 'parent' => '6'],
            ['code' => '661', 'libelle' => 'Dotations aux amortissements', 'classe' => '6', 'type_compte' => 'CHARGE', 'is_active' => true, 'parent' => '66'],
            ['code' => '67', 'libelle' => 'Dotations aux provisions et dépréciations', 'classe' => '6', 'type_compte' => 'CHARGE', 'is_active' => true, 'parent' => '6'],
            ['code' => '68', 'libelle' => 'Charges exceptionnelles', 'classe' => '6', 'type_compte' => 'CHARGE', 'is_active' => true, 'parent' => '6'],
            ['code' => '658', 'libelle' => 'Charges diverses de gestion', 'classe' => '6', 'type_compte' => 'CHARGE', 'is_active' => true, 'parent' => '6'],

            // ============ CLASSE 7 - PRODUITS ============
            ['code' => '7', 'libelle' => 'Classe 7 - Comptes de Produits', 'classe' => '7', 'type_compte' => 'PRODUIT', 'is_active' => true],
            ['code' => '70', 'libelle' => 'Ventes', 'classe' => '7', 'type_compte' => 'PRODUIT', 'is_active' => true, 'parent' => '7'],
            ['code' => '701', 'libelle' => 'Ventes de marchandises', 'classe' => '7', 'type_compte' => 'PRODUIT', 'is_active' => true, 'parent' => '70'],
            ['code' => '702', 'libelle' => 'Ventes de produits finis', 'classe' => '7', 'type_compte' => 'PRODUIT', 'is_active' => true, 'parent' => '70'],
            ['code' => '71', 'libelle' => 'Subventions et dons', 'classe' => '7', 'type_compte' => 'PRODUIT', 'is_active' => true, 'parent' => '7'],
            ['code' => '711', 'libelle' => 'Subventions d\'exploitation (bailleurs de fonds)', 'classe' => '7', 'type_compte' => 'PRODUIT', 'is_active' => true, 'parent' => '71'],
            ['code' => '712', 'libelle' => 'Dons et legs', 'classe' => '7', 'type_compte' => 'PRODUIT', 'is_active' => true, 'parent' => '71'],
            ['code' => '72', 'libelle' => 'Production stockée', 'classe' => '7', 'type_compte' => 'PRODUIT', 'is_active' => true, 'parent' => '7'],
            ['code' => '73', 'libelle' => 'Produits financiers', 'classe' => '7', 'type_compte' => 'PRODUIT', 'is_active' => true, 'parent' => '7'],
            ['code' => '75', 'libelle' => 'Produits exceptionnels', 'classe' => '7', 'type_compte' => 'PRODUIT', 'is_active' => true, 'parent' => '7'],
            ['code' => '754', 'libelle' => 'Produits des cessions d\'immobilisations', 'classe' => '7', 'type_compte' => 'PRODUIT', 'is_active' => true, 'parent' => '75'],
            ['code' => '758', 'libelle' => 'Produits divers de gestion', 'classe' => '7', 'type_compte' => 'PRODUIT', 'is_active' => true, 'parent' => '75'],
            ['code' => '77', 'libelle' => 'Transferts de charges', 'classe' => '7', 'type_compte' => 'PRODUIT', 'is_active' => true, 'parent' => '7'],

            // ============ CLASSE 8 - RÉSULTATS ============
            ['code' => '8', 'libelle' => 'Classe 8 - Comptes de Résultats', 'classe' => '8', 'type_compte' => 'PASSIF', 'is_active' => true],
            ['code' => '81', 'libelle' => 'Résultat de l\'exercice', 'classe' => '8', 'type_compte' => 'PASSIF', 'is_active' => true, 'parent' => '8'],
            ['code' => '82', 'libelle' => 'Résultat à nouveau', 'classe' => '8', 'type_compte' => 'PASSIF', 'is_active' => true, 'parent' => '8'],
        ];

        foreach ($accounts as $account) {
            $parentId = null;
            if (!empty($account['parent'])) {
                $parentId = PlanComptable::where('entite_id', $entite->id)
                    ->where('code', $account['parent'])
                    ->value('id');
            }

            PlanComptable::updateOrCreate(
                ['entite_id' => $entite->id, 'code' => $account['code']],
                [
                    'libelle' => $account['libelle'],
                    'classe' => $account['classe'],
                    'type_compte' => $account['type_compte'],
                    'compte_parent_id' => $parentId,
                    'is_active' => $account['is_active'],
                ]
            );
        }
    }
}
