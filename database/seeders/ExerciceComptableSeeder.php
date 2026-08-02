<?php

namespace Database\Seeders;

use App\Domain\Comptabilite\Models\ExerciceComptable;
use Illuminate\Database\Seeder;

class ExerciceComptableSeeder extends Seeder
{
    public function run(): void
    {
        // Vérifier si la table est vide
        if (ExerciceComptable::count() > 0) {
            return;
        }

        // Créer quelques exercices de test pour les 5 dernières années
        $entites = \App\Domain\Core\Models\Entite::all();
        
        if ($entites->isEmpty()) {
            // Si aucune entité n'existe, on ne peut pas créer d'exercices
            return;
        }

        $currentYear = date('Y');
        
        foreach ($entites as $entite) {
            for ($year = $currentYear - 2; $year <= $currentYear + 1; $year++) {
                $statut = $year < $currentYear ? 'CLOTURE' : ($year === $currentYear ? 'EN_COURS' : 'OUVERT');
                
                ExerciceComptable::create([
                    'entite_id' => $entite->id,
                    'annee' => $year,
                    'date_debut' => $year . '-01-01',
                    'date_fin' => $year . '-12-31',
                    'statut' => $statut,
                    'cloture_par' => $year < $currentYear ? 1 : null,
                    'date_cloture' => $year < $currentYear ? now()->subYears($currentYear - $year) : null,
                ]);
            }
        }
    }
}