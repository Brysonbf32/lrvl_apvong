<div class="space-y-6">
    <div class="flex items-center justify-between flex-wrap gap-3">
        <div>
            <h1 class="text-2xl font-bold text-gray-900 dark:text-white">Tableau de bord Trésorerie</h1>
            <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">Vue d'ensemble des flux et financements</p>
        </div>
        <div class="flex items-center gap-2">
            <a href="{{ route('tresorerie.mouvements') }}" wire:navigate class="inline-flex items-center px-4 py-2 bg-white dark:bg-gray-800 border border-gray-300 dark:border-gray-600 text-sm font-medium text-gray-700 dark:text-gray-300 rounded-lg hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors">
                Mouvements
            </a>
            <a href="{{ route('tresorerie.financements') }}" wire:navigate class="inline-flex items-center px-4 py-2 bg-white dark:bg-gray-800 border border-gray-300 dark:border-gray-600 text-sm font-medium text-gray-700 dark:text-gray-300 rounded-lg hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors">
                Financements
            </a>
            @can('tresorerie.mouvement.lister')
                <a href="{{ route('tresorerie.mouvements') }}" wire:navigate class="inline-flex items-center px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-medium rounded-lg transition-colors">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                    Nouveau mouvement
                </a>
            @endcan
        </div>
    </div>

    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 p-5">
            <p class="text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wide">Solde disponible</p>
            <p class="text-2xl font-bold text-gray-900 dark:text-white mt-2">{{ usd($this->kpis['solde_disponible']) }}</p>
            <p class="text-xs text-gray-400 dark:text-gray-500 mt-1">banques + caisses</p>
        </div>
        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 p-5">
            <p class="text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wide">Encaissements (mois)</p>
            <p class="text-2xl font-bold text-emerald-600 dark:text-emerald-400 mt-2">{{ usd($this->kpis['encaissements_mois']) }}</p>
            <p class="text-xs text-gray-400 dark:text-gray-500 mt-1">flux entrants validés</p>
        </div>
        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 p-5">
            <p class="text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wide">Décaissements (mois)</p>
            <p class="text-2xl font-bold text-red-600 dark:text-red-400 mt-2">{{ usd($this->kpis['decaissements_mois']) }}</p>
            <p class="text-xs text-gray-400 dark:text-gray-500 mt-1">flux sortants validés</p>
        </div>
        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 p-5">
            <p class="text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wide">Financements actifs</p>
            <p class="text-2xl font-bold text-indigo-600 dark:text-indigo-400 mt-2">{{ $this->kpis['financements_actifs'] }}</p>
            <p class="text-xs text-gray-400 dark:text-gray-500 mt-1">{{ usd($this->kpis['montant_financements']) }} accordés</p>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 p-6">
            <h3 class="text-sm font-semibold text-gray-900 dark:text-white mb-4">Flux mensuels (année en cours)</h3>
            <div class="h-64">
                <canvas id="tresorerieFluxChart"></canvas>
            </div>
        </div>
        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 p-6">
            <h3 class="text-sm font-semibold text-gray-900 dark:text-white mb-4">Solde par compte financier</h3>
            <div class="h-64">
                <canvas id="tresorerieSoldeCompteChart"></canvas>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 p-6">
            <h3 class="text-sm font-semibold text-gray-900 dark:text-white mb-4">Prévisions de trésorerie</h3>
            <div class="h-64">
                <canvas id="tresoreriePrevisionChart"></canvas>
            </div>
        </div>
        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 p-6">
            <h3 class="text-sm font-semibold text-gray-900 dark:text-white mb-4">Demandes de paiement par statut</h3>
            <div class="h-64">
                <canvas id="tresorerieDemandeStatutChart"></canvas>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
        <a href="{{ route('tresorerie.comptes') }}" wire:navigate class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 p-5 hover:shadow-md transition-shadow">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-900 dark:text-white">Comptes financiers</p>
                    <p class="text-xs text-gray-400 dark:text-gray-500 mt-1">Caisses et banques</p>
                </div>
                <span class="p-2 bg-indigo-100 dark:bg-indigo-900/30 rounded-lg">
                    <svg class="w-5 h-5 text-indigo-600 dark:text-indigo-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 6l3 1m0 0l-3 9a5.002 5.002 0 006.001 0M6 7l3 9M6 7l6-2m6 2l3-1m-3 1l-3 9a5.002 5.002 0 006.001 0M18 7l3 9m-3-9l-6-2m0-2v2m0 16V5m0 16H9m3 0h3"/></svg>
                </span>
            </div>
        </a>
        <a href="{{ route('tresorerie.demandes-paiement') }}" wire:navigate class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 p-5 hover:shadow-md transition-shadow">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-900 dark:text-white">Demandes de paiement</p>
                    <p class="text-xs text-gray-400 dark:text-gray-500 mt-1">{{ $this->kpis['demandes_attente'] }} en attente de validation</p>
                </div>
                <span class="p-2 bg-amber-100 dark:bg-amber-900/30 rounded-lg">
                    <svg class="w-5 h-5 text-amber-600 dark:text-amber-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/></svg>
                </span>
            </div>
        </a>
        <a href="{{ route('tresorerie.agr') }}" wire:navigate class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 p-5 hover:shadow-md transition-shadow">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-900 dark:text-white">Activités génératrices</p>
                    <p class="text-xs text-gray-400 dark:text-gray-500 mt-1">Suivi des AGR</p>
                </div>
                <span class="p-2 bg-emerald-100 dark:bg-emerald-900/30 rounded-lg">
                    <svg class="w-5 h-5 text-emerald-600 dark:text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/></svg>
                </span>
            </div>
        </a>
    </div>

    <div wire:key="charts-{{ $chartVersion }}"
         x-data="{ version: @js($chartVersion) }"
         x-init="window.initTresorerieCharts(@js($this->fluxDonnees), @js($this->soldeCompteDonnees), @js($this->previsionDonnees), @js($this->demandeStatutDonnees))">
    </div>

    <script src="https://cdn.jsdelivr.net/npm/chart.js" defer></script>
    <script>
        window._tresorerieCharts = window._tresorerieCharts || [];
        window.initTresorerieCharts = function(flux, comptes, previsions, demandes) {
            if (typeof Chart === 'undefined') {
                return setTimeout(() => window.initTresorerieCharts && window.initTresorerieCharts(flux, comptes, previsions, demandes), 300);
            }
            (window._tresorerieCharts || []).forEach(c => c.destroy());
            window._tresorerieCharts = [];

            const isDark = document.documentElement.classList.contains('dark');
            const gridColor = isDark ? 'rgba(255,255,255,0.08)' : 'rgba(0,0,0,0.06)';
            const tickColor = isDark ? '#9ca3af' : '#6b7280';

            const c1 = document.getElementById('tresorerieFluxChart');
            if (c1) {
                window._tresorerieCharts.push(new Chart(c1, {
                    type: 'bar',
                    data: {
                        labels: flux.labels,
                        datasets: [
                            { label: 'Encaissements', data: flux.encaissements, backgroundColor: 'rgba(16, 185, 129, 0.7)', borderRadius: 4 },
                            { label: 'Décaissements', data: flux.decaissements, backgroundColor: 'rgba(239, 68, 68, 0.7)', borderRadius: 4 },
                        ],
                    },
                    options: {
                        responsive: true, maintainAspectRatio: false,
                        plugins: { legend: { labels: { color: tickColor, boxWidth: 12 } } },
                        scales: {
                            x: { ticks: { color: tickColor }, grid: { display: false } },
                            y: { ticks: { color: tickColor, callback: v => (v/1000).toFixed(0)+'k' }, grid: { color: gridColor } },
                        },
                    },
                }));
            }

            const c2 = document.getElementById('tresorerieSoldeCompteChart');
            if (c2) {
                const palette = ['#6366f1', '#0ea5e9', '#22c55e', '#f59e0b', '#8b5cf6', '#f97316', '#ef4444', '#06b6d4'];
                window._tresorerieCharts.push(new Chart(c2, {
                    type: 'bar',
                    data: {
                        labels: comptes.labels,
                        datasets: [{
                            label: 'Solde (USD)',
                            data: comptes.values,
                            backgroundColor: comptes.labels.map((_, i) => palette[i % palette.length]),
                            borderRadius: 6,
                        }],
                    },
                    options: {
                        responsive: true, maintainAspectRatio: false,
                        plugins: { legend: { display: false } },
                        scales: {
                            x: { ticks: { color: tickColor }, grid: { display: false } },
                            y: { ticks: { color: tickColor, callback: v => (v/1000).toFixed(0)+'k' }, grid: { color: gridColor } },
                        },
                    },
                }));
            }

            const c3 = document.getElementById('tresoreriePrevisionChart');
            if (c3) {
                window._tresorerieCharts.push(new Chart(c3, {
                    type: 'line',
                    data: {
                        labels: previsions.labels,
                        datasets: [
                            { label: 'Prévu', data: previsions.prevu, borderColor: '#6366f1', backgroundColor: 'rgba(99,102,241,0.15)', fill: true, tension: 0.35, pointRadius: 2 },
                            { label: 'Réel', data: previsions.reel, borderColor: '#10b981', backgroundColor: 'transparent', tension: 0.35, pointRadius: 2 },
                        ],
                    },
                    options: {
                        responsive: true, maintainAspectRatio: false,
                        plugins: { legend: { labels: { color: tickColor, boxWidth: 12 } } },
                        scales: {
                            x: { ticks: { color: tickColor }, grid: { display: false } },
                            y: { ticks: { color: tickColor }, grid: { color: gridColor } },
                        },
                    },
                }));
            }

            const c4 = document.getElementById('tresorerieDemandeStatutChart');
            if (c4) {
                const palette = ['#9ca3af', '#f59e0b', '#f97316', '#8b5cf6', '#3b82f6', '#0ea5e9', '#06b6d4', '#22c55e', '#ef4444', '#ef4444', '#ef4444'];
                window._tresorerieCharts.push(new Chart(c4, {
                    type: 'doughnut',
                    data: {
                        labels: demandes.labels,
                        datasets: [{ data: demandes.values, backgroundColor: demandes.labels.map((_, i) => palette[i % palette.length]) }],
                    },
                    options: {
                        responsive: true, maintainAspectRatio: false,
                        plugins: { legend: { position: 'bottom', labels: { color: tickColor, boxWidth: 12 } } },
                    },
                }));
            }
        };
        document.addEventListener('DOMContentLoaded', () => {
            setTimeout(() => window.initTresorerieCharts && window.initTresorerieCharts(
                @js($this->fluxDonnees), @js($this->soldeCompteDonnees), @js($this->previsionDonnees), @js($this->demandeStatutDonnees)
            ), 400);
        });
    </script>
</div>
