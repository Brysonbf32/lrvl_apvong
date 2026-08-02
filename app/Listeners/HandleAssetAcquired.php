<?php

declare(strict_types=1);

namespace App\Listeners;

use App\Events\AssetAcquired;
use App\Services\FinancialPostingEngine;

class HandleAssetAcquired
{
    public function __construct(
        private readonly FinancialPostingEngine $postingEngine,
    ) {}

    public function handle(AssetAcquired $event): void
    {
        $this->postingEngine->process([
            'module' => 'IMMOBILISATION',
            'action' => 'ACQUISITION',
            'description' => 'Acquisition: ' . $event->description,
            'montant' => $event->acquisitionCost,
            'date_operation' => $event->date,
            'source_type' => 'asset',
            'source_id' => $event->assetId,
            'user_id' => $event->userId,
            'posting_rule_code' => 'IMMO_ACQUISITION',
            'skip_cash_tracking' => true,
        ]);
    }
}
