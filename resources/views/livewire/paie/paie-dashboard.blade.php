<div class="space-y-6">
    <div class="flex items-center justify-between flex-wrap gap-3">
        <div>
            <h1 class="text-2xl font-bold text-gray-900 dark:text-white">Tableau de bord Paie</h1>
            <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">Vue d'ensemble de la masse salariale et des paiements</p>
        </div>
        <div class="flex items-center gap-2">
            <a href="{{ route('paie.bulletins') }}" class="inline-flex items-center px-4 py-2 bg-white dark:bg-gray-800 border border-gray-300 dark:border-gray-600 text-sm font-medium text-gray-700 dark:text-gray-300 rounded-lg hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors">
                Bulletins &amp; Paiements
            </a>
            <button wire:click="$dispatch('openCreateBulletinPaie')" class="inline-flex items-center px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-medium rounded-lg transition-colors">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                Nouveau bulletin
            </button>
        </div>
    </div>

    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 p-5">
            <p class="text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wide">Masse salariale (mois)</p>
            <p class="text-2xl font-bold text-indigo-600 dark:text-indigo-400 mt-2">{{ usd($this->kpis['masse_mensuelle']) }}</p>
            <p class="text-xs text-gray-400 dark:text-gray-500 mt-1">période {{ now()->format('m/Y') }}</p>
        </div>
        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 p-5">
            <p class="text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wide">Net versé (mois)</p>
            <p class="text-2xl font-bold text-emerald-600 dark:text-emerald-400 mt-2">{{ usd($this->kpis['net_mensuel']) }}</p>
            <p class="text-xs text-gray-400 dark:text-gray-500 mt-1">après cotisations et retenues</p>
        </div>
        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 p-5">
            <p class="text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wide">Effectifs (mois)</p>
            <p class="text-2xl font-bold text-gray-900 dark:text-white mt-2">{{ $this->kpis['effectifs'] }}</p>
            <p class="text-xs text-gray-400 dark:text-gray-500 mt-1">bulletins établis</p>
        </div>
        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 p-5">
            <p class="text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wide">En attente de paiement</p>
            <p class="text-2xl font-bold text-amber-600 dark:text-amber-400 mt-2">{{ $this->kpis['en_attente_paiement'] }}</p>
            <p class="text-xs text-gray-400 dark:text-gray-500 mt-1">non payés ce mois</p>
        </div>
    </div>

    <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 p-6">
        <h3 class="text-sm font-semibold text-gray-900 dark:text-white mb-4">Évolution de la masse salariale (12 derniers mois)</h3>
        <div class="h-64">
            <canvas id="paieEvolutionChart"></canvas>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 p-6">
            <h3 class="text-sm font-semibold text-gray-900 dark:text-white mb-4">Paiements par statut</h3>
            <div class="h-64">
                <canvas id="paieStatutChart"></canvas>
            </div>
        </div>
        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 p-6">
            <h3 class="text-sm font-semibold text-gray-900 dark:text-white mb-4">Paiements par mode</h3>
            <div class="h-64">
                <canvas id="paieModeChart"></canvas>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
        <a href="{{ route('paie.bulletins') }}" class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 p-5 hover:shadow-md transition-shadow">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-900 dark:text-white">Bulletins &amp; Paiements</p>
                    <p class="text-xs text-gray-400 dark:text-gray-500 mt-1">Éditer, valider et payer</p>
                </div>
                <span class="p-2 bg-indigo-100 dark:bg-indigo-900/30 rounded-lg">
                    <svg class="w-5 h-5 text-indigo-600 dark:text-indigo-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                </span>
            </div>
        </a>
        <a href="{{ route('paie.primes') }}" class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 p-5 hover:shadow-md transition-shadow">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-900 dark:text-white">Primes</p>
                    <p class="text-xs text-gray-400 dark:text-gray-500 mt-1">Gestion des primes du personnel</p>
                </div>
                <span class="p-2 bg-green-100 dark:bg-green-900/30 rounded-lg">
                    <svg class="w-5 h-5 text-green-600 dark:text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </span>
            </div>
        </a>
        <a href="{{ route('paie.clotures') }}" class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 p-5 hover:shadow-md transition-shadow">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-900 dark:text-white">Clôtures</p>
                    <p class="text-xs text-gray-400 dark:text-gray-500 mt-1">Périodes clôturées / ouvertes</p>
                </div>
                <span class="p-2 bg-orange-100 dark:bg-orange-900/30 rounded-lg">
                    <svg class="w-5 h-5 text-orange-600 dark:text-orange-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"/></svg>
                </span>
            </div>
        </a>
    </div>

    <div wire:key="charts-{{ $chartVersion }}"
         x-data="{ version: @js($chartVersion) }"
         x-init="window.initPaieCharts(@js($this->evolutionDonnees), @js($this->paiementStatutDonnees), @js($this->paiementModeDonnees))">
    </div>

    @livewire('paie.bulletin-paie-form')

    <script src="https://cdn.jsdelivr.net/npm/chart.js" defer></script>
    <script>
        window._paieCharts = window._paieCharts || [];
        window.initPaieCharts = function(evolution, statuts, modes) {
            if (typeof Chart === 'undefined') {
                return setTimeout(() => window.initPaieCharts && window.initPaieCharts(evolution, statuts, modes), 300);
            }
            (window._paieCharts || []).forEach(c => c.destroy());
            window._paieCharts = [];

            const isDark = document.documentElement.classList.contains('dark');
            const gridColor = isDark ? 'rgba(255,255,255,0.08)' : 'rgba(0,0,0,0.06)';
            const tickColor = isDark ? '#9ca3af' : '#6b7280';

            const c1 = document.getElementById('paieEvolutionChart');
            if (c1) {
                window._paieCharts.push(new Chart(c1, {
                    type: 'bar',
                    data: {
                        labels: evolution.labels,
                        datasets: [
                            { label: 'Salaire brut', data: evolution.bruts, backgroundColor: 'rgba(99, 102, 241, 0.7)', borderRadius: 6 },
                            { label: 'Salaire net', data: evolution.nets, backgroundColor: 'rgba(16, 185, 129, 0.7)', borderRadius: 6 },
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

            const c2 = document.getElementById('paieStatutChart');
            if (c2) {
                const palette = ['#22c55e', '#f59e0b', '#ef4444', '#6b7280', '#8b5cf6'];
                window._paieCharts.push(new Chart(c2, {
                    type: 'doughnut',
                    data: {
                        labels: statuts.labels,
                        datasets: [{ data: statuts.values, backgroundColor: statuts.labels.map((_, i) => palette[i % palette.length]) }],
                    },
                    options: {
                        responsive: true, maintainAspectRatio: false,
                        plugins: { legend: { position: 'bottom', labels: { color: tickColor, boxWidth: 12 } } },
                    },
                }));
            }

            const c3 = document.getElementById('paieModeChart');
            if (c3) {
                const palette = ['#0ea5e9', '#8b5cf6', '#f97316', '#10b981'];
                window._paieCharts.push(new Chart(c3, {
                    type: 'pie',
                    data: {
                        labels: modes.labels,
                        datasets: [{ data: modes.values, backgroundColor: modes.labels.map((_, i) => palette[i % palette.length]) }],
                    },
                    options: {
                        responsive: true, maintainAspectRatio: false,
                        plugins: { legend: { position: 'bottom', labels: { color: tickColor, boxWidth: 12 } } },
                    },
                }));
            }
        };
        document.addEventListener('DOMContentLoaded', () => {
            setTimeout(() => window.initPaieCharts && window.initPaieCharts(
                @js($this->evolutionDonnees), @js($this->paiementStatutDonnees), @js($this->paiementModeDonnees)
            ), 400);
        });
    </script>
</div>
