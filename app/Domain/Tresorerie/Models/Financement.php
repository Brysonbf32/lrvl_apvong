<?php

declare(strict_types=1);

namespace App\Domain\Tresorerie\Models;

use App\Domain\Core\Models\Devise;
use App\Domain\Core\Models\Entite;
use App\Domain\Tresorerie\Enums\SourceModule;
use App\Models\AuditTrail;
use App\Models\Document;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Financement extends Model
{
    protected $table = 'financements';

    protected $fillable = [
        'entite_id',
        'bailleur_id',
        'reference_contrat',
        'intitule',
        'montant_accorde',
        'devise_id',
        'date_debut',
        'date_fin',
        'statut',
        'document_id',
        'cree_par',
    ];

    protected function casts(): array
    {
        return [
            'montant_accorde' => 'decimal:2',
            'date_debut' => 'date',
            'date_fin' => 'date',
        ];
    }

    public function entite(): BelongsTo
    {
        return $this->belongsTo(Entite::class);
    }

    public function bailleur(): BelongsTo
    {
        return $this->belongsTo(Bailleur::class);
    }

    public function devise(): BelongsTo
    {
        return $this->belongsTo(Devise::class);
    }

    public function document(): BelongsTo
    {
        return $this->belongsTo(Document::class);
    }

    public function creePar(): BelongsTo
    {
        return $this->belongsTo(User::class, 'cree_par');
    }

    public function tranches(): HasMany
    {
        return $this->hasMany(TrancheFinancement::class);
    }

    public function documents(): HasMany
    {
        return $this->hasMany(Document::class, 'enregistrement_id')
            ->where('table_cible', 'financements')
            ->orderByDesc('created_at');
    }

    public function auditTrails(): HasMany
    {
        return $this->hasMany(AuditTrail::class, 'enregistrement_id')
            ->where('table_cible', 'financements')
            ->orderByDesc('created_at');
    }

    public function mouvements(): HasMany
    {
        return $this->hasMany(MouvementTresorerie::class, 'source_id')
            ->whereIn('source_module', [SourceModule::FINANCEMENT->value, SourceModule::TRANCHE_FINANCEMENT->value])
            ->orderByDesc('date_mouvement');
    }

    public function montantDebloque(): float
    {
        return (float) ($this->tranches()->where('statut', 'debloque')->sum('montant_recu') ?: 0);
    }

    public function montantPrevuTranches(): float
    {
        return (float) ($this->tranches()->whereIn('statut', ['prevu', 'debloque'])->sum('montant_prevu') ?: 0);
    }

    public function montantRestant(): float
    {
        return max(0, (float) $this->montant_accorde - $this->montantDebloque());
    }

    public function pourcentageConsomme(): float
    {
        $accorde = (float) $this->montant_accorde;
        if ($accorde <= 0) {
            return 0;
        }

        return round(($this->montantDebloque() / $accorde) * 100, 1);
    }

    public function statutLabel(): string
    {
        return match ($this->statut) {
            'ACTIF' => 'Actif',
            'TERMINE' => 'Terminé',
            'SUSPENDU' => 'Suspendu',
            'ANNULE' => 'Annulé',
            default => $this->statut,
        };
    }
}
