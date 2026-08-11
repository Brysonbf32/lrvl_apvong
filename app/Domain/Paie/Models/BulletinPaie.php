<?php

declare(strict_types=1);

namespace App\Domain\Paie\Models;

use App\Domain\RH\Models\Employe;
use App\Models\Document;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class BulletinPaie extends Model
{
    protected $table = 'bulletins_paie';

    public const STATUTS = [
        'BROUILLON',
        'CALCULE',
        'VALIDE',
        'PAYE',
    ];

    protected $fillable = [
        'employe_id',
        'periode',
        'periode_paie_id',
        'salaire_brut',
        'total_gains',
        'total_deductions',
        'charges_patronales',
        'salaire_net',
        'statut',
        'document_id',
        'cree_par',
        'date_generation',
        'repartition_data',
        'anomalies',
        'nb_absences',
        'nb_heures_sup',
        'jours_conge_non_paye',
        'retenues_avances',
    ];

    protected function casts(): array
    {
        return [
            'salaire_brut' => 'decimal:2',
            'total_gains' => 'decimal:2',
            'total_deductions' => 'decimal:2',
            'charges_patronales' => 'decimal:2',
            'salaire_net' => 'decimal:2',
            'nb_absences' => 'decimal:2',
            'nb_heures_sup' => 'decimal:2',
            'jours_conge_non_paye' => 'decimal:2',
            'retenues_avances' => 'decimal:2',
            'repartition_data' => 'array',
            'anomalies' => 'array',
            'date_generation' => 'datetime',
        ];
    }

    public function employe(): BelongsTo
    {
        return $this->belongsTo(Employe::class);
    }

    public function creePar(): BelongsTo
    {
        return $this->belongsTo(User::class, 'cree_par');
    }

    public function periodePaie(): BelongsTo
    {
        return $this->belongsTo(PeriodePaie::class, 'periode_paie_id');
    }

    public function document(): BelongsTo
    {
        return $this->belongsTo(Document::class);
    }

    public function lignes(): HasMany
    {
        return $this->hasMany(LigneBulletin::class, 'bulletin_id');
    }

    public function paiement(): HasOne
    {
        return $this->hasOne(PaiementSalaire::class, 'bulletin_id');
    }

    protected static function booted(): void
    {
        static::creating(function (self $bulletin) {
            if (! $bulletin->date_generation) {
                $bulletin->date_generation = now();
            }
        });
    }

    public function statutLabel(): string
    {
        return match ($this->statut) {
            'CALCULE' => 'Calculé',
            'VALIDE' => 'Validé',
            'PAYE' => 'Payé',
            default => 'Brouillon',
        };
    }

    public function statutBadgeColor(): string
    {
        return match ($this->statut) {
            'PAYE' => 'bg-green-100 text-green-800 dark:bg-green-900/30 dark:text-green-400',
            'VALIDE' => 'bg-blue-100 text-blue-800 dark:bg-blue-900/30 dark:text-blue-400',
            'CALCULE' => 'bg-amber-100 text-amber-800 dark:bg-amber-900/30 dark:text-amber-400',
            default => 'bg-gray-100 text-gray-800 dark:bg-gray-800 dark:text-gray-300',
        };
    }

    public function aAnomalies(): bool
    {
        return ! empty($this->anomalies);
    }

    /**
     * Répartition des coûts (projet / bailleur) de ce bulletin.
     *
     * @return array<int, array{financement_id: int, financement: string, pourcentage: float, montant: float}>
     */
    public function repartition(): array
    {
        $net = (float) $this->salaire_net;

        $donnees = $this->repartition_data ?: [];

        return collect($donnees)->map(fn ($ligne) => [
            'financement_id' => (int) ($ligne['financement_id'] ?? 0),
            'financement' => (string) ($ligne['financement'] ?? ('#'.($ligne['financement_id'] ?? ''))),
            'pourcentage' => (float) ($ligne['pourcentage'] ?? 0),
            'montant' => round($net * ((float) ($ligne['pourcentage'] ?? 0) / 100), 2),
        ])->values()->all();
    }

    public function estPaye(): bool
    {
        return $this->statut === 'PAYE';
    }

    public function estCalculable(): bool
    {
        return ! in_array($this->statut, ['PAYE'], true);
    }
}
