<?php

namespace App\Http\Livewire\Core;

use App\Domain\Tresorerie\Models\MouvementTresorerie;
use App\Services\DashboardService;
use Livewire\Component;

class Dashboard extends Component
{
    public bool $loaded = false;

    public float $soldeBanque = 0;

    public float $soldeCaisse = 0;

    public float $soldeDisponible = 0;

    public int $totalEmployes = 0;

    public int $projetsActifs = 0;

    public float $budgetAnnuel = 0;

    public float $budgetConsomme = 0;

    public float $budgetDisponible = 0;

    public float $depensesMois = 0;

    public float $recettesMois = 0;

    public float $totalProduits = 0;

    public float $totalCharges = 0;

    public float $resultatNet = 0;

    public float $tauxExecution = 0;

    public array $recentTransactions = [];

    public array $recettesParMois = [];

    public array $depensesParMois = [];

    public string $userName = '';

    public function mount(): void
    {
        $user = auth()->user();
        $this->userName = $user?->prenom.' '.$user?->nom;
    }

    public function loadStats(DashboardService $dashboard): void
    {
        $kpi = $dashboard->kpi();
        $this->soldeBanque = $kpi['solde_banque'];
        $this->soldeCaisse = $kpi['solde_caisse'];
        $this->soldeDisponible = $kpi['solde_disponible'];
        $this->totalEmployes = $kpi['total_employes'];
        $this->projetsActifs = $kpi['projets_actifs'];
        $this->budgetAnnuel = $kpi['budget_annuel'];
        $this->budgetConsomme = $kpi['budget_consomme'];
        $this->budgetDisponible = $kpi['budget_disponible'];
        $this->depensesMois = $kpi['depenses_mois'];
        $this->recettesMois = $kpi['revenus_mois'];
        $this->totalProduits = $kpi['total_produits'];
        $this->totalCharges = $kpi['total_charges'];
        $this->resultatNet = $kpi['resultat_net'];
        $this->tauxExecution = $this->budgetAnnuel > 0
            ? round(($this->budgetConsomme / $this->budgetAnnuel) * 100, 1)
            : 0;

        $this->recentTransactions = $dashboard->mouvementsRecents(5);

        [$recettes, $depenses] = $this->montantsParMois();
        $this->recettesParMois = $recettes;
        $this->depensesParMois = $depenses;

        $this->loaded = true;

        $this->dispatch('stats-loaded');
    }

    private function montantsParMois(): array
    {
        $rows = MouvementTresorerie::whereYear('date_mouvement', now()->year)
            ->where('statut', 'valide')
            ->selectRaw('MONTH(date_mouvement) as m, type_mouvement, SUM(montant) as total')
            ->groupBy('m', 'type_mouvement')
            ->get();

        $recettes = array_fill(0, 12, 0.0);
        $depenses = array_fill(0, 12, 0.0);

        foreach ($rows as $row) {
            $idx = (int) $row->m - 1;
            if ($idx < 0 || $idx > 11) {
                continue;
            }
            if ($row->type_mouvement === 'encaissement') {
                $recettes[$idx] = (float) $row->total;
            } elseif ($row->type_mouvement === 'decaissement') {
                $depenses[$idx] = (float) $row->total;
            }
        }

        return [$recettes, $depenses];
    }

    public function render()
    {
        return view('livewire.core.dashboard')
            ->layout('components.layouts.erp');
    }
}
