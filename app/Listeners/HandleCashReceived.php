<?php

declare(strict_types=1);

namespace App\Listeners;

use App\Events\CashReceived;
use Illuminate\Support\Facades\Log;

class HandleCashReceived
{
    public function handle(CashReceived $event): void
    {
        Log::warning('CashReceived event dispatched externally — accounting handled by FinancialPostingEngine.', [
            'amount' => $event->amount,
            'source' => "{$event->sourceType}:{$event->sourceId}",
        ]);
    }
}
