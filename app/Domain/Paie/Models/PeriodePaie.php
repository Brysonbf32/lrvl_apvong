<?php

declare(strict_types=1);

namespace App\Domain\Paie\Models;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PeriodePaie extends Model
{
    protected $table = 'periodes_paie';

    public const STATUTS = [
        'BROUILLON',
        'CALCULEE',
        'VERIFIEE',
        'VALIDEE',
        'APPROUVEE',
        'PAYEE',
        'COMPTABILISEE',
        'CLOTUREE',
    ];

    protected $attributes = [
        'statut' => 'BROUILLON',
        'total_brut' => '0.00',
        'total_charges_patronales' => '0.00',
        'total_net' => '0.00',
    ];

    protected $fillable = [
        'periode',
        'libelle',
        'date_debut',
        'date_fin',
        'statut',
        'date_calcul',
        'date_validation',
        'date_paiement',
        'date_cloture',
        'cree_par',
        'valide_par',
        'total_brut',
        'total_charges_patronales',
        'total_net',
    ];

    protected function casts(): array
    {
        return [
            'date_debut' => 'date',
            'date_fin' => 'date',
            'date_calcul' => 'datetime',
            'date_validation' => 'datetime',
            'date_paiement' => 'datetime',
            'date_cloture' => 'datetime',
            'total_brut' => 'decimal:2',
            'total_charges_patronales' => 'decimal:2',
            'total_net' => 'decimal:2',
        ];
    }

    public function creePar(): BelongsTo
    {
        return $this->belongsTo(User::class, 'cree_par');
    }

    public function validePar(): BelongsTo
    {
        return $this->belongsTo(User::class, 'valide_par');
    }

    public function bulletins(): HasMany
    {
        return $this->hasMany(BulletinPaie::class, 'periode_paie_id');
    }

    public function estCloturee(): bool
    {
        return $this->statut === 'CLOTUREE';
    }

    public function estPayee(): bool
    {
        return in_array($this->statut, ['PAYEE', 'COMPTABILISEE', 'CLOTUREE'], true);
    }

    public function estCalculee(): bool
    {
        return in_array($this->statut, ['CALCULEE', 'VERIFIEE', 'VALIDEE', 'APPROUVEE', 'PAYEE', 'COMPTABILISEE', 'CLOTUREE'], true);
    }

    public function peutCalculer(): bool
    {
        return in_array($this->statut, ['BROUILLON', 'CALCULEE'], true);
    }

    public function estModifiable(): bool
    {
        return $this->statut === 'BROUILLON';
    }

    public function prochainStatut(): ?string
    {
        $ordre = array_flip(self::STATUTS);

        if (! isset($ordre[$this->statut])) {
            return null;
        }

        return self::STATUTS[$ordre[$this->statut] + 1] ?? null;
    }

    public function statutsAccessibles(): array
    {
        $courant = $this->statut;
        $ordre = array_flip(self::STATUTS);

        if (! isset($ordre[$courant])) {
            return [];
        }

        return array_slice(self::STATUTS, $ordre[$courant] + 1);
    }

    public function peutTransitionnerVers(string $statut): bool
    {
        $ordre = array_flip(self::STATUTS);
        $actuel = $ordre[$this->statut] ?? 0;
        $cible = $ordre[$statut] ?? -1;

        return $cible === $actuel + 1;
    }

    public function transitionner(string $statut, ?int $userId = null): void
    {
        if (! in_array($statut, self::STATUTS, true)) {
            throw new \InvalidArgumentException("Statut de période inconnu : $statut.");
        }

        if (! $this->peutTransitionnerVers($statut)) {
            throw new \RuntimeException(
                "Transition invalide : la période ne peut pas passer de '{$this->statut}' à '$statut'."
            );
        }

        $now = now();
        $this->statut = $statut;

        if ($statut === 'CALCULEE') {
            $this->date_calcul = $now;
        }
        if ($statut === 'VALIDEE') {
            $this->date_validation = $now;
            $this->valide_par = $userId ?? auth()->id();
        }
        if ($statut === 'PAYEE') {
            $this->date_paiement = $now;
        }
        if ($statut === 'CLOTUREE') {
            $this->date_cloture = $now;
        }

        $this->save();
    }

    public function statutLabel(): string
    {
        return match ($this->statut) {
            'BROUILLON' => 'Brouillon',
            'CALCULEE' => 'Calculée',
            'VERIFIEE' => 'Vérifiée',
            'VALIDEE' => 'Validée',
            'APPROUVEE' => 'Approuvée',
            'PAYEE' => 'Payée',
            'COMPTABILISEE' => 'Comptabilisée',
            'CLOTUREE' => 'Clôturée',
            default => $this->statut,
        };
    }
}
