<div class="space-y-6">
    <div class="flex items-center justify-between flex-wrap gap-3">
        <div>
            <h1 class="text-2xl font-bold text-gray-900 dark:text-white">Tableau de bord Audit</h1>
            <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">Vue d'ensemble des missions et anomalies</p>
        </div>
        <div class="flex items-center gap-2">
            <a href="{{ route('audit.missions') }}" wire:navigate class="inline-flex items-center px-4 py-2 bg-white dark:bg-gray-800 border border-gray-300 dark:border-gray-600 text-sm font-medium text-gray-700 dark:text-gray-300 rounded-lg hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors">
                Missions
            </a>
            <a href="{{ route('audit.anomalies') }}" wire:navigate class="inline-flex items-center px-4 py-2 bg-white dark:bg-gray-800 border border-gray-300 dark:border-gray-600 text-sm font-medium text-gray-700 dark:text-gray-300 rounded-lg hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors">
                Anomalies
            </a>
            @can('audit.mission.creer')
                <a href="{{ route('audit.missions') }}" wire:navigate class="inline-flex items-center px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-medium rounded-lg transition-colors">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                    Nouvelle mission
                </a>
            @endcan
        </div>
    </div>

    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 p-5">
            <p class="text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wide">Missions</p>
            <p class="text-2xl font-bold text-gray-900 dark:text-white mt-2">{{ $this->kpis['missions'] }}</p>
            <p class="text-xs text-gray-400 dark:text-gray-500 mt-1">{{ $this->kpis['missions_en_cours'] }} en cours · {{ $this->kpis['missions_terminees'] }} terminées</p>
        </div>
        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 p-5">
            <p class="text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wide">Contrôles</p>
            <p class="text-2xl font-bold text-indigo-600 dark:text-indigo-400 mt-2">{{ $this->kpis['controles'] }}</p>
            <p class="text-xs text-gray-400 dark:text-gray-500 mt-1">points de contrôle effectués</p>
        </div>
        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 p-5">
            <p class="text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wide">Anomalies ouvertes</p>
            <p class="text-2xl font-bold text-amber-600 dark:text-amber-400 mt-2">{{ $this->kpis['anomalies_ouvertes'] }}</p>
            <p class="text-xs text-gray-400 dark:text-gray-500 mt-1">{{ $this->kpis['anomalies_critiques'] }} critiques</p>
        </div>
        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 p-5">
            <p class="text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wide">Recommandations</p>
            <p class="text-2xl font-bold text-emerald-600 dark:text-emerald-400 mt-2">{{ $this->kpis['recommandations_attente'] }}</p>
            <p class="text-xs text-gray-400 dark:text-gray-500 mt-1">à suivre · {{ $this->kpis['risques'] }} risques identifiés</p>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 p-6">
            <h3 class="text-sm font-semibold text-gray-900 dark:text-white mb-4">Missions par statut</h3>
            <div class="h-64">
                <canvas id="auditMissionStatutChart"></canvas>
            </div>
        </div>
        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 p-6">
            <h3 class="text-sm font-semibold text-gray-900 dark:text-white mb-4">Anomalies par gravité</h3>
            <div class="h-64">
                <canvas id="auditAnomalieGraviteChart"></canvas>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 p-6">
            <h3 class="text-sm font-semibold text-gray-900 dark:text-white mb-4">Anomalies par statut</h3>
            <div class="h-64">
                <canvas id="auditAnomalieStatutChart"></canvas>
            </div>
        </div>
        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 p-6">
            <h3 class="text-sm font-semibold text-gray-900 dark:text-white mb-4">Recommandations par statut</h3>
            <div class="h-64">
                <canvas id="auditRecommandationStatutChart"></canvas>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
        <a href="{{ route('audit.controles') }}" wire:navigate class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 p-5 hover:shadow-md transition-shadow">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-900 dark:text-white">Contrôles</p>
                    <p class="text-xs text-gray-400 dark:text-gray-500 mt-1">Points de contrôle des missions</p>
                </div>
                <span class="p-2 bg-indigo-100 dark:bg-indigo-900/30 rounded-lg">
                    <svg class="w-5 h-5 text-indigo-600 dark:text-indigo-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                </span>
            </div>
        </a>
        <a href="{{ route('audit.anomalies') }}" wire:navigate class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 p-5 hover:shadow-md transition-shadow">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-900 dark:text-white">Anomalies</p>
                    <p class="text-xs text-gray-400 dark:text-gray-500 mt-1">Détections et suivi</p>
                </div>
                <span class="p-2 bg-amber-100 dark:bg-amber-900/30 rounded-lg">
                    <svg class="w-5 h-5 text-amber-600 dark:text-amber-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                </span>
            </div>
        </a>
        <a href="{{ route('audit.recommandations') }}" wire:navigate class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 p-5 hover:shadow-md transition-shadow">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-900 dark:text-white">Recommandations</p>
                    <p class="text-xs text-gray-400 dark:text-gray-500 mt-1">Plans d'action correctifs</p>
                </div>
                <span class="p-2 bg-emerald-100 dark:bg-emerald-900/30 rounded-lg">
                    <svg class="w-5 h-5 text-emerald-600 dark:text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/></svg>
                </span>
            </div>
        </a>
    </div>

    <div wire:key="charts-{{ $chartVersion }}"
         x-data="{ version: @js($chartVersion) }"
         x-init="window.initAuditCharts(@js($this->missionStatutDonnees), @js($this->anomalieGraviteDonnees), @js($this->anomalieStatutDonnees), @js($this->recommandationStatutDonnees))">
    </div>

    <script src="https://cdn.jsdelivr.net/npm/chart.js" defer></script>
    <script>
        window._auditCharts = window._auditCharts || [];
        window.initAuditCharts = function(missions, gravites, anomalies, recommandations) {
            if (typeof Chart === 'undefined') {
                return setTimeout(() => window.initAuditCharts && window.initAuditCharts(missions, gravites, anomalies, recommandations), 300);
            }
            (window._auditCharts || []).forEach(c => c.destroy());
            window._auditCharts = [];

            const isDark = document.documentElement.classList.contains('dark');
            const gridColor = isDark ? 'rgba(255,255,255,0.08)' : 'rgba(0,0,0,0.06)';
            const tickColor = isDark ? '#9ca3af' : '#6b7280';
            const palette = ['#0ea5e9', '#22c55e', '#f59e0b', '#6b7280', '#8b5cf6', '#f97316', '#ef4444', '#9ca3af'];

            const c1 = document.getElementById('auditMissionStatutChart');
            if (c1) {
                window._auditCharts.push(new Chart(c1, {
                    type: 'doughnut',
                    data: {
                        labels: missions.labels,
                        datasets: [{ data: missions.values, backgroundColor: missions.labels.map((_, i) => palette[i % palette.length]) }],
                    },
                    options: {
                        responsive: true, maintainAspectRatio: false,
                        plugins: { legend: { position: 'bottom', labels: { color: tickColor, boxWidth: 12 } } },
                    },
                }));
            }

            const c2 = document.getElementById('auditAnomalieGraviteChart');
            if (c2) {
                window._auditCharts.push(new Chart(c2, {
                    type: 'doughnut',
                    data: {
                        labels: gravites.labels,
                        datasets: [{ data: gravites.values, backgroundColor: gravites.labels.map((_, i) => palette[i % palette.length]) }],
                    },
                    options: {
                        responsive: true, maintainAspectRatio: false,
                        plugins: { legend: { position: 'bottom', labels: { color: tickColor, boxWidth: 12 } } },
                    },
                }));
            }

            const c3 = document.getElementById('auditAnomalieStatutChart');
            if (c3) {
                window._auditCharts.push(new Chart(c3, {
                    type: 'bar',
                    data: {
                        labels: anomalies.labels,
                        datasets: [{
                            label: 'Anomalies',
                            data: anomalies.values,
                            backgroundColor: 'rgba(245, 158, 11, 0.7)',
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

            const c4 = document.getElementById('auditRecommandationStatutChart');
            if (c4) {
                window._auditCharts.push(new Chart(c4, {
                    type: 'bar',
                    data: {
                        labels: recommandations.labels,
                        datasets: [{
                            label: 'Recommandations',
                            data: recommandations.values,
                            backgroundColor: 'rgba(16, 185, 129, 0.7)',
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
        };
        document.addEventListener('DOMContentLoaded', () => {
            setTimeout(() => window.initAuditCharts && window.initAuditCharts(
                @js($this->missionStatutDonnees), @js($this->anomalieGraviteDonnees), @js($this->anomalieStatutDonnees), @js($this->recommandationStatutDonnees)
            ), 400);
        });
    </script>
</div>
