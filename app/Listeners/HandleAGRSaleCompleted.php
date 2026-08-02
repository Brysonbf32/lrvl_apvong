<?php

declare(strict_types=1);

namespace App\Listeners;

use App\Events\AGRSaleCompleted;
use Illuminate\Support\Facades\Log;

class HandleAGRSaleCompleted
{
    public function handle(AGRSaleCompleted $event): void
    {
        Log::warning('AGRSaleCompleted event dispatched externally — accounting handled by FinancialPostingEngine.', [
            'amount' => $event->amount,
            'transactionId' => $event->transactionId,
        ]);
    }
}
