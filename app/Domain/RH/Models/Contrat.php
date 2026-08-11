<?php

namespace App\Domain\RH\Models;

use App\Models\Document;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Contrat extends Model
{
    protected $table = 'contrats';

    protected $fillable = [
        'employe_id',
        'type_contrat',
        'date_debut',
        'date_fin',
        'salaire',
        'temps_travail',
        'statut',
        'document_id',
    ];

    protected function casts(): array
    {
        return [
            'date_debut' => 'date',
            'date_fin' => 'date',
            'salaire' => 'decimal:2',
            'temps_travail' => 'decimal:2',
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
}
