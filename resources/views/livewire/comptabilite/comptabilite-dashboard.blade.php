<div class="space-y-6">
    <div class="flex items-center justify-between flex-wrap gap-3">
        <div>
            <h1 class="text-2xl font-bold text-gray-900 dark:text-white">Tableau de bord Comptabilité</h1>
            <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">Vue d'ensemble des écritures et budgets</p>
        </div>
        <div class="flex items-center gap-2">
            <a href="{{ route('comptabilite.ecritures') }}" class="inline-flex items-center px-4 py-2 bg-white dark:bg-gray-800 border border-gray-300 dark:border-gray-600 text-sm font-medium text-gray-700 dark:text-gray-300 rounded-lg hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors">
                Écritures
            </a>
            <a href="{{ route('comptabilite.budgets') }}" class="inline-flex items-center px-4 py-2 bg-white dark:bg-gray-800 border border-gray-300 dark:border-gray-600 text-sm font-medium text-gray-700 dark:text-gray-300 rounded-lg hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors">
                Budgets
            </a>
            @can('compabilite.ecriture.creer')
                <a href="{{ route('comptabilite.ecritures') }}" wire:navigate class="inline-flex items-center px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-medium rounded-lg transition-colors">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                    Nouvelle écriture
                </a>
            @endcan
        </div>
    </div>

    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 p-5">
            <p class="text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wide">Écritures</p>
            <p class="text-2xl font-bold text-gray-900 dark:text-white mt-2">{{ $this->kpis['ecritures'] }}</p>
            <p class="text-xs text-gray-400 dark:text-gray-500 mt-1">{{ $this->kpis['journaux_actifs'] }} journaux actifs</p>
        </div>
        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 p-5">
            <p class="text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wide">Total écritures</p>
            <p class="text-2xl font-bold text-indigo-600 dark:text-indigo-400 mt-2">{{ usd($this->kpis['montant_total']) }}</p>
            <p class="text-xs text-gray-400 dark:text-gray-500 mt-1">cumul des montants saisis</p>
        </div>
        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 p-5">
            <p class="text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wide">Résultat net</p>
            <p class="text-2xl font-bold text-emerald-600 dark:text-emerald-400 mt-2">{{ usd($this->kpis['resultat_net']) }}</p>
            <p class="text-xs text-gray-400 dark:text-gray-500 mt-1">produits {{ usd($this->kpis['total_produits']) }} · charges {{ usd($this->kpis['total_charges']) }}</p>
        </div>
        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 p-5">
            <p class="text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wide">Exercices ouverts</p>
            <p class="text-2xl font-bold text-amber-600 dark:text-amber-400 mt-2">{{ $this->kpis['exercices_ouverts'] }}</p>
            <p class="text-xs text-gray-400 dark:text-gray-500 mt-1">TVA à payer : {{ usd($this->kpis['tva_a_payer']) }}</p>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 p-6">
            <h3 class="text-sm font-semibold text-gray-900 dark:text-white mb-4">Montants par mois (année en cours)</h3>
            <div class="h-64">
                <canvas id="comptabiliteEvolutionChart"></canvas>
            </div>
        </div>
        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 p-6">
            <h3 class="text-sm font-semibold text-gray-900 dark:text-white mb-4">Débits / Crédits par journal</h3>
            <div class="h-64">
                <canvas id="comptabiliteJournalChart"></canvas>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 p-6">
            <h3 class="text-sm font-semibold text-gray-900 dark:text-white mb-4">Budget : prévu vs réalisé par département</h3>
            <div class="h-64">
                <canvas id="comptabiliteBudgetChart"></canvas>
            </div>
        </div>
        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 p-6">
            <h3 class="text-sm font-semibold text-gray-900 dark:text-white mb-4">TVA collectée vs déductible</h3>
            <div class="h-64">
                <canvas id="comptabiliteTvaChart"></canvas>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
        <a href="{{ route('comptabilite.plan-comptable') }}" wire:navigate class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 p-5 hover:shadow-md transition-shadow">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-900 dark:text-white">Plan comptable</p>
                    <p class="text-xs text-gray-400 dark:text-gray-500 mt-1">Comptes de la structure</p>
                </div>
                <span class="p-2 bg-indigo-100 dark:bg-indigo-900/30 rounded-lg">
                    <svg class="w-5 h-5 text-indigo-600 dark:text-indigo-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                </span>
            </div>
        </a>
        <a href="{{ route('comptabilite.balance') }}" wire:navigate class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 p-5 hover:shadow-md transition-shadow">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-900 dark:text-white">Balance</p>
                    <p class="text-xs text-gray-400 dark:text-gray-500 mt-1">États comptables</p>
                </div>
                <span class="p-2 bg-emerald-100 dark:bg-emerald-900/30 rounded-lg">
                    <svg class="w-5 h-5 text-emerald-600 dark:text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
                </span>
            </div>
        </a>
        <a href="{{ route('comptabilite.tva') }}" wire:navigate class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 p-5 hover:shadow-md transition-shadow">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-900 dark:text-white">Déclarations TVA</p>
                    <p class="text-xs text-gray-400 dark:text-gray-500 mt-1">Suivi des déclarations</p>
                </div>
                <span class="p-2 bg-amber-100 dark:bg-amber-900/30 rounded-lg">
                    <svg class="w-5 h-5 text-amber-600 dark:text-amber-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 14h.01M12 14h.01M15 11h.01M12 11h.01M9 11h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z"/></svg>
                </span>
            </div>
        </a>
    </div>

    <div wire:key="charts-{{ $chartVersion }}"
         x-data="{ version: @js($chartVersion) }"
         x-init="window.initComptabiliteCharts(@js($this->evolutionDonnees), @js($this->journalDonnees), @js($this->budgetDonnees), @js($this->tvaDonnees))">
    </div>

    <script src="https://cdn.jsdelivr.net/npm/chart.js" defer></script>
    <script>
        window._comptabiliteCharts = window._comptabiliteCharts || [];
        window.initComptabiliteCharts = function(evolution, journaux, budget, tva) {
            if (typeof Chart === 'undefined') {
                return setTimeout(() => window.initComptabiliteCharts && window.initComptabiliteCharts(evolution, journaux, budget, tva), 300);
            }
            (window._comptabiliteCharts || []).forEach(c => c.destroy());
            window._comptabiliteCharts = [];

            const isDark = document.documentElement.classList.contains('dark');
            const gridColor = isDark ? 'rgba(255,255,255,0.08)' : 'rgba(0,0,0,0.06)';
            const tickColor = isDark ? '#9ca3af' : '#6b7280';

            const c1 = document.getElementById('comptabiliteEvolutionChart');
            if (c1) {
                window._comptabiliteCharts.push(new Chart(c1, {
                    type: 'bar',
                    data: {
                        labels: evolution.labels,
                        datasets: [{
                            label: 'Montant (USD)',
                            data: evolution.values,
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

            const c2 = document.getElementById('comptabiliteJournalChart');
            if (c2) {
                window._comptabiliteCharts.push(new Chart(c2, {
                    type: 'bar',
                    data: {
                        labels: journaux.labels,
                        datasets: [
                            { label: 'Débits', data: journaux.debits, backgroundColor: 'rgba(239, 68, 68, 0.7)', borderRadius: 4 },
                            { label: 'Crédits', data: journaux.credits, backgroundColor: 'rgba(16, 185, 129, 0.7)', borderRadius: 4 },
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

            const c3 = document.getElementById('comptabiliteBudgetChart');
            if (c3) {
                window._comptabiliteCharts.push(new Chart(c3, {
                    type: 'bar',
                    data: {
                        labels: budget.labels,
                        datasets: [
                            { label: 'Prévu', data: budget.prevu, backgroundColor: 'rgba(99, 102, 241, 0.7)', borderRadius: 4 },
                            { label: 'Réalisé', data: budget.realise, backgroundColor: 'rgba(245, 158, 11, 0.7)', borderRadius: 4 },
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

            const c4 = document.getElementById('comptabiliteTvaChart');
            if (c4) {
                window._comptabiliteCharts.push(new Chart(c4, {
                    type: 'line',
                    data: {
                        labels: tva.labels,
                        datasets: [
                            { label: 'Collectée', data: tva.collectee, borderColor: '#0ea5e9', backgroundColor: 'rgba(14,165,233,0.15)', fill: true, tension: 0.35, pointRadius: 2 },
                            { label: 'Déductible', data: tva.deductible, borderColor: '#f59e0b', backgroundColor: 'transparent', tension: 0.35, pointRadius: 2 },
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
        };
        document.addEventListener('DOMContentLoaded', () => {
            setTimeout(() => window.initComptabiliteCharts && window.initComptabiliteCharts(
                @js($this->evolutionDonnees), @js($this->journalDonnees), @js($this->budgetDonnees), @js($this->tvaDonnees)
            ), 400);
        });
    </script>
</div>
