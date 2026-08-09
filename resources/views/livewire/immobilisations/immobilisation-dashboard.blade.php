<div class="space-y-6">
    <div class="flex items-center justify-between flex-wrap gap-3">
        <div>
            <h1 class="text-2xl font-bold text-gray-900 dark:text-white">Tableau de bord Immobilisations</h1>
            <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">Vue d'ensemble du parc matériel</p>
        </div>
        <div class="flex items-center gap-2">
            <a href="{{ route('immobilisations.liste') }}" class="inline-flex items-center px-4 py-2 bg-white dark:bg-gray-800 border border-gray-300 dark:border-gray-600 text-sm font-medium text-gray-700 dark:text-gray-300 rounded-lg hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors">
                Inventaire
            </a>
            @can('immobilisation.creer')
                <button wire:click="$dispatch('openCreateImmobilisation')" class="inline-flex items-center px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-medium rounded-lg transition-colors">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                    Nouvelle acquisition
                </button>
            @endcan
        </div>
    </div>

    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 p-5">
            <p class="text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wide">Matériels</p>
            <p class="text-2xl font-bold text-gray-900 dark:text-white mt-2">{{ $this->kpis['total'] }}</p>
            <p class="text-xs text-gray-400 dark:text-gray-500 mt-1">{{ $this->kpis['amortis'] }} entièrement amortis</p>
        </div>
        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 p-5">
            <p class="text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wide">Valeur brute</p>
            <p class="text-2xl font-bold text-indigo-600 dark:text-indigo-400 mt-2">{{ usd($this->kpis['valeur_brute']) }}</p>
            <p class="text-xs text-gray-400 dark:text-gray-500 mt-1">coût d'acquisition total</p>
        </div>
        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 p-5">
            <p class="text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wide">Valeur nette (VNC)</p>
            <p class="text-2xl font-bold text-emerald-600 dark:text-emerald-400 mt-2">{{ usd($this->kpis['vnc']) }}</p>
            <p class="text-xs text-gray-400 dark:text-gray-500 mt-1">après {{ usd($this->kpis['cumule']) }} d'amortissements</p>
        </div>
        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 p-5">
            <p class="text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wide">Attention</p>
            <p class="text-2xl font-bold text-amber-600 dark:text-amber-400 mt-2">{{ $this->kpis['en_reparation'] }}</p>
            <p class="text-xs text-gray-400 dark:text-gray-500 mt-1">en réparation · {{ $this->kpis['a_ceder'] }} à céder</p>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 p-6">
            <h3 class="text-sm font-semibold text-gray-900 dark:text-white mb-4">Valeur du parc par catégorie</h3>
            <div class="h-64">
                <canvas id="immobilisationsCategorieChart"></canvas>
            </div>
        </div>
        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 p-6">
            <h3 class="text-sm font-semibold text-gray-900 dark:text-white mb-4">Répartition par statut</h3>
            <div class="h-64">
                <canvas id="immobilisationsStatutChart"></canvas>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 p-6">
            <h3 class="text-sm font-semibold text-gray-900 dark:text-white mb-4">Valeur brute par département</h3>
            <div class="h-64">
                <canvas id="immobilisationsDepartementChart"></canvas>
            </div>
        </div>
        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 p-6">
            <h3 class="text-sm font-semibold text-gray-900 dark:text-white mb-4">Coûts de réparation (12 derniers mois)</h3>
            <div class="h-64">
                <canvas id="immobilisationsReparationsChart"></canvas>
            </div>
        </div>
    </div>

    <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 p-6">
        <h3 class="text-sm font-semibold text-gray-900 dark:text-white mb-4">Évolution des amortissements (12 derniers mois)</h3>
        <div class="h-64">
            <canvas id="immobilisationsEvolutionChart"></canvas>
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
        <a href="{{ route('immobilisations.maintenances') }}" class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 p-5 hover:shadow-md transition-shadow">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-900 dark:text-white">Réparations</p>
                    <p class="text-xs text-gray-400 dark:text-gray-500 mt-1">Coût réel : {{ usd($this->kpis['reparations_cout']) }}</p>
                </div>
                <span class="p-2 bg-amber-100 dark:bg-amber-900/30 rounded-lg">
                    <svg class="w-5 h-5 text-amber-600 dark:text-amber-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z"/></svg>
                </span>
            </div>
        </a>
        <a href="{{ route('immobilisations.cessions') }}" class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 p-5 hover:shadow-md transition-shadow">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-900 dark:text-white">Cessions</p>
                    <p class="text-xs text-gray-400 dark:text-gray-500 mt-1">Validation humaine requise</p>
                </div>
                <span class="p-2 bg-orange-100 dark:bg-orange-900/30 rounded-lg">
                    <svg class="w-5 h-5 text-orange-600 dark:text-orange-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"/></svg>
                </span>
            </div>
        </a>
        <a href="{{ route('immobilisations.amortissements') }}" class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 p-5 hover:shadow-md transition-shadow">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-900 dark:text-white">Amortissements</p>
                    <p class="text-xs text-gray-400 dark:text-gray-500 mt-1">Calendriers automatiques</p>
                </div>
                <span class="p-2 bg-indigo-100 dark:bg-indigo-900/30 rounded-lg">
                    <svg class="w-5 h-5 text-indigo-600 dark:text-indigo-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 12l3-3 3 3 4-4M8 21l4-4 4 4M3 4h18M4 4h16v12a1 1 0 01-1 1H5a1 1 0 01-1-1V4z"/></svg>
                </span>
            </div>
        </a>
    </div>

    <div wire:key="charts-{{ $chartVersion }}"
         x-data="{ version: @js($chartVersion) }"
         x-init="window.initImmobilisationsCharts(@js($this->categorieDonnees), @js($this->statutDonnees), @js($this->evolutionDonnees), @js($this->valeurDepartementDonnees), @js($this->reparationsCoutDonnees))">
    </div>

    @livewire('immobilisations.immobilisation-form')

    <script src="https://cdn.jsdelivr.net/npm/chart.js" defer></script>
    <script>
        window._immobilisationsCharts = window._immobilisationsCharts || [];
        window.initImmobilisationsCharts = function(categories, statuts, evolution, departements, reparations) {
            if (typeof Chart === 'undefined') {
                return setTimeout(() => window.initImmobilisationsCharts && window.initImmobilisationsCharts(categories, statuts, evolution, departements, reparations), 300);
            }
            (window._immobilisationsCharts || []).forEach(c => c.destroy());
            window._immobilisationsCharts = [];

            const isDark = document.documentElement.classList.contains('dark');
            const gridColor = isDark ? 'rgba(255,255,255,0.08)' : 'rgba(0,0,0,0.06)';
            const tickColor = isDark ? '#9ca3af' : '#6b7280';

            const c1 = document.getElementById('immobilisationsCategorieChart');
            if (c1) {
                window._immobilisationsCharts.push(new Chart(c1, {
                    type: 'bar',
                    data: {
                        labels: categories.labels,
                        datasets: [{
                            label: 'Valeur (USD)',
                            data: categories.values,
                            backgroundColor: 'rgba(99, 102, 241, 0.7)',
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

            const c2 = document.getElementById('immobilisationsStatutChart');
            if (c2) {
                const palette = ['#0ea5e9', '#22c55e', '#f59e0b', '#6b7280', '#8b5cf6', '#f97316', '#ef4444', '#9ca3af'];
                window._immobilisationsCharts.push(new Chart(c2, {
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

            const c3 = document.getElementById('immobilisationsEvolutionChart');
            if (c3) {
                window._immobilisationsCharts.push(new Chart(c3, {
                    type: 'line',
                    data: {
                        labels: evolution.labels,
                        datasets: [
                            { label: 'Cumulé', data: evolution.cumules, borderColor: '#6366f1', backgroundColor: 'rgba(99,102,241,0.15)', fill: true, tension: 0.35, pointRadius: 2 },
                            { label: 'Mensualités', data: evolution.mensualites, borderColor: '#10b981', backgroundColor: 'transparent', tension: 0.35, pointRadius: 2 },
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

            const c4 = document.getElementById('immobilisationsDepartementChart');
            if (c4) {
                window._immobilisationsCharts.push(new Chart(c4, {
                    type: 'bar',
                    data: {
                        labels: departements.labels,
                        datasets: [{
                            label: 'Valeur brute (USD)',
                            data: departements.values,
                            backgroundColor: 'rgba(14, 165, 233, 0.7)',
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

            const c5 = document.getElementById('immobilisationsReparationsChart');
            if (c5) {
                window._immobilisationsCharts.push(new Chart(c5, {
                    type: 'bar',
                    data: {
                        labels: reparations.labels,
                        datasets: [{
                            label: 'Coût des réparations (USD)',
                            data: reparations.values,
                            backgroundColor: 'rgba(245, 158, 11, 0.7)',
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
        };
        document.addEventListener('DOMContentLoaded', () => {
            setTimeout(() => window.initImmobilisationsCharts && window.initImmobilisationsCharts(
                @js($this->categorieDonnees), @js($this->statutDonnees), @js($this->evolutionDonnees),
                @js($this->valeurDepartementDonnees), @js($this->reparationsCoutDonnees)
            ), 400);
        });
    </script>
</div>
