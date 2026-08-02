<?php

declare(strict_types=1);

namespace App\Domain\Immobilisations\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class CategorieImmobilisation extends Model
{
    protected $table = 'categories_immobilisations';

    protected $fillable = [
        'nom',
        'duree_amortissement_annees',
        'methode_amortissement',
    ];

    public function immobilisations(): HasMany
    {
        return $this->hasMany(Immobilisation::class, 'categorie_id');
    }
}
