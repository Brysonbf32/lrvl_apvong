<?php

declare(strict_types=1);

namespace App\Domain\Audit\Models;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Recommandation extends Model
{
    protected $table = 'recommandations';

    protected $fillable = [
        'mission_id',
        'anomalie_id',
        'description',
        'responsable_id',
        'delai_echeance',
        'statut',
    ];

    protected function casts(): array
    {
        return [
            'delai_echeance' => 'date',
        ];
    }

    public function mission(): BelongsTo
    {
        return $this->belongsTo(MissionAudit::class, 'mission_id');
    }

    public function anomalie(): BelongsTo
    {
        return $this->belongsTo(Anomalie::class, 'anomalie_id');
    }

    public function responsable(): BelongsTo
    {
        return $this->belongsTo(User::class, 'responsable_id');
    }
}
