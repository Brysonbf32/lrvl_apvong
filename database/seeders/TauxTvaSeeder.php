<?php

namespace Database\Seeders;

use App\Domain\Comptabilite\Models\TauxTva;
use Illuminate\Database\Seeder;

/**
 * Taux de TVA applicables selon le pays / exercice (SYSCOHADA).
 *
 * Le taux par défaut correspond à la TVA à 18 % (RD Congo) ; les autres taux
 * sont fournis pour couvrir les contextes OHADA voisins (16 % Cameroun, 19 %,
 * etc.) ainsi que le taux réduit / exonération.
 */
class TauxTvaSeeder extends Seeder
{
    public function run(): void
    {
        $taux = [
            ['libelle' => 'TVA normale', 'taux' => 18.00, 'is_active' => true],
            ['libelle' => 'TVA interne', 'taux' => 16.00, 'is_active' => true],
            ['libelle' => 'TVA réduit', 'taux' => 10.00, 'is_active' => false],
            ['libelle' => 'TVA 5%', 'taux' => 5.00, 'is_active' => false],
            ['libelle' => 'TVA importation', 'taux' => 16.00, 'is_active' => true],
            ['libelle' => 'Exonéré', 'taux' => 0.00, 'is_active' => true],
        ];

        foreach ($taux as $row) {
            TauxTva::updateOrCreate(
                ['taux' => $row['taux'], 'libelle' => $row['libelle']],
                ['is_active' => $row['is_active']],
            );
        }
    }
}