<?php

declare(strict_types=1);

namespace App\Events;

use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class GrantReceived
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public function __construct(
        public readonly float  $amount,
        public readonly string $description,
        public readonly int    $grantId,
        public readonly string $date,
        public readonly ?int   $userId = null,
    ) {}
}
