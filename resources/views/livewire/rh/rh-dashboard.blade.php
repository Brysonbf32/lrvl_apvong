<div class="space-y-6">
    <div class="flex items-center justify-between flex-wrap gap-3">
        <div>
            <h1 class="text-2xl font-bold text-gray-900 dark:text-white">Tableau de bord Ressources Humaines</h1>
            <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">Vue d'ensemble de l'effectif</p>
        </div>
        <div class="flex items-center gap-2">
            <a href="{{ route('rh.employes') }}" wire:navigate class="inline-flex items-center px-4 py-2 bg-white dark:bg-gray-800 border border-gray-300 dark:border-gray-600 text-sm font-medium text-gray-700 dark:text-gray-300 rounded-lg hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors">
                Employés
            </a>
            <a href="{{ route('rh.departements') }}" wire:navigate class="inline-flex items-center px-4 py-2 bg-white dark:bg-gray-800 border border-gray-300 dark:border-gray-600 text-sm font-medium text-gray-700 dark:text-gray-300 rounded-lg hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors">
                Départements
            </a>
            @can('rh.employe.creer')
                <a href="{{ route('rh.employes') }}" wire:navigate class="inline-flex items-center px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-medium rounded-lg transition-colors">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                    Nouvel employé
                </a>
            @endcan
        </div>
    </div>

    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 p-5">
            <p class="text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wide">Effectif total</p>
            <p class="text-2xl font-bold text-gray-900 dark:text-white mt-2">{{ $this->kpis['effectif_total'] }}</p>
            <p class="text-xs text-gray-400 dark:text-gray-500 mt-1">{{ $this->kpis['employes_actifs'] }} actifs</p>
        </div>
        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 p-5">
            <p class="text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wide">Départements</p>
            <p class="text-2xl font-bold text-indigo-600 dark:text-indigo-400 mt-2">{{ $this->kpis['departements'] }}</p>
            <p class="text-xs text-gray-400 dark:text-gray-500 mt-1">{{ $this->kpis['postes'] }} postes définis</p>
        </div>
        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 p-5">
            <p class="text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wide">Contrats actifs</p>
            <p class="text-2xl font-bold text-emerald-600 dark:text-emerald-400 mt-2">{{ $this->kpis['contrats_actifs'] }}</p>
            <p class="text-xs text-gray-400 dark:text-gray-500 mt-1">{{ $this->kpis['en_conge'] }} en congé</p>
        </div>
        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 p-5">
            <p class="text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wide">À traiter</p>
            <p class="text-2xl font-bold text-amber-600 dark:text-amber-400 mt-2">{{ $this->kpis['conges_attente'] }}</p>
            <p class="text-xs text-gray-400 dark:text-gray-500 mt-1">congés en attente · {{ $this->kpis['recrutements_ouverts'] }} recrutements</p>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 p-6">
            <h3 class="text-sm font-semibold text-gray-900 dark:text-white mb-4">Effectif par département</h3>
            <div class="h-64">
                <canvas id="rhDepartementChart"></canvas>
            </div>
        </div>
        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 p-6">
            <h3 class="text-sm font-semibold text-gray-900 dark:text-white mb-4">Répartition par statut</h3>
            <div class="h-64">
                <canvas id="rhStatutChart"></canvas>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 p-6">
            <h3 class="text-sm font-semibold text-gray-900 dark:text-white mb-4">Congés pris par mois</h3>
            <div class="h-64">
                <canvas id="rhCongeChart"></canvas>
            </div>
        </div>
        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 p-6">
            <h3 class="text-sm font-semibold text-gray-900 dark:text-white mb-4">Présences du mois</h3>
            <div class="h-64">
                <canvas id="rhPresenceChart"></canvas>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
        <a href="{{ route('rh.conges') }}" wire:navigate class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 p-5 hover:shadow-md transition-shadow">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-900 dark:text-white">Congés</p>
                    <p class="text-xs text-gray-400 dark:text-gray-500 mt-1">Demandes et soldes</p>
                </div>
                <span class="p-2 bg-purple-100 dark:bg-purple-900/30 rounded-lg">
                    <svg class="w-5 h-5 text-purple-600 dark:text-purple-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                </span>
            </div>
        </a>
        <a href="{{ route('rh.presences') }}" wire:navigate class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 p-5 hover:shadow-md transition-shadow">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-900 dark:text-white">Présences</p>
                    <p class="text-xs text-gray-400 dark:text-gray-500 mt-1">Pointage quotidien</p>
                </div>
                <span class="p-2 bg-emerald-100 dark:bg-emerald-900/30 rounded-lg">
                    <svg class="w-5 h-5 text-emerald-600 dark:text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/></svg>
                </span>
            </div>
        </a>
        <a href="{{ route('rh.evaluations') }}" wire:navigate class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 p-5 hover:shadow-md transition-shadow">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-900 dark:text-white">Évaluations</p>
                    <p class="text-xs text-gray-400 dark:text-gray-500 mt-1">Performance des équipes</p>
                </div>
                <span class="p-2 bg-orange-100 dark:bg-orange-900/30 rounded-lg">
                    <svg class="w-5 h-5 text-orange-600 dark:text-orange-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.196-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"/></svg>
                </span>
            </div>
        </a>
    </div>

    <div wire:key="charts-{{ $chartVersion }}"
         x-data="{ version: @js($chartVersion) }"
         x-init="window.initRhCharts(@js($this->effectifDepartementDonnees), @js($this->effectifStatutDonnees), @js($this->congeDonnees), @js($this->presenceDonnees))">
    </div>

    <script src="https://cdn.jsdelivr.net/npm/chart.js" defer></script>
    <script>
        window._rhCharts = window._rhCharts || [];
        window.initRhCharts = function(departements, statuts, conges, presences) {
            if (typeof Chart === 'undefined') {
                return setTimeout(() => window.initRhCharts && window.initRhCharts(departements, statuts, conges, presences), 300);
            }
            (window._rhCharts || []).forEach(c => c.destroy());
            window._rhCharts = [];

            const isDark = document.documentElement.classList.contains('dark');
            const gridColor = isDark ? 'rgba(255,255,255,0.08)' : 'rgba(0,0,0,0.06)';
            const tickColor = isDark ? '#9ca3af' : '#6b7280';

            const c1 = document.getElementById('rhDepartementChart');
            if (c1) {
                window._rhCharts.push(new Chart(c1, {
                    type: 'bar',
                    data: {
                        labels: departements.labels,
                        datasets: [{
                            label: 'Employés',
                            data: departements.values,
                            backgroundColor: 'rgba(99, 102, 241, 0.7)',
                            borderRadius: 6,
                        }],
                    },
                    options: {
                        responsive: true, maintainAspectRatio: false,
                        plugins: { legend: { display: false } },
                        scales: {
                            x: { ticks: { color: tickColor }, grid: { display: false } },
                            y: { ticks: { color: tickColor, precision: 0 }, grid: { color: gridColor } },
                        },
                    },
                }));
            }

            const c2 = document.getElementById('rhStatutChart');
            if (c2) {
                const palette = ['#22c55e', '#f59e0b', '#f97316', '#ef4444'];
                window._rhCharts.push(new Chart(c2, {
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

            const c3 = document.getElementById('rhCongeChart');
            if (c3) {
                window._rhCharts.push(new Chart(c3, {
                    type: 'bar',
                    data: {
                        labels: conges.labels,
                        datasets: [{
                            label: 'Jours de congé',
                            data: conges.values,
                            backgroundColor: 'rgba(139, 92, 246, 0.7)',
                            borderRadius: 6,
                        }],
                    },
                    options: {
                        responsive: true, maintainAspectRatio: false,
                        plugins: { legend: { display: false } },
                        scales: {
                            x: { ticks: { color: tickColor }, grid: { display: false } },
                            y: { ticks: { color: tickColor }, grid: { color: gridColor } },
                        },
                    },
                }));
            }

            const c4 = document.getElementById('rhPresenceChart');
            if (c4) {
                const palette = ['#22c55e', '#ef4444', '#f59e0b', '#3b82f6', '#8b5cf6'];
                window._rhCharts.push(new Chart(c4, {
                    type: 'doughnut',
                    data: {
                        labels: presences.labels,
                        datasets: [{ data: presences.values, backgroundColor: presences.labels.map((_, i) => palette[i % palette.length]) }],
                    },
                    options: {
                        responsive: true, maintainAspectRatio: false,
                        plugins: { legend: { position: 'bottom', labels: { color: tickColor, boxWidth: 12 } } },
                    },
                }));
            }
        };
        document.addEventListener('DOMContentLoaded', () => {
            setTimeout(() => window.initRhCharts && window.initRhCharts(
                @js($this->effectifDepartementDonnees), @js($this->effectifStatutDonnees), @js($this->congeDonnees), @js($this->presenceDonnees)
            ), 400);
        });
    </script>
</div>
