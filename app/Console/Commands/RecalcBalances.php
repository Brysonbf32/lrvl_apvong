<?php

namespace App\Console\Commands;

use App\Domain\Tresorerie\Models\FinancialAccount;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class RecalcBalances extends Command
{
    protected $signature = 'app:recalc-balances';

    protected $description = 'Recalculate solde_actuel for caisses and banques from movements';

    public function handle()
    {
        $this->info('Recalculating caisse balances...');
        foreach (DB::table('caisses')->get(['id', 'nom', 'solde_actuel']) as $c) {
            $enc = (float) DB::table('mouvements_tresorerie')
                ->where('caisse_id', $c->id)
                ->where('type_mouvement', 'encaissement')
                ->where('statut', 'valide')
                ->sum('montant');
            $dec = (float) DB::table('mouvements_tresorerie')
                ->where('caisse_id', $c->id)
                ->where('type_mouvement', 'decaissement')
                ->where('statut', 'valide')
                ->sum('montant');
            $correct = (float) $c->solde_actuel + $enc - $dec;
            $this->line("  {$c->nom}: solde_actuel={$c->solde_actuel} + enc={$enc} - dec={$dec} = {$correct}");
            DB::table('caisses')->where('id', $c->id)->update(['solde_actuel' => $correct]);
        }

        $this->info('Recalculating banque balances...');
        foreach (DB::table('banques')->get(['id', 'nom_banque', 'solde_actuel']) as $b) {
            $enc = (float) DB::table('mouvements_tresorerie')
                ->where('banque_id', $b->id)
                ->where('type_mouvement', 'encaissement')
                ->where('statut', 'valide')
                ->sum('montant');
            $dec = (float) DB::table('mouvements_tresorerie')
                ->where('banque_id', $b->id)
                ->where('type_mouvement', 'decaissement')
                ->where('statut', 'valide')
                ->sum('montant');
            $correct = (float) $b->solde_actuel + $enc - $dec;
            $this->line("  {$b->nom_banque}: solde_actuel={$b->solde_actuel} + enc={$enc} - dec={$dec} = {$correct}");
            DB::table('banques')->where('id', $b->id)->update(['solde_actuel' => $correct]);
        }

        $this->info('Recalculating financial account balances...');
        foreach (FinancialAccount::all() as $account) {
            $account->updateSolde();
            $this->line("  {$account->code} ({$account->nom}): solde_actuel={$account->solde_actuel}");
        }

        $this->info('Done.');
    }
}
