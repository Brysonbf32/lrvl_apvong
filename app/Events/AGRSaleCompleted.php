<?php

declare(strict_types=1);

namespace App\Events;

use Illuminate\Foundation\Events\Dispatchable;

class AGRSaleCompleted
{
    use Dispatchable;

    public function __construct(
        public readonly float  $amount,
        public readonly string $description,
        public readonly string $paymentMethod,
        public readonly int    $transactionId,
        public readonly string $date,
        public readonly ?int   $userId = null,
    ) {}
}
