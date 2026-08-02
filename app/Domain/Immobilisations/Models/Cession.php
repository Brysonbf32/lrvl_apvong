<?php

declare(strict_types=1);

namespace App\Domain\Immobilisations\Models;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Cession extends Model
{
    protected $table = 'cessions';

    protected $fillable = [
        'immobilisation_id',
        'date_cession',
        'valeur_cession',
        'motif',
        'acquereur',
        'valide_par',
    ];

    protected function casts(): array
    {
        return [
            'date_cession' => 'date',
            'valeur_cession' => 'decimal:2',
        ];
    }

    public function immobilisation(): BelongsTo
    {
        return $this->belongsTo(Immobilisation::class);
    }

    public function validePar(): BelongsTo
    {
        return $this->belongsTo(User::class, 'valide_par');
    }
}
