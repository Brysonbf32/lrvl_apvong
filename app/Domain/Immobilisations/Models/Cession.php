<?php

declare(strict_types=1);

namespace App\Domain\Immobilisations\Models;

use App\Models\Document;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Cession extends Model
{
    protected $table = 'cessions';

    public const STATUTS = [
        'EN_ATTENTE' => 'En attente',
        'VALIDEE' => 'Validée',
        'REFUSEE' => 'Refusée',
    ];

    public const MODES_PAIEMENT = ['ESPECES', 'BANQUE', 'MOBILE_MONEY'];

    protected $fillable = [
        'immobilisation_id',
        'date_cession',
        'valeur_cession',
        'motif',
        'acquereur',
        'mode_paiement',
        'statut',
        'commentaire',
        'document_id',
        'suggestion_automatique',
        'valide_par',
        'cree_par',
    ];

    protected function casts(): array
    {
        return [
            'date_cession' => 'date',
            'valeur_cession' => 'decimal:2',
            'suggestion_automatique' => 'boolean',
        ];
    }

    public function immobilisation(): BelongsTo
    {
        return $this->belongsTo(Immobilisation::class);
    }

    public function validePar(): BelongsTo
    {
        return $this->belongsTo(User::class, 'valide_par');
    }

    public function creePar(): BelongsTo
    {
        return $this->belongsTo(User::class, 'cree_par');
    }

    public function document(): BelongsTo
    {
        return $this->belongsTo(Document::class, 'document_id');
    }

    public function statutLabel(): string
    {
        return self::STATUTS[$this->statut] ?? $this->statut;
    }

    public function modePaiementLabel(): string
    {
        return match ($this->mode_paiement) {
            'BANQUE' => 'Banque',
            'MOBILE_MONEY' => 'Mobile Money',
            default => 'Espèces',
        };
    }
}
