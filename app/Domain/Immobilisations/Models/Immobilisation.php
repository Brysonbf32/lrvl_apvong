<?php

declare(strict_types=1);

namespace App\Domain\Immobilisations\Models;

use App\Domain\RH\Models\Departement;
use App\Domain\RH\Models\Employe;
use App\Domain\Tresorerie\Models\Bailleur;
use App\Domain\Tresorerie\Models\Financement;
use App\Models\AuditTrail;
use App\Models\Document;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Immobilisation extends Model
{
    protected $table = 'immobilisations';

    public const STATUTS = [
        'NEUF' => 'Neuf',
        'EN_SERVICE' => 'En service',
        'EN_REPARATION' => 'En réparation',
        'HORS_SERVICE' => 'Hors service',
        'ENTIEREMENT_AMORTI' => 'Entièrement amorti',
        'A_CEDER' => 'À céder',
        'CEDE' => 'Cédé',
        'MIS_AU_REBUT' => 'Mis au rebut',
    ];

    public const STATUTS_FINALISES = ['CEDE', 'MIS_AU_REBUT'];

    /**
     * Transitions de statut autorisées (cycle de vie). Une valeur vide = aucun
     * changement de statut supplémentaire (état final).
     */
    public const TRANSITIONS_AUTORISEES = [
        'NEUF' => ['EN_SERVICE', 'EN_REPARATION', 'HORS_SERVICE', 'A_CEDER', 'ENTIEREMENT_AMORTI', 'MIS_AU_REBUT'],
        'EN_SERVICE' => ['EN_REPARATION', 'HORS_SERVICE', 'A_CEDER', 'ENTIEREMENT_AMORTI', 'MIS_AU_REBUT'],
        'EN_REPARATION' => ['EN_SERVICE', 'HORS_SERVICE', 'A_CEDER', 'MIS_AU_REBUT'],
        'HORS_SERVICE' => ['EN_SERVICE', 'EN_REPARATION', 'A_CEDER', 'MIS_AU_REBUT'],
        'ENTIEREMENT_AMORTI' => ['A_CEDER', 'HORS_SERVICE', 'MIS_AU_REBUT'],
        'A_CEDER' => ['EN_SERVICE', 'CEDE', 'MIS_AU_REBUT'],
        'CEDE' => [],
        'MIS_AU_REBUT' => [],
    ];

    public static function statutsAutorisesDepuis(?string $statut): array
    {
        if (! $statut) {
            return array_keys(self::STATUTS);
        }

        return self::TRANSITIONS_AUTORISEES[$statut] ?? [];
    }

    public static function transitionAutorisee(?string $de, ?string $vers): bool
    {
        if ($de === $vers) {
            return true;
        }

        return in_array($vers, self::statutsAutorisesDepuis($de), true);
    }

    protected $fillable = [
        'code_qr',
        'designation',
        'description',
        'marque',
        'modele',
        'numero_serie',
        'quantite',
        'categorie_id',
        'date_acquisition',
        'date_mise_en_service',
        'duree_utilisation_annees',
        'valeur_acquisition',
        'valeur_residuelle',
        'reference_facture',
        'fournisseur',
        'localisation',
        'responsable_id',
        'departement_id',
        'chef_departement_id',
        'employe_affecte_id',
        'projet_id',
        'bailleur_id',
        'statut',
    ];

    protected function casts(): array
    {
        return [
            'date_acquisition' => 'date',
            'date_mise_en_service' => 'date',
            'valeur_acquisition' => 'decimal:2',
            'valeur_residuelle' => 'decimal:2',
            'quantite' => 'integer',
            'duree_utilisation_annees' => 'integer',
        ];
    }

    public function categorie(): BelongsTo
    {
        return $this->belongsTo(CategorieImmobilisation::class, 'categorie_id');
    }

    public function responsable(): BelongsTo
    {
        return $this->belongsTo(Employe::class, 'responsable_id');
    }

    public function departement(): BelongsTo
    {
        return $this->belongsTo(Departement::class, 'departement_id');
    }

    public function chefDepartement(): BelongsTo
    {
        return $this->belongsTo(Employe::class, 'chef_departement_id');
    }

    public function employeAffecte(): BelongsTo
    {
        return $this->belongsTo(Employe::class, 'employe_affecte_id');
    }

    public function projet(): BelongsTo
    {
        return $this->belongsTo(Financement::class, 'projet_id');
    }

    public function bailleur(): BelongsTo
    {
        return $this->belongsTo(Bailleur::class, 'bailleur_id');
    }

    public function amortissements(): HasMany
    {
        return $this->hasMany(Amortissement::class)->orderBy('annee')->orderBy('mois');
    }

    public function affectations(): HasMany
    {
        return $this->hasMany(ImmobilisationAffectation::class)->orderByDesc('date_affectation');
    }

    public function historique(): HasMany
    {
        return $this->hasMany(ImmobilisationHistorique::class)->orderByDesc('date_evenement');
    }

    public function reparations(): HasMany
    {
        return $this->hasMany(Maintenance::class)
            ->where('type_maintenance', 'REPARATION')
            ->orderByDesc('date_maintenance');
    }

    public function maintenances(): HasMany
    {
        return $this->hasMany(Maintenance::class)->orderByDesc('date_maintenance');
    }

    public function cessions(): HasMany
    {
        return $this->hasMany(Cession::class)->orderByDesc('date_cession');
    }

    public function assurances(): HasMany
    {
        return $this->hasMany(Assurance::class);
    }

    public function documents(): HasMany
    {
        return $this->hasMany(Document::class, 'enregistrement_id')
            ->where('table_cible', 'immobilisations')
            ->orderByDesc('created_at');
    }

    public function auditTrails(): HasMany
    {
        return $this->hasMany(AuditTrail::class, 'enregistrement_id')
            ->where('table_cible', 'immobilisations')
            ->orderByDesc('created_at');
    }

    public function cessionValidee(): ?Cession
    {
        return $this->cessions()->where('statut', 'VALIDEE')->first();
    }

    public function reparationEnCours(): ?Maintenance
    {
        return $this->maintenances()
            ->where('type_maintenance', 'REPARATION')
            ->where('statut', 'EN_COURS')
            ->first();
    }

    public function statutLabel(): string
    {
        return self::STATUTS[$this->statut] ?? $this->statut;
    }

    public function estFinalise(): bool
    {
        return in_array($this->statut, self::STATUTS_FINALISES, true);
    }

    public function valeurAcquisition(): float
    {
        return (float) $this->valeur_acquisition;
    }

    public function valeurResiduelle(): float
    {
        return (float) ($this->valeur_residuelle ?? 0);
    }

    public function baseAmortissable(): float
    {
        return max(0, $this->valeurAcquisition() - $this->valeurResiduelle());
    }

    public function coutReparations(): float
    {
        return (float) $this->maintenances()->where('type_maintenance', 'REPARATION')->sum('cout_reel');
    }
}
