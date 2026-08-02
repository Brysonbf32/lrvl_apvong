<?php

declare(strict_types=1);

namespace App\Domain\Immobilisations\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Maintenance extends Model
{
    protected $table = 'maintenances';

    protected $fillable = [
        'immobilisation_id',
        'type_maintenance',
        'date_maintenance',
        'cout',
        'prestataire',
        'description',
    ];

    protected function casts(): array
    {
        return [
            'date_maintenance' => 'date',
            'cout' => 'decimal:2',
        ];
    }

    public function immobilisation(): BelongsTo
    {
        return $this->belongsTo(Immobilisation::class);
    }
}
