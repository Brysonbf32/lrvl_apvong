<?php

declare(strict_types=1);

namespace App\Listeners;

use App\Events\CashPaid;
use Illuminate\Support\Facades\Log;

class HandleCashPaid
{
    public function handle(CashPaid $event): void
    {
        Log::warning('CashPaid event dispatched externally — accounting handled by FinancialPostingEngine.', [
            'amount' => $event->amount,
            'source' => "{$event->sourceType}:{$event->sourceId}",
        ]);
    }
}
