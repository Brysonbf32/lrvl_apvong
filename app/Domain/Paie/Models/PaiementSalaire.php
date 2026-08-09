<?php

declare(strict_types=1);

namespace App\Domain\Paie\Models;

use App\Domain\Core\Models\HasAutoReference;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PaiementSalaire extends Model
{
    use HasAutoReference;

    protected $table = 'paiements_salaires';

    protected string $referenceEntity = 'paiement_salaire';

    protected string $referenceColumn = 'reference';

    protected $fillable = [
        'bulletin_id',
        'date_paiement',
        'mode_paiement',
        'reference',
        'statut',
    ];

    protected function casts(): array
    {
        return [
            'date_paiement' => 'date',
        ];
    }

    public function bulletin(): BelongsTo
    {
        return $this->belongsTo(BulletinPaie::class, 'bulletin_id');
    }
}
