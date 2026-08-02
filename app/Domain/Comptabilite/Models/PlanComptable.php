<?php

declare(strict_types=1);

namespace App\Domain\Comptabilite\Models;

use App\Domain\Core\Models\Devise;
use App\Domain\Core\Models\Entite;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PlanComptable extends Model
{
    protected $table = 'plan_comptable';

    protected $fillable = [
        'entite_id',
        'code',
        'libelle',
        'classe',
        'type_compte',
        'compte_parent_id',
        'devise_id',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }

    public function entite(): BelongsTo
    {
        return $this->belongsTo(Entite::class);
    }

    public function compteParent(): BelongsTo
    {
        return $this->belongsTo(self::class, 'compte_parent_id');
    }

    public function enfants(): HasMany
    {
        return $this->hasMany(self::class, 'compte_parent_id');
    }

    public function devise(): BelongsTo
    {
        return $this->belongsTo(Devise::class);
    }
}
