<?php

declare(strict_types=1);

namespace App\Domain\Tresorerie\Models;

use App\Domain\Core\Models\Devise;
use App\Domain\Core\Models\Entite;
use App\Models\Document;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Financement extends Model
{
    protected $table = 'financements';

    protected $fillable = [
        'entite_id',
        'bailleur_id',
        'reference_contrat',
        'intitule',
        'montant_accorde',
        'devise_id',
        'date_debut',
        'date_fin',
        'statut',
        'document_id',
        'cree_par',
    ];

    protected function casts(): array
    {
        return [
            'montant_accorde' => 'decimal:2',
            'date_debut' => 'date',
            'date_fin' => 'date',
        ];
    }

    public function entite(): BelongsTo
    {
        return $this->belongsTo(Entite::class);
    }

    public function bailleur(): BelongsTo
    {
        return $this->belongsTo(Bailleur::class);
    }

    public function devise(): BelongsTo
    {
        return $this->belongsTo(Devise::class);
    }

    public function document(): BelongsTo
    {
        return $this->belongsTo(Document::class);
    }

    public function creePar(): BelongsTo
    {
        return $this->belongsTo(User::class, 'cree_par');
    }

    public function tranches(): HasMany
    {
        return $this->hasMany(TrancheFinancement::class);
    }
}
