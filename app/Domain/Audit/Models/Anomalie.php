<?php

declare(strict_types=1);

namespace App\Domain\Audit\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Anomalie extends Model
{
    protected $table = 'anomalies';

    protected $fillable = [
        'mission_id',
        'controle_id',
        'description',
        'gravite',
        'statut',
        'date_detection',
    ];

    protected function casts(): array
    {
        return [
            'date_detection' => 'date',
        ];
    }

    public function mission(): BelongsTo
    {
        return $this->belongsTo(MissionAudit::class, 'mission_id');
    }

    public function controle(): BelongsTo
    {
        return $this->belongsTo(Controle::class, 'controle_id');
    }
}
