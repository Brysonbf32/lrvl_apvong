<?php

namespace App\Domain\RH\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Recrutement extends Model
{
    protected $table = 'recrutements';

    protected $fillable = [
        'poste_id',
        'titre_offre',
        'description',
        'date_publication',
        'date_cloture',
        'statut',
    ];

    protected function casts(): array
    {
        return [
            'date_publication' => 'date',
            'date_cloture' => 'date',
        ];
    }

    public function poste(): BelongsTo
    {
        return $this->belongsTo(Poste::class);
    }

    public function candidats(): HasMany
    {
        return $this->hasMany(Candidat::class);
    }
}
