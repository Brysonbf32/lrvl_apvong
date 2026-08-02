<?php

namespace App\Domain\RH\Models;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Entretien extends Model
{
    protected $table = 'entretiens';

    protected $fillable = [
        'candidat_id',
        'date_entretien',
        'evaluateur_id',
        'note',
        'commentaire',
    ];

    protected function casts(): array
    {
        return [
            'date_entretien' => 'datetime',
            'note' => 'decimal:2',
        ];
    }

    public function candidat(): BelongsTo
    {
        return $this->belongsTo(Candidat::class);
    }

    public function evaluateur(): BelongsTo
    {
        return $this->belongsTo(User::class, 'evaluateur_id');
    }
}
