<?php

declare(strict_types=1);

namespace App\Events;

use Illuminate\Foundation\Events\Dispatchable;

class AssetDisposed
{
    use Dispatchable;

    public function __construct(
        public readonly float  $salePrice,
        public readonly float  $netBookValue,
        public readonly string $description,
        public readonly int    $assetId,
        public readonly string $date,
        public readonly ?int   $userId = null,
    ) {}
}
