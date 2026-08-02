<?php

declare(strict_types=1);

namespace App\Domain\Comptabilite\Models;

use App\Domain\Core\Models\Entite;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ExerciceComptable extends Model
{
    protected $table = 'exercices_comptables';

    protected $fillable = [
        'entite_id',
        'annee',
        'date_debut',
        'date_fin',
        'statut',
        'cloture_par',
        'date_cloture',
    ];

    protected function casts(): array
    {
        return [
            'date_debut' => 'date',
            'date_fin' => 'date',
            'date_cloture' => 'datetime',
        ];
    }

    public function entite(): BelongsTo
    {
        return $this->belongsTo(Entite::class);
    }

    public function cloturePar(): BelongsTo
    {
        return $this->belongsTo(User::class, 'cloture_par');
    }
}
