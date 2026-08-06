<?php

declare(strict_types=1);

namespace App\Domain\Tresorerie\Models;

use App\Domain\Core\Models\Devise;
use App\Domain\Core\Models\Entite;
use App\Domain\RH\Models\Employe;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\DB;

class Banque extends Model
{
    protected $table = 'banques';

    protected $fillable = [
        'entite_id',
        'code',
        'nom_banque',
        'numero_compte',
        'iban',
        'swift',
        'responsable_id',
        'projet_id',
        'devise_id',
        'solde_ouverture',
        'solde_actuel',
        'solde_minimum',
        'statut',
        'date_ouverture',
        'date_cloture',
        'notes',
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
        return $this->hasMany(MouvementTresorerie::class, 'banque_id');
    }

    public function financialAccount()
    {
        return FinancialAccount::where('source_table', 'banques')->where('source_id', $this->id)->first();
    }

    public function dernierMouvement(): ?MouvementTresorerie
    {
        return $this->mouvements()->latest('date_mouvement')->latest('id')->first();
    }

    public function soldeDisponible(): float
    {
        return (float) $this->solde_actuel - $this->solde_minimum;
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
        static::creating(function (self $banque) {
            if (!$banque->code) {
                $last = self::max('id') ?? 0;
                $banque->code = 'BQ-' . str_pad((string) ($last + 1), 4, '0', STR_PAD_LEFT);
            }
            if (!$banque->date_ouverture) {
                $banque->date_ouverture = now();
            }
            if ($banque->solde_ouverture === null) {
                $banque->solde_ouverture = $banque->solde_actuel ?? 0;
            }
        });
    }
}
