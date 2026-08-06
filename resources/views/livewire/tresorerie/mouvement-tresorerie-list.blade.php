<div class="space-y-6">
    {{-- ===================== HEADER ===================== --}}
    <nav class="flex items-center gap-1.5 text-sm text-gray-500 dark:text-gray-400 flex-wrap">
        <a href="{{ route('tresorerie.comptes') }}" class="hover:text-indigo-600 dark:hover:text-indigo-400 transition-colors">Trésorerie</a>
        <svg class="w-4 h-4 text-gray-400 dark:text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
        <span class="font-medium text-gray-700 dark:text-gray-300">Mouvements</span>
    </nav>

    <div class="flex items-center justify-between flex-wrap gap-3 no-print">
        <div class="flex items-center gap-3">
            <span class="flex items-center justify-center w-10 h-10 rounded-xl text-2xl bg-indigo-50 dark:bg-indigo-900/20">💼</span>
            <div>
                <h1 class="text-2xl font-bold text-gray-900 dark:text-white">Mouvements de Trésorerie</h1>
                <p class="text-sm text-gray-500 dark:text-gray-400 mt-0.5">Encaissements, décaissements et transferts unifiés</p>
            </div>
        </div>
        <div class="flex items-center gap-2 flex-wrap">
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
            <button wire:click="$dispatch('openCreateMouvement')" class="inline-flex items-center px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-medium rounded-lg transition-colors shadow-sm">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                Nouveau Mouvement
            </button>
        </div>
    </div>

    {{-- ===================== KPI ===================== --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4">
        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 p-5">
            <div class="flex items-center justify-between">
                <p class="text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wide">Nombre d'opérations</p>
                <span class="w-8 h-8 rounded-lg flex items-center justify-center bg-indigo-50 dark:bg-indigo-900/30 text-indigo-600 dark:text-indigo-400">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16V4m0 0L3 8m4-4l4 4m6 0v12m0 0l4-4m-4 4l-4-4"/></svg>
                </span>
            </div>
            <p class="mt-2 text-2xl font-bold font-mono text-gray-900 dark:text-white">{{ number_format($this->statistiques['nombre']) }}</p>
            <p class="text-xs text-gray-400 dark:text-gray-500 mt-1">selon les filtres</p>
        </div>
        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 p-5">
            <div class="flex items-center justify-between">
                <p class="text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wide">Montant total</p>
                <span class="w-8 h-8 rounded-lg flex items-center justify-center bg-green-50 dark:bg-green-900/30 text-green-600 dark:text-green-400">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 18.75a60.07 60.07 0 0115.797 2.101c.727.198 1.453-.342 1.453-1.096V18.75M3.75 4.5v.75A.75.75 0 013 6h-.75m0 0v-.375c0-.621.504-1.125 1.125-1.125H20.25M2.25 6v9m18-10.5v.75c0 .414.336.75.75.75h.75m-1.5-1.5h.375c.621 0 1.125.504 1.125 1.125v9.75c0 .621-.504 1.125-1.125 1.125h-.375m1.5-1.5H21a.75.75 0 00-.75.75v.75m0 0H3.75m0 0h-.375a1.125 1.125 0 01-1.125-1.125V15m1.5 1.5v-.75A.75.75 0 003 15h-.75M15 10.5a3 3 0 11-6 0 3 3 0 016 0zm3 0h.008v.008H18V10.5zm-12 0h.008v.008H6V10.5z"/></svg>
                </span>
            </div>
            <p class="mt-2 text-2xl font-bold font-mono text-green-600 dark:text-green-400">{{ usd($this->statistiques['total']) }}</p>
            <p class="text-xs text-gray-400 dark:text-gray-500 mt-1">cumul des mouvements filtrés</p>
        </div>
        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 p-5">
            <div class="flex items-center justify-between">
                <p class="text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wide">Aujourd'hui</p>
                <span class="w-8 h-8 rounded-lg flex items-center justify-center bg-amber-50 dark:bg-amber-900/30 text-amber-600 dark:text-amber-400">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </span>
            </div>
            <p class="mt-2 text-2xl font-bold font-mono text-amber-600 dark:text-amber-400">{{ usd($this->statistiques['aujourdHui']) }}</p>
            <p class="text-xs text-gray-400 dark:text-gray-500 mt-1">opérations du jour</p>
        </div>
        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 p-5">
            <div class="flex items-center justify-between">
                <p class="text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wide">Solde trésorerie</p>
                <span class="w-8 h-8 rounded-lg flex items-center justify-center bg-blue-50 dark:bg-blue-900/30 text-blue-600 dark:text-blue-400">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                </span>
            </div>
            <p class="mt-2 text-2xl font-bold font-mono text-blue-600 dark:text-blue-400">{{ usd($this->statistiques['soldeGlobal']) }}</p>
            <p class="text-xs text-gray-400 dark:text-gray-500 mt-1">tous comptes confondus</p>
        </div>
    </div>

    {{-- ===================== FILTRES ===================== --}}
    <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 no-print">
        <div class="p-4">
            {{-- Boutons de type --}}
            <div class="flex flex-wrap items-center gap-2 mb-4">
                <button wire:click="setTypeTous" class="inline-flex items-center px-4 py-2 rounded-lg text-sm font-medium border transition-colors {{ $this->selectedType === '' ? 'bg-gray-800 text-white border-gray-800 dark:bg-gray-200 dark:text-gray-900 dark:border-gray-200' : 'bg-white dark:bg-gray-800 text-gray-700 dark:text-gray-300 border-gray-300 dark:border-gray-600 hover:bg-gray-50 dark:hover:bg-gray-700' }}">
                    Tous
                    <span class="ml-1.5 text-xs opacity-60">{{ array_sum($this->comptageParType) }}</span>
                </button>
                @foreach($this->typeBoutons as $btn)
                    <button wire:click="setType('{{ $btn['value'] }}')"
                        class="inline-flex items-center px-4 py-2 rounded-lg text-sm font-medium border transition-colors {{ $this->selectedType === $btn['value'] ? 'bg-gray-800 text-white border-gray-800 dark:bg-gray-200 dark:text-gray-900 dark:border-gray-200' : 'bg-white dark:bg-gray-800 text-gray-700 dark:text-gray-300 border-gray-300 dark:border-gray-600 hover:bg-gray-50 dark:hover:bg-gray-700' }}">
                        <span class="mr-1.5">{{ $btn['icon'] }}</span>
                        {{ $btn['label'] }}
                        <span class="ml-1.5 text-xs opacity-60">{{ $this->comptageParType[$btn['value']] ?? 0 }}</span>
                    </button>
                @endforeach
            </div>

            <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Recherche instantanée</label>
                    <div class="relative">
                        <svg class="w-4 h-4 absolute left-3 top-1/2 -translate-y-1/2 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                        <input type="text" wire:model.live.debounce.300ms="search" placeholder="Référence, tiers, motif, catégorie..." class="w-full rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100 pl-9 pr-3 py-2 text-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                    </div>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Statut</label>
                    <select wire:model.change="selectedStatut" class="w-full rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100 px-3 py-2 text-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                        <option value="">Tous les statuts</option>
                        <option value="valide">Validé</option>
                        <option value="brouillon">Brouillon</option>
                        <option value="rejete">Rejeté</option>
                        <option value="EN_ATTENTE">En attente</option>
                        <option value="ANNULE">Annulé</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Provenance</label>
                    <select wire:model.change="selectedSource" class="w-full rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100 px-3 py-2 text-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                        <option value="">Toutes</option>
                        @foreach($this->sourcesDisponibles as $src)
                            <option value="{{ $src->value }}">{{ $src->icon() }} {{ $src->label() }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            @if($this->afficherFiltresAvances)
                <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mt-3">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Compte financier</label>
                        <select wire:model.change="compteFilterId" class="w-full rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100 px-3 py-2 text-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                            <option value="">Tous les comptes</option>
                            @foreach($this->comptes as $compte)
                                <option value="{{ $compte->id }}">{{ $compte->estBanque() ? '🏦' : '💵' }} {{ $compte->nom }} ({{ $compte->code }})</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Caisse</label>
                        <select wire:model.change="caisseFilterId" class="w-full rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100 px-3 py-2 text-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                            <option value="">Toutes</option>
                            @foreach($this->caisses as $caisse)
                                <option value="{{ $caisse->id }}">💵 {{ $caisse->nom }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Banque</label>
                        <select wire:model.change="banqueFilterId" class="w-full rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100 px-3 py-2 text-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                            <option value="">Toutes</option>
                            @foreach($this->banques as $banque)
                                <option value="{{ $banque->id }}">🏦 {{ $banque->nom_banque }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Projet</label>
                        <select wire:model.change="projectFilterId" class="w-full rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100 px-3 py-2 text-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                            <option value="">Tous les projets</option>
                            @foreach($this->projets as $projet)
                                <option value="{{ $projet->id }}">{{ $projet->intitule }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Créé par</label>
                        <select wire:model.change="userFilterId" class="w-full rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100 px-3 py-2 text-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                            <option value="">Tous les utilisateurs</option>
                            @foreach($this->users as $user)
                                <option value="{{ $user->id }}">{{ $user->prenom }} {{ $user->nom }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Montant min (USD)</label>
                        <input type="number" step="0.01" min="0" wire:model.change="montantMin" placeholder="0,00" class="w-full rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100 px-3 py-2 text-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Montant max (USD)</label>
                        <input type="number" step="0.01" min="0" wire:model.change="montantMax" placeholder="0,00" class="w-full rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100 px-3 py-2 text-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Date début</label>
                        <input type="date" wire:model.change="dateFrom" class="w-full rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100 px-3 py-2 text-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Date fin</label>
                        <input type="date" wire:model.change="dateTo" class="w-full rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100 px-3 py-2 text-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                    </div>
                </div>
            @endif

            <div class="flex items-center justify-between mt-4 flex-wrap gap-2">
                <div class="flex items-center gap-2">
                    <button wire:click="basculerFiltresAvances" class="inline-flex items-center px-3 py-1.5 text-xs font-medium text-gray-600 dark:text-gray-400 bg-gray-100 dark:bg-gray-700 hover:bg-gray-200 dark:hover:bg-gray-600 rounded-lg transition-colors">
                        <svg class="w-3.5 h-3.5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4"/></svg>
                        {{ $this->afficherFiltresAvances ? 'Masquer' : 'Afficher' }} les filtres avancés
                    </button>

                    <div x-data="{ open: false }" class="relative">
                        <button @click="open = !open" @click.outside="open = false" class="inline-flex items-center px-3 py-1.5 text-xs font-medium text-gray-600 dark:text-gray-400 bg-gray-100 dark:bg-gray-700 hover:bg-gray-200 dark:hover:bg-gray-600 rounded-lg transition-colors">
                            <svg class="w-3.5 h-3.5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"/></svg>
                            Colonnes
                        </button>
                        <div x-show="open" x-transition x-cloak class="absolute left-0 z-30 mt-2 w-56 bg-white dark:bg-gray-800 rounded-xl shadow-lg border border-gray-200 dark:border-gray-700 p-2">
                            <p class="px-2 py-1 text-xs font-semibold text-gray-400 dark:text-gray-500 uppercase">Afficher / masquer</p>
                            @foreach($this->colonnes() as $cle => $col)
                                <label class="flex items-center px-2 py-1.5 rounded-lg hover:bg-gray-50 dark:hover:bg-gray-700 cursor-pointer">
                                    <input type="checkbox" value="{{ $cle }}" wire:model.live="visibleColumns" class="rounded border-gray-300 text-indigo-600 focus:ring-indigo-500">
                                    <span class="ml-2 text-sm text-gray-700 dark:text-gray-300">{{ $col['label'] }}</span>
                                </label>
                            @endforeach
                        </div>
                    </div>

                    <button wire:click="resetFilters" class="inline-flex items-center px-3 py-1.5 text-xs font-medium text-gray-600 dark:text-gray-400 bg-gray-100 dark:bg-gray-700 hover:bg-gray-200 dark:hover:bg-gray-600 rounded-lg transition-colors">
                        <svg class="w-3.5 h-3.5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
                        Réinitialiser
                    </button>
                </div>

                <div class="flex items-center gap-2">
                    <label class="text-xs font-medium text-gray-500 dark:text-gray-400">Par page</label>
                    <select wire:model.live="perPage" class="rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100 px-2 py-1.5 text-xs focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                        <option value="10">10</option>
                        <option value="15">15</option>
                        <option value="25">25</option>
                        <option value="50">50</option>
                        <option value="100">100</option>
                    </select>
                </div>
            </div>
        </div>
    </div>

    {{-- ===================== ACTIONS GROUPÉES ===================== --}}
    @if(count($this->selected))
        <div class="bg-indigo-600 text-white rounded-xl shadow-sm p-4 flex items-center justify-between flex-wrap gap-3 no-print">
            <div class="flex items-center gap-2">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                <span class="text-sm font-medium">{{ count($this->selected) }} mouvement(s) sélectionné(s)</span>
            </div>
            <div class="flex items-center gap-2 flex-wrap">
                <button wire:click="bulkValider" wire:confirm="Valider tous les mouvements sélectionnés ?" class="inline-flex items-center px-3 py-1.5 bg-white/15 hover:bg-white/25 text-white text-xs font-medium rounded-lg transition-colors">
                    <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                    Valider
                </button>
                <button wire:click="bulkSupprimer" wire:confirm="Supprimer définitivement les mouvements sélectionnés ?" class="inline-flex items-center px-3 py-1.5 bg-white/15 hover:bg-white/25 text-white text-xs font-medium rounded-lg transition-colors">
                    <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                    Supprimer
                </button>
                <a href="{{ $this->urlExportPdfSelection() }}" class="inline-flex items-center px-3 py-1.5 bg-white/15 hover:bg-white/25 text-white text-xs font-medium rounded-lg transition-colors">
                    <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2zm5-11l-4 4m0-4l4 4"/></svg>
                    Export PDF
                </a>
                <a href="{{ $this->urlExportExcelSelection() }}" class="inline-flex items-center px-3 py-1.5 bg-white/15 hover:bg-white/25 text-white text-xs font-medium rounded-lg transition-colors">
                    <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                    Export Excel
                </a>
                <button wire:click="clearSelection" class="inline-flex items-center px-3 py-1.5 bg-white/15 hover:bg-white/25 text-white text-xs font-medium rounded-lg transition-colors">
                    Désélectionner
                </button>
            </div>
        </div>
    @endif

    {{-- ===================== TABLEAU ===================== --}}
    <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="bg-gray-50 dark:bg-gray-700/50">
                        @if(count($this->selected))
                            <th class="px-2 py-3 w-8 no-print">
                                <input type="checkbox" wire:click="toggleSelectPage({{ json_encode($mouvements->pluck('id')->all()) }})" class="rounded border-gray-300 text-indigo-600 focus:ring-indigo-500">
                            </th>
                        @else
                            <th class="px-2 py-3 w-8 no-print">
                                <input type="checkbox" wire:click="toggleSelectPage({{ json_encode($mouvements->pluck('id')->all()) }})" class="rounded border-gray-300 text-indigo-600 focus:ring-indigo-500">
                            </th>
                        @endif
                        @foreach($this->colonnes() as $cle => $col)
                            @if(in_array($cle, $this->visibleColumns, true))
                                @php $tri = $this->indicationTri($cle); @endphp
                                <th class="px-4 py-3 text-left font-semibold text-gray-600 dark:text-gray-300 whitespace-nowrap">
                                    @if($col['sortPrefix'])
                                        <button wire:click="sortBy('{{ $cle }}')" class="inline-flex items-center gap-1 hover:text-indigo-600 dark:hover:text-indigo-400 transition-colors">
                                            {{ $col['label'] }}
                                            <span class="text-[10px]">
                                                @if($tri === 'asc')▲
                                                @elseif($tri === 'desc')▼
                                                @else<span class="text-gray-300 dark:text-gray-600">⇅</span>
                                                @endif
                                            </span>
                                        </button>
                                    @else
                                        {{ $col['label'] }}
                                    @endif
                                </th>
                            @endif
                        @endforeach
                        <th class="px-4 py-3 text-right font-semibold text-gray-600 dark:text-gray-300 no-print">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                    @forelse($mouvements as $mouvement)
                        <tr wire:key="mouvement-{{ $mouvement->id }}" class="hover:bg-gray-50 dark:hover:bg-gray-700/30 transition-colors">
                            <td class="px-2 py-3 no-print">
                                <input type="checkbox" value="{{ $mouvement->id }}" wire:model.live="selected" class="rounded border-gray-300 text-indigo-600 focus:ring-indigo-500">
                            </td>
                            @if(in_array('date', $this->visibleColumns, true))
                                <td class="px-4 py-3 whitespace-nowrap">
                                    <p class="text-gray-700 dark:text-gray-300">{{ $mouvement->date_mouvement?->format('d/m/Y') }}</p>
                                    @if($mouvement->heure_mouvement)
                                        <p class="text-[11px] text-gray-400 dark:text-gray-500">{{ $mouvement->heure_mouvement?->format('H:i') }}</p>
                                    @endif
                                </td>
                            @endif
                            @if(in_array('type', $this->visibleColumns, true))
                                <td class="px-4 py-3">
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $mouvement->sourceBadgeColor() }}">
                                        {{ $mouvement->typeLabel() }}
                                    </span>
                                </td>
                            @endif
                            @if(in_array('reference', $this->visibleColumns, true))
                                <td class="px-4 py-3">
                                    <p class="font-mono text-xs text-gray-900 dark:text-gray-100">{{ $mouvement->reference_number ?? ($mouvement->reference ?? ('MVT-' . $mouvement->id)) }}</p>
                                    @if($mouvement->categorie)
                                        <p class="text-[11px] text-gray-400 dark:text-gray-500">{{ $mouvement->categorie }}</p>
                                    @endif
                                </td>
                            @endif
                            @if(in_array('tiers', $this->visibleColumns, true))
                                <td class="px-4 py-3 max-w-[240px]">
                                    <div class="flex flex-col">
                                        @if ($mouvement->tiers)
                                            <span class="text-gray-900 dark:text-gray-100 truncate">{{ $mouvement->tiers }}</span>
                                        @endif
                                        @if ($mouvement->source_module)
                                            @php
                                                $url = $mouvement->sourceUrl();
                                                $label = $mouvement->sourceLabel();
                                            @endphp
                                            @if ($url)
                                                <a href="{{ $url }}" class="inline-flex items-center text-xs text-indigo-600 dark:text-indigo-400 hover:underline mt-0.5">
                                                    {!! $mouvement->sourceIcon() !!}
                                                    <span class="ml-1">{{ $label }}</span>
                                                </a>
                                            @else
                                                <span class="inline-flex items-center text-xs text-gray-500 dark:text-gray-400 mt-0.5">
                                                    {!! $mouvement->sourceIcon() !!}
                                                    <span class="ml-1">{{ $label }}</span>
                                                </span>
                                            @endif
                                        @elseif ($mouvement->motif)
                                            <span class="text-xs text-gray-400 dark:text-gray-500 mt-0.5 truncate">{{ $mouvement->motif }}</span>
                                        @endif
                                    </div>
                                </td>
                            @endif
                            @if(in_array('compte', $this->visibleColumns, true))
                                <td class="px-4 py-3 max-w-[220px]">
                                    @if($mouvement->estTransfert())
                                        <p class="text-xs text-gray-700 dark:text-gray-300 truncate" title="{{ $mouvement->compteSourceLabel() }}">{{ $mouvement->compteSourceLabel() }}</p>
                                        <p class="text-[11px] text-blue-600 dark:text-blue-400 truncate" title="{{ $mouvement->compteDestLabel() }}">→ {{ $mouvement->compteDestLabel() }}</p>
                                    @else
                                        <p class="text-xs text-gray-700 dark:text-gray-300 truncate" title="{{ $mouvement->compteSourceLabel() }}">{{ $mouvement->compteSourceLabel() }}</p>
                                    @endif
                                </td>
                            @endif
                            @if(in_array('projet', $this->visibleColumns, true))
                                <td class="px-4 py-3 max-w-[160px]">
                                    @if($mouvement->projet)
                                        <a href="{{ $mouvement->projetUrl() }}" class="text-xs text-indigo-600 dark:text-indigo-400 hover:underline">{{ $mouvement->projet->intitule }}</a>
                                    @else
                                        <span class="text-xs text-gray-400 dark:text-gray-500">—</span>
                                    @endif
                                </td>
                            @endif
                            @if(in_array('montant', $this->visibleColumns, true))
                                <td class="px-4 py-3 text-right font-mono whitespace-nowrap">
                                    <span class="{{ $mouvement->estDecaissement() ? 'text-red-600 dark:text-red-400' : ($mouvement->estEncaissement() ? 'text-green-600 dark:text-green-400' : 'text-blue-600 dark:text-blue-400') }} font-medium">
                                        {{ $mouvement->estDecaissement() ? '−' : '+' }} {{ number_format($mouvement->montant, 2) }}
                                    </span>
                                </td>
                            @endif
                            @if(in_array('solde_avant', $this->visibleColumns, true))
                                <td class="px-4 py-3 text-right font-mono text-xs text-gray-500 dark:text-gray-400 whitespace-nowrap">
                                    @if($mouvement->estTransfert())
                                        <span title="Compte destination">{{ number_format($mouvement->solde_avant_dest, 2) }}</span>
                                        <span class="text-gray-300 dark:text-gray-600">/</span>
                                    @endif
                                    {{ number_format($mouvement->solde_avant, 2) }}
                                </td>
                            @endif
                            @if(in_array('solde_apres', $this->visibleColumns, true))
                                <td class="px-4 py-3 text-right font-mono text-xs text-gray-500 dark:text-gray-400 whitespace-nowrap">
                                    @if($mouvement->estTransfert())
                                        <span title="Compte destination">{{ number_format($mouvement->solde_apres_dest, 2) }}</span>
                                        <span class="text-gray-300 dark:text-gray-600">/</span>
                                    @endif
                                    {{ number_format($mouvement->solde_apres, 2) }}
                                </td>
                            @endif
                            @if(in_array('utilisateur', $this->visibleColumns, true))
                                <td class="px-4 py-3 text-xs text-gray-500 dark:text-gray-400 whitespace-nowrap">
                                    @if($mouvement->creePar)
                                        {{ $mouvement->creePar->prenom }} {{ $mouvement->creePar->nom }}
                                    @else
                                        —
                                    @endif
                                </td>
                            @endif
                            @if(in_array('statut', $this->visibleColumns, true))
                                <td class="px-4 py-3">
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $mouvement->statutBadgeColor() }}">
                                        {{ $mouvement->statutLabel() }}
                                    </span>
                                </td>
                            @endif
                            <td class="px-4 py-3 text-right no-print">
                                <div x-data="{ open: false }" class="relative inline-block text-left">
                                    <button @click="open = !open" @click.outside="open = false" class="inline-flex items-center justify-center w-8 h-8 rounded-lg text-gray-500 hover:text-indigo-600 hover:bg-indigo-50 dark:text-gray-400 dark:hover:text-indigo-400 dark:hover:bg-indigo-900/30 transition-colors" title="Actions">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 5v.01M12 12v.01M12 19v.01M12 6a1 1 0 110-2 1 1 0 010 2zm0 7a1 1 0 110-2 1 1 0 010 2zm0 7a1 1 0 110-2 1 1 0 010 2z"/></svg>
                                    </button>
                                    <div x-show="open" x-transition x-cloak class="absolute right-0 z-30 mt-2 w-64 bg-white dark:bg-gray-800 rounded-xl shadow-lg border border-gray-200 dark:border-gray-700 py-1.5 text-sm max-h-[26rem] overflow-y-auto">
                                        <p class="px-3 py-1 text-xs font-semibold text-gray-400 dark:text-gray-500 uppercase tracking-wide">{{ $mouvement->reference_number ?? ('MVT-' . $mouvement->id) }}</p>
                                        <div class="border-t border-gray-100 dark:border-gray-700 my-1"></div>
                                        <button wire:click="voirDetail({{ $mouvement->id }})" class="w-full text-left px-3 py-2 text-gray-700 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-700 flex items-center transition-colors">
                                            <svg class="w-4 h-4 mr-2 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                            Voir
                                        </button>
                                        <button wire:click="$dispatch('openEditMouvement', { id: {{ $mouvement->id }} })" class="w-full text-left px-3 py-2 text-gray-700 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-700 flex items-center transition-colors">
                                            <svg class="w-4 h-4 mr-2 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                            Modifier
                                        </button>
                                        <button wire:click="voirHistorique({{ $mouvement->id }})" class="w-full text-left px-3 py-2 text-gray-700 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-700 flex items-center transition-colors">
                                            <svg class="w-4 h-4 mr-2 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                            Historique complet
                                        </button>
                                        @if($mouvement->sourceUrl())
                                            <a href="{{ $mouvement->sourceUrl() }}" class="w-full text-left px-3 py-2 text-gray-700 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-700 flex items-center transition-colors">
                                                <svg class="w-4 h-4 mr-2 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.828 10.172a4 4 0 010 5.656l-4 4a4 4 0 01-5.656-5.656l1.5-1.5m7.328-7.328l1.5-1.5a4 4 0 115.656 5.656l-4 4a4 4 0 01-5.656 0"/></svg>
                                                Document d'origine
                                            </a>
                                        @endif
                                        <a href="{{ route('tresorerie.mouvements.bulletin', $mouvement->id) }}" class="w-full text-left px-3 py-2 text-gray-700 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-700 flex items-center transition-colors">
                                            <svg class="w-4 h-4 mr-2 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg>
                                            Imprimer le bulletin
                                        </a>
                                        <button wire:click="voirEcritures({{ $mouvement->id }})" class="w-full text-left px-3 py-2 text-gray-700 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-700 flex items-center transition-colors">
                                            <svg class="w-4 h-4 mr-2 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
                                            Écritures comptables
                                        </button>
                                        @if($mouvement->compteUrl())
                                            <a href="{{ $mouvement->compteUrl() }}" class="w-full text-left px-3 py-2 text-gray-700 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-700 flex items-center transition-colors">
                                                <svg class="w-4 h-4 mr-2 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                                                Compte financier
                                            </a>
                                        @endif
                                        @if($mouvement->projetUrl())
                                            <a href="{{ $mouvement->projetUrl() }}" class="w-full text-left px-3 py-2 text-gray-700 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-700 flex items-center transition-colors">
                                                <svg class="w-4 h-4 mr-2 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-6l-2-2H5a2 2 0 00-2 2z"/></svg>
                                                Voir le projet
                                            </a>
                                        @endif
                                        @if($mouvement->attachmentUrl())
                                            <a href="{{ $mouvement->attachmentUrl() }}" target="_blank" class="w-full text-left px-3 py-2 text-gray-700 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-700 flex items-center transition-colors">
                                                <svg class="w-4 h-4 mr-2 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.172 7.586a2 2 0 00-2.828 0l-5.657 5.657a4 4 0 105.657 5.657l5.657-5.657M8.828 16.414l5.657-5.657a2 2 0 012.828 2.828l-5.657 5.657a4 4 0 01-5.657-5.657z"/></svg>
                                                Pièce jointe
                                            </a>
                                        @endif
                                        <div class="border-t border-gray-100 dark:border-gray-700 my-1"></div>
                                        @if($mouvement->statut !== 'valide')
                                            <button wire:click="valider({{ $mouvement->id }})" wire:confirm="Valider ce mouvement ?" class="w-full text-left px-3 py-2 text-green-700 dark:text-green-300 hover:bg-green-50 dark:hover:bg-green-900/20 flex items-center transition-colors">
                                                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                                                Valider
                                            </button>
                                        @endif
                                        <button wire:click="delete({{ $mouvement->id }})" wire:confirm="Êtes-vous sûr de vouloir supprimer ce mouvement ?" class="w-full text-left px-3 py-2 text-red-700 dark:text-red-300 hover:bg-red-50 dark:hover:bg-red-900/20 flex items-center transition-colors">
                                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                            Supprimer
                                        </button>
                                    </div>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="20" class="px-4 py-12 text-center">
                                <svg class="w-12 h-12 mx-auto text-gray-300 dark:text-gray-600 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                                <p class="text-gray-500 dark:text-gray-400 font-medium">Aucun mouvement trouvé</p>
                                <p class="text-gray-400 dark:text-gray-500 text-sm mt-1">Modifiez vos filtres ou créez un nouveau mouvement.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="px-4 py-3 border-t border-gray-200 dark:border-gray-700 flex items-center justify-between flex-wrap gap-2 no-print">
            <p class="text-sm text-gray-500 dark:text-gray-400">
                Affichage de <span class="font-medium text-gray-700 dark:text-gray-300">{{ $mouvements->firstItem() ?? 0 }}</span> à <span class="font-medium text-gray-700 dark:text-gray-300">{{ $mouvements->lastItem() ?? 0 }}</span> sur <span class="font-medium text-gray-700 dark:text-gray-300">{{ $mouvements->total() }}</span> mouvement(s)
            </p>
            <div class="flex items-center space-x-2">
                {{ $mouvements->links() }}
            </div>
        </div>
    </div>

    {{-- ===================== GRAPHIQUES & ANALYSES ===================== --}}
    <div wire:key="charts-{{ $this->chartVersion }}"
         x-data="{ version: @js($this->chartVersion) }"
         x-init="window.initMvtCharts(@js($this->evolutionDonnees), @js($this->repartitionDonnees), @js($this->topCategories))"
         class="space-y-6 no-print">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="text-lg font-bold text-gray-900 dark:text-white">Analyses</h2>
                <p class="text-sm text-gray-500 dark:text-gray-400">Graphiques alimentés par les données filtrées</p>
            </div>
        </div>
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-4">
            <div class="lg:col-span-2 bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 p-5">
                <h3 class="text-base font-semibold text-gray-900 dark:text-white mb-4">Évolution sur 12 mois</h3>
                <div class="relative w-full h-64">
                    <canvas id="mvtEvolutionChart"></canvas>
                </div>
            </div>
            <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 p-5">
                <h3 class="text-base font-semibold text-gray-900 dark:text-white mb-4">
                    {{ $this->selectedType === \App\Domain\Tresorerie\Models\MouvementTresorerie::TYPE_TRANSFER ? 'Flux entre comptes' : 'Répartition par provenance' }}
                </h3>
                <div class="relative w-full h-64">
                    <canvas id="mvtRepartitionChart"></canvas>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-4">
            <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 p-5">
                <h3 class="text-base font-semibold text-gray-900 dark:text-white mb-4">Top catégories / motifs</h3>
                <div class="relative w-full h-64">
                    <canvas id="mvtTopChart"></canvas>
                </div>
            </div>
            <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 p-5">
                <h3 class="text-base font-semibold text-gray-900 dark:text-white mb-4">Résumé</h3>
                <dl class="space-y-4">
                    <div class="flex items-center justify-between">
                        <dt class="text-sm text-gray-500 dark:text-gray-400">Encaissements (12 mois)</dt>
                        <dd class="text-sm font-mono font-semibold text-green-600 dark:text-green-400">{{ usd(array_sum($this->evolutionDonnees['entrees'])) }}</dd>
                    </div>
                    <div class="flex items-center justify-between">
                        <dt class="text-sm text-gray-500 dark:text-gray-400">Décaissements (12 mois)</dt>
                        <dd class="text-sm font-mono font-semibold text-red-600 dark:text-red-400">{{ usd(array_sum($this->evolutionDonnees['sorties'])) }}</dd>
                    </div>
                    <div class="flex items-center justify-between">
                        <dt class="text-sm text-gray-500 dark:text-gray-400">Comptes financiers actifs</dt>
                        <dd class="text-sm font-semibold text-gray-900 dark:text-gray-100">{{ $this->comptes->count() }}</dd>
                    </div>
                    <div class="flex items-center justify-between">
                        <dt class="text-sm text-gray-500 dark:text-gray-400">Mouvements filtrés</dt>
                        <dd class="text-sm font-semibold text-gray-900 dark:text-gray-100">{{ number_format($this->statistiques['nombre']) }}</dd>
                    </div>
                </dl>
            </div>
        </div>
    </div>

    {{-- ===================== MODAL DÉTAIL ===================== --}}
    @if($this->showDetail && $detailMouvement)
        <div class="fixed inset-0 z-50 flex items-start justify-center overflow-y-auto bg-black/40 p-4 backdrop-blur-sm no-print" wire:click.self="fermerDetail">
            <div class="w-full max-w-2xl bg-white dark:bg-gray-800 rounded-2xl shadow-2xl mt-8">
                <div class="flex items-center justify-between p-5 border-b border-gray-200 dark:border-gray-700">
                    <div>
                        <h3 class="text-lg font-bold text-gray-900 dark:text-white">Mouvement {{ $detailMouvement->reference_number ?? ('MVT-' . $detailMouvement->id) }}</h3>
                        <span class="inline-flex items-center mt-1 px-2.5 py-0.5 rounded-full text-xs font-medium {{ $detailMouvement->sourceBadgeColor() }}">{{ $detailMouvement->typeLabel() }}</span>
                    </div>
                    <button wire:click="fermerDetail" class="text-gray-400 hover:text-gray-600 dark:hover:text-gray-200">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>
                <div class="p-5 space-y-4">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div><p class="text-xs text-gray-400 dark:text-gray-500 uppercase">Date</p><p class="text-sm font-medium text-gray-900 dark:text-white mt-0.5">{{ $detailMouvement->date_mouvement?->format('d/m/Y') }}</p></div>
                        <div><p class="text-xs text-gray-400 dark:text-gray-500 uppercase">Montant</p><p class="text-sm font-mono font-bold mt-0.5 {{ $detailMouvement->estDecaissement() ? 'text-red-600 dark:text-red-400' : 'text-green-600 dark:text-green-400' }}">{{ usd((float) $detailMouvement->montant) }}</p></div>
                        <div><p class="text-xs text-gray-400 dark:text-gray-500 uppercase">Compte</p><p class="text-sm font-medium text-gray-900 dark:text-white mt-0.5">{{ $detailMouvement->compteSourceLabel() }}</p></div>
                        @if($detailMouvement->estTransfert())
                            <div><p class="text-xs text-gray-400 dark:text-gray-500 uppercase">Compte destination</p><p class="text-sm font-medium text-gray-900 dark:text-white mt-0.5">{{ $detailMouvement->compteDestLabel() }}</p></div>
                        @endif
                        <div><p class="text-xs text-gray-400 dark:text-gray-500 uppercase">Provenance</p><p class="text-sm font-medium text-gray-900 dark:text-white mt-0.5">{{ $detailMouvement->sourceLabel() }}</p></div>
                        <div><p class="text-xs text-gray-400 dark:text-gray-500 uppercase">Tiers</p><p class="text-sm font-medium text-gray-900 dark:text-white mt-0.5">{{ $detailMouvement->tiers ?? '—' }}</p></div>
                        <div><p class="text-xs text-gray-400 dark:text-gray-500 uppercase">Motif</p><p class="text-sm font-medium text-gray-900 dark:text-white mt-0.5">{{ $detailMouvement->motif ?? '—' }}</p></div>
                        <div><p class="text-xs text-gray-400 dark:text-gray-500 uppercase">Projet</p><p class="text-sm font-medium text-gray-900 dark:text-white mt-0.5">{{ $detailMouvement->projetLabel() }}</p></div>
                        <div><p class="text-xs text-gray-400 dark:text-gray-500 uppercase">Statut</p><p class="text-sm mt-0.5"><span class="inline-flex px-2.5 py-0.5 rounded-full text-xs font-medium {{ $detailMouvement->statutBadgeColor() }}">{{ $detailMouvement->statutLabel() }}</span></p></div>
                        <div><p class="text-xs text-gray-400 dark:text-gray-500 uppercase">Créé par</p><p class="text-sm font-medium text-gray-900 dark:text-white mt-0.5">{{ $detailMouvement->creePar ? ($detailMouvement->creePar->prenom . ' ' . $detailMouvement->creePar->nom) : '—' }}</p></div>
                        <div><p class="text-xs text-gray-400 dark:text-gray-500 uppercase">Mode de paiement</p><p class="text-sm font-medium text-gray-900 dark:text-white mt-0.5">{{ $detailMouvement->payment_method ?? '—' }}</p></div>
                    </div>
                    @if($detailMouvement->remarks)
                        <div class="bg-gray-50 dark:bg-gray-700/50 rounded-lg p-3">
                            <p class="text-xs text-gray-400 dark:text-gray-500 uppercase mb-1">Observations</p>
                            <p class="text-sm text-gray-700 dark:text-gray-300">{{ $detailMouvement->remarks }}</p>
                        </div>
                    @endif
                    <div class="flex items-center justify-end gap-2 pt-2">
                        @if($detailMouvement->sourceUrl())
                            <a href="{{ $detailMouvement->sourceUrl() }}" class="inline-flex items-center px-3 py-1.5 text-xs font-medium text-indigo-600 dark:text-indigo-400 hover:underline">
                                Document d'origine
                            </a>
                        @endif
                        <a href="{{ route('tresorerie.mouvements.bulletin', $detailMouvement->id) }}" class="inline-flex items-center px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-medium rounded-lg transition-colors">
                            Bulletin PDF
                        </a>
                    </div>
                </div>
            </div>
        </div>
    @endif

    {{-- ===================== MODAL HISTORIQUE ===================== --}}
    @if($this->showHistorique && $historiqueMouvement)
        <div class="fixed inset-0 z-50 flex items-start justify-center overflow-y-auto bg-black/40 p-4 backdrop-blur-sm no-print" wire:click.self="fermerHistorique">
            <div class="w-full max-w-3xl bg-white dark:bg-gray-800 rounded-2xl shadow-2xl mt-8">
                <div class="flex items-center justify-between p-5 border-b border-gray-200 dark:border-gray-700">
                    <div>
                        <h3 class="text-lg font-bold text-gray-900 dark:text-white">Historique complet</h3>
                        <p class="text-sm text-gray-500 dark:text-gray-400">{{ $historiqueMouvement->reference_number ?? ('MVT-' . $historiqueMouvement->id) }} · {{ $historiqueMouvement->typeLabel() }}</p>
                    </div>
                    <button wire:click="fermerHistorique" class="text-gray-400 hover:text-gray-600 dark:hover:text-gray-200">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>
                <div class="p-5 space-y-6">
                    {{-- Timeline --}}
                    <div class="relative pl-6 border-l-2 border-indigo-200 dark:border-indigo-900/50 space-y-6">
                        @php $evenements = []; @endphp

                        @php
                            $evenements[] = [
                                'titre' => 'Création du mouvement',
                                'date' => $historiqueMouvement->created_at,
                                'couleur' => 'bg-indigo-500',
                                'icone' => 'plus',
                                'detail' => $historiqueMouvement->creePar ? ('Par ' . $historiqueMouvement->creePar->prenom . ' ' . $historiqueMouvement->creePar->nom) : '',
                                'extra' => $historiqueMouvement->adresse_ip ? ('IP : ' . $historiqueMouvement->adresse_ip) : '',
                            ];
                            if ($historiqueMouvement->updated_at && $historiqueMouvement->updated_at->notEqualTo($historiqueMouvement->created_at)) {
                                $evenements[] = [
                                    'titre' => 'Modification',
                                    'date' => $historiqueMouvement->updated_at,
                                    'couleur' => 'bg-amber-500',
                                    'icone' => 'edit',
                                    'detail' => 'Dernière mise à jour du mouvement',
                                    'extra' => '',
                                ];
                            }
                            $evenements[] = [
                                'titre' => $historiqueMouvement->statut === 'valide' ? 'Validation' : 'En attente de validation',
                                'date' => $historiqueMouvement->statut === 'valide' ? $historiqueMouvement->updated_at : null,
                                'couleur' => $historiqueMouvement->statut === 'valide' ? 'bg-green-500' : 'bg-amber-500',
                                'icone' => 'check',
                                'detail' => $historiqueMouvement->validePar ? ('Par ' . $historiqueMouvement->validePar->prenom . ' ' . $historiqueMouvement->validePar->nom) : 'Statut : ' . $historiqueMouvement->statutLabel(),
                                'extra' => '',
                            ];
                            $ecrituresLiees = $historiqueMouvement->ecrituresLiees();
                            if ($ecrituresLiees->isNotEmpty()) {
                                foreach ($ecrituresLiees as $ecriture) {
                                    $evenements[] = [
                                        'titre' => 'Comptabilisation — ' . ($ecriture->numero_ecriture ?? 'Écriture'),
                                        'date' => $ecriture->date_comptable ?? $ecriture->date_ecriture,
                                        'couleur' => 'bg-blue-500',
                                        'icone' => 'book',
                                        'detail' => $ecriture->libelle . ' · ' . number_format((float) $ecriture->montant_total, 2) . ' USD',
                                        'extra' => 'Statut : ' . $ecriture->statut,
                                    ];
                                }
                            }
                        @endphp

                        @foreach($evenements as $evt)
                            <div class="relative">
                                <span class="absolute -left-6 top-1 w-4 h-4 rounded-full {{ $evt['couleur'] }} ring-4 ring-white dark:ring-gray-800 flex items-center justify-center">
                                    @if($evt['icone'] === 'check')
                                        <svg class="w-2.5 h-2.5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/></svg>
                                    @endif
                                </span>
                                <div>
                                    <p class="text-sm font-semibold text-gray-900 dark:text-white">{{ $evt['titre'] }}</p>
                                    <p class="text-xs text-gray-400 dark:text-gray-500">
                                        @if($evt['date'])
                                            {{ $evt['date'] instanceof \Carbon\CarbonInterface ? $evt['date']->format('d/m/Y H:i') : $evt['date'] }}
                                        @else
                                            —
                                        @endif
                                    </p>
                                    @if($evt['detail'])<p class="text-sm text-gray-600 dark:text-gray-300 mt-0.5">{{ $evt['detail'] }}</p>@endif
                                    @if($evt['extra'])<p class="text-xs text-gray-400 dark:text-gray-500">{{ $evt['extra'] }}</p>@endif
                                </div>
                            </div>
                        @endforeach
                    </div>

                    {{-- Soldes --}}
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div class="bg-gray-50 dark:bg-gray-700/50 rounded-xl p-4">
                            <p class="text-xs text-gray-400 dark:text-gray-500 uppercase mb-2">Compte source</p>
                            <p class="text-sm font-medium text-gray-900 dark:text-white">{{ $historiqueMouvement->compteSourceLabel() }}</p>
                            <div class="flex justify-between mt-2 text-sm">
                                <span class="text-gray-500 dark:text-gray-400">Solde avant</span>
                                <span class="font-mono text-gray-900 dark:text-white">{{ number_format((float) $historiqueMouvement->solde_avant, 2) }}</span>
                            </div>
                            <div class="flex justify-between mt-1 text-sm">
                                <span class="text-gray-500 dark:text-gray-400">Solde après</span>
                                <span class="font-mono font-semibold {{ $historiqueMouvement->estDecaissement() ? 'text-red-600 dark:text-red-400' : 'text-green-600 dark:text-green-400' }}">{{ number_format((float) $historiqueMouvement->solde_apres, 2) }}</span>
                            </div>
                        </div>
                        @if($historiqueMouvement->estTransfert())
                            <div class="bg-blue-50 dark:bg-blue-900/20 rounded-xl p-4">
                                <p class="text-xs text-blue-500 dark:text-blue-400 uppercase mb-2">Compte destination</p>
                                <p class="text-sm font-medium text-gray-900 dark:text-white">{{ $historiqueMouvement->compteDestLabel() }}</p>
                                <div class="flex justify-between mt-2 text-sm">
                                    <span class="text-gray-500 dark:text-gray-400">Solde avant</span>
                                    <span class="font-mono text-gray-900 dark:text-white">{{ number_format((float) $historiqueMouvement->solde_avant_dest, 2) }}</span>
                                </div>
                                <div class="flex justify-between mt-1 text-sm">
                                    <span class="text-gray-500 dark:text-gray-400">Solde après</span>
                                    <span class="font-mono font-semibold text-blue-600 dark:text-blue-400">{{ number_format((float) $historiqueMouvement->solde_apres_dest, 2) }}</span>
                                </div>
                            </div>
                        @else
                            <div class="bg-gray-50 dark:bg-gray-700/50 rounded-xl p-4">
                                <p class="text-xs text-gray-400 dark:text-gray-500 uppercase mb-2">Pièces jointes</p>
                                @if($historiqueMouvement->attachmentUrl())
                                    <a href="{{ $historiqueMouvement->attachmentUrl() }}" target="_blank" class="inline-flex items-center text-sm text-indigo-600 dark:text-indigo-400 hover:underline">
                                        <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.172 7.586a2 2 0 00-2.828 0l-5.657 5.657a4 4 0 105.657 5.657l5.657-5.657M8.828 16.414l5.657-5.657a2 2 0 012.828 2.828l-5.657 5.657a4 4 0 01-5.657-5.657z"/></svg>
                                        Télécharger la pièce jointe
                                    </a>
                                @else
                                    <p class="text-sm text-gray-400 dark:text-gray-500">Aucune pièce jointe</p>
                                @endif
                            </div>
                        @endif
                    </div>

                    {{-- Journal d'audit --}}
                    @if($historiqueMouvement->auditTrails->isNotEmpty())
                        <div>
                            <h4 class="text-sm font-semibold text-gray-900 dark:text-white mb-2">Journal d'audit</h4>
                            <div class="bg-gray-50 dark:bg-gray-700/50 rounded-xl overflow-hidden">
                                <table class="w-full text-xs">
                                    <thead>
                                        <tr class="bg-gray-100 dark:bg-gray-600/50">
                                            <th class="px-3 py-2 text-left text-gray-500 dark:text-gray-300">Action</th>
                                            <th class="px-3 py-2 text-left text-gray-500 dark:text-gray-300">Utilisateur</th>
                                            <th class="px-3 py-2 text-left text-gray-500 dark:text-gray-300">Date</th>
                                            <th class="px-3 py-2 text-left text-gray-500 dark:text-gray-300">IP</th>
                                        </tr>
                                    </thead>
                                    <tbody class="divide-y divide-gray-200 dark:divide-gray-600">
                                        @foreach($historiqueMouvement->auditTrails as $audit)
                                            <tr>
                                                <td class="px-3 py-2">
                                                    <span class="inline-flex px-2 py-0.5 rounded-full text-[10px] font-medium {{ $audit->action === 'DELETE' ? 'bg-red-100 text-red-700 dark:bg-red-900/30 dark:text-red-300' : ($audit->action === 'CREATE' ? 'bg-green-100 text-green-700 dark:bg-green-900/30 dark:text-green-300' : ($audit->action === 'UPDATE' ? 'bg-amber-100 text-amber-700 dark:bg-amber-900/30 dark:text-amber-300' : 'bg-blue-100 text-blue-700 dark:bg-blue-900/30 dark:text-blue-300')) }}">{{ $audit->action }}</span>
                                                </td>
                                                <td class="px-3 py-2 text-gray-600 dark:text-gray-300">{{ $audit->user ? ($audit->user->prenom . ' ' . $audit->user->nom) : '—' }}</td>
                                                <td class="px-3 py-2 text-gray-500 dark:text-gray-400">{{ $audit->created_at ? date('d/m/Y H:i', strtotime($audit->created_at)) : '—' }}</td>
                                                <td class="px-3 py-2 font-mono text-gray-500 dark:text-gray-400">{{ $audit->adresse_ip ?? '—' }}</td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    @endif

    {{-- ===================== MODAL ÉCRITURES COMPTABLES ===================== --}}
    @if($this->showEcritures && $ecrituresMouvement)
        @php $ecritures = $ecrituresMouvement->ecrituresLiees(); @endphp
        <div class="fixed inset-0 z-50 flex items-start justify-center overflow-y-auto bg-black/40 p-4 backdrop-blur-sm no-print" wire:click.self="fermerEcritures">
            <div class="w-full max-w-2xl bg-white dark:bg-gray-800 rounded-2xl shadow-2xl mt-8">
                <div class="flex items-center justify-between p-5 border-b border-gray-200 dark:border-gray-700">
                    <div>
                        <h3 class="text-lg font-bold text-gray-900 dark:text-white">Écritures comptables</h3>
                        <p class="text-sm text-gray-500 dark:text-gray-400">{{ $ecrituresMouvement->reference_number ?? ('MVT-' . $ecrituresMouvement->id) }} · {{ $ecrituresMouvement->typeLabel() }}</p>
                    </div>
                    <button wire:click="fermerEcritures" class="text-gray-400 hover:text-gray-600 dark:hover:text-gray-200">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>
                <div class="p-5 space-y-4">
                    @forelse($ecritures as $ecriture)
                        <div class="bg-gray-50 dark:bg-gray-700/50 rounded-xl overflow-hidden">
                            <div class="flex items-center justify-between px-4 py-3 bg-gray-100 dark:bg-gray-600/50">
                                <div>
                                    <p class="text-sm font-semibold text-gray-900 dark:text-white">{{ $ecriture->numero_ecriture ?? 'Écriture #' . $ecriture->id }}</p>
                                    <p class="text-xs text-gray-500 dark:text-gray-400">{{ $ecriture->libelle }}</p>
                                </div>
                                <div class="text-right">
                                    <span class="inline-flex px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-700 dark:bg-blue-900/30 dark:text-blue-300">{{ $ecriture->statut }}</span>
                                    <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">{{ ($ecriture->date_comptable ?? $ecriture->date_ecriture)?->format('d/m/Y') }}</p>
                                </div>
                            </div>
                            <table class="w-full text-xs">
                                <thead>
                                    <tr class="bg-gray-50 dark:bg-gray-700/30">
                                        <th class="px-4 py-2 text-left text-gray-500 dark:text-gray-300">Compte</th>
                                        <th class="px-4 py-2 text-left text-gray-500 dark:text-gray-300">Libellé</th>
                                        <th class="px-4 py-2 text-right text-gray-500 dark:text-gray-300">Débit</th>
                                        <th class="px-4 py-2 text-right text-gray-500 dark:text-gray-300">Crédit</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-200 dark:divide-gray-600">
                                    @foreach($ecriture->lignes as $ligne)
                                        <tr>
                                            <td class="px-4 py-2 font-mono text-gray-700 dark:text-gray-300">{{ $ligne->compte?->code ?? $ligne->compte_id }}</td>
                                            <td class="px-4 py-2 text-gray-600 dark:text-gray-300">{{ $ligne->libelle }}</td>
                                            <td class="px-4 py-2 text-right font-mono text-gray-700 dark:text-gray-300">{{ $ligne->debit > 0 ? number_format((float) $ligne->debit, 2) : '' }}</td>
                                            <td class="px-4 py-2 text-right font-mono text-gray-700 dark:text-gray-300">{{ $ligne->credit > 0 ? number_format((float) $ligne->credit, 2) : '' }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                                <tfoot>
                                    <tr class="bg-gray-100 dark:bg-gray-600/50 font-semibold">
                                        <td class="px-4 py-2 text-gray-700 dark:text-gray-300" colspan="2">Total</td>
                                        <td class="px-4 py-2 text-right font-mono text-gray-900 dark:text-white">{{ number_format($ecriture->total_debit, 2) }}</td>
                                        <td class="px-4 py-2 text-right font-mono text-gray-900 dark:text-white">{{ number_format($ecriture->total_credit, 2) }}</td>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                    @empty
                        <div class="text-center py-8">
                            <svg class="w-12 h-12 mx-auto text-gray-300 dark:text-gray-600 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
                            <p class="text-gray-500 dark:text-gray-400 font-medium">Aucune écriture comptable liée</p>
                            <p class="text-gray-400 dark:text-gray-500 text-sm mt-1">Ce mouvement n'est pas encore comptabilisé.</p>
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
    @endif

    <div wire:loading wire:target="search, selectedType, selectedStatut, selectedSource, compteFilterId, banqueFilterId, caisseFilterId, projectFilterId, userFilterId, montantMin, montantMax, dateFrom, dateTo, sort, perPage, filter, setType, toggleSelectPage" class="fixed inset-0 bg-black/20 z-40 flex items-center justify-center no-print">
        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-xl p-6 flex items-center space-x-3">
            <svg class="animate-spin h-5 w-5 text-indigo-600" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
            <span class="text-sm font-medium text-gray-700 dark:text-gray-300">Chargement...</span>
        </div>
    </div>

    @livewire('tresorerie.mouvement-tresorerie-form')

    <style>
        @media print {
            .no-print { display: none !important; }
            body { background: white !important; }
            table { width: 100% !important; }
        }
    </style>
</div>

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js" defer></script>
<script>
window._mvtCharts = window._mvtCharts || [];
window.initMvtCharts = function(evolution, repartition, top) {
    if (typeof Chart === 'undefined') {
        return setTimeout(() => window.initMvtCharts && window.initMvtCharts(evolution, repartition, top), 300);
    }
    (window._mvtCharts || []).forEach(c => c.destroy());
    window._mvtCharts = [];

    const isDark = document.documentElement.classList.contains('dark');
    const textColor = isDark ? '#e5e7eb' : '#374151';
    const gridColor = isDark ? '#374151' : '#e5e7eb';

    const c1 = document.getElementById('mvtEvolutionChart');
    const c2 = document.getElementById('mvtRepartitionChart');
    const c3 = document.getElementById('mvtTopChart');

    if (c1) {
        window._mvtCharts.push(new Chart(c1, {
            type: 'line',
            data: {
                labels: evolution.labels,
                datasets: [{
                    label: 'Encaissements',
                    data: evolution.entrees,
                    borderColor: '#10b981',
                    backgroundColor: 'rgba(16,185,129,0.1)',
                    tension: 0.4,
                    fill: true
                }, {
                    label: 'Décaissements',
                    data: evolution.sorties,
                    borderColor: '#ef4444',
                    backgroundColor: 'rgba(239,68,68,0.1)',
                    tension: 0.4,
                    fill: true
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { labels: { color: textColor } } },
                scales: {
                    x: { ticks: { color: textColor }, grid: { color: gridColor } },
                    y: { ticks: { color: textColor, callback: v => (v/1000).toFixed(0)+'k' }, grid: { color: gridColor } }
                }
            }
        }));
    }

    if (c2 && repartition.labels.length) {
        const palette = ['#6366f1', '#f59e0b', '#10b981', '#3b82f6', '#8b5cf6', '#ef4444'];
        window._mvtCharts.push(new Chart(c2, {
            type: 'doughnut',
            data: {
                labels: repartition.labels,
                datasets: [{ data: repartition.data, backgroundColor: palette.slice(0, repartition.labels.length) }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { position: 'bottom', labels: { color: textColor } } }
            }
        }));
    } else if (c2) {
        const empty = c2.getContext('2d');
        empty.font = '14px sans-serif';
        empty.fillStyle = textColor;
        empty.textAlign = 'center';
        empty.fillText('Aucune donnée', c2.width / 2, c2.height / 2);
    }

    if (c3 && top.labels.length) {
        window._mvtCharts.push(new Chart(c3, {
            type: 'bar',
            data: {
                labels: top.labels,
                datasets: [{
                    label: 'Montant (USD)',
                    data: top.data,
                    backgroundColor: 'rgba(99,102,241,0.7)',
                    borderColor: '#6366f1',
                    borderWidth: 1
                }]
            },
            options: {
                indexAxis: 'y',
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { display: false } },
                scales: {
                    x: { ticks: { color: textColor }, grid: { color: gridColor } },
                    y: { ticks: { color: textColor }, grid: { display: false } }
                }
            }
        }));
    }
};
</script>
@endpush
