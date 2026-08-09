<?php

namespace App\Domain\RH\Models;

use App\Models\AuditTrail;
use App\Models\Document;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Carbon;

class Conge extends Model
{
    protected $table = 'conges';

    protected $fillable = [
        'employe_id',
        'type_conge_id',
        'date_debut',
        'date_fin',
        'nb_jours',
        'statut',
        'valide_par',
        'date_validation',
    ];

    protected function casts(): array
    {
        return [
            'date_debut' => 'date',
            'date_fin' => 'date',
            'nb_jours' => 'decimal:2',
            'date_validation' => 'datetime',
        ];
    }

    public function employe(): BelongsTo
    {
        return $this->belongsTo(Employe::class);
    }

    public function typeConge(): BelongsTo
    {
        return $this->belongsTo(TypeConge::class);
    }

    public function validePar(): BelongsTo
    {
        return $this->belongsTo(Employe::class, 'valide_par');
    }

    public function documents(): HasMany
    {
        return $this->hasMany(Document::class, 'enregistrement_id')
            ->where('table_cible', 'conges')
            ->orderByDesc('created_at');
    }

    public function auditTrails(): HasMany
    {
        return $this->hasMany(AuditTrail::class, 'enregistrement_id')
            ->where('table_cible', 'conges')
            ->orderByDesc('created_at');
    }

    public function statutLabel(): string
    {
        return match ($this->statut) {
            'APPROUVE' => 'Approuvé',
            'REFUSE' => 'Refusé',
            default => 'En attente',
        };
    }

    /**
     * Jours fériés fixes au Gabon (complétés par les fêtes à date variable).
     */
    public static function joursFeriesGabon(int $year): array
    {
        $fixes = [
            "$year-01-01", // Nouvel An
            "$year-04-17", // Fête nationale de la femme
            "$year-05-01", // Fête du Travail
            "$year-03-12", // Rénovation nationale (anniversaire création PDG)
            "$year-08-15", // Assomption
            "$year-08-16", // Fête de l'Indépendance (16 août)
            "$year-08-17", // Fête de l'Indépendance (17 août)
            "$year-11-01", // Toussaint
            "$year-12-25", // Noël
        ];

        $easter = \DateTime::createFromFormat('U', (string) easter_date($year));

        if ($easter) {
            $fixes[] = $easter->format('Y-m-d'); // Pâques
            $fixes[] = (clone $easter)->modify('+1 day')->format('Y-m-d'); // Lundi de Pâques
            $fixes[] = (clone $easter)->modify('+39 days')->format('Y-m-d'); // Ascension
            $fixes[] = (clone $easter)->modify('+50 days')->format('Y-m-d'); // Pentecôte
            $fixes[] = (clone $easter)->modify('+49 days')->format('Y-m-d'); // Lundi de Pentecôte
        }

        return array_unique($fixes);
    }

    /**
     * Nombre de jours de congé ouvrés entre deux dates (week-ends et fériés exclus).
     * La date de fin est incluse.
     */
    public static function calculerJours(string|int|\DateTimeInterface|null $debut, string|int|\DateTimeInterface|null $fin): float
    {
        if (! $debut || ! $fin) {
            return 0;
        }

        $start = Carbon::parse($debut)->startOfDay();
        $end = Carbon::parse($fin)->startOfDay();

        if ($end->lt($start)) {
            return 0;
        }

        $feries = [];

        foreach (range($start->year, $end->year) as $annee) {
            $feries = array_merge($feries, self::joursFeriesGabon($annee));
        }

        $feries = array_flip($feries);
        $jours = 0;
        $cursor = clone $start;

        while ($cursor->lte($end)) {
            $jour = $cursor->format('Y-m-d');

            if (! $cursor->isWeekend() && ! isset($feries[$jour])) {
                $jours++;
            }

            $cursor->addDay();
        }

        return (float) $jours;
    }

    /**
     * Recalcule et enregistre le nombre de jours ouvrés du congé.
     */
    public function recalculerJours(): self
    {
        $this->nb_jours = self::calculerJours($this->date_debut, $this->date_fin);

        return $this;
    }

    /**
     * Applique la validation (approbation / refus) avec traçabilité.
     */
    public function valider(?int $valideParId = null, string $statut = 'APPROUVE'): self
    {
        $validePar = $valideParId
            ?? Employe::where('user_id', auth()->id())->value('id')
            ?? auth()->id();

        $this->statut = $statut;
        $this->valide_par = $validePar;
        $this->date_validation = now();
        $this->save();

        return $this;
    }
}
