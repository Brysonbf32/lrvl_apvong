<?php

declare(strict_types=1);

namespace App\Events;

use Illuminate\Foundation\Events\Dispatchable;

class TransferInitiated
{
    use Dispatchable;

    public function __construct(
        public readonly float  $amount,
        public readonly string $sourceType,
        public readonly int    $sourceId,
        public readonly string $destType,
        public readonly int    $destId,
        public readonly string $date,
        public readonly ?int   $transferId = null,
        public readonly ?int   $userId = null,
    ) {}
}
