<?php

declare(strict_types=1);

namespace App\Listeners;

use App\Events\AssetDepreciated;
use App\Services\FinancialPostingEngine;

class HandleAssetDepreciated
{
    public function __construct(
        private readonly FinancialPostingEngine $postingEngine,
    ) {}

    public function handle(AssetDepreciated $event): void
    {
        $this->postingEngine->process([
            'module' => 'IMMOBILISATION',
            'action' => 'AMORTISSEMENT',
            'description' => 'Amortissement: '.$event->description,
            'montant' => $event->amount,
            'date_operation' => $event->date,
            'source_type' => 'depreciation',
            'source_id' => $event->assetId,
            'user_id' => $event->userId,
            'posting_rule_code' => 'IMMO_AMORTISSEMENT',
            'meta_data' => ['period' => $event->period],
            'skip_cash_update' => true,
            'skip_cash_tracking' => true,
        ]);
    }
}
