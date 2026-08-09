<?php

declare(strict_types=1);

namespace App\Domain\Tresorerie\Models;

use App\Domain\Core\Models\HasAutoReference;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TrancheFinancement extends Model
{
    use HasAutoReference;

    protected $table = 'tranches_financement';

    protected string $referenceEntity = 'tranche_financement';

    protected string $referenceColumn = 'numero_tranche';

    public function referenceScopeKey(): string
    {
        return (string) ($this->financement_id ?? 0);
    }

    protected $fillable = [
        'financement_id',
        'numero_tranche',
        'montant_prevu',
        'date_prevue',
        'montant_recu',
        'date_reception',
        'mouvement_id',
        'statut',
    ];

    protected function casts(): array
    {
        return [
            'montant_prevu' => 'decimal:2',
            'montant_recu' => 'decimal:2',
            'date_prevue' => 'date',
            'date_reception' => 'date',
        ];
    }

    public function financement(): BelongsTo
    {
        return $this->belongsTo(Financement::class);
    }

    public function mouvement(): BelongsTo
    {
        return $this->belongsTo(MouvementTresorerie::class, 'mouvement_id');
    }
}
