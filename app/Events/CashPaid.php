<?php

declare(strict_types=1);

namespace App\Events;

use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class CashPaid
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public function __construct(
        public readonly float  $amount,
        public readonly string $description,
        public readonly string $sourceType,  // 'caisse' or 'banque'
        public readonly int    $sourceId,
        public readonly string $date,
        public readonly ?int   $expenseAccountId = null,
        public readonly ?int   $userId = null,
    ) {}
}
