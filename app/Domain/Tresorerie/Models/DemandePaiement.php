<?php

declare(strict_types=1);

namespace App\Domain\Tresorerie\Models;

use App\Domain\Comptabilite\Models\PlanComptable;
use App\Domain\Core\Models\HasAutoReference;
use App\Models\AuditTrail;
use App\Models\Document;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class DemandePaiement extends Model
{
    use HasAutoReference;
    use SoftDeletes;

    protected $table = 'demandes_paiement';

    protected string $referenceEntity = 'demande_paiement';

    protected string $referenceColumn = 'reference';

    protected $fillable = [
        'reference',
        'intitule',
        'description',
        'montant',
        'date_demande',
        'date_souhaitee',
        'type_paiement',
        'beneficiaire',
        'financial_account_id',
        'caisse_id',
        'banque_id',
        'fournisseur_id',
        'employe_id',
        'projet_id',
        'compte_comptable_id',
        'statut',
        'mouvement_id',
        'date_soumission',
        'soumis_par',
        'valide_responsable_par',
        'date_validation_responsable',
        'commentaire_responsable',
        'valide_finance_par',
        'date_validation_finance',
        'commentaire_finance',
        'valide_direction_par',
        'date_validation_direction',
        'commentaire_direction',
        'motif_rejet',
        'piece_jointe',
        'meta_data',
        'adresse_ip',
    ];

    protected function casts(): array
    {
        return [
            'montant' => 'decimal:2',
            'date_demande' => 'date',
            'date_souhaitee' => 'date',
            'date_soumission' => 'datetime',
            'date_validation_responsable' => 'datetime',
            'date_validation_finance' => 'datetime',
            'date_validation_direction' => 'datetime',
            'meta_data' => 'array',
        ];
    }

    public function financialAccount(): BelongsTo
    {
        return $this->belongsTo(FinancialAccount::class, 'financial_account_id');
    }

    public function caisse(): BelongsTo
    {
        return $this->belongsTo(Caisse::class);
    }

    public function banque(): BelongsTo
    {
        return $this->belongsTo(Banque::class);
    }

    public function mouvement(): BelongsTo
    {
        return $this->belongsTo(MouvementTresorerie::class, 'mouvement_id');
    }

    public function projet(): BelongsTo
    {
        return $this->belongsTo(Financement::class, 'projet_id');
    }

    public function compteComptable(): BelongsTo
    {
        return $this->belongsTo(PlanComptable::class, 'compte_comptable_id');
    }

    public function documents(): HasMany
    {
        return $this->hasMany(Document::class, 'enregistrement_id')
            ->where('table_cible', 'demandes_paiement')
            ->orderByDesc('created_at');
    }

    public function auditTrails(): HasMany
    {
        return $this->hasMany(AuditTrail::class, 'enregistrement_id')
            ->where('table_cible', 'demandes_paiement')
            ->orderByDesc('created_at');
    }

    public function soumisPar(): BelongsTo
    {
        return $this->belongsTo(User::class, 'soumis_par');
    }

    public function valideResponsablePar(): BelongsTo
    {
        return $this->belongsTo(User::class, 'valide_responsable_par');
    }

    public function valideFinancePar(): BelongsTo
    {
        return $this->belongsTo(User::class, 'valide_finance_par');
    }

    public function valideDirectionPar(): BelongsTo
    {
        return $this->belongsTo(User::class, 'valide_direction_par');
    }

    public function etapeWorkflow(): string
    {
        return match ($this->statut) {
            'BROUILLON' => 'Brouillon',
            'SOUMIS' => 'Validation Responsable',
            'VALIDE_RESPONSABLE' => 'Validation Finance',
            'VALIDE_FINANCE' => 'Validation Direction',
            'VALIDE_DIRECTION' => 'Décaissement',
            'DECAISSE' => 'Comptabilisation',
            'COMPTABILISE' => 'Clôture',
            'CLOTURE' => 'Clôturé',
            'REJETE_RESPONSABLE', 'REJETE_FINANCE', 'REJETE_DIRECTION' => 'Rejeté',
            default => $this->statut,
        };
    }

    public function workflowCompletion(): int
    {
        $steps = ['BROUILLON', 'SOUMIS', 'VALIDE_RESPONSABLE', 'VALIDE_FINANCE', 'VALIDE_DIRECTION', 'DECAISSE', 'COMPTABILISE', 'CLOTURE'];
        $current = array_search($this->statut, $steps);

        return $current === false ? 0 : (int) round(($current / (count($steps) - 1)) * 100);
    }

    public function workflowStep(): int
    {
        $steps = ['BROUILLON', 'SOUMIS', 'VALIDE_RESPONSABLE', 'VALIDE_FINANCE', 'VALIDE_DIRECTION', 'DECAISSE', 'COMPTABILISE', 'CLOTURE'];
        $current = array_search($this->statut, $steps);

        return $current === false ? 0 : $current;
    }

    public function estRejetee(): bool
    {
        return str_starts_with($this->statut, 'REJETE');
    }

    public function estCloturee(): bool
    {
        return in_array($this->statut, ['CLOTURE', 'COMPTABILISE']);
    }

    public function peutEtreModifiee(): bool
    {
        return in_array($this->statut, ['BROUILLON', 'SOUMIS']);
    }

    public static function typesPaiement(): array
    {
        return [
            'fournisseur' => 'Fournisseur',
            'mission' => 'Mission',
            'carburant' => 'Carburant',
            'internet' => 'Internet',
            'eau' => 'Eau',
            'electricite' => 'Électricité',
            'loyer' => 'Loyer',
            'achat' => 'Achat',
            'maintenance' => 'Maintenance',
            'taxes' => 'Taxes',
            'avance' => 'Avance',
            'immobilisation' => 'Immobilisation',
            'divers' => 'Dépenses Diverses',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function (self $demande) {
            if (! $demande->date_demande) {
                $demande->date_demande = now();
            }
        });
    }
}
