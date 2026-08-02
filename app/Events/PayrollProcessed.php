<?php

declare(strict_types=1);

namespace App\Events;

use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class PayrollProcessed
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public function __construct(
        public readonly float  $totalGross,
        public readonly float  $totalNet,
        public readonly float  $totalEmployerCharges,
        public readonly string $period,
        public readonly int    $payrollId,
        public readonly ?int   $userId = null,
    ) {}
}
