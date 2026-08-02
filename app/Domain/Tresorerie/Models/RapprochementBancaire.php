<?php

declare(strict_types=1);

namespace App\Domain\Tresorerie\Models;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class RapprochementBancaire extends Model
{
    protected $table = 'rapprochements_bancaires';

    protected $fillable = [
        'banque_id',
        'periode',
        'solde_bancaire',
        'solde_comptable',
        'statut',
        'effectue_par',
        'date_rapprochement',
    ];

    public function banque(): BelongsTo
    {
        return $this->belongsTo(Banque::class);
    }

    public function effectuePar(): BelongsTo
    {
        return $this->belongsTo(User::class, 'effectue_par');
    }

    public function lignes(): HasMany
    {
        return $this->hasMany(LigneRapprochement::class, 'rapprochement_id');
    }
}
