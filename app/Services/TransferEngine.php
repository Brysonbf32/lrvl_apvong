<?php

declare(strict_types=1);

namespace App\Services;

use App\Domain\Tresorerie\Models\FinancialAccount;
use App\Domain\Tresorerie\Models\MouvementTresorerie;
use App\Domain\Tresorerie\Models\Transfert;
use Illuminate\Support\Facades\DB;

class TransferEngine
{
    public function __construct(
        private readonly TreasuryService $treasury,
        private readonly FinancialPostingEngine $postingEngine,
        private readonly AuditService $audit,
    ) {}

    /**
     * Effectue un transfert unifié : une seule ligne mouvements_tresorerie
     * de type TRANSFER (source -> destination), deux postings comptables.
     */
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
        $userId = $userId ?? auth()->id();

        $source = $this->resoudreCompte($accountSourceId, $caisseSourceId, $banqueSourceId);
        $dest = $this->resoudreCompte($accountDestId, $caisseDestId, $banqueDestId);

        if (!$source || !$dest) {
            throw new \InvalidArgumentException('Les comptes source et destination sont obligatoires.');
        }

        if ($source->id === $dest->id) {
            throw new \InvalidArgumentException('Le compte source et destination doivent être différents.');
        }

        return DB::transaction(function () use ($montant, $date, $source, $dest, $motif, $userId) {
            $mouvement = $this->treasury->creerTransfert(
                montant: $montant,
                date: $date,
                accountSourceId: $source->id,
                accountDestId: $dest->id,
                motif: $motif,
                userId: $userId,
            );

            $transfert = Transfert::create([
                'type_transfert' => $this->determinerType($source, $dest),
                'montant' => $montant,
                'date_transfert' => $date,
                'financial_account_source_id' => $source->id,
                'financial_account_dest_id' => $dest->id,
                'caisse_source_id' => $source->source_table === 'caisses' ? $source->source_id : null,
                'banque_source_id' => $source->source_table === 'banques' ? $source->source_id : null,
                'caisse_dest_id' => $dest->source_table === 'caisses' ? $dest->source_id : null,
                'banque_dest_id' => $dest->source_table === 'banques' ? $dest->source_id : null,
                'mouvement_source_id' => $mouvement->id,
                'mouvement_dest_id' => null,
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

    private function resoudreCompte(?int $accountId, ?int $caisseId, ?int $banqueId): ?FinancialAccount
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
        return MouvementTresorerie::with(['financialAccount', 'financialAccountDest', 'creePar'])
            ->transferts()
            ->latest('date_mouvement')
            ->take($limit)
            ->get()
            ->toArray();
    }
}
