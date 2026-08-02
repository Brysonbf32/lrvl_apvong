<?php

namespace App\Domain\RH\Models;

use App\Models\Document;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DocumentRh extends Model
{
    protected $table = 'documents_rh';

    protected $fillable = [
        'employe_id',
        'type_document',
        'document_id',
    ];

    public function employe(): BelongsTo
    {
        return $this->belongsTo(Employe::class);
    }

    public function document(): BelongsTo
    {
        return $this->belongsTo(Document::class);
    }
}
