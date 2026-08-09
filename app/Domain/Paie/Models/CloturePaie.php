<?php

declare(strict_types=1);

namespace App\Domain\Paie\Models;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CloturePaie extends Model
{
    protected $table = 'clotures_paie';

    protected $fillable = [
        'periode',
        'statut',
        'cloture_par',
        'date_cloture',
    ];

    protected function casts(): array
    {
        return [
            'date_cloture' => 'datetime',
        ];
    }

    public function cloturePar(): BelongsTo
    {
        return $this->belongsTo(User::class, 'cloture_par');
    }

    public static function periodeFermee(string $periode): bool
    {
        $cloture = static::where('periode', $periode)
            ->orderByDesc('id')
            ->first();

        return $cloture !== null && $cloture->statut === 'CLOTURE';
    }

    protected static function booted(): void
    {
        static::creating(function (self $cloture) {
            if (! $cloture->date_cloture) {
                $cloture->date_cloture = now();
            }
        });
    }
}
