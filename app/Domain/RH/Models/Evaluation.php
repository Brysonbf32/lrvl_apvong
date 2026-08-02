<?php

namespace App\Domain\RH\Models;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Evaluation extends Model
{
    protected $table = 'evaluations';

    protected $fillable = [
        'employe_id',
        'periode',
        'evaluateur_id',
        'objectifs',
        'note_globale',
        'commentaire',
        'date_evaluation',
    ];

    protected function casts(): array
    {
        return [
            'note_globale' => 'decimal:2',
            'date_evaluation' => 'date',
        ];
    }

    public function employe(): BelongsTo
    {
        return $this->belongsTo(Employe::class);
    }

    public function evaluateur(): BelongsTo
    {
        return $this->belongsTo(User::class, 'evaluateur_id');
    }
}
