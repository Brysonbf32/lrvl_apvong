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
            // Classe 1 - Comptes de Ressources Durables (PASSIF)
            ['code' => '1', 'libelle' => 'Classe 1 - Comptes de Ressources Durables', 'classe' => '1', 'type_compte' => 'PASSIF', 'is_active' => true],
            ['code' => '101', 'libelle' => 'Capital social', 'classe' => '1', 'type_compte' => 'PASSIF', 'is_active' => true],
            ['code' => '102', 'libelle' => 'Fonds de dotation', 'classe' => '1', 'type_compte' => 'PASSIF', 'is_active' => true],
            ['code' => '106', 'libelle' => 'Réserves', 'classe' => '1', 'type_compte' => 'PASSIF', 'is_active' => true],
            ['code' => '11', 'libelle' => 'Report à nouveau', 'classe' => '1', 'type_compte' => 'PASSIF', 'is_active' => true],
            ['code' => '12', 'libelle' => 'Résultat net', 'classe' => '1', 'type_compte' => 'PASSIF', 'is_active' => true],

            // Classe 2 - Comptes d'Actifs Immobilisés (ACTIF)
            ['code' => '2', 'libelle' => 'Classe 2 - Comptes d\'Actifs Immobilisés', 'classe' => '2', 'type_compte' => 'ACTIF', 'is_active' => true],
            ['code' => '201', 'libelle' => 'Frais de développement', 'classe' => '2', 'type_compte' => 'ACTIF', 'is_active' => true],
            ['code' => '203', 'libelle' => 'Brevets, licences et marques', 'classe' => '2', 'type_compte' => 'ACTIF', 'is_active' => true],
            ['code' => '21', 'libelle' => 'Terrains', 'classe' => '2', 'type_compte' => 'ACTIF', 'is_active' => true],
            ['code' => '22', 'libelle' => 'Constructions', 'classe' => '2', 'type_compte' => 'ACTIF', 'is_active' => true],
            ['code' => '23', 'libelle' => 'Matériels et outillages', 'classe' => '2', 'type_compte' => 'ACTIF', 'is_active' => true],
            ['code' => '24', 'libelle' => 'Immobilisations corporelles', 'classe' => '2', 'type_compte' => 'ACTIF', 'is_active' => true],
            ['code' => '25', 'libelle' => 'Créances immobilisées', 'classe' => '2', 'type_compte' => 'ACTIF', 'is_active' => true],

            // Classe 3 - Comptes de Stocks (ACTIF)
            ['code' => '3', 'libelle' => 'Classe 3 - Comptes de Stocks', 'classe' => '3', 'type_compte' => 'ACTIF', 'is_active' => true],
            ['code' => '31', 'libelle' => 'Marchandises', 'classe' => '3', 'type_compte' => 'ACTIF', 'is_active' => true],
            ['code' => '32', 'libelle' => 'Matières premières', 'classe' => '3', 'type_compte' => 'ACTIF', 'is_active' => true],
            ['code' => '33', 'libelle' => 'Produits finis', 'classe' => '3', 'type_compte' => 'ACTIF', 'is_active' => true],

            // Classe 4 - Comptes de Tiers (PASSIF / ACTIF)
            ['code' => '4', 'libelle' => 'Classe 4 - Comptes de Tiers', 'classe' => '4', 'type_compte' => 'PASSIF', 'is_active' => true],
            ['code' => '401', 'libelle' => 'Fournisseurs', 'classe' => '4', 'type_compte' => 'PASSIF', 'is_active' => true],
            ['code' => '404', 'libelle' => 'Fournisseurs d\'immobilisations', 'classe' => '4', 'type_compte' => 'PASSIF', 'is_active' => true],
            ['code' => '41', 'libelle' => 'Clients', 'classe' => '4', 'type_compte' => 'ACTIF', 'is_active' => true],
            ['code' => '421', 'libelle' => 'Personnel', 'classe' => '4', 'type_compte' => 'PASSIF', 'is_active' => true],
            ['code' => '431', 'libelle' => 'Organismes sociaux', 'classe' => '4', 'type_compte' => 'PASSIF', 'is_active' => true],
            ['code' => '44', 'libelle' => 'État', 'classe' => '4', 'type_compte' => 'PASSIF', 'is_active' => true],
            ['code' => '45', 'libelle' => 'Associés', 'classe' => '4', 'type_compte' => 'PASSIF', 'is_active' => true],
            ['code' => '47', 'libelle' => 'Comptes transitoires', 'classe' => '4', 'type_compte' => 'PASSIF', 'is_active' => true],

            // Classe 5 - Comptes de Trésorerie (ACTIF)
            ['code' => '5', 'libelle' => 'Classe 5 - Comptes de Trésorerie', 'classe' => '5', 'type_compte' => 'ACTIF', 'is_active' => true],
            ['code' => '501', 'libelle' => 'Banques', 'classe' => '5', 'type_compte' => 'ACTIF', 'is_active' => true],
            ['code' => '502', 'libelle' => 'Caisse', 'classe' => '5', 'type_compte' => 'ACTIF', 'is_active' => true],
            ['code' => '53', 'libelle' => 'Titres de placement', 'classe' => '5', 'type_compte' => 'ACTIF', 'is_active' => true],

            // Classe 6 - Comptes de Charges (CHARGE)
            ['code' => '6', 'libelle' => 'Classe 6 - Comptes de Charges', 'classe' => '6', 'type_compte' => 'CHARGE', 'is_active' => true],
            ['code' => '60', 'libelle' => 'Achats', 'classe' => '6', 'type_compte' => 'CHARGE', 'is_active' => true],
            ['code' => '61', 'libelle' => 'Transports', 'classe' => '6', 'type_compte' => 'CHARGE', 'is_active' => true],
            ['code' => '62', 'libelle' => 'Services extérieurs', 'classe' => '6', 'type_compte' => 'CHARGE', 'is_active' => true],
            ['code' => '63', 'libelle' => 'Impôts et taxes', 'classe' => '6', 'type_compte' => 'CHARGE', 'is_active' => true],
            ['code' => '64', 'libelle' => 'Charges de personnel', 'classe' => '6', 'type_compte' => 'CHARGE', 'is_active' => true],
            ['code' => '65', 'libelle' => 'Frais financiers', 'classe' => '6', 'type_compte' => 'CHARGE', 'is_active' => true],
            ['code' => '66', 'libelle' => 'Dotations aux amortissements', 'classe' => '6', 'type_compte' => 'CHARGE', 'is_active' => true],

            // Classe 7 - Comptes de Produits (PRODUIT)
            ['code' => '7', 'libelle' => 'Classe 7 - Comptes de Produits', 'classe' => '7', 'type_compte' => 'PRODUIT', 'is_active' => true],
            ['code' => '70', 'libelle' => 'Ventes', 'classe' => '7', 'type_compte' => 'PRODUIT', 'is_active' => true],
            ['code' => '71', 'libelle' => 'Subventions', 'classe' => '7', 'type_compte' => 'PRODUIT', 'is_active' => true],
            ['code' => '72', 'libelle' => 'Production stockée', 'classe' => '7', 'type_compte' => 'PRODUIT', 'is_active' => true],
            ['code' => '73', 'libelle' => 'Produits financiers', 'classe' => '7', 'type_compte' => 'PRODUIT', 'is_active' => true],
            ['code' => '75', 'libelle' => 'Produits exceptionnels', 'classe' => '7', 'type_compte' => 'PRODUIT', 'is_active' => true],

            // Classe 8 - Comptes de Résultats
            ['code' => '8', 'libelle' => 'Classe 8 - Comptes de Résultats', 'classe' => '8', 'type_compte' => 'PASSIF', 'is_active' => true],
            ['code' => '81', 'libelle' => 'Résultat des ventes', 'classe' => '8', 'type_compte' => 'PASSIF', 'is_active' => true],
        ];

        foreach ($accounts as $account) {
            PlanComptable::firstOrCreate(
                ['entite_id' => $entite->id, 'code' => $account['code']],
                [
                    'libelle' => $account['libelle'],
                    'classe' => $account['classe'],
                    'type_compte' => $account['type_compte'],
                    'is_active' => $account['is_active'],
                ]
            );
        }
    }
}
