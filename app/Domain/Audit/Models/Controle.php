<?php

declare(strict_types=1);

namespace App\Domain\Audit\Models;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Controle extends Model
{
    protected $table = 'controles';

    protected $fillable = [
        'mission_id',
        'description',
        'date_controle',
        'resultat',
        'controleur_id',
    ];

    protected function casts(): array
    {
        return [
            'date_controle' => 'date',
        ];
    }

    public function mission(): BelongsTo
    {
        return $this->belongsTo(MissionAudit::class, 'mission_id');
    }

    public function controleur(): BelongsTo
    {
        return $this->belongsTo(User::class, 'controleur_id');
    }
}
