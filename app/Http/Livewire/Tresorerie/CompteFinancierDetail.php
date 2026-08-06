<?php

namespace App\Http\Livewire\Tresorerie;

use App\Domain\Tresorerie\Models\FinancialAccount;
use App\Domain\Tresorerie\Models\MouvementTresorerie;
use App\Models\AuditTrail;
use Livewire\Component;
use Livewire\WithPagination;

class CompteFinancierDetail extends Component
{
    use WithPagination;

    public FinancialAccount $compte;

    public string $onglet = 'resume';

    protected $queryString = ['onglet'];

    public function mount(FinancialAccount $compte): void
    {
        $this->compte = $compte;
    }

    public function setOnglet(string $onglet): void
    {
        $this->onglet = in_array($onglet, ['resume', 'historique', 'flux', 'performances', 'audit'])
            ? $onglet
            : 'resume';
        $this->resetPage();
    }

    public function render()
    {
        $accountId = $this->compte->id;

        $mouvements = MouvementTresorerie::with(['financialAccount', 'financialAccountDest', 'creePar'])
            ->where(fn ($q) => $q->where('financial_account_id', $accountId)
                ->orWhere('financial_account_dest_id', $accountId))
            ->orderByDesc('date_mouvement')->orderByDesc('id')
            ->paginate(15);

        $encaissements = (float) MouvementTresorerie::where(fn ($q) => $q->where('financial_account_id', $accountId)
            ->orWhere('financial_account_dest_id', $accountId))
            ->valides()
            ->where(fn ($q) => $q->where('type_mouvement', MouvementTresorerie::TYPE_ENCASHMENT)
                ->orWhere(fn ($q2) => $q2->where('type_mouvement', MouvementTresorerie::TYPE_TRANSFER)
                    ->where('financial_account_dest_id', $accountId)))
            ->sum('montant');
        $decaissements = (float) MouvementTresorerie::where(fn ($q) => $q->where('financial_account_id', $accountId)
            ->orWhere('financial_account_dest_id', $accountId))
            ->valides()
            ->where(fn ($q) => $q->where('type_mouvement', MouvementTresorerie::TYPE_DISBURSEMENT)
                ->orWhere(fn ($q2) => $q2->where('type_mouvement', MouvementTresorerie::TYPE_TRANSFER)
                    ->where('financial_account_id', $accountId)))
            ->sum('montant');

        $transferts = MouvementTresorerie::with(['financialAccount', 'financialAccountDest'])
            ->transferts()
            ->where(fn ($q) => $q->where('financial_account_id', $accountId)
                ->orWhere('financial_account_dest_id', $accountId))
            ->orderByDesc('date_mouvement')
            ->limit(5)
            ->get();

        $fluxParModule = MouvementTresorerie::where(fn ($q) => $q->where('financial_account_id', $accountId)
            ->orWhere('financial_account_dest_id', $accountId))
            ->valides()
            ->selectRaw("source_module,
                SUM(CASE WHEN type_mouvement = '" . MouvementTresorerie::TYPE_ENCASHMENT . "' OR (type_mouvement = '" . MouvementTresorerie::TYPE_TRANSFER . "' AND financial_account_dest_id = {$accountId}) THEN montant ELSE 0 END) as entrees,
                SUM(CASE WHEN type_mouvement = '" . MouvementTresorerie::TYPE_DISBURSEMENT . "' OR (type_mouvement = '" . MouvementTresorerie::TYPE_TRANSFER . "' AND financial_account_id = {$accountId}) THEN montant ELSE 0 END) as sorties")
            ->groupBy('source_module')
            ->orderByDesc('entrees')
            ->get();

        $fluxParPaiement = MouvementTresorerie::where(fn ($q) => $q->where('financial_account_id', $accountId)
            ->orWhere('financial_account_dest_id', $accountId))
            ->valides()
            ->selectRaw("COALESCE(payment_method, 'Autre') as methode, SUM(montant) as total, COUNT(*) as nombre")
            ->groupBy('methode')
            ->orderByDesc('total')
            ->get();

        $performances = $this->performancesData();

        $audit = AuditTrail::where('table_cible', 'financial_accounts')
            ->where('enregistrement_id', $accountId)
            ->orWhere(function ($q) use ($accountId) {
                $q->where('table_cible', 'mouvements_tresorerie')
                  ->whereIn('enregistrement_id', MouvementTresorerie::where(fn ($q2) => $q2->where('financial_account_id', $accountId)
                      ->orWhere('financial_account_dest_id', $accountId))->pluck('id'));
            })
            ->with('user')
            ->orderByDesc('created_at')
            ->limit(30)
            ->get();

        return view('livewire.tresorerie.compte-financier-detail', compact(
            'mouvements', 'encaissements', 'decaissements', 'transferts',
            'fluxParModule', 'fluxParPaiement', 'performances', 'audit',
        ))->layout('components.layouts.erp');
    }

    private function performancesData(): array
    {
        $months = [];
        $debut = now()->startOfMonth()->subMonths(11);
        $accountId = $this->compte->id;

        for ($i = 0; $i < 12; $i++) {
            $start = $debut->copy()->addMonths($i)->startOfMonth();
            $end = $debut->copy()->addMonths($i)->endOfMonth();

            $base = fn () => MouvementTresorerie::where(fn ($q) => $q->where('financial_account_id', $accountId)
                ->orWhere('financial_account_dest_id', $accountId))
                ->valides()
                ->whereBetween('date_mouvement', [$start, $end]);

            $entrees = (float) (clone $base())->where(fn ($q) => $q->where('type_mouvement', MouvementTresorerie::TYPE_ENCASHMENT)
                ->orWhere(fn ($q2) => $q2->where('type_mouvement', MouvementTresorerie::TYPE_TRANSFER)->where('financial_account_dest_id', $accountId)))
                ->sum('montant');
            $sorties = (float) (clone $base())->where(fn ($q) => $q->where('type_mouvement', MouvementTresorerie::TYPE_DISBURSEMENT)
                ->orWhere(fn ($q2) => $q2->where('type_mouvement', MouvementTresorerie::TYPE_TRANSFER)->where('financial_account_id', $accountId)))
                ->sum('montant');

            $months[] = [
                'mois' => $start->translatedFormat('M Y'),
                'entrees' => $entrees,
                'sorties' => $sorties,
            ];
        }

        $cumul = 0;
        foreach ($months as &$month) {
            $cumul += $month['entrees'] - $month['sorties'];
            $month['solde'] = $cumul;
        }

        return $months;
    }
}
