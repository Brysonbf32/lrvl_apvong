<?php

declare(strict_types=1);

namespace App\Http\Livewire\Immobilisations;

use App\Domain\Immobilisations\Models\Amortissement;
use App\Domain\Immobilisations\Models\Immobilisation;
use App\Domain\Immobilisations\Models\Maintenance;
use Illuminate\Support\Carbon;
use Livewire\Attributes\Computed;
use Livewire\Component;

class ImmobilisationDashboard extends Component
{
    public int $chartVersion = 0;

    #[Computed(persist: false)]
    public function kpis(): array
    {
        $total = Immobilisation::count();
        $valeurBrute = (float) Immobilisation::sum('valeur_acquisition');

        $vnc = 0.0;
        $cumule = 0.0;
        Immobilisation::query()->withSum('amortissements as cumul', 'amortissement_periode')->chunk(200, function ($items) use (&$vnc, &$cumule) {
            foreach ($items as $item) {
                $itemCumul = (float) ($item->cumul ?? 0);
                $cumule += $itemCumul;
                if (! in_array($item->statut, ['CEDE', 'MIS_AU_REBUT'], true)) {
                    $vnc += max(0, $item->baseAmortissable() - $itemCumul);
                }
            }
        });

        $enReparation = (int) Immobilisation::where('statut', 'EN_REPARATION')->count();
        $aCeder = (int) Immobilisation::where('statut', 'A_CEDER')->count();
        $amortis = (int) Immobilisation::where('statut', 'ENTIEREMENT_AMORTI')->count();
        $reparationsCout = (float) Maintenance::where('type_maintenance', 'REPARATION')->sum('cout_reel');

        return [
            'total' => $total,
            'valeur_brute' => $valeurBrute,
            'vnc' => $vnc,
            'cumule' => $cumule,
            'en_reparation' => $enReparation,
            'a_ceder' => $aCeder,
            'amortis' => $amortis,
            'reparations_cout' => $reparationsCout,
        ];
    }

    #[Computed(persist: false)]
    public function categorieDonnees(): array
    {
        $labels = [];
        $values = [];
        $rows = Immobilisation::query()
            ->selectRaw('categories_immobilisations.nom as label, SUM(immobilisations.valeur_acquisition) as total')
            ->join('categories_immobilisations', 'categories_immobilisations.id', '=', 'immobilisations.categorie_id')
            ->groupBy('categories_immobilisations.nom')
            ->orderByDesc('total')
            ->limit(8)
            ->get();

        foreach ($rows as $row) {
            $labels[] = $row->label;
            $values[] = (float) $row->total;
        }

        return ['labels' => $labels, 'values' => $values];
    }

    #[Computed(persist: false)]
    public function statutDonnees(): array
    {
        $labels = [];
        $values = [];
        $counts = Immobilisation::selectRaw('statut, COUNT(*) as total')->groupBy('statut')->pluck('total', 'statut');

        foreach ($counts as $statut => $count) {
            $labels[] = Immobilisation::STATUTS[$statut] ?? $statut;
            $values[] = (int) $count;
        }

        return ['labels' => $labels, 'values' => $values];
    }

    #[Computed(persist: false)]
    public function evolutionDonnees(): array
    {
        $labels = [];
        $cumules = [];
        $mensualites = [];

        for ($i = 11; $i >= 0; $i--) {
            $date = now()->subMonths($i);
            $periode = $date->format('Y-m');
            $labels[] = $date->format('M y');
            $mensualites[] = (float) Amortissement::where('periode', $periode)->sum('amortissement_periode');
            $cumules[] = (float) Amortissement::where('periode', '<=', $periode)->sum('amortissement_periode');
        }

        return ['labels' => $labels, 'cumules' => $cumules, 'mensualites' => $mensualites];
    }

    #[Computed(persist: false)]
    public function valeurDepartementDonnees(): array
    {
        $labels = [];
        $values = [];
        $rows = Immobilisation::query()
            ->selectRaw('COALESCE(departements.nom, \'Sans département\') as label, SUM(immobilisations.valeur_acquisition) as total')
            ->leftJoin('departements', 'departements.id', '=', 'immobilisations.departement_id')
            ->groupBy('label')
            ->orderByDesc('total')
            ->limit(8)
            ->get();

        foreach ($rows as $row) {
            $labels[] = $row->label;
            $values[] = (float) $row->total;
        }

        return ['labels' => $labels, 'values' => $values];
    }

    #[Computed(persist: false)]
    public function reparationsCoutDonnees(): array
    {
        $labels = [];
        $values = [];
        $rows = Maintenance::query()
            ->selectRaw('DATE_FORMAT(date_maintenance, \'%Y-%m\') as periode, SUM(COALESCE(cout_reel, cout_estime, 0)) as total')
            ->where('type_maintenance', 'REPARATION')
            ->whereNotNull('date_maintenance')
            ->groupBy('periode')
            ->orderBy('periode')
            ->limit(12)
            ->get();

        foreach ($rows as $row) {
            $labels[] = Carbon::parse($row->periode.'-01')->format('M y');
            $values[] = (float) $row->total;
        }

        return ['labels' => $labels, 'values' => $values];
    }

    public function mount(): void
    {
        $this->chartVersion = now()->timestamp;
    }

    public function render()
    {
        return view('livewire.immobilisations.immobilisation-dashboard');
    }
}
