<?php

declare(strict_types=1);

namespace App\Domain\Tresorerie\Models;

use App\Domain\Core\Models\Entite;
use App\Domain\RH\Models\Employe;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ActiviteAgr extends Model
{
    protected $table = 'activites_agr';

    protected $fillable = [
        'entite_id',
        'nom',
        'type_agr',
        'description',
        'responsable_id',
        'statut',
    ];

    public function entite(): BelongsTo
    {
        return $this->belongsTo(Entite::class);
    }

    public function responsable(): BelongsTo
    {
        return $this->belongsTo(Employe::class, 'responsable_id');
    }

    public function transactions(): HasMany
    {
        return $this->hasMany(TransactionAgr::class, 'activite_agr_id');
    }
}
