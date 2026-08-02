<?php

namespace App\Domain\RH\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Formation extends Model
{
    protected $table = 'formations';

    protected $fillable = [
        'titre',
        'description',
        'date_debut',
        'date_fin',
        'formateur',
        'cout',
        'lieu',
    ];

    protected function casts(): array
    {
        return [
            'date_debut' => 'date',
            'date_fin' => 'date',
            'cout' => 'decimal:2',
        ];
    }

    public function participations(): HasMany
    {
        return $this->hasMany(ParticipationFormation::class);
    }
}
