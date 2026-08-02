<?php

declare(strict_types=1);

namespace App\Listeners;

use App\Events\GrantReceived;
use Illuminate\Support\Facades\Log;

class HandleGrantReceived
{
    public function handle(GrantReceived $event): void
    {
        Log::warning('GrantReceived event dispatched externally — accounting handled by FinancialPostingEngine.', [
            'amount' => $event->amount,
            'grantId' => $event->grantId,
        ]);
    }
}
