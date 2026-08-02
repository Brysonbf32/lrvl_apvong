<?php

declare(strict_types=1);

namespace App\Domain\Tresorerie\Models;

use App\Domain\Core\Models\Entite;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PrevisionTresorerie extends Model
{
    protected $table = 'previsions_tresorerie';

    protected $fillable = [
        'entite_id',
        'periode',
        'categorie',
        'montant_prevu',
        'montant_reel',
    ];

    protected function casts(): array
    {
        return [
            'montant_prevu' => 'decimal:2',
            'montant_reel' => 'decimal:2',
        ];
    }

    public function entite(): BelongsTo
    {
        return $this->belongsTo(Entite::class);
    }
}
