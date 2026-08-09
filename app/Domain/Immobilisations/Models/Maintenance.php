<?php

declare(strict_types=1);

namespace App\Domain\Immobilisations\Models;

use App\Models\Document;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Maintenance extends Model
{
    protected $table = 'maintenances';

    public const TYPES = [
        'REPARATION' => 'Réparation',
        'PREVENTIVE' => 'Préventive',
        'CORRECTIVE' => 'Corrective',
        'INSPECTION' => 'Inspection',
    ];

    public const STATUTS = [
        'EN_COURS' => 'En cours',
        'TERMINEE' => 'Terminée',
    ];

    protected $fillable = [
        'immobilisation_id',
        'type_maintenance',
        'motif',
        'date_maintenance',
        'date_retour',
        'cout',
        'cout_estime',
        'cout_reel',
        'prestataire',
        'description',
        'statut',
        'document_id',
        'cree_par',
    ];

    protected function casts(): array
    {
        return [
            'date_maintenance' => 'date',
            'date_retour' => 'date',
            'cout' => 'decimal:2',
            'cout_estime' => 'decimal:2',
            'cout_reel' => 'decimal:2',
        ];
    }

    public function immobilisation(): BelongsTo
    {
        return $this->belongsTo(Immobilisation::class);
    }

    public function document(): BelongsTo
    {
        return $this->belongsTo(Document::class, 'document_id');
    }

    public function creePar(): BelongsTo
    {
        return $this->belongsTo(User::class, 'cree_par');
    }

    public function typeLabel(): string
    {
        return self::TYPES[$this->type_maintenance] ?? $this->type_maintenance;
    }

    public function statutLabel(): string
    {
        return self::STATUTS[$this->statut] ?? $this->statut;
    }

    public function coutEffectif(): float
    {
        return (float) ($this->cout_reel ?? $this->cout ?? 0);
    }
}
