<?php

declare(strict_types=1);

namespace App\Http\Livewire\Paie;

use App\Domain\Paie\Models\BulletinPaie;
use App\Domain\Paie\Models\PaiementSalaire;
use Livewire\Attributes\Computed;
use Livewire\Component;

class PaieDashboard extends Component
{
    public int $chartVersion = 0;

    #[Computed(persist: false)]
    public function kpis(): array
    {
        $periode = now()->format('Y-m');

        return [
            'masse_mensuelle' => (float) BulletinPaie::where('periode', $periode)->sum('salaire_brut'),
            'net_mensuel' => (float) BulletinPaie::where('periode', $periode)->sum('salaire_net'),
            'effectifs' => (int) BulletinPaie::where('periode', $periode)->count(),
            'en_attente_paiement' => (int) BulletinPaie::where('periode', $periode)->where('statut', '!=', 'PAYE')->count(),
        ];
    }

    #[Computed(persist: false)]
    public function evolutionDonnees(): array
    {
        $labels = [];
        $bruts = [];
        $nets = [];

        for ($i = 11; $i >= 0; $i--) {
            $date = now()->subMonths($i);
            $periode = $date->format('Y-m');
            $labels[] = $date->format('M y');
            $bruts[] = (float) BulletinPaie::where('periode', $periode)->sum('salaire_brut');
            $nets[] = (float) BulletinPaie::where('periode', $periode)->sum('salaire_net');
        }

        return ['labels' => $labels, 'bruts' => $bruts, 'nets' => $nets];
    }

    #[Computed(persist: false)]
    public function paiementStatutDonnees(): array
    {
        $labelsMap = ['EFFECTUE' => 'Effectué', 'EN_ATTENTE' => 'En attente', 'ECHOUE' => 'Échoué'];
        $labels = [];
        $values = [];

        $counts = PaiementSalaire::selectRaw('statut, COUNT(*) as total')
            ->groupBy('statut')
            ->pluck('total', 'statut');

        foreach ($counts as $statut => $count) {
            $labels[] = $labelsMap[$statut] ?? $statut;
            $values[] = (int) $count;
        }

        return ['labels' => $labels, 'values' => $values];
    }

    #[Computed(persist: false)]
    public function paiementModeDonnees(): array
    {
        $labelsMap = ['VIREMENT' => 'Virement', 'CHEQUE' => 'Chèque', 'ESPECES' => 'Espèces'];
        $labels = [];
        $values = [];

        $counts = PaiementSalaire::selectRaw('mode_paiement, COUNT(*) as total')
            ->groupBy('mode_paiement')
            ->pluck('total', 'mode_paiement');

        foreach ($counts as $mode => $count) {
            $labels[] = $labelsMap[$mode] ?? $mode;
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
        return view('livewire.paie.paie-dashboard');
    }
}
