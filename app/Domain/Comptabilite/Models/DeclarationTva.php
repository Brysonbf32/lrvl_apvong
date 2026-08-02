<?php

declare(strict_types=1);

namespace App\Domain\Comptabilite\Models;

use App\Domain\Core\Models\Entite;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DeclarationTva extends Model
{
    protected $table = 'declarations_tva';

    protected $fillable = [
        'entite_id',
        'periode',
        'montant_collectee',
        'montant_deductible',
        'montant_du',
        'statut',
        'date_declaration',
        'valide_par',
    ];

    protected function casts(): array
    {
        return [
            'montant_collectee' => 'decimal:2',
            'montant_deductible' => 'decimal:2',
            'montant_du' => 'decimal:2',
            'date_declaration' => 'date',
        ];
    }

    public function entite(): BelongsTo
    {
        return $this->belongsTo(Entite::class);
    }

    public function validePar(): BelongsTo
    {
        return $this->belongsTo(User::class, 'valide_par');
    }
}
