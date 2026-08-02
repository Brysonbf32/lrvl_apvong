<?php

declare(strict_types=1);

namespace App\Events;

use Illuminate\Foundation\Events\Dispatchable;

class AssetAcquired
{
    use Dispatchable;

    public function __construct(
        public readonly float  $acquisitionCost,
        public readonly string $description,
        public readonly string $assetType,
        public readonly int    $assetId,
        public readonly int    $categoryId,
        public readonly string $date,
        public readonly ?int   $userId = null,
    ) {}
}
