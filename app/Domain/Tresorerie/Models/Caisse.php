<?php

declare(strict_types=1);

namespace App\Domain\Tresorerie\Models;

use App\Domain\Core\Models\Devise;
use App\Domain\Core\Models\Entite;
use App\Domain\RH\Models\Employe;
use App\Domain\Tresorerie\Models\MouvementTresorerie;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class Caisse extends Model
{
    protected $table = 'caisses';

    protected $fillable = [
        'entite_id',
        'code',
        'nom',
        'responsable_id',
        'projet_id',
        'devise_id',
        'solde_ouverture',
        'solde_actuel',
        'solde_minimum',
        'statut',
        'date_ouverture',
        'date_cloture',
    ];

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

    public function mouvements(): HasMany
    {
        return $this->hasMany(MouvementTresorerie::class, 'caisse_id');
    }

    public function financialAccount()
    {
        return FinancialAccount::where('source_table', 'caisses')->where('source_id', $this->id)->first();
    }

    public function encaissementsJour(): float
    {
        return (float) $this->mouvements()
            ->where('type_mouvement', MouvementTresorerie::TYPE_ENCASHMENT)
            ->whereDate('date_mouvement', now())
            ->sum('montant');
    }

    public function decaissementsJour(): float
    {
        return (float) $this->mouvements()
            ->where('type_mouvement', MouvementTresorerie::TYPE_DISBURSEMENT)
            ->whereDate('date_mouvement', now())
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
        $faId = (int) ($this->financialAccount()?->id ?? 0);
        $entrees = "CASE WHEN type_mouvement = '" . MouvementTresorerie::TYPE_ENCASHMENT . "'" . ($faId ? " OR (type_mouvement = '" . MouvementTresorerie::TYPE_TRANSFER . "' AND financial_account_dest_id = {$faId})" : '') . " THEN montant ELSE 0 END";
        $sorties = "CASE WHEN type_mouvement = '" . MouvementTresorerie::TYPE_DISBURSEMENT . "'" . ($faId ? " OR (type_mouvement = '" . MouvementTresorerie::TYPE_TRANSFER . "' AND financial_account_id = {$faId})" : '') . " THEN montant ELSE 0 END";

        $solde = (float) $this->mouvements()
            ->where('statut', 'valide')
            ->selectRaw("SUM({$entrees}) - SUM({$sorties}) as solde")
            ->value('solde');

        $this->update(['solde_actuel' => $solde + $this->solde_ouverture]);
    }

    public function soldeDisponible(): float
    {
        return (float) $this->solde_actuel - $this->solde_minimum;
    }

    public function estActif(): bool
    {
        return $this->statut === 'ACTIVE';
    }

    public function estSuffisant(float $montant): bool
    {
        return $montant <= ($this->solde_actuel - $this->solde_minimum);
    }

    protected static function booted(): void
    {
        static::creating(function (self $caisse) {
            if (!$caisse->code) {
                $last = self::max('id') ?? 0;
                $caisse->code = 'CAISSE-' . str_pad((string) ($last + 1), 4, '0', STR_PAD_LEFT);
            }
            if (!$caisse->date_ouverture) {
                $caisse->date_ouverture = now();
            }
            if ($caisse->solde_ouverture === null) {
                $caisse->solde_ouverture = $caisse->solde_actuel ?? 0;
            }
        });
    }
}
