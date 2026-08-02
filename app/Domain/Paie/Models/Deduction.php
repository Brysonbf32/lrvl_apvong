<?php

declare(strict_types=1);

namespace App\Domain\Paie\Models;

use App\Domain\RH\Models\Employe;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Deduction extends Model
{
    protected $table = 'deductions';

    protected $fillable = [
        'employe_id',
        'type_deduction',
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
