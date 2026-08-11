<?php

namespace App\Domain\RH\Models;

use App\Domain\Core\Models\HasAutoReference;
use App\Domain\Paie\Models\BulletinPaie;
use App\Domain\Paie\Models\Deduction;
use App\Domain\Paie\Models\Prime;
use App\Domain\Tresorerie\Models\FinancialAccount;
use App\Models\AuditTrail;
use App\Models\Document;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Employe extends Model
{
    use HasAutoReference;

    protected $table = 'employes';

    protected string $referenceEntity = 'employe';

    protected string $referenceColumn = 'matricule';

    protected $fillable = [
        'user_id',
        'matricule',
        'nom',
        'prenom',
        'date_naissance',
        'sexe',
        'adresse',
        'telephone',
        'email',
        'date_embauche',
        'poste_id',
        'departement_id',
        'statut',
        'mode_paiement',
        'compte_financier_id',
        'banque',
        'numero_compte',
        'operateur_mobile',
        'numero_mobile',
        'titulaire_mobile',
    ];

    public const MODES_PAIEMENT = ['ESPECES', 'BANQUE', 'MOBILE_MONEY'];

    protected function casts(): array
    {
        return [
            'date_naissance' => 'date',
            'date_embauche' => 'date',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function poste(): BelongsTo
    {
        return $this->belongsTo(Poste::class);
    }

    public function departement(): BelongsTo
    {
        return $this->belongsTo(Departement::class);
    }

    public function compteFinancier(): BelongsTo
    {
        return $this->belongsTo(FinancialAccount::class, 'compte_financier_id');
    }

    public function contrats(): HasMany
    {
        return $this->hasMany(Contrat::class);
    }

    public function presences(): HasMany
    {
        return $this->hasMany(Presence::class);
    }

    public function repartitions(): HasMany
    {
        return $this->hasMany(EmployeRepartition::class)->orderBy('date_debut');
    }

    public function conges(): HasMany
    {
        return $this->hasMany(Conge::class);
    }

    public function evaluations(): HasMany
    {
        return $this->hasMany(Evaluation::class);
    }

    public function bulletins(): HasMany
    {
        return $this->hasMany(BulletinPaie::class);
    }

    public function primes(): HasMany
    {
        return $this->hasMany(Prime::class);
    }

    public function deductions(): HasMany
    {
        return $this->hasMany(Deduction::class);
    }

    public function participations(): HasMany
    {
        return $this->hasMany(ParticipationFormation::class);
    }

    public function formations()
    {
        return $this->belongsToMany(Formation::class, 'participations_formations')
            ->withPivot(['statut', 'certificat_document_id'])
            ->withTimestamps();
    }

    public function documents(): HasMany
    {
        return $this->hasMany(Document::class, 'enregistrement_id')
            ->where('table_cible', 'employes')
            ->orderByDesc('created_at');
    }

    public function auditTrails(): HasMany
    {
        return $this->hasMany(AuditTrail::class, 'enregistrement_id')
            ->where('table_cible', 'employes')
            ->orderByDesc('created_at');
    }

    public function nomComplet(): string
    {
        return trim(($this->prenom ?? '').' '.$this->nom);
    }

    public function modePaiementLabel(): string
    {
        return match ($this->mode_paiement) {
            'BANQUE' => 'Banque',
            'MOBILE_MONEY' => 'Mobile Money',
            default => 'Espèces',
        };
    }

    public function ancienneteAnnees(): ?float
    {
        return $this->date_embauche?->diffInYears(now());
    }

    public function nbCongesAnnee(int $year): float
    {
        return (float) $this->conges()
            ->whereYear('date_debut', $year)
            ->where('statut', 'APPROUVE')
            ->sum('nb_jours');
    }

    /**
     * Répartition (financement, pourcentage) active à une date donnée.
     */
    public function repartitionEffective(?string $date = null): array
    {
        $jour = $date ?: now()->toDateString();

        return $this->repartitions()
            ->where('date_debut', '<=', $jour)
            ->where(fn ($q) => $q->whereNull('date_fin')->orWhere('date_fin', '>=', $jour))
            ->with('financement')
            ->get()
            ->map(fn (EmployeRepartition $r) => [
                'financement_id' => $r->financement_id,
                'financement' => $r->financement?->intitule ?? ('#'.$r->financement_id),
                'pourcentage' => (float) $r->pourcentage,
            ])
            ->values()
            ->all();
    }

    /**
     * Répartition complète (100 %) ? false sinon (utilisée par la Paie).
     */
    public function repartitionComplete(?string $date = null): bool
    {
        $total = (float) collect($this->repartitionEffective($date))->sum('pourcentage');

        return abs($total - 100) < 0.01;
    }
}
