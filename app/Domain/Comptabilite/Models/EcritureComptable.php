<?php

declare(strict_types=1);

namespace App\Domain\Comptabilite\Models;

use App\Domain\Immobilisations\Models\CategorieImmobilisation;
use App\Domain\Immobilisations\Models\Immobilisation;
use App\Domain\RH\Models\Employe;
use App\Domain\Tresorerie\Models\ActiviteAgr;
use App\Domain\Tresorerie\Models\MouvementTresorerie;
use App\Domain\Tresorerie\Models\TrancheFinancement;
use App\Domain\Tresorerie\Models\TransactionAgr;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class EcritureComptable extends Model
{
    protected $table = 'ecritures_comptables';

    protected $fillable = [
        'numero_ecriture',
        'journal_id',
        'exercice_id',
        'date_ecriture',
        'date_comptable',
        'libelle',
        'reference_piece',
        'module_source',
        'source_type',
        'source_id',
        'devise',
        'taux_change',
        'montant_total',
        'statut',
        'cree_par',
        'valide_par',
        'updated_by',
        'date_validation',
        'motif_annulation',
    ];

    protected function casts(): array
    {
        return [
            'date_ecriture' => 'date',
            'date_comptable' => 'date',
            'date_validation' => 'datetime',
            'taux_change' => 'decimal:6',
            'montant_total' => 'decimal:2',
        ];
    }

    public function journal(): BelongsTo
    {
        return $this->belongsTo(Journal::class);
    }

    public function exercice(): BelongsTo
    {
        return $this->belongsTo(ExerciceComptable::class);
    }

    public function creePar(): BelongsTo
    {
        return $this->belongsTo(User::class, 'cree_par');
    }

    public function validePar(): BelongsTo
    {
        return $this->belongsTo(User::class, 'valide_par');
    }

    public function updatedPar(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    public function lignes(): HasMany
    {
        return $this->hasMany(LigneEcriture::class, 'ecriture_id')->orderBy('ordre');
    }

    public function getTotalDebitAttribute(): float
    {
        return (float) $this->lignes->sum('debit');
    }

    public function getTotalCreditAttribute(): float
    {
        return (float) $this->lignes->sum('credit');
    }

    public function getEquilibreAttribute(): bool
    {
        return abs($this->total_debit - $this->total_credit) < 0.005;
    }

    public function getModuleSourceLabelAttribute(): string
    {
        $labels = [
            'TRESORERIE' => 'Trésorerie',
            'ACHATS' => 'Achats',
            'VENTES' => 'Ventes',
            'STOCKS' => 'Stocks',
            'RH' => 'Ressources humaines',
            'IMMOBILISATIONS' => 'Immobilisations',
            'AGR' => 'Activités génératrices de revenus',
            'FINANCEMENTS' => 'Financements',
            'BUDGETS' => 'Budgets',
            'TVA' => 'TVA',
            'OD' => 'Opérations diverses',
        ];

        return $labels[$this->module_source] ?? ($this->module_source ?: '—');
    }

    public function getSourceDocumentAttribute(): string
    {
        if (! $this->source_type || ! $this->source_id) {
            return '—';
        }

        $model = $this->resolveSourceModel($this->source_type);

        return $model ? (string) $model : '#'.$this->source_id;
    }

    protected function resolveSourceModel(string $sourceType): ?Model
    {
        $map = [
            'mouvement_tresorerie' => MouvementTresorerie::class,
            'tranche_financement' => TrancheFinancement::class,
            'activite_agr' => ActiviteAgr::class,
            'transaction_agr' => TransactionAgr::class,
            'immobilisation' => Immobilisation::class,
            'categorie_immobilisation' => CategorieImmobilisation::class,
            'budget' => Budget::class,
            'employe' => Employe::class,
            'ecriture_comptable' => EcritureComptable::class,
        ];

        $class = $map[$sourceType] ?? null;

        if (! $class || ! class_exists($class)) {
            return null;
        }

        return $class::find($this->source_id);
    }
}
