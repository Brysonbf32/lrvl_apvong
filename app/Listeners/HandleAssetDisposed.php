<?php

declare(strict_types=1);

namespace App\Listeners;

use App\Events\AssetDisposed;
use App\Services\FinancialPostingEngine;

class HandleAssetDisposed
{
    public function __construct(
        private readonly FinancialPostingEngine $postingEngine,
    ) {}

    public function handle(AssetDisposed $event): void
    {
        $gainLoss = $event->salePrice - $event->netBookValue;

        $lines = [
            ['account_code' => '231', 'debit' => 0, 'credit' => $event->netBookValue, 'libelle' => 'Sortie immobilisation: '.$event->description],
            ['account_code' => '5011', 'debit' => $event->salePrice, 'credit' => 0, 'libelle' => 'Prix cession: '.$event->description],
        ];

        if ($gainLoss > 0) {
            $lines[] = [
                'account_code' => '754',
                'debit' => 0,
                'credit' => $gainLoss,
                'libelle' => 'Résultat cession: '.$event->description,
            ];
        } else {
            if ($gainLoss < 0) {
                $lines[] = [
                    'account_code' => '654',
                    'debit' => abs($gainLoss),
                    'credit' => 0,
                    'libelle' => 'Moins-value cession: '.$event->description,
                ];
            }
        }

        $this->postingEngine->process([
            'module' => 'IMMOBILISATION',
            'action' => 'CESSION',
            'description' => 'Cession: '.$event->description,
            'montant' => $event->salePrice,
            'date_operation' => $event->date,
            'source_type' => 'asset_disposal',
            'source_id' => $event->assetId,
            'user_id' => $event->userId,
            'posting_rule_code' => 'IMMO_CESSION',
            'journal_code' => 'ACQ',
            'skip_cash_update' => true,
            'skip_cash_tracking' => true,
            'lines' => $lines,
        ]);
    }
}
