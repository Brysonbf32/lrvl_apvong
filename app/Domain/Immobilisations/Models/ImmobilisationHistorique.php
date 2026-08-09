<?php

declare(strict_types=1);

namespace App\Domain\Immobilisations\Models;

use App\Models\Document;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ImmobilisationHistorique extends Model
{
    protected $table = 'immobilisation_historique';

    public const ACTIONS = [
        'CREATION',
        'ACQUISITION',
        'MODIFICATION',
        'AFFECTATION',
        'REPARATION',
        'RETOUR_REPARATION',
        'AMORTISSEMENT',
        'CESSION',
        'VALIDATION_CESSION',
        'REFUS_CESSION',
        'MISE_AU_REBUT',
        'MAINTIEN_SERVICE',
        'CHANGEMENT_STATUT',
        'CHANGEMENT_VALEUR',
        'DOCUMENT',
        'COMMENT',
    ];

    protected $fillable = [
        'immobilisation_id',
        'user_id',
        'action',
        'libelle',
        'ancienne_valeur',
        'nouvelle_valeur',
        'commentaire',
        'document_id',
        'date_evenement',
    ];

    protected function casts(): array
    {
        return [
            'ancienne_valeur' => 'array',
            'nouvelle_valeur' => 'array',
            'date_evenement' => 'datetime',
        ];
    }

    public function immobilisation(): BelongsTo
    {
        return $this->belongsTo(Immobilisation::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function document(): BelongsTo
    {
        return $this->belongsTo(Document::class, 'document_id');
    }
}
