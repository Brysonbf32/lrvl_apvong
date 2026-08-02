<?php

namespace App\Domain\RH\Models;

use App\Domain\Core\Models\Entite;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Departement extends Model
{
    protected $table = 'departements';

    protected $fillable = [
        'entite_id',
        'nom',
        'responsable_id',
    ];

    public function entite(): BelongsTo
    {
        return $this->belongsTo(Entite::class);
    }

    public function responsable(): BelongsTo
    {
        return $this->belongsTo(Employe::class, 'responsable_id');
    }

    public function postes(): HasMany
    {
        return $this->hasMany(Poste::class);
    }

    public function employes(): HasMany
    {
        return $this->hasMany(Employe::class);
    }
}
