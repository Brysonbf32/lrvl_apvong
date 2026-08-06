<div class="space-y-6">
    <div class="flex items-center justify-between flex-wrap gap-3">
        <div>
            <h1 class="text-2xl font-bold text-gray-900 dark:text-white">Trésorerie</h1>
            <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">Vue d'ensemble des caisses et banques</p>
        </div>
        <div class="flex items-center gap-3">
            <select wire:model.live="periode" class="rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100 px-3 py-2 text-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                <option value="7">7 derniers jours</option>
                <option value="30">30 derniers jours</option>
                <option value="90">90 derniers jours</option>
            </select>
            <a href="{{ route('tresorerie.comptes.liste') }}" class="inline-flex items-center px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-medium rounded-lg transition-colors shadow-sm hover:shadow">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/></svg>
                Gérer les comptes
            </a>
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 overflow-hidden">
            <div class="px-5 py-4 border-b border-gray-200 dark:border-gray-700 flex items-center justify-between">
                <div class="flex items-center gap-3">
                    <span class="flex items-center justify-center w-10 h-10 rounded-full bg-emerald-100 dark:bg-emerald-900/30 text-xl">💵</span>
                    <div>
                        <h2 class="text-sm font-semibold text-gray-700 dark:text-gray-300">Caisses</h2>
                        <p class="text-xs text-gray-400 dark:text-gray-500">{{ $caisses->count() }} compte(s)</p>
                    </div>
                </div>
                <a href="{{ route('tresorerie.comptes.liste') }}" class="text-xs font-medium text-indigo-600 dark:text-indigo-400 hover:text-indigo-700 dark:hover:text-indigo-300">Voir →</a>
            </div>
            <div class="px-5 py-4">
                <p class="text-2xl font-bold text-gray-900 dark:text-white font-mono">{{ number_format($soldeCaisses, 2) }}</p>
                <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">Solde cumulé des caisses</p>
                <div class="mt-4 space-y-2">
                    @forelse($caisses as $caisse)
                        <a href="{{ route('tresorerie.comptes.show', $caisse->id) }}" class="flex items-center justify-between px-3 py-2 rounded-lg hover:bg-gray-50 dark:hover:bg-gray-700/30 transition-colors group">
                            <span class="text-sm text-gray-700 dark:text-gray-300 group-hover:text-indigo-600 dark:group-hover:text-indigo-400">{{ $caisse->nom }}</span>
                            <span class="text-sm font-mono font-medium text-gray-900 dark:text-gray-100">{{ number_format($caisse->solde_actuel, 2) }}</span>
                        </a>
                    @empty
                        <p class="text-sm text-gray-400 dark:text-gray-500 text-center py-4">Aucune caisse</p>
                    @endforelse
                </div>
            </div>
        </div>

        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 overflow-hidden">
            <div class="px-5 py-4 border-b border-gray-200 dark:border-gray-700 flex items-center justify-between">
                <div class="flex items-center gap-3">
                    <span class="flex items-center justify-center w-10 h-10 rounded-full bg-blue-100 dark:bg-blue-900/30 text-xl">🏦</span>
                    <div>
                        <h2 class="text-sm font-semibold text-gray-700 dark:text-gray-300">Banques</h2>
                        <p class="text-xs text-gray-400 dark:text-gray-500">{{ $banques->count() }} compte(s)</p>
                    </div>
                </div>
                <a href="{{ route('tresorerie.comptes.liste') }}" class="text-xs font-medium text-indigo-600 dark:text-indigo-400 hover:text-indigo-700 dark:hover:text-indigo-300">Voir →</a>
            </div>
            <div class="px-5 py-4">
                <p class="text-2xl font-bold text-gray-900 dark:text-white font-mono">{{ number_format($soldeBanques, 2) }}</p>
                <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">Solde cumulé des banques</p>
                <div class="mt-4 space-y-2">
                    @forelse($banques as $banque)
                        <a href="{{ route('tresorerie.comptes.show', $banque->id) }}" class="flex items-center justify-between px-3 py-2 rounded-lg hover:bg-gray-50 dark:hover:bg-gray-700/30 transition-colors group">
                            <span class="text-sm text-gray-700 dark:text-gray-300 group-hover:text-indigo-600 dark:group-hover:text-indigo-400">{{ $banque->displayName() }}</span>
                            <span class="text-sm font-mono font-medium text-gray-900 dark:text-gray-100">{{ number_format($banque->solde_actuel, 2) }}</span>
                        </a>
                    @empty
                        <p class="text-sm text-gray-400 dark:text-gray-500 text-center py-4">Aucune banque</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 p-5">
            <div class="flex items-center justify-between mb-4">
                <h2 class="text-sm font-semibold text-gray-700 dark:text-gray-300">Flux sur la période</h2>
                <span class="text-xs text-gray-400 dark:text-gray-500">{{ $periode }} jours</span>
            </div>
            <div class="grid grid-cols-2 gap-4">
                <div class="rounded-lg bg-green-50 dark:bg-green-900/20 border border-green-200 dark:border-green-800 p-4">
                    <p class="text-xs font-medium text-green-700 dark:text-green-400">Encaissements</p>
                    <p class="text-xl font-bold text-green-700 dark:text-green-400 font-mono mt-1">+ {{ number_format($encaissementsPeriode, 2) }}</p>
                </div>
                <div class="rounded-lg bg-red-50 dark:bg-red-900/20 border border-red-200 dark:border-red-800 p-4">
                    <p class="text-xs font-medium text-red-700 dark:text-red-400">Décaissements</p>
                    <p class="text-xl font-bold text-red-700 dark:text-red-400 font-mono mt-1">- {{ number_format($decaissementsPeriode, 2) }}</p>
                </div>
            </div>
            <div class="mt-4 pt-4 border-t border-gray-200 dark:border-gray-700">
                <div class="flex items-center justify-between text-sm">
                    <span class="text-gray-500 dark:text-gray-400">Solde net</span>
                    <span class="font-semibold font-mono {{ $encaissementsPeriode - $decaissementsPeriode >= 0 ? 'text-green-600 dark:text-green-400' : 'text-red-600 dark:text-red-400' }}">
                        {{ number_format($encaissementsPeriode - $decaissementsPeriode, 2) }}
                    </span>
                </div>
            </div>
        </div>

        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 overflow-hidden">
            <div class="px-5 py-4 border-b border-gray-200 dark:border-gray-700 flex items-center justify-between">
                <h2 class="text-sm font-semibold text-gray-700 dark:text-gray-300">Derniers mouvements</h2>
                <a href="{{ route('tresorerie.journal') }}" class="text-xs font-medium text-indigo-600 dark:text-indigo-400 hover:text-indigo-700 dark:hover:text-indigo-300">Journal →</a>
            </div>
            <ul class="divide-y divide-gray-200 dark:divide-gray-700">
                @forelse($mouvementsRecents as $mvt)
                    <li class="px-5 py-3 flex items-center justify-between gap-3">
                        <div class="flex items-center gap-3 min-w-0">
                            <span class="flex-shrink-0 w-8 h-8 rounded-full flex items-center justify-center text-sm {{ $mvt->sourceBadgeColor() }}">{{ $mvt->sourceIcon() }}</span>
                            <div class="min-w-0">
                                <p class="text-sm font-medium text-gray-800 dark:text-gray-200 truncate">{{ $mvt->sourceLabel() }}</p>
                                <p class="text-xs text-gray-400 dark:text-gray-500">{{ $mvt->date_mouvement?->format('d/m/Y') }} · {{ $mvt->financialAccount?->displayName() ?? $mvt->source_module }}</p>
                            </div>
                        </div>
                        <span class="text-sm font-mono font-medium {{ $mvt->estEncaissement() ? 'text-green-600 dark:text-green-400' : 'text-red-600 dark:text-red-400' }}">
                            {{ $mvt->estEncaissement() ? '+' : '-' }}{{ number_format($mvt->montant, 2) }}
                        </span>
                    </li>
                @empty
                    <li class="px-5 py-8 text-center text-sm text-gray-400 dark:text-gray-500">Aucun mouvement récent</li>
                @endforelse
            </ul>
        </div>
    </div>
</div>
