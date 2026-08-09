<?php

declare(strict_types=1);

namespace App\Http\Livewire\Tresorerie;

use App\Domain\Tresorerie\Models\DemandePaiement;
use App\Domain\Tresorerie\Models\Financement;
use App\Domain\Tresorerie\Models\FinancialAccount;
use App\Domain\Tresorerie\Models\MouvementTresorerie;
use App\Domain\Tresorerie\Models\PrevisionTresorerie;
use App\Services\TreasuryService;
use Livewire\Attributes\Computed;
use Livewire\Component;

class TresorerieDashboard extends Component
{
    public int $chartVersion = 0;

    #[Computed(persist: false)]
    public function kpis(): array
    {
        $treasury = app(TreasuryService::class);
        $mois = now()->format('Y-m');

        return [
            'solde_banque' => $treasury->soldeBanque(),
            'solde_caisse' => $treasury->soldeCaisse(),
            'solde_disponible' => $treasury->soldeDisponible(),
            'encaissements_mois' => (float) MouvementTresorerie::where('type_mouvement', MouvementTresorerie::TYPE_ENCASHMENT)
                ->where('statut', 'valide')
                ->where('date_mouvement', 'like', $mois.'%')
                ->sum('montant'),
            'decaissements_mois' => (float) MouvementTresorerie::where('type_mouvement', MouvementTresorerie::TYPE_DISBURSEMENT)
                ->where('statut', 'valide')
                ->where('date_mouvement', 'like', $mois.'%')
                ->sum('montant'),
            'financements_actifs' => (int) Financement::where('statut', 'ACTIF')->count(),
            'montant_financements' => (float) Financement::where('statut', 'ACTIF')->sum('montant_accorde'),
            'demandes_attente' => (int) DemandePaiement::whereIn('statut', ['SOUMIS', 'VALIDE_RESPONSABLE', 'VALIDE_FINANCE', 'VALIDE_DIRECTION'])->count(),
        ];
    }

    #[Computed(persist: false)]
    public function fluxDonnees(): array
    {
        $labels = [];
        $encaissements = [];
        $decaissements = [];

        $rows = MouvementTresorerie::query()
            ->where('statut', 'valide')
            ->whereYear('date_mouvement', now()->year)
            ->selectRaw('MONTH(date_mouvement) as m, type_mouvement, SUM(COALESCE(montant, 0)) as total')
            ->groupBy('m', 'type_mouvement')
            ->get();

        $encParMois = [];
        $decParMois = [];
        foreach ($rows as $row) {
            if ($row->type_mouvement === MouvementTresorerie::TYPE_ENCASHMENT) {
                $encParMois[(int) $row->m] = (float) $row->total;
            } elseif ($row->type_mouvement === MouvementTresorerie::TYPE_DISBURSEMENT) {
                $decParMois[(int) $row->m] = (float) $row->total;
            }
        }

        for ($i = 1; $i <= 12; $i++) {
            $labels[] = now()->month($i)->translatedFormat('M');
            $encaissements[] = $encParMois[$i] ?? 0;
            $decaissements[] = $decParMois[$i] ?? 0;
        }

        return ['labels' => $labels, 'encaissements' => $encaissements, 'decaissements' => $decaissements];
    }

    #[Computed(persist: false)]
    public function soldeCompteDonnees(): array
    {
        $labels = [];
        $values = [];

        $rows = FinancialAccount::query()
            ->selectRaw('nom, solde_actuel')
            ->orderByDesc('solde_actuel')
            ->limit(8)
            ->get();

        foreach ($rows as $row) {
            $labels[] = $row->nom;
            $values[] = (float) $row->solde_actuel;
        }

        return ['labels' => $labels, 'values' => $values];
    }

    #[Computed(persist: false)]
    public function previsionDonnees(): array
    {
        $labels = [];
        $prevu = [];
        $reel = [];

        $rows = PrevisionTresorerie::query()
            ->selectRaw('periode, SUM(COALESCE(montant_prevu, 0)) as prevu, SUM(COALESCE(montant_reel, 0)) as reel')
            ->groupBy('periode')
            ->orderByDesc('periode')
            ->limit(6)
            ->get()
            ->reverse()
            ->values();

        foreach ($rows as $row) {
            $labels[] = $row->periode;
            $prevu[] = (float) $row->prevu;
            $reel[] = (float) $row->reel;
        }

        return ['labels' => $labels, 'prevu' => $prevu, 'reel' => $reel];
    }

    #[Computed(persist: false)]
    public function demandeStatutDonnees(): array
    {
        $labelsMap = [
            'BROUILLON' => 'Brouillon',
            'SOUMIS' => 'Valid. Responsable',
            'VALIDE_RESPONSABLE' => 'Valid. Finance',
            'VALIDE_FINANCE' => 'Valid. Direction',
            'VALIDE_DIRECTION' => 'Décaissement',
            'DECAISSE' => 'Comptabilisation',
            'COMPTABILISE' => 'Clôture',
            'CLOTURE' => 'Clôturé',
            'REJETE_RESPONSABLE' => 'Rejeté Resp.',
            'REJETE_FINANCE' => 'Rejeté Fin.',
            'REJETE_DIRECTION' => 'Rejeté Dir.',
        ];
        $labels = [];
        $values = [];

        $counts = DemandePaiement::selectRaw('statut, COUNT(*) as total')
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
        return view('livewire.tresorerie.tresorerie-dashboard');
    }
}
