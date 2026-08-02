<?php

namespace Database\Seeders;

use App\Domain\Core\Models\FiscalPeriod;
use App\Domain\Core\Models\FiscalYear;
use App\Models\User;
use Illuminate\Database\Seeder;

class FiscalYearPeriodSeeder extends Seeder
{
    public function run(): void
    {
        if (FiscalYear::count() > 0) {
            return;
        }

        $entites = \App\Domain\Core\Models\Entite::all();
        if ($entites->isEmpty()) {
            return;
        }

        $currentYear = (int) now()->format('Y');
        $admin = User::first();

        foreach ($entites as $entite) {
            for ($year = $currentYear; $year <= $currentYear + 1; $year++) {
                $fy = FiscalYear::create([
                    'entite_id' => $entite->id,
                    'annee' => $year,
                    'date_debut' => "{$year}-01-01",
                    'date_fin' => "{$year}-12-31",
                    'statut' => $year === $currentYear ? 'OUVERT' : 'PREVU',
                    'ouvert_par' => $admin?->id,
                    'date_ouverture' => $year === $currentYear ? now() : null,
                    'notes' => "Exercice {$year}",
                ]);

                for ($month = 1; $month <= 12; $month++) {
                    $start = "{$year}-" . str_pad((string) $month, 2, '0', STR_PAD_LEFT) . "-01";
                    $end = date('Y-m-t', strtotime($start));

                    FiscalPeriod::create([
                        'fiscal_year_id' => $fy->id,
                        'mois' => $month,
                        'date_debut' => $start,
                        'date_fin' => $end,
                        'statut' => ($year === $currentYear && $month >= (int) now()->format('m')) ? 'OUVERT' : 'FERME',
                        'is_cloture' => $year < $currentYear || ($year === $currentYear && $month < (int) now()->format('m')),
                    ]);
                }
            }
        }
    }
}
