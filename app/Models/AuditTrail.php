<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AuditTrail extends Model
{
    public $timestamps = false;

    protected $table = 'audit_trail';

    protected $fillable = [
        'user_id',
        'table_cible',
        'enregistrement_id',
        'action',
        'valeur_avant',
        'valeur_apres',
        'adresse_ip',
    ];

    protected function casts(): array
    {
        return [
            'valeur_avant' => 'array',
            'valeur_apres' => 'array',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
