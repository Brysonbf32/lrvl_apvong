<?php

declare(strict_types=1);

namespace App\Domain\RH\Models;

use App\Domain\Tresorerie\Models\Financement;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class EmployeRepartition extends Model
{
    protected $table = 'employe_repartitions';

    protected $fillable = [
        'employe_id',
        'financement_id',
        'pourcentage',
        'date_debut',
        'date_fin',
        'cree_par',
    ];

    protected function casts(): array
    {
        return [
            'pourcentage' => 'decimal:2',
            'date_debut' => 'date',
            'date_fin' => 'date',
        ];
    }

    public function employe(): BelongsTo
    {
        return $this->belongsTo(Employe::class);
    }

    public function financement(): BelongsTo
    {
        return $this->belongsTo(Financement::class);
    }

    public function creePar(): BelongsTo
    {
        return $this->belongsTo(User::class, 'cree_par');
    }

    public function periodeLabel(): string
    {
        $debut = $this->date_debut?->format('d/m/Y');

        return $debut.' → '.($this->date_fin?->format('d/m/Y') ?? 'en cours');
    }
}
