<?php

declare(strict_types=1);

namespace App\Console\Commands;

use App\Domain\Core\Models\FinancialPosting;
use App\Domain\Immobilisations\Models\Amortissement;
use App\Events\AssetDepreciated;
use Carbon\Carbon;
use Illuminate\Console\Command;

class PosterAmortissementsImmobilisations extends Command
{
    protected $signature = 'immobilisations:poster-amortissements {--month= : Mois cible au format YYYY-MM (défaut : mois courant)}';

    protected $description = 'Comptabilise la dotation aux amortissements du mois pour chaque immobilisation active';

    public function handle(): int
    {
        $month = $this->option('month') ?? now()->format('Y-m');

        if (! preg_match('/^\d{4}-(0[1-9]|1[0-2])$/', (string) $month)) {
            $this->error("Format de mois invalide : {$month} (attendu YYYY-MM).");

            return self::FAILURE;
        }

        [$annee, $mois] = array_map('intval', explode('-', (string) $month));
        $debutMois = $month.'-01';
        $finMois = Carbon::createFromFormat('Y-m-d', $debutMois)->endOfMonth()->toDateString();

        $lignes = Amortissement::query()
            ->with('immobilisation')
            ->where('annee', $annee)
            ->where('mois', $mois)
            ->where('statut', 'CALCULE')
            ->where('amortissement_periode', '>', 0)
            ->get();

        $poste = 0;
        $ignores = 0;

        foreach ($lignes as $ligne) {
            $immo = $ligne->immobilisation;

            if (! $immo) {
                $ignores++;

                continue;
            }

            $dejaPoste = FinancialPosting::query()
                ->where('module', 'IMMOBILISATION')
                ->where('action', 'AMORTISSEMENT')
                ->where('source_type', 'depreciation')
                ->where('source_id', $immo->id)
                ->whereBetween('date_operation', [$debutMois, $finMois])
                ->exists();

            if ($dejaPoste) {
                $ignores++;

                continue;
            }

            AssetDepreciated::dispatch(
                amount: (float) $ligne->amortissement_periode,
                description: $immo->designation.' ('.$immo->code_qr.')',
                assetId: $immo->id,
                period: (string) $month,
                date: $debutMois,
            );

            $poste++;
        }

        $this->info(
            "Amortissements {$month} : {$poste} écriture(s) comptabilisée(s), {$ignores} ignorée(s) (déjà postées ou sans ligne active)."
        );

        return self::SUCCESS;
    }
}
