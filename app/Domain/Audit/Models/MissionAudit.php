<?php

declare(strict_types=1);

namespace App\Domain\Audit\Models;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class MissionAudit extends Model
{
    protected $table = 'missions_audit';

    protected $fillable = [
        'titre',
        'type_mission',
        'perimetre',
        'date_debut',
        'date_fin',
        'auditeur_id',
        'statut',
    ];

    protected function casts(): array
    {
        return [
            'date_debut' => 'date',
            'date_fin' => 'date',
        ];
    }

    public function auditeur(): BelongsTo
    {
        return $this->belongsTo(User::class, 'auditeur_id');
    }

    public function controles(): HasMany
    {
        return $this->hasMany(Controle::class, 'mission_id');
    }
}
