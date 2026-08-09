<?php

namespace Database\Seeders;

use App\Domain\Immobilisations\Models\CategorieImmobilisation;
use Illuminate\Database\Seeder;

class ImmobilisationReferenceSeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['nom' => 'Ordinateur', 'duree_amortissement_annees' => 4, 'methode_amortissement' => 'LINEAIRE'],
            ['nom' => 'Imprimante', 'duree_amortissement_annees' => 5, 'methode_amortissement' => 'LINEAIRE'],
            ['nom' => 'Véhicule', 'duree_amortissement_annees' => 5, 'methode_amortissement' => 'LINEAIRE'],
            ['nom' => 'Groupe électrogène', 'duree_amortissement_annees' => 10, 'methode_amortissement' => 'LINEAIRE'],
            ['nom' => 'Mobilier', 'duree_amortissement_annees' => 10, 'methode_amortissement' => 'LINEAIRE'],
            ['nom' => 'Matériel médical', 'duree_amortissement_annees' => 7, 'methode_amortissement' => 'LINEAIRE'],
            ['nom' => 'Machine', 'duree_amortissement_annees' => 10, 'methode_amortissement' => 'LINEAIRE'],
            ['nom' => 'Équipement', 'duree_amortissement_annees' => 5, 'methode_amortissement' => 'LINEAIRE'],
        ];

        foreach ($categories as $data) {
            CategorieImmobilisation::firstOrCreate(['nom' => $data['nom']], $data);
        }

        $this->command?->info(count($categories) . ' catégories d\'immobilisations référencées.');
    }
}
