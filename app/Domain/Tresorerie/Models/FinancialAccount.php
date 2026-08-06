<?php

declare(strict_types=1);

namespace App\Domain\Tresorerie\Models;

use App\Domain\Core\Models\Devise;
use App\Domain\Core\Models\Entite;
use App\Domain\RH\Models\Employe;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\DB;

class FinancialAccount extends Model
{
    protected $table = 'financial_accounts';

    protected $fillable = [
        'entite_id',
        'code',
        'nom',
        'type',
        'devise_id',
        'responsable_id',
        'projet_id',
        'solde_ouverture',
        'solde_actuel',
        'solde_minimum',
        'statut',
        'date_ouverture',
        'date_cloture',
        'nom_banque',
        'numero_compte',
        'iban',
        'swift',
        'notes',
        'source_table',
        'source_id',
    ];

    public const TYPE_CASH = 'CASH';

    public const TYPE_BANK = 'BANK';

    protected function casts(): array
    {
        return [
            'solde_actuel' => 'decimal:2',
            'solde_minimum' => 'decimal:2',
            'solde_ouverture' => 'decimal:2',
            'date_ouverture' => 'date',
            'date_cloture' => 'date',
        ];
    }

    // ===== RELATIONS =====

    public function entite(): BelongsTo
    {
        return $this->belongsTo(Entite::class);
    }

    public function responsable(): BelongsTo
    {
        return $this->belongsTo(Employe::class, 'responsable_id');
    }

    public function projet(): BelongsTo
    {
        return $this->belongsTo(Financement::class, 'projet_id');
    }

    public function devise(): BelongsTo
    {
        return $this->belongsTo(Devise::class);
    }

    public function mouvements()
    {
        return MouvementTresorerie::query()
            ->where('financial_account_id', $this->id)
            ->orWhere('financial_account_dest_id', $this->id);
    }

    public function transfertsSource(): HasMany
    {
        return $this->hasMany(Transfert::class, 'financial_account_source_id');
    }

    public function transfertsDest(): HasMany
    {
        return $this->hasMany(Transfert::class, 'financial_account_dest_id');
    }

    public function demandesPaiement(): HasMany
    {
        return $this->hasMany(DemandePaiement::class, 'financial_account_id');
    }

    public function caisseLegacy(): BelongsTo
    {
        return $this->belongsTo(Caisse::class, 'source_id');
    }

    public function banqueLegacy(): BelongsTo
    {
        return $this->belongsTo(Banque::class, 'source_id');
    }

    // ===== SCOPES =====

    public function scopeBank($query)
    {
        return $query->where('type', self::TYPE_BANK);
    }

    public function scopeCash($query)
    {
        return $query->where('type', self::TYPE_CASH);
    }

    public function scopeActifs($query)
    {
        return $query->where('statut', 'ACTIVE');
    }

    // ===== HELPERS =====

    public function estBanque(): bool
    {
        return $this->type === self::TYPE_BANK;
    }

    public function estCaisse(): bool
    {
        return $this->type === self::TYPE_CASH;
    }

    public function estActif(): bool
    {
        return $this->statut === 'ACTIVE';
    }

    public function estSuffisant(float $montant): bool
    {
        return $montant <= $this->soldeDisponible();
    }

    public function soldeDisponible(): float
    {
        return (float) $this->solde_actuel - $this->solde_minimum;
    }

    public function typeLabel(): string
    {
        return $this->estBanque() ? 'Banque' : 'Caisse';
    }

    public function typeBadgeColor(): string
    {
        return $this->estBanque()
            ? 'bg-blue-100 text-blue-800 dark:bg-blue-900/30 dark:text-blue-300'
            : 'bg-emerald-100 text-emerald-800 dark:bg-emerald-900/30 dark:text-emerald-300';
    }

    public function displayName(): string
    {
        if ($this->estBanque()) {
            return ($this->nom_banque ?: $this->nom) . ($this->numero_compte ? ' · ' . $this->numero_compte : '');
        }

        return $this->nom;
    }

    public function encaissementsJour(): float
    {
        return (float) $this->mouvements()
            ->where('statut', 'valide')
            ->whereDate('date_mouvement', now())
            ->where(fn ($q) => $q->where('type_mouvement', MouvementTresorerie::TYPE_ENCASHMENT)
                ->orWhere(fn ($q2) => $q2->where('type_mouvement', MouvementTresorerie::TYPE_TRANSFER)
                    ->where('financial_account_dest_id', $this->id)))
            ->sum('montant');
    }

    public function decaissementsJour(): float
    {
        return (float) $this->mouvements()
            ->where('statut', 'valide')
            ->whereDate('date_mouvement', now())
            ->where(fn ($q) => $q->where('type_mouvement', MouvementTresorerie::TYPE_DISBURSEMENT)
                ->orWhere(fn ($q2) => $q2->where('type_mouvement', MouvementTresorerie::TYPE_TRANSFER)
                    ->where('financial_account_id', $this->id)))
            ->sum('montant');
    }

    public function nombreOperationsJour(): int
    {
        return $this->mouvements()
            ->whereDate('date_mouvement', now())
            ->count();
    }

    public function dernierMouvement(): ?MouvementTresorerie
    {
        return $this->mouvements()->latest('date_mouvement')->latest('id')->first();
    }

    public function updateSolde(): void
    {
        $id = (int) $this->id;
        $entrees = "CASE WHEN type_mouvement = '" . MouvementTresorerie::TYPE_ENCASHMENT . "' OR (type_mouvement = '" . MouvementTresorerie::TYPE_TRANSFER . "' AND financial_account_dest_id = {$id}) THEN montant ELSE 0 END";
        $sorties = "CASE WHEN type_mouvement = '" . MouvementTresorerie::TYPE_DISBURSEMENT . "' OR (type_mouvement = '" . MouvementTresorerie::TYPE_TRANSFER . "' AND financial_account_id = {$id}) THEN montant ELSE 0 END";

        $solde = (float) $this->mouvements()
            ->where('statut', 'valide')
            ->selectRaw("SUM({$entrees}) - SUM({$sorties}) as solde")
            ->value('solde');

        $this->update(['solde_actuel' => $solde + $this->solde_ouverture]);
    }

    protected static function booted(): void
    {
        static::creating(function (self $account) {
            if (!$account->code) {
                $prefix = $account->type === self::TYPE_BANK ? 'BQ' : 'CAISSE';
                $last = self::max('id') ?? 0;
                $account->code = $prefix . '-' . str_pad((string) ($last + 1), 4, '0', STR_PAD_LEFT);
            }
            if (!$account->date_ouverture) {
                $account->date_ouverture = now();
            }
            if ($account->solde_ouverture === null) {
                $account->solde_ouverture = $account->solde_actuel ?? 0;
            }
        });
    }
}
