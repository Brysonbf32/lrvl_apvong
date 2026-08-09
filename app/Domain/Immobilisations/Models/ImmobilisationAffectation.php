<?php

declare(strict_types=1);

namespace App\Domain\Immobilisations\Models;

use App\Domain\RH\Models\Departement;
use App\Domain\RH\Models\Employe;
use App\Domain\Tresorerie\Models\Financement;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ImmobilisationAffectation extends Model
{
    protected $table = 'immobilisation_affectations';

    protected $fillable = [
        'immobilisation_id',
        'departement_id',
        'chef_departement_id',
        'employe_id',
        'projet_id',
        'localisation',
        'date_affectation',
        'motif',
        'cree_par',
    ];

    protected function casts(): array
    {
        return [
            'date_affectation' => 'date',
        ];
    }

    public function immobilisation(): BelongsTo
    {
        return $this->belongsTo(Immobilisation::class);
    }

    public function departement(): BelongsTo
    {
        return $this->belongsTo(Departement::class, 'departement_id');
    }

    public function chefDepartement(): BelongsTo
    {
        return $this->belongsTo(Employe::class, 'chef_departement_id');
    }

    public function employe(): BelongsTo
    {
        return $this->belongsTo(Employe::class, 'employe_id');
    }

    public function projet(): BelongsTo
    {
        return $this->belongsTo(Financement::class, 'projet_id');
    }

    public function creePar(): BelongsTo
    {
        return $this->belongsTo(User::class, 'cree_par');
    }
}
