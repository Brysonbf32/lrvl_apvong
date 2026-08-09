<?php

declare(strict_types=1);

namespace App\Http\Livewire\Comptabilite;

use App\Domain\Comptabilite\Models\Budget;
use App\Domain\Comptabilite\Models\DeclarationTva;
use App\Domain\Comptabilite\Models\EcritureComptable;
use App\Domain\Comptabilite\Models\ExerciceComptable;
use App\Domain\Comptabilite\Models\Journal;
use App\Domain\RH\Models\Departement;
use App\Services\BudgetService;
use App\Services\ReportingService;
use Illuminate\Support\Facades\DB;
use Livewire\Attributes\Computed;
use Livewire\Component;

class ComptabiliteDashboard extends Component
{
    public int $chartVersion = 0;

    #[Computed(persist: false)]
    public function kpis(): array
    {
        $budgetAnnuel = app(BudgetService::class)->budgetAnnuel(now()->year);
        $incomeStatement = app(ReportingService::class)->incomeStatement();

        return [
            'ecritures' => (int) EcritureComptable::count(),
            'montant_total' => (float) EcritureComptable::sum('montant_total'),
            'exercices_ouverts' => (int) ExerciceComptable::where('statut', 'OUVERT')->count(),
            'journaux_actifs' => (int) Journal::where('statut', 'actif')->count(),
            'budget_prevu' => (float) $budgetAnnuel['total_prevu'],
            'budget_engage' => (float) $budgetAnnuel['total_engage'],
            'budget_realise' => (float) $budgetAnnuel['total_realise'],
            'budget_disponible' => (float) $budgetAnnuel['total_disponible'],
            'total_produits' => (float) $incomeStatement['total_income'],
            'total_charges' => (float) $incomeStatement['total_expenses'],
            'resultat_net' => (float) $incomeStatement['net_result'],
            'tva_a_payer' => (float) DeclarationTva::where('periode', 'like', now()->year.'-%')->sum('montant_du'),
        ];
    }

    #[Computed(persist: false)]
    public function evolutionDonnees(): array
    {
        $labels = [];
        $values = [];

        $rows = EcritureComptable::query()
            ->whereYear('date_ecriture', now()->year)
            ->selectRaw('MONTH(date_ecriture) as m, SUM(COALESCE(montant_total, 0)) as total')
            ->groupBy('m')
            ->orderBy('m')
            ->get();

        $parMois = $rows->pluck('total', 'm');

        for ($i = 1; $i <= 12; $i++) {
            $labels[] = now()->month($i)->translatedFormat('M');
            $values[] = (float) ($parMois[$i] ?? 0);
        }

        return ['labels' => $labels, 'values' => $values];
    }

    #[Computed(persist: false)]
    public function journalDonnees(): array
    {
        $labels = [];
        $debits = [];
        $credits = [];

        $rows = DB::table('lignes_ecritures as le')
            ->join('ecritures_comptables as e', 'e.id', '=', 'le.ecriture_id')
            ->join('journaux as j', 'j.id', '=', 'e.journal_id')
            ->select('j.libelle', DB::raw('SUM(COALESCE(le.debit, 0)) as debit'), DB::raw('SUM(COALESCE(le.credit, 0)) as credit'))
            ->groupBy('j.id', 'j.libelle')
            ->orderByDesc(DB::raw('SUM(COALESCE(le.debit, 0)) + SUM(COALESCE(le.credit, 0))'))
            ->limit(8)
            ->get();

        foreach ($rows as $row) {
            $labels[] = $row->libelle;
            $debits[] = (float) $row->debit;
            $credits[] = (float) $row->credit;
        }

        return ['labels' => $labels, 'debits' => $debits, 'credits' => $credits];
    }

    #[Computed(persist: false)]
    public function budgetDonnees(): array
    {
        $labels = [];
        $prevu = [];
        $realise = [];

        $rows = Budget::query()
            ->selectRaw('COALESCE(departements.nom, \'Sans département\') as label, SUM(COALESCE(montant_prevu, 0)) as prevu, SUM(COALESCE(montant_realise, 0)) as realise')
            ->leftJoin('departements', 'departements.id', '=', 'budgets.departement_id')
            ->groupBy('label')
            ->orderByDesc('prevu')
            ->limit(8)
            ->get();

        foreach ($rows as $row) {
            $labels[] = $row->label;
            $prevu[] = (float) $row->prevu;
            $realise[] = (float) $row->realise;
        }

        return ['labels' => $labels, 'prevu' => $prevu, 'realise' => $realise];
    }

    #[Computed(persist: false)]
    public function tvaDonnees(): array
    {
        $labels = [];
        $collectee = [];
        $deductible = [];

        $rows = DeclarationTva::query()
            ->where('periode', 'like', now()->year.'-%')
            ->selectRaw('periode, SUM(COALESCE(montant_collectee, 0)) as collectee, SUM(COALESCE(montant_deductible, 0)) as deductible')
            ->groupBy('periode')
            ->orderBy('periode')
            ->limit(12)
            ->get();

        foreach ($rows as $row) {
            $labels[] = $row->periode;
            $collectee[] = (float) $row->collectee;
            $deductible[] = (float) $row->deductible;
        }

        return ['labels' => $labels, 'collectee' => $collectee, 'deductible' => $deductible];
    }

    public function mount(): void
    {
        $this->chartVersion = now()->timestamp;
    }

    public function render()
    {
        return view('livewire.comptabilite.comptabilite-dashboard');
    }
}
