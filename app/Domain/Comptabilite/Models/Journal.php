<?php

declare(strict_types=1);

namespace App\Domain\Comptabilite\Models;

use App\Domain\Core\Models\Entite;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Journal extends Model
{
    protected $table = 'journaux';

    protected $fillable = [
        'entite_id',
        'code',
        'libelle',
        'type_journal',
        'statut',
    ];

    public function entite(): BelongsTo
    {
        return $this->belongsTo(Entite::class);
    }

    public function ecritures(): HasMany
    {
        return $this->hasMany(EcritureComptable::class);
    }
}
