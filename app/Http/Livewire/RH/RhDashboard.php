<?php

declare(strict_types=1);

namespace App\Http\Livewire\RH;

use App\Domain\RH\Models\Conge;
use App\Domain\RH\Models\Contrat;
use App\Domain\RH\Models\Departement;
use App\Domain\RH\Models\Employe;
use App\Domain\RH\Models\Poste;
use App\Domain\RH\Models\Presence;
use App\Domain\RH\Models\Recrutement;
use Livewire\Attributes\Computed;
use Livewire\Component;

class RhDashboard extends Component
{
    public int $chartVersion = 0;

    #[Computed(persist: false)]
    public function kpis(): array
    {
        return [
            'effectif_total' => (int) Employe::count(),
            'employes_actifs' => (int) Employe::where('statut', 'ACTIF')->count(),
            'en_conge' => (int) Employe::where('statut', 'CONGE')->count(),
            'departements' => (int) Departement::where('statut', 'ACTIF')->count(),
            'postes' => (int) Poste::count(),
            'contrats_actifs' => (int) Contrat::where('statut', 'ACTIF')->count(),
            'conges_attente' => (int) Conge::where('statut', 'EN_ATTENTE')->count(),
            'recrutements_ouverts' => (int) Recrutement::where('statut', 'OUVERT')->count(),
        ];
    }

    #[Computed(persist: false)]
    public function effectifDepartementDonnees(): array
    {
        $labels = [];
        $values = [];

        $rows = Employe::query()
            ->selectRaw('COALESCE(departements.nom, \'Sans département\') as label, COUNT(*) as total')
            ->leftJoin('departements', 'departements.id', '=', 'employes.departement_id')
            ->groupBy('label')
            ->orderByDesc('total')
            ->limit(8)
            ->get();

        foreach ($rows as $row) {
            $labels[] = $row->label;
            $values[] = (int) $row->total;
        }

        return ['labels' => $labels, 'values' => $values];
    }

    #[Computed(persist: false)]
    public function effectifStatutDonnees(): array
    {
        $labelsMap = ['ACTIF' => 'Actif', 'CONGE' => 'En congé', 'SUSPENDU' => 'Suspendu', 'SORTIE' => 'Sorti'];
        $labels = [];
        $values = [];

        $counts = Employe::selectRaw('statut, COUNT(*) as total')->groupBy('statut')->pluck('total', 'statut');

        foreach ($counts as $statut => $count) {
            $labels[] = $labelsMap[$statut] ?? $statut;
            $values[] = (int) $count;
        }

        return ['labels' => $labels, 'values' => $values];
    }

    #[Computed(persist: false)]
    public function congeDonnees(): array
    {
        $labels = [];
        $values = [];

        $rows = Conge::query()
            ->whereNotNull('date_debut')
            ->selectRaw('DATE_FORMAT(date_debut, \'%Y-%m\') as periode, SUM(COALESCE(nb_jours, 0)) as total')
            ->groupBy('periode')
            ->orderBy('periode')
            ->limit(12)
            ->get();

        foreach ($rows as $row) {
            $labels[] = \Illuminate\Support\Carbon::parse($row->periode.'-01')->translatedFormat('M y');
            $values[] = (float) $row->total;
        }

        return ['labels' => $labels, 'values' => $values];
    }

    #[Computed(persist: false)]
    public function presenceDonnees(): array
    {
        $labelsMap = ['PRESENT' => 'Présent', 'ABSENT' => 'Absent', 'RETARD' => 'En retard', 'CONGE' => 'En congé', 'MISSION' => 'Mission'];
        $labels = [];
        $values = [];

        $counts = Presence::query()
            ->where('date_jour', 'like', now()->format('Y-m').'%')
            ->selectRaw('statut, COUNT(*) as total')
            ->groupBy('statut')
            ->pluck('total', 'statut');

        foreach ($counts as $statut => $count) {
            $labels[] = $labelsMap[$statut] ?? $statut;
            $values[] = (int) $count;
        }

        return ['labels' => $labels, 'values' => $values];
    }

    public function mount(): void
    {
        $this->chartVersion = now()->timestamp;
    }

    public function render()
    {
        return view('livewire.rh.rh-dashboard');
    }
}
