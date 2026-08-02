<?php

declare(strict_types=1);

namespace App\Events;

use Illuminate\Foundation\Events\Dispatchable;

class AssetDepreciated
{
    use Dispatchable;

    public function __construct(
        public readonly float  $amount,
        public readonly string $description,
        public readonly int    $assetId,
        public readonly string $period,
        public readonly string $date,
        public readonly ?int   $userId = null,
    ) {}
}
