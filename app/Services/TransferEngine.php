<?php

declare(strict_types=1);

namespace App\Services;

use App\Domain\Tresorerie\Enums\SourceModule;
use App\Domain\Tresorerie\Models\Transfert;
use Illuminate\Support\Facades\DB;

class TransferEngine
{
    public function __construct(
        private readonly TreasuryService $treasury,
        private readonly FinancialPostingEngine $postingEngine,
        private readonly AuditService $audit,
    ) {}

    public function transferer(
        float $montant,
        string $date,
        ?int $caisseSourceId = null,
        ?int $banqueSourceId = null,
        ?int $caisseDestId = null,
        ?int $banqueDestId = null,
        ?string $motif = null,
        ?int $userId = null,
    ): Transfert {
        return DB::transaction(function () use (
            $montant, $date, $caisseSourceId, $banqueSourceId,
            $caisseDestId, $banqueDestId, $motif, $userId
        ) {
            $type = $this->determinerType($caisseSourceId, $banqueSourceId, $caisseDestId, $banqueDestId);
            $this->validerComptes($type, $caisseSourceId, $banqueSourceId, $caisseDestId, $banqueDestId);
            $this->treasury->validerSolde($caisseSourceId, $banqueSourceId, 'decaissement', $montant);

            $userId = $userId ?? auth()->id();
            $label = $motif ?? 'Transfert';

            // Sortie (source) via FPE
            $resultSource = $this->postingEngine->process([
                'module' => 'TRESORERIE',
                'action' => 'VIREMENT_SORTIE',
                'montant' => $montant,
                'date_operation' => $date,
                'caisse_id' => $caisseSourceId,
                'banque_id' => $banqueSourceId,
                'sens' => 'sortie',
                'description' => $label . ' (Sortie)',
                'source_type' => 'transfert',
                'source_module' => SourceModule::TRANSFERT_SORTIE->value,
                'user_id' => $userId,
                'posting_rule_code' => 'TRES_VIREMENT_SORTIE',
            ]);

            // Entrée (destination) via FPE
            $resultDest = $this->postingEngine->process([
                'module' => 'TRESORERIE',
                'action' => 'VIREMENT_ENTREE',
                'montant' => $montant,
                'date_operation' => $date,
                'caisse_id' => $caisseDestId,
                'banque_id' => $banqueDestId,
                'sens' => 'entree',
                'description' => $label . ' (Entrée)',
                'source_type' => 'transfert',
                'source_module' => SourceModule::TRANSFERT_ENTREE->value,
                'user_id' => $userId,
                'posting_rule_code' => 'TRES_VIREMENT_ENTREE',
            ]);

            // Créer le transfert
            $transfert = Transfert::create([
                'type_transfert' => $type,
                'montant' => $montant,
                'date_transfert' => $date,
                'caisse_source_id' => $caisseSourceId,
                'banque_source_id' => $banqueSourceId,
                'caisse_dest_id' => $caisseDestId,
                'banque_dest_id' => $banqueDestId,
                'mouvement_source_id' => $resultSource->mouvementId,
                'mouvement_dest_id' => $resultDest->mouvementId,
                'motif' => $motif,
                'statut' => 'VALIDE',
                'cree_par' => $userId,
                'valide_par' => $userId,
                'date_validation' => now(),
                'adresse_ip' => request()?->ip(),
            ]);

            $this->audit->logCreate($transfert);

            return $transfert;
        });
    }

    private function determinerType(
        ?int $caisseSource, ?int $banqueSource,
        ?int $caisseDest, ?int $banqueDest,
    ): string {
        if ($caisseSource && $caisseDest) return 'caisse_to_caisse';
        if ($caisseSource && $banqueDest) return 'caisse_to_banque';
        if ($banqueSource && $caisseDest) return 'banque_to_caisse';
        if ($banqueSource && $banqueDest) return 'banque_to_banque';
        throw new \InvalidArgumentException('Configuration de transfert invalide.');
    }

    private function validerComptes(
        string $type,
        ?int $caisseSource, ?int $banqueSource,
        ?int $caisseDest, ?int $banqueDest,
    ): void {
        switch ($type) {
            case 'caisse_to_caisse':
                if ($caisseSource === $caisseDest) {
                    throw new \InvalidArgumentException('La caisse source et destination doivent être différentes.');
                }
                break;
            case 'banque_to_banque':
                if ($banqueSource === $banqueDest) {
                    throw new \InvalidArgumentException('Le compte source et destination doivent être différents.');
                }
                break;
        }
    }

    public function transfertsRecents(int $limit = 10): array
    {
        return Transfert::with(['caisseSource', 'banqueSource', 'caisseDest', 'banqueDest', 'creePar'])
            ->latest()
            ->take($limit)
            ->get()
            ->toArray();
    }
}
