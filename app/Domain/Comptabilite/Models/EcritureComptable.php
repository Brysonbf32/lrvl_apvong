<?php

declare(strict_types=1);

namespace App\Domain\Comptabilite\Models;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class EcritureComptable extends Model
{
    protected $table = 'ecritures_comptables';

    protected $fillable = [
        'numero_ecriture',
        'journal_id',
        'exercice_id',
        'date_ecriture',
        'libelle',
        'reference_piece',
        'statut',
        'cree_par',
        'valide_par',
        'date_validation',
    ];

    protected function casts(): array
    {
        return [
            'date_ecriture' => 'date',
            'date_validation' => 'datetime',
        ];
    }

    public function journal(): BelongsTo
    {
        return $this->belongsTo(Journal::class);
    }

    public function exercice(): BelongsTo
    {
        return $this->belongsTo(ExerciceComptable::class);
    }

    public function creePar(): BelongsTo
    {
        return $this->belongsTo(User::class, 'cree_par');
    }

    public function validePar(): BelongsTo
    {
        return $this->belongsTo(User::class, 'valide_par');
    }

    public function lignes(): HasMany
    {
        return $this->hasMany(LigneEcriture::class, 'ecriture_id');
    }
}
