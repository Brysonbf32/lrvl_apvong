<?php

declare(strict_types=1);

namespace App\Domain\Core\Models;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Alerte extends Model
{
    protected $table = 'alertes';

    protected $fillable = [
        'type_alerte',
        'condition_regle',
        'destinataire_id',
        'statut',
        'date_declenchement',
    ];

    protected function casts(): array
    {
        return [
            'date_declenchement' => 'datetime',
        ];
    }

    public function destinataire(): BelongsTo
    {
        return $this->belongsTo(User::class, 'destinataire_id');
    }
}
