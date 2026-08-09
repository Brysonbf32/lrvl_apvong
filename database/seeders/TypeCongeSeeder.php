<?php

namespace Database\Seeders;

use App\Domain\RH\Models\TypeConge;
use Illuminate\Database\Seeder;

class TypeCongeSeeder extends Seeder
{
    public function run(): void
    {
        $types = [
            ['nom' => 'Congé annuel', 'nb_jours_par_an' => 24, 'solde_reportable' => true],
            ['nom' => 'Congé maladie', 'nb_jours_par_an' => 90, 'solde_reportable' => false],
            ['nom' => 'Congé maternité', 'nb_jours_par_an' => 98, 'solde_reportable' => false],
            ['nom' => 'Congé paternité', 'nb_jours_par_an' => 10, 'solde_reportable' => false],
            ['nom' => 'Congé de deuil', 'nb_jours_par_an' => 5, 'solde_reportable' => false],
            ['nom' => 'Congé exceptionnel', 'nb_jours_par_an' => 3, 'solde_reportable' => false],
            ['nom' => 'Congé sans solde', 'nb_jours_par_an' => null, 'solde_reportable' => false],
        ];

        foreach ($types as $type) {
            TypeConge::firstOrCreate(
                ['nom' => $type['nom']],
                $type,
            );
        }
    }
}
