<?php

declare(strict_types=1);

namespace App\Domain\Tresorerie\Models;

use App\Domain\Comptabilite\Models\EcritureComptable;
use App\Domain\Core\Models\HasAutoReference;
use App\Domain\Immobilisations\Models\Immobilisation;
use App\Domain\Paie\Models\PaiementSalaire;
use App\Domain\RH\Models\Employe;
use App\Models\Account;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MouvementTresorerie extends Model
{
    use HasAutoReference;

    protected $table = 'mouvements_tresorerie';

    protected string $referenceColumn = 'reference_number';

    public function referenceEntityName(): string
    {
        return in_array($this->type_mouvement, ['encaissement', 'virement_in'])
            ? 'encaissement'
            : 'decaissement';
    }

    protected $fillable = [
        'type_mouvement',
        'financial_account_id',
        'caisse_id',
        'banque_id',
        'date_mouvement',
        'heure_mouvement',
        'montant',
        'solde_avant',
        'solde_apres',
        'tiers',
        'categorie',
        'motif',
        'reference',
        'ecriture_id',
        'cree_par',
        'valide_par',
        'statut',
        'source_module',
        'source_type',
        'source_id',
        'source_url',
        'reference_number',
        'project_id',
        'employee_id',
        'supplier_id',
        'customer_id',
        'donor_id',
        'account_id',
        'payment_method',
        'attachment',
        'remarks',
        'adresse_ip',
    ];

    protected function casts(): array
    {
        return [
            'date_mouvement' => 'date',
            'heure_mouvement' => 'datetime:H:i:s',
            'montant' => 'decimal:2',
            'solde_avant' => 'decimal:2',
            'solde_apres' => 'decimal:2',
        ];
    }

    public function caisse(): BelongsTo
    {
        return $this->belongsTo(Caisse::class);
    }

    public function banque(): BelongsTo
    {
        return $this->belongsTo(Banque::class);
    }

    public function financialAccount(): BelongsTo
    {
        return $this->belongsTo(FinancialAccount::class, 'financial_account_id');
    }

    public function ecriture(): BelongsTo
    {
        return $this->belongsTo(EcritureComptable::class, 'ecriture_id');
    }

    public function creePar(): BelongsTo
    {
        return $this->belongsTo(User::class, 'cree_par');
    }

    public function validePar(): BelongsTo
    {
        return $this->belongsTo(User::class, 'valide_par');
    }

    public function compteComptable(): BelongsTo
    {
        return $this->belongsTo(Account::class, 'account_id');
    }

    public function employe(): BelongsTo
    {
        return $this->belongsTo(Employe::class, 'employee_id');
    }

    public function bailleur(): BelongsTo
    {
        return $this->belongsTo(Bailleur::class, 'donor_id');
    }

    public function estEncaissement(): bool
    {
        return in_array($this->type_mouvement, ['encaissement', 'virement_in']);
    }

    public function estDecaissement(): bool
    {
        return in_array($this->type_mouvement, ['decaissement', 'virement_out']);
    }

    public function estVirement(): bool
    {
        return in_array($this->type_mouvement, ['virement_in', 'virement_out']);
    }

    public function sens(): string
    {
        return match ($this->type_mouvement) {
            'encaissement', 'virement_in' => 'entree',
            'decaissement', 'virement_out' => 'sortie',
            default => 'transfert',
        };
    }

    public function sourceUrl(): ?string
    {
        if (!$this->source_module || !$this->source_id) return null;
        return match ($this->source_module) {
            'FINANCEMENT', 'TRANCHE_FINANCEMENT' => $this->source_id ? route('tresorerie.financements', ['highlight' => $this->source_id]) : null,
            'AGR' => $this->source_id ? route('tresorerie.agr', ['highlight' => $this->source_id]) : null,
            default => null,
        };
    }

    public function sourceLabel(): string
    {
        if (!$this->source_module) {
            return $this->categorie ?? $this->motif ?? '—';
        }
        return \App\Domain\Tresorerie\Enums\SourceModule::tryFrom($this->source_module)?->label()
            ?? $this->source_module;
    }

    public function sourceIcon(): string
    {
        if (!$this->source_module) return '📄';
        return \App\Domain\Tresorerie\Enums\SourceModule::tryFrom($this->source_module)?->icon() ?? '📄';
    }

    public function sourceBadgeColor(): string
    {
        return match ($this->type_mouvement) {
            'encaissement' => 'bg-green-100 text-green-800 dark:bg-green-900/30 dark:text-green-400',
            'decaissement' => 'bg-red-100 text-red-800 dark:bg-red-900/30 dark:text-red-400',
            'virement_in' => 'bg-blue-100 text-blue-800 dark:bg-blue-900/30 dark:text-blue-400',
            'virement_out' => 'bg-orange-100 text-orange-800 dark:bg-orange-900/30 dark:text-orange-400',
            default => 'bg-gray-100 text-gray-800 dark:bg-gray-900/30 dark:text-gray-400',
        };
    }

    public function scopeSurPeriode($q, string $from, string $to)
    {
        return $q->whereBetween('date_mouvement', [$from, $to]);
    }

    public function scopeValides($q)
    {
        return $q->where('statut', 'valide');
    }

    public function scopeEncaissements($q)
    {
        return $q->whereIn('type_mouvement', ['encaissement', 'virement_in']);
    }

    public function scopeDecaissements($q)
    {
        return $q->whereIn('type_mouvement', ['decaissement', 'virement_out']);
    }

    protected static function booted(): void
    {
        static::creating(function (self $mvt) {
            if (!$mvt->date_mouvement) {
                $mvt->date_mouvement = now();
            }
            if (!$mvt->heure_mouvement) {
                $mvt->heure_mouvement = now()->format('H:i:s');
            }
            if ($mvt->financial_account_id) {
                $account = FinancialAccount::find($mvt->financial_account_id);
                $mvt->solde_avant = $account?->solde_actuel ?? 0;
            } elseif ($mvt->caisse_id) {
                $caisse = Caisse::find($mvt->caisse_id);
                $mvt->solde_avant = $caisse?->solde_actuel ?? 0;
            } elseif ($mvt->banque_id) {
                $banque = Banque::find($mvt->banque_id);
                $mvt->solde_avant = $banque?->solde_actuel ?? 0;
            }
            // Calcul du solde après selon le type
            $montant = (float) $mvt->montant;
            $mvt->solde_apres = in_array($mvt->type_mouvement, ['encaissement', 'virement_in'])
                ? $mvt->solde_avant + $montant
                : $mvt->solde_avant - $montant;
        });
    }
}
