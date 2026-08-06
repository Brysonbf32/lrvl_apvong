<?php

declare(strict_types=1);

namespace App\Services;

use App\Domain\Tresorerie\Enums\SourceModule;
use App\Domain\Tresorerie\Models\Banque;
use App\Domain\Tresorerie\Models\Caisse;
use App\Domain\Tresorerie\Models\DemandePaiement;
use App\Domain\Tresorerie\Models\FinancialAccount;
use App\Domain\Tresorerie\Models\MouvementTresorerie;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;

class TreasuryService
{
    public function __construct(
        private readonly FinancialPostingEngine $postingEngine,
    ) {}

    // ===== SOLDES =====

    public function soldeCompte(?int $accountId = null, ?string $date = null): float
    {
        $query = FinancialAccount::query();

        if ($accountId) {
            $query->where('id', $accountId);
        }

        return (float) $query->sum('solde_actuel');
    }

    public function soldeBanque(?int $banqueId = null, ?string $date = null): float
    {
        $query = FinancialAccount::bank();

        if ($banqueId) {
            $query->where('source_table', 'banques')->where('source_id', $banqueId);
        }

        return (float) $query->sum('solde_actuel');
    }

    public function soldeCaisse(?int $caisseId = null, ?string $date = null): float
    {
        $query = FinancialAccount::cash();

        if ($caisseId) {
            $query->where('source_table', 'caisses')->where('source_id', $caisseId);
        }

        return (float) $query->sum('solde_actuel');
    }

    public function soldeDisponible(?string $date = null): float
    {
        return $this->soldeBanque(null, $date) + $this->soldeCaisse(null, $date);
    }

    public function soldeTotalCaisses(): float
    {
        return (float) FinancialAccount::cash()->where('statut', 'ACTIVE')->sum('solde_actuel');
    }

    public function soldeTotalBanques(): float
    {
        return (float) FinancialAccount::bank()->where('statut', 'ACTIVE')->sum('solde_actuel');
    }

    // ===== MOUVEMENTS =====

    public function creerEncaissement(
        SourceModule $module,
        float $montant,
        string $date,
        ?int $financialAccountId = null,
        ?int $caisseId = null,
        ?int $banqueId = null,
        ?string $motif = null,
        ?string $tiers = null,
        ?string $reference = null,
        ?int $sourceId = null,
        ?string $sourceUrl = null,
        ?int $userId = null,
        ?int $projectId = null,
        ?int $accountId = null,
        ?string $paymentMethod = null,
    ): MouvementTresorerie {
        $result = $this->postingEngine->process([
            'posting_rule_code' => $this->resoudreRegleComptabilisation($financialAccountId, $caisseId, $banqueId, 'encaissement'),
            'module' => 'TRESORERIE',
            'action' => 'ENCAISSEMENT',
            'montant' => $montant,
            'date_operation' => $date,
            'financial_account_id' => $financialAccountId,
            'caisse_id' => $caisseId,
            'banque_id' => $banqueId,
            'sens' => 'entree',
            'description' => $motif ?? $module->label(),
            'tiers' => $tiers,
            'source_type' => $module->value,
            'source_id' => $sourceId,
            'source_url' => $sourceUrl,
            'account_id' => $accountId,
            'project_id' => $projectId,
            'payment_method' => $paymentMethod,
            'source_module' => $module->value,
            'user_id' => $userId ?? auth()->id(),
            'meta_data' => ['module' => $module->value, 'reference' => $reference],
        ]);

        $mouvement = $result->mouvementId
            ? MouvementTresorerie::find($result->mouvementId)
            : $this->creerMouvementTresorerie(
                MouvementTresorerie::TYPE_ENCASHMENT, $financialAccountId, $caisseId, $banqueId, $date, $montant,
                $motif ?? $module->label(), $tiers, $reference,
                $module, $sourceId, $sourceUrl, $accountId, $projectId, $paymentMethod, $userId
            );

        return $mouvement ?? MouvementTresorerie::where('reference', $result->postingNumber)->firstOrFail();
    }

    public function creerDecaissement(
        SourceModule $module,
        float $montant,
        string $date,
        ?int $financialAccountId = null,
        ?int $caisseId = null,
        ?int $banqueId = null,
        ?string $motif = null,
        ?string $tiers = null,
        ?string $reference = null,
        ?int $sourceId = null,
        ?string $sourceUrl = null,
        ?int $userId = null,
        ?int $projectId = null,
        ?int $accountId = null,
        ?string $paymentMethod = null,
    ): MouvementTresorerie {
        $result = $this->postingEngine->process([
            'posting_rule_code' => $this->resoudreRegleComptabilisation($financialAccountId, $caisseId, $banqueId, 'decaissement'),
            'module' => 'TRESORERIE',
            'action' => 'DECAISSEMENT',
            'montant' => $montant,
            'date_operation' => $date,
            'financial_account_id' => $financialAccountId,
            'caisse_id' => $caisseId,
            'banque_id' => $banqueId,
            'sens' => 'sortie',
            'description' => $motif ?? $module->label(),
            'tiers' => $tiers,
            'source_type' => $module->value,
            'source_id' => $sourceId,
            'source_url' => $sourceUrl,
            'account_id' => $accountId,
            'project_id' => $projectId,
            'payment_method' => $paymentMethod,
            'source_module' => $module->value,
            'user_id' => $userId ?? auth()->id(),
            'meta_data' => ['module' => $module->value, 'reference' => $reference],
        ]);

        $mouvement = $result->mouvementId
            ? MouvementTresorerie::find($result->mouvementId)
            : $this->creerMouvementTresorerie(
                MouvementTresorerie::TYPE_DISBURSEMENT, $financialAccountId, $caisseId, $banqueId, $date, $montant,
                $motif ?? $module->label(), $tiers, $reference,
                $module, $sourceId, $sourceUrl, $accountId, $projectId, $paymentMethod, $userId
            );

        return $mouvement ?? MouvementTresorerie::where('reference', $result->postingNumber)->firstOrFail();
    }

    /**
     * Crée un transfert unifié : UNE seule ligne dans mouvements_tresorerie.
     * Deux postings comptables (sortie source + entrée destination) sont générés,
     * sans suivi de caisse automatique (la ligne unique porte les soldes des deux côtés).
     */
    public function creerTransfert(
        float $montant,
        string $date,
        int $accountSourceId,
        int $accountDestId,
        ?string $motif = null,
        ?int $userId = null,
    ): MouvementTresorerie {
        if ($accountSourceId === $accountDestId) {
            throw new \InvalidArgumentException('Le compte source et destination doivent être différents.');
        }

        $source = FinancialAccount::findOrFail($accountSourceId);
        $dest = FinancialAccount::findOrFail($accountDestId);

        $this->validerSoldeCompte($source->id, 'sortie', $montant);

        $userId = $userId ?? auth()->id();
        $label = $motif ?? 'Transfert interne';
        $caisseSourceId = $source->source_table === 'caisses' ? $source->source_id : null;
        $banqueSourceId = $source->source_table === 'banques' ? $source->source_id : null;
        $caisseDestId = $dest->source_table === 'caisses' ? $dest->source_id : null;
        $banqueDestId = $dest->source_table === 'banques' ? $dest->source_id : null;

        $soldeAvantSource = (float) $source->solde_actuel;
        $soldeAvantDest = (float) $dest->solde_actuel;

        return DB::transaction(function () use (
            $montant, $date, $source, $dest, $motif, $userId,
            $caisseSourceId, $banqueSourceId, $caisseDestId, $banqueDestId, $label,
            $soldeAvantSource, $soldeAvantDest,
        ) {
            $this->postingEngine->process([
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
                'skip_cash_tracking' => true,
            ]);

            $this->postingEngine->process([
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
                'skip_cash_tracking' => true,
            ]);

            return MouvementTresorerie::create([
                'type_mouvement' => MouvementTresorerie::TYPE_TRANSFER,
                'financial_account_id' => $source->id,
                'financial_account_dest_id' => $dest->id,
                'caisse_id' => $caisseSourceId,
                'banque_id' => $banqueSourceId,
                'date_mouvement' => $date,
                'montant' => $montant,
                'motif' => $motif,
                'source_module' => SourceModule::TRANSFERT->value,
                'source_type' => 'transfert',
                'cree_par' => $userId,
                'statut' => 'valide',
                'solde_avant' => $soldeAvantSource,
                'solde_apres' => $soldeAvantSource - $montant,
                'solde_avant_dest' => $soldeAvantDest,
                'solde_apres_dest' => $soldeAvantDest + $montant,
                'adresse_ip' => request()?->ip(),
            ]);
        });
    }

    public function validerSoldeCompte(int $accountId, string $type, float $montant): void
    {
        if (in_array($type, ['encaissement', 'ENCASHMENT'], true)) return;

        $account = FinancialAccount::findOrFail($accountId);
        if (!$account->estSuffisant($montant)) {
            throw new \RuntimeException(
                "Solde insuffisant sur le compte '" . $account->displayName() . "'. " .
                "Disponible: " . number_format($account->soldeDisponible(), 2) . ", " .
                "Requis: " . number_format($montant, 2)
            );
        }
    }

    public function validerSolde(?int $caisseId, ?int $banqueId, string $type, float $montant): void
    {
        if (in_array($type, ['encaissement', 'ENCASHMENT'], true)) return;

        if ($caisseId) {
            $accountId = FinancialAccount::where('source_table', 'caisses')->where('source_id', $caisseId)->value('id');
            if ($accountId) {
                $this->validerSoldeCompte((int) $accountId, $type, $montant);
                return;
            }
            $caisse = Caisse::findOrFail($caisseId);
            if (!$caisse->estSuffisant($montant)) {
                throw new \RuntimeException(
                    "Solde insuffisant dans la caisse '{$caisse->nom}'. " .
                    "Disponible: " . number_format($caisse->solde_actuel - $caisse->solde_minimum, 2) . ", " .
                    "Requis: " . number_format($montant, 2)
                );
            }
        } elseif ($banqueId) {
            $accountId = FinancialAccount::where('source_table', 'banques')->where('source_id', $banqueId)->value('id');
            if ($accountId) {
                $this->validerSoldeCompte((int) $accountId, $type, $montant);
                return;
            }
            $banque = Banque::findOrFail($banqueId);
            if (!$banque->estSuffisant($montant)) {
                throw new \RuntimeException(
                    "Solde insuffisant sur le compte '{$banque->nom_banque}'. " .
                    "Disponible: " . number_format($banque->solde_actuel - $banque->solde_minimum, 2) . ", " .
                    "Requis: " . number_format($montant, 2)
                );
            }
        }
    }

    public function mettreAJourSolde(?int $caisseId, ?int $banqueId, float $montant, string $sens): void
    {
        // DÉPRÉCIÉ: Utiliser FinancialPostingEngine::process() à la place
        // Cette méthode ne sera plus supportée.
        \Illuminate\Support\Facades\Log::warning('mettreAJourSolde appelé directement — utiliser FPE.', [
            'caisse' => $caisseId, 'banque' => $banqueId, 'montant' => $montant, 'sens' => $sens
        ]);
    }

    // ===== STATISTIQUES =====

    public function encaissementsJour(): float
    {
        return (float) MouvementTresorerie::where('type_mouvement', MouvementTresorerie::TYPE_ENCASHMENT)
            ->whereDate('date_mouvement', now())
            ->where('statut', 'valide')
            ->sum('montant');
    }

    public function decaissementsJour(): float
    {
        return (float) MouvementTresorerie::where('type_mouvement', MouvementTresorerie::TYPE_DISBURSEMENT)
            ->whereDate('date_mouvement', now())
            ->where('statut', 'valide')
            ->sum('montant');
    }

    public function nombreOperationsJour(): int
    {
        return MouvementTresorerie::whereDate('date_mouvement', now())->count();
    }

    public function topDepenses(int $limit = 5): array
    {
        return MouvementTresorerie::where('type_mouvement', MouvementTresorerie::TYPE_DISBURSEMENT)
            ->where('statut', 'valide')
            ->whereMonth('date_mouvement', now()->month)
            ->whereYear('date_mouvement', now()->year)
            ->select('motif', DB::raw('SUM(montant) as total'))
            ->groupBy('motif')
            ->orderByDesc('total')
            ->take($limit)
            ->get()
            ->toArray();
    }

    public function topRecettes(int $limit = 5): array
    {
        return MouvementTresorerie::where('type_mouvement', MouvementTresorerie::TYPE_ENCASHMENT)
            ->where('statut', 'valide')
            ->whereMonth('date_mouvement', now()->month)
            ->whereYear('date_mouvement', now()->year)
            ->select('motif', DB::raw('SUM(montant) as total'))
            ->groupBy('motif')
            ->orderByDesc('total')
            ->take($limit)
            ->get()
            ->toArray();
    }

    public function depensesParProjet(): array
    {
        return MouvementTresorerie::where('type_mouvement', MouvementTresorerie::TYPE_DISBURSEMENT)
            ->where('statut', 'valide')
            ->whereNotNull('project_id')
            ->select('project_id', DB::raw('SUM(montant) as total'))
            ->groupBy('project_id')
            ->get()
            ->toArray();
    }

    public function depensesParCategorie(): array
    {
        return MouvementTresorerie::where('type_mouvement', MouvementTresorerie::TYPE_DISBURSEMENT)
            ->where('statut', 'valide')
            ->whereNotNull('source_module')
            ->select('source_module', DB::raw('SUM(montant) as total'))
            ->groupBy('source_module')
            ->get()
            ->toArray();
    }

    public function financementsRecus(): float
    {
        return (float) MouvementTresorerie::where('source_module', SourceModule::FINANCEMENT->value)
            ->where('statut', 'valide')
            ->whereYear('date_mouvement', now()->year)
            ->sum('montant');
    }

    public function revenusAGR(): float
    {
        return (float) MouvementTresorerie::where('source_module', SourceModule::AGR->value)
            ->where('statut', 'valide')
            ->whereYear('date_mouvement', now()->year)
            ->sum('montant');
    }

    // ===== RECHERCHE =====

    /**
     * Construit la requête des mouvements avec tous les filtres applicables.
     * Partagée par la liste Livewire, les exports PDF/Excel et les statistiques
     * afin de garantir une cohérence parfaite entre l'écran et les exports.
     */
    public function mouvementsQuery(array $filters = []): Builder
    {
        $q = MouvementTresorerie::with([
            'financialAccount', 'financialAccountDest', 'caisse', 'banque', 'creePar', 'validePar',
            'compteComptable', 'employe', 'bailleur', 'ecriture',
        ]);

        if (!empty($filters['search'])) {
            $s = $filters['search'];
            $q->where(function ($q2) use ($s) {
                $q2->where('reference_number', 'like', "%$s%")
                  ->orWhere('reference', 'like', "%$s%")
                  ->orWhere('tiers', 'like', "%$s%")
                  ->orWhere('motif', 'like', "%$s%")
                  ->orWhere('remarks', 'like', "%$s%")
                  ->orWhere('categorie', 'like', "%$s%");
            });
        }
        if (!empty($filters['type'])) $q->where('type_mouvement', $filters['type']);
        if (!empty($filters['statut'])) $q->where('statut', $filters['statut']);
        if (!empty($filters['source_module'])) $q->where('source_module', $filters['source_module']);
        if (!empty($filters['banque_id'])) $q->where('banque_id', $filters['banque_id']);
        if (!empty($filters['caisse_id'])) $q->where('caisse_id', $filters['caisse_id']);
        if (!empty($filters['financial_account_id'])) {
            $q->where(function ($qq) use ($filters) {
                $qq->where('financial_account_id', $filters['financial_account_id'])
                   ->orWhere('financial_account_dest_id', $filters['financial_account_id']);
            });
        }
        if (!empty($filters['project_id'])) $q->where('project_id', $filters['project_id']);
        if (!empty($filters['employee_id'])) $q->where('employee_id', $filters['employee_id']);
        if (!empty($filters['supplier_id'])) $q->where('supplier_id', $filters['supplier_id']);
        if (!empty($filters['donor_id'])) $q->where('donor_id', $filters['donor_id']);
        if (!empty($filters['cree_par'])) $q->where('cree_par', $filters['cree_par']);
        if (!empty($filters['montant_min'])) $q->where('montant', '>=', (float) $filters['montant_min']);
        if (!empty($filters['montant_max'])) $q->where('montant', '<=', (float) $filters['montant_max']);
        if (!empty($filters['date_from'])) $q->whereDate('date_mouvement', '>=', $filters['date_from']);
        if (!empty($filters['date_to'])) $q->whereDate('date_mouvement', '<=', $filters['date_to']);
        if (!empty($filters['ids'])) {
            $ids = is_array($filters['ids'])
                ? $filters['ids']
                : array_filter(array_map('intval', explode(',', (string) $filters['ids'])));
            if ($ids) $q->whereIn('mouvements_tresorerie.id', $ids);
        }

        [$column, $direction] = $this->resolveSort($filters['sort'] ?? 'date_desc');
        $q->orderBy($column, $direction);

        if ($column === 'date_mouvement') {
            $q->orderByDesc('mouvements_tresorerie.id');
        }

        return $q;
    }

    /**
     * Résout un tri sûre vers (colonne, direction) SQL.
     */
    public function resolveSort(string $sort): array
    {
        return match ($sort) {
            'date_asc' => ['date_mouvement', 'asc'],
            'montant_asc' => ['montant', 'asc'],
            'montant_desc' => ['montant', 'desc'],
            'reference_asc' => ['reference_number', 'asc'],
            'reference_desc' => ['reference_number', 'desc'],
            'tiers_asc' => ['tiers', 'asc'],
            'tiers_desc' => ['tiers', 'desc'],
            'statut_asc' => ['statut', 'asc'],
            'statut_desc' => ['statut', 'desc'],
            'type_asc' => ['type_mouvement', 'asc'],
            'type_desc' => ['type_mouvement', 'desc'],
            'solde_avant_desc' => ['solde_avant', 'desc'],
            'solde_apres_asc' => ['solde_apres', 'asc'],
            'solde_apres_desc' => ['solde_apres', 'desc'],
            default => ['date_mouvement', 'desc'],
        };
    }

    public function rechercher(array $filters = []): LengthAwarePaginator
    {
        return $this->mouvementsQuery($filters)
            ->paginate($filters['per_page'] ?? 15);
    }

    public function journalTresorerie(array $filters = []): LengthAwarePaginator
    {
        return $this->rechercher($filters);
    }

    public function mouvementDetail(int $id): ?MouvementTresorerie
    {
        return MouvementTresorerie::with([
            'financialAccount', 'caisse.responsable', 'banque.responsable', 'ecriture.lignes.compte',
            'creePar', 'validePar', 'compteComptable', 'employe', 'bailleur',
        ])->find($id);
    }

    private function creerMouvementTresorerie(
        string $type, ?int $financialAccountId, ?int $caisseId, ?int $banqueId, string $date, float $montant,
        string $motif, ?string $tiers, ?string $reference, SourceModule $module,
        ?int $sourceId, ?string $sourceUrl, ?int $accountId, ?int $projectId,
        ?string $paymentMethod, ?int $userId,
    ): MouvementTresorerie {
        return MouvementTresorerie::create([
            'type_mouvement' => $type,
            'financial_account_id' => $financialAccountId,
            'caisse_id' => $caisseId,
            'banque_id' => $banqueId,
            'date_mouvement' => $date,
            'montant' => $montant,
            'motif' => $motif,
            'tiers' => $tiers,
            'reference' => $reference,
            'source_module' => $module->value,
            'source_type' => $module->value,
            'source_id' => $sourceId,
            'source_url' => $sourceUrl,
            'account_id' => $accountId,
            'project_id' => $projectId,
            'payment_method' => $paymentMethod,
            'cree_par' => $userId ?? auth()->id(),
            'statut' => 'valide',
            'adresse_ip' => request()?->ip(),
        ]);
    }

    private function resoudreRegleComptabilisation(?int $financialAccountId, ?int $caisseId, ?int $banqueId, string $operation): string
    {
        if ($financialAccountId) {
            $type = FinancialAccount::where('id', $financialAccountId)->value('type');
        } elseif ($caisseId) {
            $type = 'CASH';
        } else {
            $type = 'BANK';
        }

        $suffixe = $type === 'CASH' ? 'CAISSE' : 'BANQUE';

        return $operation === 'encaissement' ? "TRES_ENC_{$suffixe}" : "TRES_DEC_{$suffixe}";
    }

    public function creerMouvementDepuisDemande(DemandePaiement $demande): MouvementTresorerie
    {
        $module = match ($demande->type_paiement) {
            'fournisseur' => SourceModule::FOURNISSEUR,
            'immobilisation' => SourceModule::IMMOBILISATION,
            'mission' => SourceModule::MISSION,
            'carburant' => SourceModule::CARBURANT,
            'internet' => SourceModule::INTERNET,
            'eau' => SourceModule::EAU,
            'electricite' => SourceModule::ELECTRICITE,
            'loyer' => SourceModule::LOYER,
            'achat' => SourceModule::ACHAT,
            'maintenance' => SourceModule::MAINTENANCE,
            'taxes' => SourceModule::TAXES,
            'avance' => SourceModule::AVANCE,
            default => SourceModule::DIVERS_SORTIE,
        };

        return $this->creerDecaissement(
            module: $module,
            montant: (float) $demande->montant,
            date: now()->format('Y-m-d'),
            financialAccountId: $demande->financial_account_id,
            caisseId: $demande->caisse_id,
            banqueId: $demande->banque_id,
            motif: $demande->intitule,
            tiers: $demande->beneficiaire,
            reference: $demande->reference,
            sourceId: $demande->id,
            sourceUrl: route('tresorerie.demandes-paiement') . '?id=' . $demande->id,
            projectId: $demande->projet_id,
            userId: auth()->id(),
        );
    }
}
