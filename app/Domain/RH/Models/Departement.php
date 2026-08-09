<?php

namespace App\Domain\RH\Models;

use App\Domain\Core\Models\Entite;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Departement extends Model
{
    public const STATUTS = ['ACTIF', 'INACTIF'];

    protected $table = 'departements';

    protected $fillable = [
        'entite_id',
        'code',
        'nom',
        'description',
        'responsable_id',
        'email',
        'telephone',
        'localisation',
        'budget_annuel',
        'date_creation',
        'statut',
    ];

    protected $casts = [
        'budget_annuel' => 'decimal:2',
        'date_creation' => 'date',
    ];

    public function entite(): BelongsTo
    {
        return $this->belongsTo(Entite::class);
    }

    public function responsable(): BelongsTo
    {
        return $this->belongsTo(Employe::class, 'responsable_id');
    }

    public function chef(): BelongsTo
    {
        return $this->responsable();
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
