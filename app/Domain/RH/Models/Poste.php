<?php

namespace App\Domain\RH\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Poste extends Model
{
    protected $table = 'postes';

    protected $fillable = [
        'titre',
        'description',
        'departement_id',
        'salaire_base',
    ];

    protected function casts(): array
    {
        return [
            'salaire_base' => 'decimal:2',
        ];
    }

    public function departement(): BelongsTo
    {
        return $this->belongsTo(Departement::class);
    }

    public function employes(): HasMany
    {
        return $this->hasMany(Employe::class);
    }
}
