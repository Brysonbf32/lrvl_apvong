<?php

declare(strict_types=1);

namespace App\Domain\Audit\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Risque extends Model
{
    protected $table = 'risques';

    protected $fillable = [
        'mission_id',
        'description',
        'categorie_risque',
        'probabilite',
        'impact',
        'niveau_global',
    ];

    public function mission(): BelongsTo
    {
        return $this->belongsTo(MissionAudit::class, 'mission_id');
    }
}
