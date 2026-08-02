<?php

namespace App\Domain\RH\Models;

use App\Models\Document;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Candidat extends Model
{
    protected $table = 'candidats';

    protected $fillable = [
        'recrutement_id',
        'nom',
        'prenom',
        'email',
        'telephone',
        'cv_document_id',
        'statut',
    ];

    public function recrutement(): BelongsTo
    {
        return $this->belongsTo(Recrutement::class);
    }

    public function cvDocument(): BelongsTo
    {
        return $this->belongsTo(Document::class, 'cv_document_id');
    }

    public function entretiens(): HasMany
    {
        return $this->hasMany(Entretien::class);
    }
}
