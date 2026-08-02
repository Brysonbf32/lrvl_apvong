<?php

declare(strict_types=1);

namespace App\Events;

use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class CashReceived
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public function __construct(
        public readonly float  $amount,
        public readonly string $description,
        public readonly string $sourceType,  // 'caisse' or 'banque'
        public readonly int    $sourceId,
        public readonly string $date,
        public readonly ?int   $categoryAccountId = null,
        public readonly ?int   $userId = null,
    ) {}
}
