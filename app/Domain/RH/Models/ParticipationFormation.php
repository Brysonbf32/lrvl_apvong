<?php

namespace App\Domain\RH\Models;

use App\Models\Document;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ParticipationFormation extends Model
{
    protected $table = 'participations_formations';

    protected $fillable = [
        'formation_id',
        'employe_id',
        'statut',
        'certificat_document_id',
    ];

    public function formation(): BelongsTo
    {
        return $this->belongsTo(Formation::class);
    }

    public function employe(): BelongsTo
    {
        return $this->belongsTo(Employe::class);
    }

    public function certificatDocument(): BelongsTo
    {
        return $this->belongsTo(Document::class, 'certificat_document_id');
    }
}
