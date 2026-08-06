<?php

declare(strict_types=1);

namespace App\Domain\Tresorerie\Models;

use App\Domain\Core\Models\HasAutoReference;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class Transfert extends Model
{
    use SoftDeletes;
    use HasAutoReference;

    protected $table = 'transferts';

    protected string $referenceEntity = 'transfert';
    protected string $referenceColumn = 'reference';

    protected $appends = ['source_nom', 'destination_nom', 'type_transfert_label'];

    protected $fillable = [
        'reference',
        'type_transfert',
        'montant',
        'date_transfert',
        'heure_transfert',
        'financial_account_source_id',
        'financial_account_dest_id',
        'caisse_source_id',
        'banque_source_id',
        'caisse_dest_id',
        'banque_dest_id',
        'mouvement_source_id',
        'mouvement_dest_id',
        'motif',
        'statut',
        'cree_par',
        'valide_par',
        'date_validation',
        'notes',
        'adresse_ip',
    ];

    protected function casts(): array
    {
        return [
            'montant' => 'decimal:2',
            'date_transfert' => 'date',
            'heure_transfert' => 'datetime:H:i:s',
            'date_validation' => 'datetime',
        ];
    }

    public function financialAccountSource(): BelongsTo
    {
        return $this->belongsTo(FinancialAccount::class, 'financial_account_source_id');
    }

    public function financialAccountDest(): BelongsTo
    {
        return $this->belongsTo(FinancialAccount::class, 'financial_account_dest_id');
    }

    public function caisseSource(): BelongsTo
    {
        return $this->belongsTo(Caisse::class, 'caisse_source_id');
    }

    public function banqueSource(): BelongsTo
    {
        return $this->belongsTo(Banque::class, 'banque_source_id');
    }

    public function caisseDest(): BelongsTo
    {
        return $this->belongsTo(Caisse::class, 'caisse_dest_id');
    }

    public function banqueDest(): BelongsTo
    {
        return $this->belongsTo(Banque::class, 'banque_dest_id');
    }

    public function mouvementSource(): BelongsTo
    {
        return $this->belongsTo(MouvementTresorerie::class, 'mouvement_source_id');
    }

    public function mouvementDest(): BelongsTo
    {
        return $this->belongsTo(MouvementTresorerie::class, 'mouvement_dest_id');
    }

    public function creePar(): BelongsTo
    {
        return $this->belongsTo(User::class, 'cree_par');
    }

    public function validePar(): BelongsTo
    {
        return $this->belongsTo(User::class, 'valide_par');
    }

    public function sourceLabel(): string
    {
        return match (true) {
            (bool) $this->financial_account_source_id => ($this->financialAccountSource?->displayName() ?? 'Compte #' . $this->financial_account_source_id),
            (bool) $this->caisse_source_id => ($this->caisseSource?->nom ?? 'Caisse #' . $this->caisse_source_id),
            (bool) $this->banque_source_id => ($this->banqueSource?->nom_banque ?? 'Banque #' . $this->banque_source_id),
            default => '—',
        };
    }

    public function destLabel(): string
    {
        return match (true) {
            (bool) $this->financial_account_dest_id => ($this->financialAccountDest?->displayName() ?? 'Compte #' . $this->financial_account_dest_id),
            (bool) $this->caisse_dest_id => ($this->caisseDest?->nom ?? 'Caisse #' . $this->caisse_dest_id),
            (bool) $this->banque_dest_id => ($this->banqueDest?->nom_banque ?? 'Banque #' . $this->banque_dest_id),
            default => '—',
        };
    }

    public function typeLabel(): string
    {
        return match ($this->type_transfert) {
            'caisse_to_caisse' => 'Caisse → Caisse',
            'caisse_to_banque' => 'Caisse → Banque',
            'banque_to_caisse' => 'Banque → Caisse',
            'banque_to_banque' => 'Banque → Banque',
            default => $this->type_transfert,
        };
    }

    public function getSourceNomAttribute(): string
    {
        return $this->sourceLabel();
    }

    public function getDestinationNomAttribute(): string
    {
        return $this->destLabel();
    }

    public function getTypeTransfertLabelAttribute(): string
    {
        return $this->typeLabel();
    }

    public function estValide(): bool
    {
        return $this->statut === 'VALIDE';
    }

    protected static function booted(): void
    {
        static::creating(function (self $transfert) {
            if (!$transfert->date_transfert) {
                $transfert->date_transfert = now();
            }
            if (!$transfert->heure_transfert) {
                $transfert->heure_transfert = now()->format('H:i:s');
            }
        });
    }
}
