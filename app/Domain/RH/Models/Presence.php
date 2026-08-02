<?php

namespace App\Domain\RH\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Presence extends Model
{
    protected $table = 'presences';

    protected $fillable = [
        'employe_id',
        'date_jour',
        'heure_arrivee',
        'heure_depart',
        'statut',
    ];

    protected function casts(): array
    {
        return [
            'date_jour' => 'date',
        ];
    }

    public function employe(): BelongsTo
    {
        return $this->belongsTo(Employe::class);
    }
}
