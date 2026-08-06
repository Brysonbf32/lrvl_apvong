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
                    </div>
                </div>
                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-emerald-100 text-emerald-800 dark:bg-emerald-900/30 dark:text-emerald-300">{{ $caisses->count() }} compte(s)</span>
            </div>
            <div class="px-5 py-4">
                <p class="text-2xl font-bold text-gray-900 dark:text-white font-mono">{{ number_format($soldeCaisses, 2) }}</p>
                <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">Solde cumulé des caisses</p>
            </div>
            <div class="px-5 pb-5">
                <a href="{{ route('tresorerie.comptes.liste', ['type' => 'caisses']) }}" class="group flex items-center justify-center gap-3 w-full px-6 py-3.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-semibold shadow-md hover:shadow-lg transition-all duration-200 hover:scale-[1.02] active:scale-[0.98]">
                    <svg class="w-5 h-5 transition-transform duration-200 group-hover:-translate-y-0.5 group-hover:scale-110" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 18.75a60.07 60.07 0 0115.797 2.101c.727.198 1.453-.342 1.453-1.096V18.75M3.75 4.5v.75A.75.75 0 013 6h-.75m0 0v-.375c0-.621.504-1.125 1.125-1.125H20.25M2.25 6v9m18-10.5v.75c0 .414.336.75.75.75h.75m-1.5-1.5h.375c.621 0 1.125.504 1.125 1.125v9.75c0 .621-.504 1.125-1.125 1.125h-.375m1.5-1.5H21a.75.75 0 00-.75.75v.75m0 0H3.75m0 0h-.375a1.125 1.125 0 01-1.125-1.125V15m1.5 1.5v-.75A.75.75 0 003 15h-.75M15 10.5a3 3 0 11-6 0 3 3 0 016 0zm3 0h.008v.008H18V10.5zm-12 0h.008v.008H6V10.5z"/></svg>
                    Voir les caisses
                    <svg class="w-4 h-4 transition-transform duration-200 group-hover:translate-x-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
                </a>
            </div>
        </div>

        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 overflow-hidden">
            <div class="px-5 py-4 border-b border-gray-200 dark:border-gray-700 flex items-center justify-between">
                <div class="flex items-center gap-3">
                    <span class="flex items-center justify-center w-10 h-10 rounded-full bg-blue-100 dark:bg-blue-900/30 text-xl">🏦</span>
                    <div>
                        <h2 class="text-sm font-semibold text-gray-700 dark:text-gray-300">Banques</h2>
                    </div>
                </div>
                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800 dark:bg-blue-900/30 dark:text-blue-300">{{ $banques->count() }} compte(s)</span>
            </div>
            <div class="px-5 py-4">
                <p class="text-2xl font-bold text-gray-900 dark:text-white font-mono">{{ number_format($soldeBanques, 2) }}</p>
                <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">Solde cumulé des banques</p>
            </div>
            <div class="px-5 pb-5">
                <a href="{{ route('tresorerie.comptes.liste', ['type' => 'banques']) }}" class="group flex items-center justify-center gap-3 w-full px-6 py-3.5 rounded-xl bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold shadow-md hover:shadow-lg transition-all duration-200 hover:scale-[1.02] active:scale-[0.98]">
                    <svg class="w-5 h-5 transition-transform duration-200 group-hover:-translate-y-0.5 group-hover:scale-110" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 21v-8.25M15.75 21v-8.25M8.25 21v-8.25M3 9l9-6 9 6m-1.5 12V10.332A48.36 48.36 0 0012 9.75c-2.551 0-5.056.2-7.5.582V21M3 21h18M12 6.75h.008v.008H12V6.75z"/></svg>
                    Voir les banques
                    <svg class="w-4 h-4 transition-transform duration-200 group-hover:translate-x-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
                </a>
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
