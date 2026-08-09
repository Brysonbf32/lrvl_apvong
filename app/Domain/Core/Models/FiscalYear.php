<?php

declare(strict_types=1);

namespace App\Domain\Core\Models;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class FiscalYear extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'entite_id', 'annee', 'date_debut', 'date_fin', 'statut',
        'ouvert_par', 'date_ouverture', 'cloture_par', 'date_cloture', 'notes',
    ];

    protected function casts(): array
    {
        return [
            'date_debut' => 'date',
            'date_fin' => 'date',
            'date_ouverture' => 'datetime',
            'date_cloture' => 'datetime',
        ];
    }

    public function entite(): BelongsTo
    {
        return $this->belongsTo(Entite::class);
    }

    public function ouvertPar(): BelongsTo
    {
        return $this->belongsTo(User::class, 'ouvert_par');
    }

    public function cloturePar(): BelongsTo
    {
        return $this->belongsTo(User::class, 'cloture_par');
    }

    public function periods(): HasMany
    {
        return $this->hasMany(FiscalPeriod::class, 'fiscal_year_id');
    }

    public function periodeOuverte(): ?FiscalPeriod
    {
        return $this->periods()->where('statut', 'OUVERT')->where('is_cloture', false)->first();
    }

    public function estOuvert(): bool
    {
        return $this->statut === 'OUVERT';
    }

    public static function exerciceActif(): ?self
    {
        return self::where('statut', 'OUVERT')->where('date_debut', '<=', now())
            ->where('date_fin', '>=', now())->first();
    }
}
