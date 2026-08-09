<?php

declare(strict_types=1);

namespace App\Domain\Tresorerie\Models;

use App\Domain\Comptabilite\Models\EcritureComptable;
use App\Domain\Core\Models\HasAutoReference;
use App\Domain\RH\Models\Employe;
use App\Domain\Tresorerie\Enums\SourceModule;
use App\Models\Account;
use App\Models\AuditTrail;
use App\Models\User;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class MouvementTresorerie extends Model
{
    use HasAutoReference;

    protected $table = 'mouvements_tresorerie';

    protected string $referenceColumn = 'reference_number';

    public const TYPE_ENCASHMENT = 'ENCASHMENT';

    public const TYPE_DISBURSEMENT = 'DISBURSEMENT';

    public const TYPE_TRANSFER = 'TRANSFER';

    public function referenceEntityName(): string
    {
        return match ($this->type_mouvement) {
            self::TYPE_ENCASHMENT => 'encaissement',
            self::TYPE_TRANSFER => 'transfert',
            default => 'decaissement',
        };
    }

    protected $fillable = [
        'type_mouvement',
        'financial_account_id',
        'financial_account_dest_id',
        'caisse_id',
        'banque_id',
        'date_mouvement',
        'heure_mouvement',
        'montant',
        'solde_avant',
        'solde_apres',
        'solde_avant_dest',
        'solde_apres_dest',
        'transfert_id',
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
            'solde_avant_dest' => 'decimal:2',
            'solde_apres_dest' => 'decimal:2',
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

    public function financialAccountDest(): BelongsTo
    {
        return $this->belongsTo(FinancialAccount::class, 'financial_account_dest_id');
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

    public function projet(): BelongsTo
    {
        return $this->belongsTo(Financement::class, 'project_id');
    }

    public function auditTrails(): HasMany
    {
        return $this->hasMany(AuditTrail::class, 'enregistrement_id')
            ->where('table_cible', 'mouvements_tresorerie')
            ->orderByDesc('created_at');
    }

    public function estEncaissement(): bool
    {
        return $this->type_mouvement === self::TYPE_ENCASHMENT;
    }

    public function estDecaissement(): bool
    {
        return $this->type_mouvement === self::TYPE_DISBURSEMENT;
    }

    public function estTransfert(): bool
    {
        return $this->type_mouvement === self::TYPE_TRANSFER;
    }

    public function sens(): string
    {
        return match ($this->type_mouvement) {
            self::TYPE_ENCASHMENT => 'entree',
            self::TYPE_DISBURSEMENT => 'sortie',
            default => 'transfert',
        };
    }

    public function compteSourceLabel(): string
    {
        return $this->financialAccount?->displayName() ?? '—';
    }

    public function compteDestLabel(): string
    {
        if (! $this->estTransfert()) {
            return $this->compteSourceLabel();
        }

        return $this->financialAccountDest?->displayName() ?? '—';
    }

    public function sourceUrl(): ?string
    {
        if (! $this->source_module) {
            return null;
        }

        return match ($this->source_module) {
            'FINANCEMENT', 'TRANCHE_FINANCEMENT' => $this->source_id
                ? route('tresorerie.financements', ['highlight' => $this->source_id])
                : route('tresorerie.financements'),
            'AGR' => $this->source_id
                ? route('tresorerie.agr', ['highlight' => $this->source_id])
                : route('tresorerie.agr'),
            'PAIE' => route('paie.bulletins'),
            'IMMOBILISATION' => route('immobilisations.index'),
            'FOURNISSEUR', 'DIVERS_SORTIE', 'AVANCE' => route('tresorerie.demandes-paiement'),
            'DEMANDE' => route('tresorerie.demandes-paiement'),
            default => null,
        };
    }

    public function sourceLabel(): string
    {
        if (! $this->source_module) {
            return $this->categorie ?? $this->motif ?? '—';
        }

        return SourceModule::tryFrom($this->source_module)?->label()
            ?? $this->source_module;
    }

    public function sourceIcon(): string
    {
        if (! $this->source_module) {
            return '📄';
        }

        return SourceModule::tryFrom($this->source_module)?->icon() ?? '📄';
    }

    public function sourceBadgeColor(): string
    {
        return match ($this->type_mouvement) {
            self::TYPE_ENCASHMENT => 'bg-green-100 text-green-800 dark:bg-green-900/30 dark:text-green-400',
            self::TYPE_DISBURSEMENT => 'bg-red-100 text-red-800 dark:bg-red-900/30 dark:text-red-400',
            self::TYPE_TRANSFER => 'bg-blue-100 text-blue-800 dark:bg-blue-900/30 dark:text-blue-400',
            default => 'bg-gray-100 text-gray-800 dark:bg-gray-900/30 dark:text-gray-400',
        };
    }

    public function typeLabel(): string
    {
        return match ($this->type_mouvement) {
            self::TYPE_ENCASHMENT => 'Encaissement',
            self::TYPE_DISBURSEMENT => 'Décaissement',
            self::TYPE_TRANSFER => 'Transfert',
            default => ucfirst((string) $this->type_mouvement),
        };
    }

    public function destLabel(): string
    {
        return $this->compteDestLabel();
    }

    public function statutLabel(): string
    {
        return match ($this->statut) {
            'valide' => 'Validé',
            'brouillon' => 'Brouillon',
            'rejete' => 'Rejeté',
            'EN_ATTENTE' => 'En attente',
            'ANNULE' => 'Annulé',
            default => ucfirst((string) $this->statut),
        };
    }

    public function statutBadgeColor(): string
    {
        return match ($this->statut) {
            'valide', 'COMPTABILISE' => 'bg-green-100 text-green-800 dark:bg-green-900/30 dark:text-green-400',
            'brouillon', 'EN_ATTENTE' => 'bg-amber-100 text-amber-800 dark:bg-amber-900/30 dark:text-amber-400',
            'rejete', 'ANNULE' => 'bg-red-100 text-red-800 dark:bg-red-900/30 dark:text-red-400',
            default => 'bg-gray-100 text-gray-800 dark:bg-gray-900/30 dark:text-gray-400',
        };
    }

    public function projetLabel(): string
    {
        return $this->projet?->intitule ?? '—';
    }

    public function projetUrl(): ?string
    {
        if (! $this->project_id) {
            return null;
        }

        return route('tresorerie.financements', ['highlight' => $this->project_id]);
    }

    public function compteUrl(): ?string
    {
        if (! $this->financial_account_id) {
            return null;
        }

        return route('tresorerie.comptes.show', $this->financial_account_id);
    }

    public function attachmentUrl(): ?string
    {
        if (! $this->attachment) {
            return null;
        }

        return asset('storage/'.ltrim($this->attachment, '/'));
    }

    public function documentUrl(): ?string
    {
        if ($this->sourceUrl()) {
            return $this->sourceUrl();
        }

        return null;
    }

    /**
     * Écritures comptables liées à ce mouvement (relation directe, référence
     * de pièce = numéro de posting, ou couple date/montant pour les transferts).
     */
    public function ecrituresLiees(): Collection
    {
        $ecritures = collect();

        if ($this->ecriture_id && $this->ecriture) {
            $ecritures->push($this->ecriture);
        }

        if ($this->reference) {
            EcritureComptable::where('reference_piece', $this->reference)
                ->when($this->ecriture_id, fn ($q) => $q->where('id', '!=', $this->ecriture_id))
                ->get()
                ->each(fn ($e) => $ecritures->push($e));
        }

        if ($this->estTransfert() && $this->montant && $this->date_mouvement) {
            EcritureComptable::where('source_type', 'transfert')
                ->where('montant_total', $this->montant)
                ->whereDate('date_ecriture', $this->date_mouvement)
                ->whereNotIn('id', $ecritures->pluck('id')->filter())
                ->get()
                ->each(fn ($e) => $ecritures->push($e));
        }

        return $ecritures->unique('id')->values();
    }

    public function compteComptableLabel(): string
    {
        return $this->compteComptable?->code && $this->compteComptable?->label
            ? $this->compteComptable->code.' — '.$this->compteComptable->label
            : ($this->compteComptable?->code ?? '—');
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
        return $q->where('type_mouvement', self::TYPE_ENCASHMENT);
    }

    public function scopeDecaissements($q)
    {
        return $q->where('type_mouvement', self::TYPE_DISBURSEMENT);
    }

    public function scopeTransferts($q)
    {
        return $q->where('type_mouvement', self::TYPE_TRANSFER);
    }

    protected static function booted(): void
    {
        static::creating(function (self $mvt) {
            if (! $mvt->date_mouvement) {
                $mvt->date_mouvement = now();
            }
            if (! $mvt->heure_mouvement) {
                $mvt->heure_mouvement = now()->format('H:i:s');
            }

            if ($mvt->solde_avant === null && $mvt->financial_account_id) {
                $account = FinancialAccount::find($mvt->financial_account_id);
                $mvt->solde_avant = $account?->solde_actuel ?? 0;
            }
            if ($mvt->solde_avant === null && $mvt->caisse_id) {
                $caisse = Caisse::find($mvt->caisse_id);
                $mvt->solde_avant = $caisse?->solde_actuel ?? 0;
            }
            if ($mvt->solde_avant === null && $mvt->banque_id) {
                $banque = Banque::find($mvt->banque_id);
                $mvt->solde_avant = $banque?->solde_actuel ?? 0;
            }

            if ($mvt->estTransfert() && $mvt->financial_account_dest_id && $mvt->solde_avant_dest === null) {
                $dest = FinancialAccount::find($mvt->financial_account_dest_id);
                $mvt->solde_avant_dest = $dest?->solde_actuel ?? 0;
            }

            // Calcul du solde après selon le type (si non fourni explicitement)
            $montant = (float) $mvt->montant;
            if ($mvt->solde_apres === null) {
                $mvt->solde_apres = $mvt->estEncaissement()
                    ? $mvt->solde_avant + $montant
                    : $mvt->solde_avant - $montant;
            }

            if ($mvt->estTransfert() && $mvt->financial_account_dest_id && $mvt->solde_apres_dest === null) {
                $mvt->solde_apres_dest = $mvt->solde_avant_dest + $montant;
            }
        });
    }
}
