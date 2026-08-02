<?php

declare(strict_types=1);

namespace App\Services;

use App\Domain\Tresorerie\Models\DemandePaiement;
use Illuminate\Support\Facades\DB;

class PaymentWorkflow
{
    public function __construct(
        private readonly TreasuryService $treasury,
        private readonly TransferEngine $transferEngine,
        private readonly AuditService $audit,
    ) {}

    public function soumettre(DemandePaiement $demande, ?int $userId = null): DemandePaiement
    {
        $old = $demande->toArray();
        $demande->update([
            'statut' => 'SOUMIS',
            'soumis_par' => $userId ?? auth()->id(),
            'date_soumission' => now(),
        ]);
        $this->audit->logUpdate($demande, $old, $demande->fresh()->toArray());
        return $demande->fresh();
    }

    public function validerResponsable(DemandePaiement $demande, ?string $commentaire = null, ?int $userId = null): DemandePaiement
    {
        return $this->transition($demande, 'VALIDE_RESPONSABLE', 'valide_responsable_par', 'date_validation_responsable', 'commentaire_responsable', $commentaire, $userId);
    }

    public function validerFinance(DemandePaiement $demande, ?string $commentaire = null, ?int $userId = null): DemandePaiement
    {
        return $this->transition($demande, 'VALIDE_FINANCE', 'valide_finance_par', 'date_validation_finance', 'commentaire_finance', $commentaire, $userId);
    }

    public function validerDirection(DemandePaiement $demande, ?string $commentaire = null, ?int $userId = null): DemandePaiement
    {
        return $this->transition($demande, 'VALIDE_DIRECTION', 'valide_direction_par', 'date_validation_direction', 'commentaire_direction', $commentaire, $userId);
    }

    public function rejeterResponsable(DemandePaiement $demande, string $motif, ?int $userId = null): DemandePaiement
    {
        return $this->rejeter($demande, 'REJETE_RESPONSABLE', $motif, $userId);
    }

    public function rejeterFinance(DemandePaiement $demande, string $motif, ?int $userId = null): DemandePaiement
    {
        return $this->rejeter($demande, 'REJETE_FINANCE', $motif, $userId);
    }

    public function rejeterDirection(DemandePaiement $demande, string $motif, ?int $userId = null): DemandePaiement
    {
        return $this->rejeter($demande, 'REJETE_DIRECTION', $motif, $userId);
    }

    public function decaisser(DemandePaiement $demande, ?int $userId = null): DemandePaiement
    {
        return DB::transaction(function () use ($demande, $userId) {
            $old = $demande->toArray();

            $mouvement = $this->treasury->creerMouvementDepuisDemande($demande);

            $demande->update([
                'statut' => 'DECAISSE',
                'mouvement_id' => $mouvement->id,
            ]);

            $this->audit->logUpdate($demande, $old, $demande->fresh()->toArray());
            return $demande->fresh();
        });
    }

    public function comptabiliser(DemandePaiement $demande, ?int $userId = null): DemandePaiement
    {
        return $this->transitionSimple($demande, 'COMPTABILISE', $userId);
    }

    public function cloturer(DemandePaiement $demande, ?int $userId = null): DemandePaiement
    {
        return $this->transitionSimple($demande, 'CLOTURE', $userId);
    }

    private function transition(DemandePaiement $demande, string $nouveauStatut, string $champUser, string $champDate, string $champCommentaire, ?string $commentaire, ?int $userId): DemandePaiement
    {
        $old = $demande->toArray();
        $demande->update([
            'statut' => $nouveauStatut,
            $champUser => $userId ?? auth()->id(),
            $champDate => now(),
            $champCommentaire => $commentaire,
        ]);
        $this->audit->logUpdate($demande, $old, $demande->fresh()->toArray());
        return $demande->fresh();
    }

    private function transitionSimple(DemandePaiement $demande, string $nouveauStatut, ?int $userId): DemandePaiement
    {
        $old = $demande->toArray();
        $demande->update(['statut' => $nouveauStatut]);
        $this->audit->logUpdate($demande, $old, $demande->fresh()->toArray());
        return $demande->fresh();
    }

    private function rejeter(DemandePaiement $demande, string $statutRejet, string $motif, ?int $userId): DemandePaiement
    {
        $old = $demande->toArray();
        $demande->update([
            'statut' => $statutRejet,
            'motif_rejet' => $motif,
        ]);
        $this->audit->logUpdate($demande, $old, $demande->fresh()->toArray());
        return $demande->fresh();
    }

    public function statutsPossibles(string $statutActuel): array
    {
        return match ($statutActuel) {
            'BROUILLON' => ['SOUMIS'],
            'SOUMIS' => ['VALIDE_RESPONSABLE', 'REJETE_RESPONSABLE'],
            'VALIDE_RESPONSABLE' => ['VALIDE_FINANCE', 'REJETE_FINANCE'],
            'VALIDE_FINANCE' => ['VALIDE_DIRECTION', 'REJETE_DIRECTION'],
            'VALIDE_DIRECTION' => ['DECAISSE'],
            'DECAISSE' => ['COMPTABILISE'],
            'COMPTABILISE' => ['CLOTURE'],
            default => [],
        };
    }
}
