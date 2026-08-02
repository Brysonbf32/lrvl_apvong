<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SauvegardeBd extends Model
{
    protected $table = 'sauvegardes_bd';

    protected $fillable = [
        'declenchee_par',
        'type_sauvegarde',
        'chemin_fichier',
        'statut',
    ];

    public function declencheePar(): BelongsTo
    {
        return $this->belongsTo(User::class, 'declenchee_par');
    }
}
