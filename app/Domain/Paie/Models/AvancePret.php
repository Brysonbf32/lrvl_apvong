<?php

declare(strict_types=1);

namespace App\Domain\Paie\Models;

use App\Domain\RH\Models\Employe;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AvancePret extends Model
{
    protected $table = 'avances_prets';

    public const TYPE_AVANCE = 'AVANCE';

    public const TYPE_PRET = 'PRET';

    public const STATUTS = [
        'EN_ATTENTE',
        'VALIDE',
        'REFUSE',
        'SOLDE',
        'ANNULE',
    ];

    protected $attributes = [
        'statut' => 'EN_ATTENTE',
        'montant_retenu' => '0.00',
    ];

    protected $fillable = [
        'employe_id',
        'type',
        'montant',
        'montant_retenu',
        'solde_restant',
        'motif',
        'date_demande',
        'date_debut_retenue',
        'nb_echeances',
        'echeance_montant',
        'statut',
        'valide_par',
        'date_validation',
        'cree_par',
    ];

    protected function casts(): array
    {
        return [
            'montant' => 'decimal:2',
            'montant_retenu' => 'decimal:2',
            'solde_restant' => 'decimal:2',
            'echeance_montant' => 'decimal:2',
            'date_demande' => 'date',
            'date_debut_retenue' => 'date',
            'date_validation' => 'datetime',
            'nb_echeances' => 'integer',
        ];
    }

    public function employe(): BelongsTo
    {
        return $this->belongsTo(Employe::class);
    }

    public function validePar(): BelongsTo
    {
        return $this->belongsTo(User::class, 'valide_par');
    }

    public function creePar(): BelongsTo
    {
        return $this->belongsTo(User::class, 'cree_par');
    }

    public function typeLabel(): string
    {
        return $this->type === self::TYPE_PRET ? 'Prêt' : 'Avance';
    }

    public function statutLabel(): string
    {
        return match ($this->statut) {
            'VALIDE' => 'Validé',
            'REFUSE' => 'Refusé',
            'SOLDE' => 'Soldé',
            'ANNULE' => 'Annulé',
            default => 'En attente',
        };
    }

    public function statutBadgeColor(): string
    {
        return match ($this->statut) {
            'VALIDE' => 'bg-green-100 text-green-800 dark:bg-green-900/30 dark:text-green-400',
            'REFUSE', 'ANNULE' => 'bg-red-100 text-red-800 dark:bg-red-900/30 dark:text-red-400',
            'SOLDE' => 'bg-blue-100 text-blue-800 dark:bg-blue-900/30 dark:text-blue-400',
            default => 'bg-amber-100 text-amber-800 dark:bg-amber-900/30 dark:text-amber-400',
        };
    }

    public function estEnCours(): bool
    {
        return $this->statut === 'VALIDE' && (float) $this->solde_restant > 0;
    }

    /**
     * Montant à retenir sur la période donnée (échéance courante ou solde restant).
     */
    public function montantRetenuePeriode(string $periode): float
    {
        if (! $this->estEnCours()) {
            return 0;
        }

        if ($this->date_debut_retenue && $periode < $this->date_debut_retenue->format('Y-m')) {
            return 0;
        }

        if ($this->echeance_montant && (float) $this->echeance_montant > 0) {
            return min((float) $this->echeance_montant, (float) $this->solde_restant);
        }

        return (float) $this->solde_restant;
    }

    public function soldeLabel(): string
    {
        return number_format((float) $this->solde_restant, 2, '.', ',');
    }
}
