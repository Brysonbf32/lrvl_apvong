<?php

namespace App\Http\Livewire\Tresorerie;

use App\Domain\Tresorerie\Enums\SourceModule;
use App\Domain\Tresorerie\Models\Banque;
use App\Domain\Tresorerie\Models\Caisse;
use App\Domain\Tresorerie\Models\Financement;
use App\Domain\Tresorerie\Models\FinancialAccount;
use App\Domain\Tresorerie\Models\MouvementTresorerie;
use App\Models\User;
use App\Services\TreasuryService;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\DB;
use Livewire\Attributes\Computed;
use Livewire\Attributes\On;
use Livewire\Component;
use Livewire\WithPagination;

class MouvementTresorerieList extends Component
{
    use WithPagination;

    public string $search = '';

    public string $selectedType = '';

    public string $selectedStatut = '';

    public string $selectedSource = '';

    public ?int $compteFilterId = null;

    public ?int $banqueFilterId = null;

    public ?int $caisseFilterId = null;

    public ?int $projectFilterId = null;

    public ?int $userFilterId = null;

    public string $montantMin = '';

    public string $montantMax = '';

    public string $dateFrom = '';

    public string $dateTo = '';

    public string $sort = 'date_desc';

    public int $perPage = 15;

    public bool $afficherFiltresAvances = false;

    public array $visibleColumns = ['date', 'type', 'reference', 'tiers', 'compte', 'montant', 'statut'];

    public array $selected = [];

    public ?int $viewMouvementId = null;

    public bool $showDetail = false;

    public ?int $historiqueMouvementId = null;

    public bool $showHistorique = false;

    public ?int $ecrituresMouvementId = null;

    public bool $showEcritures = false;

    protected $queryString = [
        'search', 'selectedType', 'selectedStatut', 'selectedSource',
        'compteFilterId', 'banqueFilterId', 'caisseFilterId', 'projectFilterId',
        'userFilterId', 'dateFrom', 'dateTo', 'sort', 'perPage',
    ];

    public function mount(string $selectedType = ''): void
    {
        $this->selectedType = match ($selectedType) {
            'encaissement' => MouvementTresorerie::TYPE_ENCASHMENT,
            'decaissement' => MouvementTresorerie::TYPE_DISBURSEMENT,
            'virement' => MouvementTresorerie::TYPE_TRANSFER,
            default => $selectedType,
        };
    }

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function updatingSelectedType(): void
    {
        $this->resetPage();
    }

    public function updatingSelectedStatut(): void
    {
        $this->resetPage();
    }

    public function updatingSelectedSource(): void
    {
        $this->resetPage();
    }

    public function updatingCompteFilterId(): void
    {
        $this->resetPage();
    }

    public function updatingBanqueFilterId(): void
    {
        $this->resetPage();
    }

    public function updatingCaisseFilterId(): void
    {
        $this->resetPage();
    }

    public function updatingProjectFilterId(): void
    {
        $this->resetPage();
    }

    public function updatingUserFilterId(): void
    {
        $this->resetPage();
    }

    public function updatingMontantMin(): void
    {
        $this->resetPage();
    }

    public function updatingMontantMax(): void
    {
        $this->resetPage();
    }

    public function updatingDateFrom(): void
    {
        $this->resetPage();
    }

    public function updatingDateTo(): void
    {
        $this->resetPage();
    }

    public function updatingSort(): void
    {
        $this->resetPage();
    }

    public function updatedPerPage(): void
    {
        $this->resetPage();
    }

    public function setType(string $type): void
    {
        $this->selectedType = in_array($type, [
            MouvementTresorerie::TYPE_ENCASHMENT,
            MouvementTresorerie::TYPE_DISBURSEMENT,
            MouvementTresorerie::TYPE_TRANSFER,
        ], true) ? $type : '';
        $this->resetPage();
    }

    public function setTypeTous(): void
    {
        $this->selectedType = '';
        $this->resetPage();
    }

    public function resetFilters(): void
    {
        $this->reset('search', 'selectedStatut', 'selectedSource',
            'compteFilterId', 'banqueFilterId', 'caisseFilterId', 'projectFilterId',
            'userFilterId', 'montantMin', 'montantMax', 'dateFrom', 'dateTo');
        $this->sort = 'date_desc';
        $this->resetPage();
    }

    public function basculerFiltresAvances(): void
    {
        $this->afficherFiltresAvances = ! $this->afficherFiltresAvances;
    }

    // ===== TRI & COLONNES =====

    public function colonnes(): array
    {
        return [
            'date' => ['label' => 'Date', 'sortPrefix' => 'date'],
            'type' => ['label' => 'Type', 'sortPrefix' => 'type'],
            'reference' => ['label' => 'Référence', 'sortPrefix' => 'reference'],
            'tiers' => ['label' => 'Tiers / Provenance', 'sortPrefix' => 'tiers'],
            'compte' => ['label' => 'Compte', 'sortPrefix' => null],
            'projet' => ['label' => 'Projet', 'sortPrefix' => null],
            'montant' => ['label' => 'Montant', 'sortPrefix' => 'montant'],
            'solde_avant' => ['label' => 'Solde avant', 'sortPrefix' => 'solde_avant'],
            'solde_apres' => ['label' => 'Solde après', 'sortPrefix' => 'solde_apres'],
            'utilisateur' => ['label' => 'Créé par', 'sortPrefix' => null],
            'statut' => ['label' => 'Statut', 'sortPrefix' => 'statut'],
        ];
    }

    public function sortBy(string $colonne): void
    {
        $prefix = $this->colonnes()[$colonne]['sortPrefix'] ?? null;
        if (! $prefix) {
            return;
        }

        $direction = str_ends_with($this->sort, '_asc') ? 'asc' : 'desc';
        $this->sort = $prefix.'_'.($direction === 'desc' ? 'asc' : 'desc');
        $this->resetPage();
    }

    public function indicationTri(string $colonne): string
    {
        $prefix = $this->colonnes()[$colonne]['sortPrefix'] ?? null;
        if (! $prefix) {
            return '';
        }
        if ($this->sort === $prefix.'_asc') {
            return 'asc';
        }
        if ($this->sort === $prefix.'_desc') {
            return 'desc';
        }

        return '';
    }

    public function toggleColonne(string $colonne): void
    {
        if (in_array($colonne, $this->visibleColumns, true)) {
            $this->visibleColumns = array_values(array_diff($this->visibleColumns, [$colonne]));
        } else {
            $this->visibleColumns[] = $colonne;
        }
    }

    // ===== SÉLECTION & ACTIONS GROUPÉES =====

    public function toggleSelect($id): void
    {
        $id = (int) $id;
        if (in_array($id, $this->selected, true)) {
            $this->selected = array_values(array_diff($this->selected, [$id]));
        } else {
            $this->selected[] = $id;
        }
    }

    public function toggleSelectPage(array $ids): void
    {
        foreach ($ids as $id) {
            $this->toggleSelect((int) $id);
        }
    }

    public function clearSelection(): void
    {
        $this->selected = [];
    }

    public function bulkValider(): void
    {
        if (! $this->selected) {
            return;
        }

        $count = MouvementTresorerie::whereIn('id', $this->selected)
            ->where('statut', '!=', 'valide')
            ->update(['statut' => 'valide', 'valide_par' => auth()->id(), 'updated_at' => now()]);

        $this->selected = [];
        $this->dispatch('notify', type: 'success', message: $count.' mouvement(s) validé(s).');
    }

    public function bulkSupprimer(): void
    {
        if (! $this->selected) {
            return;
        }

        $count = MouvementTresorerie::whereIn('id', $this->selected)->count();
        MouvementTresorerie::whereIn('id', $this->selected)->delete();
        $this->selected = [];
        $this->dispatch('notify', type: 'success', message: $count.' mouvement(s) supprimé(s).');
    }

    // ===== MODALES =====

    public function voirDetail($id): void
    {
        $this->viewMouvementId = $id;
        $this->showDetail = true;
    }

    public function fermerDetail(): void
    {
        $this->showDetail = false;
        $this->viewMouvementId = null;
    }

    public function voirHistorique($id): void
    {
        $this->historiqueMouvementId = $id;
        $this->showHistorique = true;
    }

    public function fermerHistorique(): void
    {
        $this->showHistorique = false;
        $this->historiqueMouvementId = null;
    }

    public function voirEcritures($id): void
    {
        $this->ecrituresMouvementId = $id;
        $this->showEcritures = true;
    }

    public function fermerEcritures(): void
    {
        $this->showEcritures = false;
        $this->ecrituresMouvementId = null;
    }

    public function valider($id, TreasuryService $treasury): void
    {
        MouvementTresorerie::findOrFail($id)->update([
            'statut' => 'valide',
            'valide_par' => auth()->id(),
        ]);
        $this->dispatch('notify', type: 'success', message: 'Mouvement validé.');
    }

    public function delete($id): void
    {
        MouvementTresorerie::findOrFail($id)->delete();
        $this->dispatch('notify', type: 'success', message: 'Mouvement supprimé.');
    }

    // ===== EXPORTS =====

    public function parametresExport(array $extra = []): array
    {
        $params = array_filter([
            'search' => $this->search,
            'type' => $this->selectedType,
            'statut' => $this->selectedStatut,
            'source_module' => $this->selectedSource,
            'financial_account_id' => $this->compteFilterId,
            'banque_id' => $this->banqueFilterId,
            'caisse_id' => $this->caisseFilterId,
            'project_id' => $this->projectFilterId,
            'cree_par' => $this->userFilterId,
            'date_from' => $this->dateFrom,
            'date_to' => $this->dateTo,
            'sort' => $this->sort,
        ], fn ($v) => $v !== '' && $v !== null && $v !== 0);

        return array_merge($params, $extra);
    }

    public function urlExportPdf(): string
    {
        return route('tresorerie.mouvements.export-pdf', $this->parametresExport());
    }

    public function urlExportExcel(): string
    {
        return route('tresorerie.mouvements.export-excel', $this->parametresExport());
    }

    public function urlExportPdfSelection(): string
    {
        return $this->selected
            ? route('tresorerie.mouvements.export-pdf', $this->parametresExport(['ids' => implode(',', $this->selected)]))
            : $this->urlExportPdf();
    }

    public function urlExportExcelSelection(): string
    {
        return $this->selected
            ? route('tresorerie.mouvements.export-excel', $this->parametresExport(['ids' => implode(',', $this->selected)]))
            : $this->urlExportExcel();
    }

    // ===== DONNÉES DE RÉFÉRENCE =====

    #[Computed(persist: false)]
    public function sourcesDisponibles(): array
    {
        return SourceModule::cases();
    }

    #[Computed]
    public function typeBoutons(): array
    {
        return [
            ['value' => MouvementTresorerie::TYPE_ENCASHMENT, 'label' => 'Encaissements', 'icon' => '🟢'],
            ['value' => MouvementTresorerie::TYPE_DISBURSEMENT, 'label' => 'Décaissements', 'icon' => '🔴'],
            ['value' => MouvementTresorerie::TYPE_TRANSFER, 'label' => 'Transferts', 'icon' => '🔄'],
        ];
    }

    #[Computed]
    public function comptageParType(): array
    {
        return MouvementTresorerie::selectRaw('type_mouvement, COUNT(*) as total')
            ->groupBy('type_mouvement')
            ->pluck('total', 'type_mouvement')
            ->toArray();
    }

    #[Computed]
    public function comptes()
    {
        return FinancialAccount::where('statut', 'ACTIVE')->orderBy('type')->orderBy('nom')->get();
    }

    #[Computed]
    public function caisses()
    {
        return Caisse::where('statut', 'ACTIVE')->orderBy('nom')->get();
    }

    #[Computed]
    public function banques()
    {
        return Banque::where('statut', 'ACTIVE')->orderBy('nom_banque')->get();
    }

    #[Computed]
    public function projets()
    {
        return Financement::orderBy('intitule')->get(['id', 'intitule']);
    }

    #[Computed]
    public function users()
    {
        return User::orderBy('nom')->get();
    }

    // ===== REQUÊTES =====

    private function filtresCourants(): array
    {
        return array_filter([
            'search' => $this->search,
            'type' => $this->selectedType,
            'statut' => $this->selectedStatut,
            'source_module' => $this->selectedSource,
            'financial_account_id' => $this->compteFilterId,
            'banque_id' => $this->banqueFilterId,
            'caisse_id' => $this->caisseFilterId,
            'project_id' => $this->projectFilterId,
            'cree_par' => $this->userFilterId,
            'montant_min' => $this->montantMin,
            'montant_max' => $this->montantMax,
            'date_from' => $this->dateFrom,
            'date_to' => $this->dateTo,
            'sort' => $this->sort,
        ], fn ($v) => $v !== '' && $v !== null && $v !== 0);
    }

    private function requeteFiltree(): Builder
    {
        return app(TreasuryService::class)->mouvementsQuery($this->filtresCourants());
    }

    #[Computed(persist: false)]
    public function statistiques(): array
    {
        $base = $this->requeteFiltree();

        return [
            'nombre' => (clone $base)->count(),
            'total' => (float) (clone $base)->sum('montant'),
            'aujourdHui' => (float) (clone $base)->whereDate('date_mouvement', now())->sum('montant'),
            'soldeGlobal' => (float) FinancialAccount::sum('solde_actuel'),
        ];
    }

    #[Computed(persist: false)]
    public function evolutionDonnees(): array
    {
        $debut = now()->startOfMonth()->subMonths(11);

        $data = $this->requeteFiltree()->reorder()
            ->whereIn('type_mouvement', [MouvementTresorerie::TYPE_ENCASHMENT, MouvementTresorerie::TYPE_DISBURSEMENT])
            ->where('date_mouvement', '>=', $debut->toDateString())
            ->selectRaw("DATE_FORMAT(date_mouvement, '%Y-%m') as ym, type_mouvement, SUM(montant) as total")
            ->groupBy('ym', 'type_mouvement')
            ->get()
            ->keyBy(fn ($r) => $r->ym.'|'.$r->type_mouvement);

        $labels = [];
        $entrees = [];
        $sorties = [];
        for ($i = 0; $i < 12; $i++) {
            $start = $debut->copy()->addMonths($i);
            $labels[] = $start->translatedFormat('M Y');
            $cle = $start->format('Y-m');
            $entrees[] = (float) ($data->get($cle.'|'.MouvementTresorerie::TYPE_ENCASHMENT)?->total ?? 0);
            $sorties[] = (float) ($data->get($cle.'|'.MouvementTresorerie::TYPE_DISBURSEMENT)?->total ?? 0);
        }

        return ['labels' => $labels, 'entrees' => $entrees, 'sorties' => $sorties];
    }

    #[Computed(persist: false)]
    public function repartitionDonnees(): array
    {
        if ($this->selectedType === MouvementTresorerie::TYPE_TRANSFER) {
            $rows = $this->requeteFiltree()->reorder()
                ->selectRaw('financial_account_id, financial_account_dest_id, SUM(montant) as total')
                ->groupBy('financial_account_id', 'financial_account_dest_id')
                ->get();
            $labels = [];
            $data = [];
            foreach ($rows as $row) {
                $src = FinancialAccount::find($row->financial_account_id)?->displayName() ?? $row->financial_account_id;
                $dst = FinancialAccount::find($row->financial_account_dest_id)?->displayName() ?? $row->financial_account_dest_id;
                $labels[] = mb_substr($src, 0, 12).' → '.mb_substr($dst, 0, 12);
                $data[] = (float) $row->total;
            }

            return ['labels' => $labels, 'data' => $data];
        }

        $rows = $this->requeteFiltree()->reorder()
            ->whereNotNull('source_module')
            ->select('source_module', DB::raw('SUM(montant) as total'))
            ->groupBy('source_module')
            ->orderByDesc('total')
            ->take(6)
            ->get();

        $labels = [];
        $data = [];
        foreach ($rows as $row) {
            $labels[] = SourceModule::tryFrom($row->source_module)?->label() ?? $row->source_module;
            $data[] = (float) $row->total;
        }

        return ['labels' => $labels, 'data' => $data];
    }

    #[Computed(persist: false)]
    public function topCategories(): array
    {
        // Sous-requête pour rester compatible ONLY_FULL_GROUP_BY : la libellé
        // calculée est d'abord matérialisée, puis agrégée par colonne simple.
        $sous = $this->requeteFiltree()->reorder()
            ->selectRaw("COALESCE(NULLIF(categorie,''), NULLIF(motif,''), 'Non renseigné') AS libelle, montant");

        $rows = DB::query()->fromSub($sous, 'sous')
            ->selectRaw('libelle, SUM(montant) AS total')
            ->groupBy('libelle')
            ->orderByDesc('total')
            ->take(5)
            ->get();

        $labels = [];
        $data = [];
        foreach ($rows as $row) {
            $labels[] = $row->libelle;
            $data[] = (float) $row->total;
        }

        return ['labels' => $labels, 'data' => $data];
    }

    #[Computed(persist: false)]
    public function chartVersion(): string
    {
        return md5(json_encode([
            $this->evolutionDonnees,
            $this->repartitionDonnees,
            $this->topCategories,
        ]));
    }

    #[On('mouvement-saved')]
    #[On('encaissement-saved')]
    #[On('decaissement-saved')]
    #[On('transfert-saved')]
    public function refreshList(): void {}

    public function render(TreasuryService $treasury)
    {
        $filters = $this->filtresCourants();
        $filters['per_page'] = $this->perPage;

        $mouvements = $treasury->rechercher($filters);

        $detailMouvement = $this->showDetail && $this->viewMouvementId
            ? $treasury->mouvementDetail($this->viewMouvementId)
            : null;

        $historiqueMouvement = $this->showHistorique && $this->historiqueMouvementId
            ? MouvementTresorerie::with([
                'creePar', 'validePar', 'ecriture.lignes.compte', 'financialAccount', 'financialAccountDest',
                'projet', 'bailleur', 'employe',
            ])->find($this->historiqueMouvementId)
            : null;

        $ecrituresMouvement = $this->showEcritures && $this->ecrituresMouvementId
            ? MouvementTresorerie::with(['ecriture.lignes.compte'])->find($this->ecrituresMouvementId)
            : null;

        return view('livewire.tresorerie.mouvement-tresorerie-list', compact(
            'mouvements', 'detailMouvement', 'historiqueMouvement', 'ecrituresMouvement'
        ))->layout('layouts.erp');
    }
}
