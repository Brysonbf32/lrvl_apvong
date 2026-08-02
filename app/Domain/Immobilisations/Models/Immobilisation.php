<?php

declare(strict_types=1);

namespace App\Domain\Immobilisations\Models;

use App\Domain\RH\Models\Employe;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Immobilisation extends Model
{
    protected $table = 'immobilisations';

    protected $fillable = [
        'code_qr',
        'designation',
        'categorie_id',
        'date_acquisition',
        'valeur_acquisition',
        'fournisseur',
        'localisation',
        'responsable_id',
        'statut',
    ];

    protected function casts(): array
    {
        return [
            'date_acquisition' => 'date',
            'valeur_acquisition' => 'decimal:2',
        ];
    }

    public function categorie(): BelongsTo
    {
        return $this->belongsTo(CategorieImmobilisation::class, 'categorie_id');
    }

    public function responsable(): BelongsTo
    {
        return $this->belongsTo(Employe::class, 'responsable_id');
    }

    public function amortissements(): HasMany
    {
        return $this->hasMany(Amortissement::class);
    }
}
