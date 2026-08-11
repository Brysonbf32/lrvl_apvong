<?php

declare(strict_types=1);

namespace App\Domain\Paie\Models;

use App\Domain\Core\Models\HasAutoReference;
use App\Domain\RH\Models\Employe;
use App\Domain\Tresorerie\Models\FinancialAccount;
use App\Domain\Tresorerie\Models\Financement;
use App\Domain\Tresorerie\Models\MouvementTresorerie;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PaiementSalaire extends Model
{
    use HasAutoReference;

    protected $table = 'paiements_salaires';

    protected string $referenceEntity = 'paiement_salaire';

    protected string $referenceColumn = 'reference';

    public const STATUTS = [
        'EN_ATTENTE',
        'EFFECTUE',
        'ECHOUE',
    ];

    protected $fillable = [
        'bulletin_id',
        'employe_id',
        'periode',
        'project_id',
        'date_paiement',
        'mode_paiement',
        'reference',
        'montant',
        'financial_account_id',
        'mouvement_id',
        'statut',
        'cree_par',
    ];

    protected function casts(): array
    {
        return [
            'date_paiement' => 'date',
            'montant' => 'decimal:2',
        ];
    }

    public function bulletin(): BelongsTo
    {
        return $this->belongsTo(BulletinPaie::class, 'bulletin_id');
    }

    public function employe(): BelongsTo
    {
        return $this->belongsTo(Employe::class, 'employe_id');
    }

    public function financialAccount(): BelongsTo
    {
        return $this->belongsTo(FinancialAccount::class, 'financial_account_id');
    }

    public function mouvement(): BelongsTo
    {
        return $this->belongsTo(MouvementTresorerie::class, 'mouvement_id');
    }

    public function projet(): BelongsTo
    {
        return $this->belongsTo(Financement::class, 'project_id');
    }

    public function creePar(): BelongsTo
    {
        return $this->belongsTo(User::class, 'cree_par');
    }

    public function statutLabel(): string
    {
        return match ($this->statut) {
            'EFFECTUE' => 'Effectué',
            'ECHOUE' => 'Échoué',
            default => 'En attente',
        };
    }

    public function statutBadgeColor(): string
    {
        return match ($this->statut) {
            'EFFECTUE' => 'bg-green-100 text-green-800 dark:bg-green-900/30 dark:text-green-400',
            'ECHOUE' => 'bg-red-100 text-red-800 dark:bg-red-900/30 dark:text-red-400',
            default => 'bg-amber-100 text-amber-800 dark:bg-amber-900/30 dark:text-amber-400',
        };
    }

    public function modePaiementLabel(): string
    {
        return match ($this->mode_paiement) {
            'VIREMENT' => 'Virement',
            'CHEQUE' => 'Chèque',
            'MOBILE_MONEY' => 'Mobile Money',
            'ESPECES' => 'Espèces',
            default => ucfirst((string) $this->mode_paiement),
        };
    }

    public function estEffectue(): bool
    {
        return $this->statut === 'EFFECTUE';
    }
}
