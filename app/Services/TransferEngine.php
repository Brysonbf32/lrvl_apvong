<?php

declare(strict_types=1);

namespace App\Services;

use App\Domain\Tresorerie\Enums\SourceModule;
use App\Domain\Tresorerie\Models\FinancialAccount;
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
        ?int $accountSourceId = null,
        ?int $accountDestId = null,
        ?int $caisseSourceId = null,
        ?int $banqueSourceId = null,
        ?int $caisseDestId = null,
        ?int $banqueDestId = null,
        ?string $motif = null,
        ?int $userId = null,
    ): Transfert {
        return DB::transaction(function () use (
            $montant, $date,
            $accountSourceId, $accountDestId,
            $caisseSourceId, $banqueSourceId,
            $caisseDestId, $banqueDestId, $motif, $userId
        ) {
            // Résolution des comptes financiers (priorité aux identifiants unifiés)
            $source = $this->resoudreCompteSource($accountSourceId, $caisseSourceId, $banqueSourceId);
            $dest = $this->resoudreCompteDest($accountDestId, $caisseDestId, $banqueDestId);

            if (!$source || !$dest) {
                throw new \InvalidArgumentException('Les comptes source et destination sont obligatoires.');
            }

            if ($source->id === $dest->id) {
                throw new \InvalidArgumentException('Le compte source et destination doivent être différents.');
            }

            $type = $this->determinerType($source, $dest);
            $this->treasury->validerSoldeCompte((int) $source->id, 'decaissement', $montant);

            $userId = $userId ?? auth()->id();
            $label = $motif ?? 'Transfert';

            // Sortie (source) via FPE
            $resultSource = $this->postingEngine->process([
                'module' => 'TRESORERIE',
                'action' => 'VIREMENT_SORTIE',
                'montant' => $montant,
                'date_operation' => $date,
                'financial_account_id' => $source->id,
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
                'financial_account_id' => $dest->id,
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
                'financial_account_source_id' => $source->id,
                'financial_account_dest_id' => $dest->id,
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

    private function resoudreCompteSource(?int $accountId, ?int $caisseId, ?int $banqueId): ?FinancialAccount
    {
        if ($accountId) {
            return FinancialAccount::find($accountId);
        }
        if ($caisseId) {
            return FinancialAccount::where('source_table', 'caisses')->where('source_id', $caisseId)->first();
        }
        if ($banqueId) {
            return FinancialAccount::where('source_table', 'banques')->where('source_id', $banqueId)->first();
        }

        return null;
    }

    private function resoudreCompteDest(?int $accountId, ?int $caisseId, ?int $banqueId): ?FinancialAccount
    {
        return $this->resoudreCompteSource($accountId, $caisseId, $banqueId);
    }

    private function determinerType(FinancialAccount $source, FinancialAccount $dest): string
    {
        if ($source->estCaisse() && $dest->estCaisse()) return 'caisse_to_caisse';
        if ($source->estCaisse() && $dest->estBanque()) return 'caisse_to_banque';
        if ($source->estBanque() && $dest->estCaisse()) return 'banque_to_caisse';
        if ($source->estBanque() && $dest->estBanque()) return 'banque_to_banque';

        throw new \InvalidArgumentException('Configuration de transfert invalide.');
    }

    public function transfertsRecents(int $limit = 10): array
    {
        return Transfert::with(['financialAccountSource', 'financialAccountDest', 'caisseSource', 'banqueSource', 'caisseDest', 'banqueDest', 'creePar'])
            ->latest()
            ->take($limit)
            ->get()
            ->toArray();
    }
}
