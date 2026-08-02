<?php

declare(strict_types=1);

namespace App\Domain\Tresorerie\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LigneRapprochement extends Model
{
    protected $table = 'lignes_rapprochement';

    protected $fillable = [
        'rapprochement_id',
        'mouvement_id',
        'est_pointe',
    ];

    protected function casts(): array
    {
        return [
            'est_pointe' => 'boolean',
        ];
    }

    public function rapprochement(): BelongsTo
    {
        return $this->belongsTo(RapprochementBancaire::class, 'rapprochement_id');
    }

    public function mouvement(): BelongsTo
    {
        return $this->belongsTo(MouvementTresorerie::class, 'mouvement_id');
    }
}
