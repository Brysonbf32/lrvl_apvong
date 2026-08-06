<div class="space-y-6">
    @php
        $typeContext = $this->type; // 'caisses' | 'banques' | null
        $accent = match ($typeContext) {
            'caisses' => [
                'label' => 'Caisses',
                'subtitle' => 'Comptes de caisse (type CASH)',
                'emoji' => '💵',
                'text' => 'text-emerald-600 dark:text-emerald-400',
                'badge' => 'bg-emerald-100 text-emerald-800 dark:bg-emerald-900/30 dark:text-emerald-300',
                'softBg' => 'bg-emerald-50 dark:bg-emerald-900/20',
                'button' => 'bg-emerald-600 hover:bg-emerald-700 focus:ring-emerald-500',
            ],
            'banques' => [
                'label' => 'Banques',
                'subtitle' => 'Comptes bancaires (type BANK)',
                'emoji' => '🏦',
                'text' => 'text-blue-600 dark:text-blue-400',
                'badge' => 'bg-blue-100 text-blue-800 dark:bg-blue-900/30 dark:text-blue-300',
                'softBg' => 'bg-blue-50 dark:bg-blue-900/20',
                'button' => 'bg-blue-600 hover:bg-blue-700 focus:ring-blue-500',
            ],
            default => [
                'label' => 'Comptes financiers',
                'subtitle' => 'Caisses et banques unifiées',
                'emoji' => '🏦',
                'text' => 'text-indigo-600 dark:text-indigo-400',
                'badge' => 'bg-indigo-100 text-indigo-800 dark:bg-indigo-900/30 dark:text-indigo-300',
                'softBg' => 'bg-indigo-50 dark:bg-indigo-900/20',
                'button' => 'bg-indigo-600 hover:bg-indigo-700 focus:ring-indigo-500',
            ],
        };
    @endphp

    <nav class="flex items-center gap-1.5 text-sm text-gray-500 dark:text-gray-400 flex-wrap">
        <a href="{{ route('tresorerie.comptes') }}" class="hover:text-indigo-600 dark:hover:text-indigo-400 transition-colors">Trésorerie</a>
        <svg class="w-4 h-4 text-gray-400 dark:text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
        <a href="{{ route('tresorerie.comptes.liste') }}" class="hover:text-indigo-600 dark:hover:text-indigo-400 transition-colors">Comptes Financiers</a>
        @if ($typeContext)
            <svg class="w-4 h-4 text-gray-400 dark:text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
            <span class="font-medium text-gray-700 dark:text-gray-300">{{ $accent['label'] }}</span>
        @endif
    </nav>

    <div class="flex items-center justify-between flex-wrap gap-3">
        <div class="flex items-center gap-3">
            <span class="flex items-center justify-center w-10 h-10 rounded-xl text-2xl {{ $accent['softBg'] }}">{{ $accent['emoji'] }}</span>
            <div>
                <h1 class="text-2xl font-bold text-gray-900 dark:text-white">{{ $accent['label'] }}</h1>
                <p class="text-sm text-gray-500 dark:text-gray-400 mt-0.5">{{ $accent['subtitle'] }}</p>
            </div>
        </div>
        <div class="flex items-center gap-3 flex-wrap">
            @if ($typeContext)
                <a href="{{ route('tresorerie.comptes') }}" class="inline-flex items-center px-4 py-2 bg-white dark:bg-gray-800 border border-gray-300 dark:border-gray-600 text-sm font-medium text-gray-700 dark:text-gray-300 rounded-lg hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors shadow-sm">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                    Retour à la liste
                </a>
            @endif
            <button @click="window.print()" title="Imprimer la liste filtrée" class="inline-flex items-center px-3 py-2 bg-white dark:bg-gray-800 border border-gray-300 dark:border-gray-600 text-sm font-medium text-gray-700 dark:text-gray-300 rounded-lg hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors shadow-sm">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg>
                Imprimer
            </button>
            <a href="{{ $this->urlExportExcel() }}" title="Exporter la liste filtrée en Excel" class="inline-flex items-center px-3 py-2 bg-white dark:bg-gray-800 border border-gray-300 dark:border-gray-600 text-sm font-medium text-emerald-700 dark:text-emerald-300 rounded-lg hover:bg-emerald-50 dark:hover:bg-emerald-900/20 transition-colors shadow-sm">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                Excel
            </a>
            <a href="{{ $this->urlExportPdf() }}" title="Exporter la liste filtrée en PDF" class="inline-flex items-center px-3 py-2 bg-white dark:bg-gray-800 border border-gray-300 dark:border-gray-600 text-sm font-medium text-red-700 dark:text-red-300 rounded-lg hover:bg-red-50 dark:hover:bg-red-900/20 transition-colors shadow-sm">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2zm5-11l-4 4m0-4l4 4"/></svg>
                PDF
            </a>
            <button wire:click="$dispatch('{{ $typeContext === 'caisses' ? 'openCreateCaisse' : ($typeContext === 'banques' ? 'openCreateBanque' : 'openCreateCompteFinancier') }}')" class="inline-flex items-center px-4 py-2 {{ $accent['button'] }} text-white text-sm font-medium rounded-lg transition-all duration-200 shadow-sm hover:shadow focus:outline-none focus:ring-2 focus:ring-offset-2">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                Nouveau Compte
            </button>
        </div>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4">
        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 p-5">
            <div class="flex items-center justify-between">
                <p class="text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wide">Nombre total</p>
                <span class="w-8 h-8 rounded-lg flex items-center justify-center {{ $accent['softBg'] }} {{ $accent['text'] }}">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                </span>
            </div>
            <p class="mt-2 text-2xl font-bold font-mono text-gray-900 dark:text-white">{{ number_format($totalCount) }}</p>
            <p class="text-xs text-gray-400 dark:text-gray-500 mt-1">{{ $typeContext ? $accent['label'] : 'comptes' }}</p>
        </div>

        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 p-5">
            <div class="flex items-center justify-between">
                <p class="text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wide">Solde total</p>
                <span class="w-8 h-8 rounded-lg flex items-center justify-center {{ $accent['softBg'] }} {{ $accent['text'] }}">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 18.75a60.07 60.07 0 0115.797 2.101c.727.198 1.453-.342 1.453-1.096V18.75M3.75 4.5v.75A.75.75 0 013 6h-.75m0 0v-.375c0-.621.504-1.125 1.125-1.125H20.25M2.25 6v9m18-10.5v.75c0 .414.336.75.75.75h.75m-1.5-1.5h.375c.621 0 1.125.504 1.125 1.125v9.75c0 .621-.504 1.125-1.125 1.125h-.375m1.5-1.5H21a.75.75 0 00-.75.75v.75m0 0H3.75m0 0h-.375a1.125 1.125 0 01-1.125-1.125V15m1.5 1.5v-.75A.75.75 0 003 15h-.75M15 10.5a3 3 0 11-6 0 3 3 0 016 0zm3 0h.008v.008H18V10.5zm-12 0h.008v.008H6V10.5z"/></svg>
                </span>
            </div>
            <p class="mt-2 text-2xl font-bold font-mono {{ $accent['text'] }}">{{ number_format($soldeTotal, 2) }}</p>
            <p class="text-xs text-gray-400 dark:text-gray-500 mt-1">cumul des soldes actuels</p>
        </div>

        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 p-5">
            <div class="flex items-center justify-between">
                <p class="text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wide">Mouvements</p>
                <span class="w-8 h-8 rounded-lg flex items-center justify-center {{ $accent['softBg'] }} {{ $accent['text'] }}">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16V4m0 0L3 8m4-4l4 4m6 0v12m0 0l4-4m-4 4l-4-4"/></svg>
                </span>
            </div>
            <p class="mt-2 text-2xl font-bold font-mono text-gray-900 dark:text-white">{{ number_format($mouvementCount) }}</p>
            <p class="text-xs text-gray-400 dark:text-gray-500 mt-1">toutes opérations confondues</p>
        </div>

        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 p-5">
            <div class="flex items-center justify-between">
                <p class="text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wide">Dernière opération</p>
                <span class="w-8 h-8 rounded-lg flex items-center justify-center {{ $accent['softBg'] }} {{ $accent['text'] }}">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </span>
            </div>
            @if ($derniereOperation)
                <p class="mt-2 text-sm font-semibold text-gray-900 dark:text-white truncate">{{ $derniereOperation->sourceLabel() }}</p>
                <p class="text-xs text-gray-400 dark:text-gray-500 mt-0.5">{{ $derniereOperation->date_mouvement?->format('d/m/Y H:i') }} · <span class="font-mono {{ $derniereOperation->estEncaissement() ? 'text-green-600 dark:text-green-400' : 'text-red-600 dark:text-red-400' }}">{{ $derniereOperation->estEncaissement() ? '+' : '-' }}{{ number_format($derniereOperation->montant, 2) }}</span></p>
            @else
                <p class="mt-2 text-sm text-gray-400 dark:text-gray-500">Aucune opération</p>
            @endif
        </div>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-6 gap-4">
        <div class="xl:col-span-2">
            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Recherche</label>
            <input type="text" wire:model.live="search" placeholder="Nom, code, banque, n° compte..." class="w-full rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100 px-3 py-2 text-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Responsable</label>
            <select wire:model.change="selectedResponsable" class="w-full rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100 px-3 py-2 text-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                <option value="">Tous les responsables</option>
                @foreach ($responsables as $responsable)
                    <option value="{{ $responsable->id }}">{{ $responsable->nom }} {{ $responsable->prenom }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Projet</label>
            <select wire:model.change="selectedProjet" class="w-full rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100 px-3 py-2 text-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                <option value="">Tous les projets</option>
                @foreach ($projets as $projet)
                    <option value="{{ $projet->id }}">{{ $projet->intitule }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Statut</label>
            <select wire:model.change="selectedStatut" class="w-full rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100 px-3 py-2 text-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                <option value="">Tous les statuts</option>
                <option value="ACTIVE">Actif</option>
                <option value="INACTIVE">Inactif</option>
                <option value="SUSPENDU">Suspendu</option>
            </select>
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Tri</label>
            <select wire:model.change="sort" class="w-full rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100 px-3 py-2 text-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                <option value="nom_asc">Nom (A → Z)</option>
                <option value="nom_desc">Nom (Z → A)</option>
                <option value="solde_desc">Solde (décroissant)</option>
                <option value="solde_asc">Solde (croissant)</option>
                <option value="date_desc">Ouverture (récent)</option>
            </select>
        </div>
        @unless ($typeContext)
        <div>
            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Type</label>
            <select wire:model.change="selectedType" class="w-full rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100 px-3 py-2 text-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                <option value="">Tous les types</option>
                <option value="CASH">💵 Caisses</option>
                <option value="BANK">🏦 Banques</option>
            </select>
        </div>
        @endunless
    </div>

    <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="bg-gray-50 dark:bg-gray-700/50">
                        <th class="px-4 py-3 text-left font-semibold text-gray-600 dark:text-gray-300 w-10">Icône</th>
                        <th class="px-4 py-3 text-left font-semibold text-gray-600 dark:text-gray-300">Nom</th>
                        <th class="px-4 py-3 text-left font-semibold text-gray-600 dark:text-gray-300">Code</th>
                        <th class="px-4 py-3 text-left font-semibold text-gray-600 dark:text-gray-300">Responsable</th>
                        <th class="px-4 py-3 text-left font-semibold text-gray-600 dark:text-gray-300">Projet</th>
                        <th class="px-4 py-3 text-right font-semibold text-gray-600 dark:text-gray-300">Solde</th>
                        <th class="px-4 py-3 text-left font-semibold text-gray-600 dark:text-gray-300">Devise</th>
                        <th class="px-4 py-3 text-left font-semibold text-gray-600 dark:text-gray-300">Statut</th>
                        <th class="px-4 py-3 text-left font-semibold text-gray-600 dark:text-gray-300">Dernière opération</th>
                        <th class="px-4 py-3 text-right font-semibold text-gray-600 dark:text-gray-300">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                    @forelse($accounts as $account)
                        @php
                            $dernier = $dernierMvtParCompte[$account->id] ?? null;
                            $statutBadge = match($account->statut) {
                                'ACTIVE' => 'bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200',
                                'INACTIVE' => 'bg-gray-100 text-gray-800 dark:bg-gray-900 dark:text-gray-200',
                                'SUSPENDU' => 'bg-red-100 text-red-800 dark:bg-red-900 dark:text-red-200',
                                default => 'bg-gray-100 text-gray-800 dark:bg-gray-900 dark:text-gray-200',
                            };
                        @endphp
                        <tr wire:key="account-{{ $account->id }}" class="hover:bg-gray-50 dark:hover:bg-gray-700/30 transition-colors">
                            <td class="px-4 py-3">
                                <span class="inline-flex items-center justify-center w-8 h-8 rounded-lg text-base {{ $account->estBanque() ? 'bg-blue-100 dark:bg-blue-900/30' : 'bg-emerald-100 dark:bg-emerald-900/30' }}">
                                    {{ $account->estBanque() ? '🏦' : '💵' }}
                                </span>
                            </td>
                            <td class="px-4 py-3">
                                <a href="{{ route('tresorerie.comptes.show', $account->id) }}" class="font-medium text-gray-900 dark:text-gray-100 hover:text-indigo-600 dark:hover:text-indigo-400 transition-colors">{{ $account->nom }}</a>
                                @if ($account->estBanque() && $account->numero_compte)
                                    <p class="text-xs text-gray-400 dark:text-gray-500 mt-0.5">{{ $account->nom_banque }} · {{ $account->numero_compte }}</p>
                                @endif
                            </td>
                            <td class="px-4 py-3 font-mono text-xs text-gray-500 dark:text-gray-400">{{ $account->code }}</td>
                            <td class="px-4 py-3 text-gray-500 dark:text-gray-400">{{ $account->responsable ? $account->responsable->nom . ' ' . $account->responsable->prenom : '—' }}</td>
                            <td class="px-4 py-3 text-gray-500 dark:text-gray-400 max-w-[180px] truncate">{{ $account->projet?->intitule ?? '—' }}</td>
                            <td class="px-4 py-3 text-right font-mono font-medium text-gray-900 dark:text-gray-100">{{ number_format($account->solde_actuel, 2) }}</td>
                            <td class="px-4 py-3 text-gray-500 dark:text-gray-400">{{ $account->devise?->code ?? '—' }}</td>
                            <td class="px-4 py-3">
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $statutBadge }}">{{ ucfirst($account->statut) }}</span>
                            </td>
                            <td class="px-4 py-3 max-w-[220px]">
                                @if ($dernier)
                                    <p class="text-xs text-gray-700 dark:text-gray-300 truncate">{{ $dernier->sourceLabel() }}</p>
                                    <p class="text-[11px] text-gray-400 dark:text-gray-500">{{ $dernier->date_mouvement?->format('d/m/Y') }} · <span class="font-mono {{ $dernier->estEncaissement() ? 'text-green-600 dark:text-green-400' : 'text-red-600 dark:text-red-400' }}">{{ $dernier->estEncaissement() ? '+' : '-' }}{{ number_format($dernier->montant, 2) }}</span></p>
                                @else
                                    <span class="text-xs text-gray-400 dark:text-gray-500">—</span>
                                @endif
                            </td>
                            <td class="px-4 py-3 text-right">
                                <div class="flex items-center justify-end gap-1">
                                    <a href="{{ route('tresorerie.comptes.show', $account->id) }}" title="Voir la fiche" class="inline-flex items-center justify-center w-8 h-8 rounded-lg text-gray-500 hover:text-indigo-600 hover:bg-indigo-50 dark:text-gray-400 dark:hover:text-indigo-400 dark:hover:bg-indigo-900/30 transition-colors">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                    </a>
                                    <button wire:click="$dispatch('openEditCompteFinancier', { id: {{ $account->id }} })" title="Modifier" class="inline-flex items-center justify-center w-8 h-8 rounded-lg text-gray-500 hover:text-blue-600 hover:bg-blue-50 dark:text-gray-400 dark:hover:text-blue-400 dark:hover:bg-blue-900/30 transition-colors">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                    </button>
                                    <a href="{{ route('tresorerie.comptes.show', ['compte' => $account->id, 'onglet' => 'historique']) }}" title="Historique" class="inline-flex items-center justify-center w-8 h-8 rounded-lg text-gray-500 hover:text-amber-600 hover:bg-amber-50 dark:text-gray-400 dark:hover:text-amber-400 dark:hover:bg-amber-900/30 transition-colors">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                                    </a>
                                    <a href="{{ route('tresorerie.comptes.show', ['compte' => $account->id, 'onglet' => 'performances']) }}" title="Statistiques" class="inline-flex items-center justify-center w-8 h-8 rounded-lg text-gray-500 hover:text-purple-600 hover:bg-purple-50 dark:text-gray-400 dark:hover:text-purple-400 dark:hover:bg-purple-900/30 transition-colors">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 13.125C3 12.504 3.504 12 4.125 12h2.25c.621 0 1.125.504 1.125 1.125v6.75C7.5 20.496 6.996 21 6.375 21h-2.25A1.125 1.125 0 013 19.875v-6.75zM9.75 8.625c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125v11.25c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 01-1.125-1.125V8.625zM16.5 4.125c0-.621.504-1.125 1.125-1.125h2.25C20.496 3 21 3.504 21 4.125v15.75c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 01-1.125-1.125V4.125z"/></svg>
                                    </a>
                                    <a href="{{ route('tresorerie.comptes.show', ['compte' => $account->id, 'onglet' => 'flux']) }}" title="Mouvements" class="inline-flex items-center justify-center w-8 h-8 rounded-lg text-gray-500 hover:text-teal-600 hover:bg-teal-50 dark:text-gray-400 dark:hover:text-teal-400 dark:hover:bg-teal-900/30 transition-colors">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M7.5 21L3 16.5m0 0L7.5 12M3 16.5h13.5m0-13.5L21 7.5m0 0L16.5 12M21 7.5H7.5"/></svg>
                                    </a>
                                    <span class="w-px h-5 bg-gray-200 dark:bg-gray-600 mx-1"></span>
                                    <button wire:click="delete({{ $account->id }})" wire:confirm="Êtes-vous sûr de vouloir supprimer ce compte financier ?" title="Supprimer" class="inline-flex items-center justify-center w-8 h-8 rounded-lg text-gray-500 hover:text-red-600 hover:bg-red-50 dark:text-gray-400 dark:hover:text-red-400 dark:hover:bg-red-900/30 transition-colors">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="10" class="px-4 py-12 text-center">
                                <svg class="w-12 h-12 mx-auto text-gray-300 dark:text-gray-600 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/></svg>
                                <p class="text-gray-500 dark:text-gray-400 font-medium">Aucun compte {{ $typeContext ? $accent['label'] : 'financier' }} trouvé</p>
                                <p class="text-gray-400 dark:text-gray-500 text-sm mt-1">Modifiez vos filtres ou créez un nouveau compte.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="px-4 py-3 border-t border-gray-200 dark:border-gray-700 flex items-center justify-between">
            <p class="text-sm text-gray-500 dark:text-gray-400">
                Total : <span class="font-medium text-gray-700 dark:text-gray-300">{{ $totalCount }}</span> compte(s)
            </p>
            <div class="flex items-center space-x-2">
                {{ $accounts->links() }}
            </div>
        </div>
    </div>

    <div wire:loading wire:target="search, selectedStatut, selectedType, selectedResponsable, selectedProjet, sort, filter" class="fixed inset-0 bg-black/20 z-40 flex items-center justify-center">
        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-xl p-6 flex items-center space-x-3">
            <svg class="animate-spin h-5 w-5 text-indigo-600" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
            <span class="text-sm font-medium text-gray-700 dark:text-gray-300">Chargement...</span>
        </div>
    </div>

    @livewire('tresorerie.financial-account-form')
</div>
