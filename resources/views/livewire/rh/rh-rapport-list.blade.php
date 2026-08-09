<div class="space-y-6">
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-900 dark:text-white">Rapports RH</h1>
            <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">Tableau de bord RH consolidé pour l'année {{ now()->year }}</p>
        </div>
        <div class="flex items-center space-x-2">
            <a href="{{ $this->urlExportPdf }}" target="_blank" class="inline-flex items-center px-3 py-2 bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium rounded-lg transition-colors">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h5v-2a3 3 0 00-5.356-1.857M17 17H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 17H2v-2a3 3 0 015.356-1.857M7 17v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                Rapport PDF
            </a>
            <a href="{{ $this->urlExportExcel }}" class="inline-flex items-center px-3 py-2 bg-green-600 hover:bg-green-700 text-white text-sm font-medium rounded-lg transition-colors">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3M3 17V7a2 2 0 012-2h6l2 2h6a2 2 0 012 2v8a2 2 0 01-2 2H5a2 2 0 01-2-2z"/></svg>
                Rapport Excel
            </a>
        </div>
    </div>

    <div class="grid grid-cols-2 lg:grid-cols-5 gap-4">
        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 p-4">
            <p class="text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wide">Effectif</p>
            <p class="text-2xl font-bold font-mono text-gray-900 dark:text-white mt-1">{{ $stats['effectif'] }}</p>
        </div>
        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 p-4">
            <p class="text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wide">Actifs</p>
            <p class="text-2xl font-bold font-mono text-green-600 dark:text-green-400 mt-1">{{ $stats['actifs'] }}</p>
        </div>
        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 p-4">
            <p class="text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wide">En congé</p>
            <p class="text-2xl font-bold font-mono text-yellow-600 dark:text-yellow-400 mt-1">{{ $stats['en_conge'] }}</p>
        </div>
        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 p-4">
            <p class="text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wide">Suspendus</p>
            <p class="text-2xl font-bold font-mono text-orange-600 dark:text-orange-400 mt-1">{{ $stats['suspendus'] }}</p>
        </div>
        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 p-4">
            <p class="text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wide">Sortis</p>
            <p class="text-2xl font-bold font-mono text-red-600 dark:text-red-400 mt-1">{{ $stats['sortis'] }}</p>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 p-5">
            <h3 class="text-sm font-semibold text-gray-700 dark:text-gray-300 mb-4">Effectifs par département</h3>
            <div class="space-y-3">
                @forelse($departements as $departement)
                    <div>
                        <div class="flex items-center justify-between text-sm mb-1">
                            <span class="text-gray-700 dark:text-gray-300 font-medium">{{ $departement->nom }}</span>
                            <span class="text-gray-500 dark:text-gray-400 font-mono">{{ $departement->employes_count }} employés</span>
                        </div>
                        <div class="w-full bg-gray-100 dark:bg-gray-700 rounded-full h-2">
                            <div class="bg-indigo-600 dark:bg-indigo-400 h-2 rounded-full transition-all" style="width: {{ $stats['effectif'] ? round(($departement->employes_count / $stats['effectif']) * 100, 1) : 0 }}%"></div>
                        </div>
                    </div>
                @empty
                    <p class="text-sm text-gray-500 dark:text-gray-400">Aucun département.</p>
                @endforelse
            </div>
        </div>

        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 p-5">
            <h3 class="text-sm font-semibold text-gray-700 dark:text-gray-300 mb-4">Congés de l'année {{ now()->year }}</h3>
            <div class="grid grid-cols-2 gap-4">
                <div class="bg-yellow-50 dark:bg-yellow-900/20 rounded-lg border border-yellow-200 dark:border-yellow-800 p-3">
                    <p class="text-xs text-yellow-600 dark:text-yellow-400">En attente</p>
                    <p class="text-xl font-bold text-yellow-700 dark:text-yellow-300">{{ $stats['conges_en_attente'] }}</p>
                </div>
                <div class="bg-green-50 dark:bg-green-900/20 rounded-lg border border-green-200 dark:border-green-800 p-3">
                    <p class="text-xs text-green-600 dark:text-green-400">Approuvés</p>
                    <p class="text-xl font-bold text-green-700 dark:text-green-300">{{ $stats['conges_approuves'] }}</p>
                </div>
                <div class="bg-red-50 dark:bg-red-900/20 rounded-lg border border-red-200 dark:border-red-800 p-3">
                    <p class="text-xs text-red-600 dark:text-red-400">Refusés</p>
                    <p class="text-xl font-bold text-red-700 dark:text-red-300">{{ $stats['conges_refuses'] }}</p>
                </div>
                <div class="bg-indigo-50 dark:bg-indigo-900/20 rounded-lg border border-indigo-200 dark:border-indigo-800 p-3">
                    <p class="text-xs text-indigo-600 dark:text-indigo-400">Jours approuvés</p>
                    <p class="text-xl font-bold text-indigo-700 dark:text-indigo-300">{{ number_format($stats['conges_jours'], 1, ',', ' ') }}</p>
                </div>
            </div>
            <p class="text-xs text-gray-500 dark:text-gray-400 mt-3">Total de demandes : {{ $stats['conges_total'] }}</p>
        </div>

        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 p-5">
            <h3 class="text-sm font-semibold text-gray-700 dark:text-gray-300 mb-4">Évaluations de l'année</h3>
            <div class="grid grid-cols-2 gap-4">
                <div class="bg-blue-50 dark:bg-blue-900/20 rounded-lg border border-blue-200 dark:border-blue-800 p-3">
                    <p class="text-xs text-blue-600 dark:text-blue-400">Évaluations réalisées</p>
                    <p class="text-xl font-bold text-blue-700 dark:text-blue-300">{{ $stats['evaluations_total'] }}</p>
                </div>
                <div class="bg-purple-50 dark:bg-purple-900/20 rounded-lg border border-purple-200 dark:border-purple-800 p-3">
                    <p class="text-xs text-purple-600 dark:text-purple-400">Note moyenne</p>
                    <p class="text-xl font-bold text-purple-700 dark:text-purple-300">{{ $stats['evaluations_moyenne'] }}</p>
                </div>
            </div>
        </div>

        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 p-5">
            <h3 class="text-sm font-semibold text-gray-700 dark:text-gray-300 mb-4">Indicateurs clés</h3>
            <dl class="space-y-3 text-sm">
                <div class="flex items-center justify-between">
                    <dt class="text-gray-500 dark:text-gray-400">Taux d'actifs</dt>
                    <dd class="font-mono font-semibold text-gray-900 dark:text-gray-100">{{ $stats['effectif'] ? round(($stats['actifs'] / $stats['effectif']) * 100, 1) : 0 }} %</dd>
                </div>
                <div class="flex items-center justify-between">
                    <dt class="text-gray-500 dark:text-gray-400">Demandes de congé en attente de validation</dt>
                    <dd class="font-mono font-semibold text-yellow-600 dark:text-yellow-400">{{ $stats['conges_en_attente'] }}</dd>
                </div>
                <div class="flex items-center justify-between">
                    <dt class="text-gray-500 dark:text-gray-400">Jours de congé approuvés / employé</dt>
                    <dd class="font-mono font-semibold text-gray-900 dark:text-gray-100">{{ $stats['actifs'] ? number_format($stats['conges_jours'] / $stats['actifs'], 1, ',', ' ') : 0 }}</dd>
                </div>
                <div class="flex items-center justify-between">
                    <dt class="text-gray-500 dark:text-gray-400">Note moyenne aux évaluations / 5</dt>
                    <dd class="font-mono font-semibold text-gray-900 dark:text-gray-100">{{ number_format($stats['evaluations_moyenne'], 2, ',', ' ') }}</dd>
                </div>
            </dl>
        </div>
    </div>
</div>
