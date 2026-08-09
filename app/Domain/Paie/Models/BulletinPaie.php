<?php

declare(strict_types=1);

namespace App\Domain\Paie\Models;

use App\Domain\RH\Models\Employe;
use App\Models\Document;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class BulletinPaie extends Model
{
    protected $table = 'bulletins_paie';

    protected $fillable = [
        'employe_id',
        'periode',
        'salaire_brut',
        'total_gains',
        'total_deductions',
        'salaire_net',
        'statut',
        'document_id',
        'date_generation',
    ];

    protected function casts(): array
    {
        return [
            'salaire_brut' => 'decimal:2',
            'total_gains' => 'decimal:2',
            'total_deductions' => 'decimal:2',
            'salaire_net' => 'decimal:2',
            'date_generation' => 'datetime',
        ];
    }

    public function employe(): BelongsTo
    {
        return $this->belongsTo(Employe::class);
    }

    public function document(): BelongsTo
    {
        return $this->belongsTo(Document::class);
    }

    public function lignes(): HasMany
    {
        return $this->hasMany(LigneBulletin::class, 'bulletin_id');
    }

    public function paiement(): HasOne
    {
        return $this->hasOne(PaiementSalaire::class, 'bulletin_id');
    }

    protected static function booted(): void
    {
        static::creating(function (self $bulletin) {
            if (! $bulletin->date_generation) {
                $bulletin->date_generation = now();
            }
        });
    }
}
