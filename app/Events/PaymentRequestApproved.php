<?php

declare(strict_types=1);

namespace App\Events;

use Illuminate\Foundation\Events\Dispatchable;

class PaymentRequestApproved
{
    use Dispatchable;

    public function __construct(
        public readonly int    $demandeId,
        public readonly string $statut,
        public readonly string $description,
        public readonly float  $amount,
        public readonly string $date,
        public readonly ?int   $userId = null,
    ) {}
}
