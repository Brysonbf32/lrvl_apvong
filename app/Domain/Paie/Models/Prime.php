<?php

declare(strict_types=1);

namespace App\Domain\Paie\Models;

use App\Domain\RH\Models\Employe;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Prime extends Model
{
    protected $table = 'primes';

    protected $fillable = [
        'employe_id',
        'type_prime',
        'montant',
        'periode',
        'motif',
    ];

    protected function casts(): array
    {
        return [
            'montant' => 'decimal:2',
        ];
    }

    public function employe(): BelongsTo
    {
        return $this->belongsTo(Employe::class);
    }
}
