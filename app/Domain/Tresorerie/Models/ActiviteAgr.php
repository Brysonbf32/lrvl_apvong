<?php

declare(strict_types=1);

namespace App\Domain\Tresorerie\Models;

use App\Domain\Core\Models\Entite;
use App\Domain\RH\Models\Employe;
use App\Domain\Tresorerie\Enums\SourceModule;
use App\Models\AuditTrail;
use App\Models\Document;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ActiviteAgr extends Model
{
    protected $table = 'activites_agr';

    protected $fillable = [
        'entite_id',
        'nom',
        'type_agr',
        'description',
        'responsable_id',
        'statut',
    ];

    public function entite(): BelongsTo
    {
        return $this->belongsTo(Entite::class);
    }

    public function responsable(): BelongsTo
    {
        return $this->belongsTo(Employe::class, 'responsable_id');
    }

    public function transactions(): HasMany
    {
        return $this->hasMany(TransactionAgr::class, 'activite_agr_id');
    }

    public function documents(): HasMany
    {
        return $this->hasMany(Document::class, 'enregistrement_id')
            ->where('table_cible', 'activites_agr')
            ->orderByDesc('created_at');
    }

    public function auditTrails(): HasMany
    {
        return $this->hasMany(AuditTrail::class, 'enregistrement_id')
            ->where('table_cible', 'activites_agr')
            ->orderByDesc('created_at');
    }

    public function mouvements(): HasMany
    {
        return $this->hasMany(MouvementTresorerie::class, 'source_id')
            ->where('source_module', SourceModule::AGR->value)
            ->orderByDesc('date_mouvement');
    }

    public function totalVentes(): float
    {
        return (float) ($this->transactions()->where('statut', 'valide')->sum('montant') ?: 0);
    }

    public function nbVentes(): int
    {
        return (int) $this->transactions()->where('statut', 'valide')->count();
    }

    public function statutLabel(): string
    {
        return match ($this->statut) {
            'ACTIVE' => 'Actif',
            'INACTIVE' => 'Inactif',
            'TERMINE' => 'Terminé',
            default => $this->statut,
        };
    }
}
