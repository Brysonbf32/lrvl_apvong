<div class="space-y-6">
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-900 dark:text-white">Bonjour, {{ $userName }} 👋</h1>
            <p class="text-sm text-gray-500 dark:text-gray-400">{{ now()->locale('fr')->isoFormat('dddd D MMMM YYYY') }}</p>
        </div>
        <div class="flex space-x-2">
            <a href="{{ route('comptabilite.ecritures') }}" wire:navigate class="px-4 py-2 bg-indigo-600 text-white text-sm font-medium rounded-lg hover:bg-indigo-700 transition">Nouvelle Écriture</a>
        </div>
    </div>

    @if ($loaded)
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
            <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 p-5">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-gray-500 dark:text-gray-400">Solde Banque</p>
                        <p class="text-xl font-bold text-gray-900 dark:text-white">{{ usd($soldeBanque) }}</p>
                    </div>
                    <div class="w-12 h-12 bg-blue-100 dark:bg-blue-900/30 rounded-lg flex items-center justify-center">
                        <svg class="w-6 h-6 text-blue-600 dark:text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                    </div>
                </div>
            </div>
            <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 p-5">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-gray-500 dark:text-gray-400">Solde Caisse</p>
                        <p class="text-xl font-bold text-gray-900 dark:text-white">{{ usd($soldeCaisse) }}</p>
                    </div>
                    <div class="w-12 h-12 bg-green-100 dark:bg-green-900/30 rounded-lg flex items-center justify-center">
                        <svg class="w-6 h-6 text-green-600 dark:text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/></svg>
                    </div>
                </div>
            </div>
            <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 p-5">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-gray-500 dark:text-gray-400">Total Employés</p>
                        <p class="text-xl font-bold text-gray-900 dark:text-white">{{ $totalEmployes }}</p>
                    </div>
                    <div class="w-12 h-12 bg-purple-100 dark:bg-purple-900/30 rounded-lg flex items-center justify-center">
                        <svg class="w-6 h-6 text-purple-600 dark:text-purple-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197m13.5-9a2.5 2.5 0 11-5 0 2.5 2.5 0 015 0z"/></svg>
                    </div>
                </div>
            </div>
            <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 p-5">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-gray-500 dark:text-gray-400">Projets Actifs</p>
                        <p class="text-xl font-bold text-gray-900 dark:text-white">{{ $projetsActifs }}</p>
                    </div>
                    <div class="w-12 h-12 bg-orange-100 dark:bg-orange-900/30 rounded-lg flex items-center justify-center">
                        <svg class="w-6 h-6 text-orange-600 dark:text-orange-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                    </div>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
            <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 p-5">
                <p class="text-sm text-gray-500 dark:text-gray-400">Produits (Année)</p>
                <p class="text-xl font-bold text-green-600">{{ usd($totalProduits) }}</p>
            </div>
            <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 p-5">
                <p class="text-sm text-gray-500 dark:text-gray-400">Charges (Année)</p>
                <p class="text-xl font-bold text-red-600">{{ usd($totalCharges) }}</p>
            </div>
            <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 p-5">
                <p class="text-sm text-gray-500 dark:text-gray-400">Résultat Net</p>
                <p class="text-xl font-bold text-indigo-600">{{ usd($resultatNet) }}</p>
            </div>
            <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 p-5">
                <p class="text-sm text-gray-500 dark:text-gray-400">Budget Disponible</p>
                <p class="text-xl font-bold text-purple-600">{{ usd($budgetDisponible) }}</p>
            </div>
        </div>

        <div>
            <h3 class="text-base font-semibold text-gray-900 dark:text-white mb-4">Tableaux de bord par module</h3>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                @foreach ($this->moduleSummaries as $module)
                @php
                    $iconClasses = match ($module['icon']) {
                        'book-open' => 'bg-indigo-100 dark:bg-indigo-900/30 text-indigo-600 dark:text-indigo-400',
                        'wallet' => 'bg-emerald-100 dark:bg-emerald-900/30 text-emerald-600 dark:text-emerald-400',
                        'users' => 'bg-purple-100 dark:bg-purple-900/30 text-purple-600 dark:text-purple-400',
                        'monitor' => 'bg-blue-100 dark:bg-blue-900/30 text-blue-600 dark:text-blue-400',
                        'file-text' => 'bg-orange-100 dark:bg-orange-900/30 text-orange-600 dark:text-orange-400',
                        default => 'bg-gray-100 dark:bg-gray-700 text-gray-600 dark:text-gray-400',
                    };
                    $iconPath = match ($module['icon']) {
                        'book-open' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>',
                        'wallet' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h2m-6 0a2 2 0 012-2h14a2 2 0 012 2v4a2 2 0 01-2 2H5a2 2 0 01-2-2v-4zM5 10V7a2 2 0 012-2h10a2 2 0 012 2v3"/>',
                        'users' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>',
                        'monitor' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h10a2 2 0 012 2v14a2 2 0 01-2 2z"/>',
                        'file-text' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>',
                        default => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>',
                    };
                @endphp
                <a href="{{ route($module['route']) }}" wire:navigate class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 p-5 hover:shadow-md hover:border-indigo-300 dark:hover:border-indigo-600 transition-all group">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm font-medium text-gray-900 dark:text-white group-hover:text-indigo-600 dark:group-hover:text-indigo-400">{{ $module['label'] }}</p>
                            <p class="text-xl font-bold text-gray-900 dark:text-white mt-1">{{ $module['value'] }} <span class="text-xs font-normal text-gray-400 dark:text-gray-500">{{ $module['value_label'] }}</span></p>
                            <p class="text-xs text-gray-400 dark:text-gray-500 mt-1">{{ $module['hint'] }}</p>
                        </div>
                        <span class="p-2 rounded-lg {{ $iconClasses }}">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">{!! $iconPath !!}</svg>
                        </span>
                    </div>
                </a>
                @endforeach
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-4">
            <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 p-5">
                <h3 class="text-base font-semibold text-gray-900 dark:text-white mb-4">Recettes vs Dépenses</h3>
                <div class="relative w-full max-h-48 lg:max-h-60">
                    <canvas id="recettesDepensesChart" class="w-full !max-h-48 lg:!max-h-60"></canvas>
                </div>
            </div>
            <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 p-5">
                <h3 class="text-base font-semibold text-gray-900 dark:text-white mb-4">Répartition Budget</h3>
                <div class="relative w-full max-h-48 lg:max-h-60">
                    <canvas id="budgetChart" class="w-full !max-h-48 lg:!max-h-60"></canvas>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-4">
            <div class="lg:col-span-2 bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 p-5">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-base font-semibold text-gray-900 dark:text-white">Transactions Récentes</h3>
                    <a href="{{ route('tresorerie.mouvements') }}" wire:navigate class="text-sm text-indigo-600 hover:text-indigo-800 dark:text-indigo-400">Voir tout</a>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-sm">
                        <thead>
                            <tr class="text-left text-gray-500 dark:text-gray-400 border-b border-gray-200 dark:border-gray-700">
                                <th class="pb-3 font-medium">Date</th>
                                <th class="pb-3 font-medium">Type</th>
                                <th class="pb-3 font-medium">Montant</th>
                                <th class="pb-3 font-medium">Statut</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($recentTransactions as $tx)
                            <tr class="border-b border-gray-100 dark:border-gray-700/50">
                                <td class="py-3 text-gray-900 dark:text-white">{{ $tx['date_mouvement'] ?? '-' }}</td>
                                <td class="py-3">
                                    <span @class([
                                        'px-2 py-1 rounded-full text-xs font-medium',
                                        'bg-green-100 text-green-700 dark:bg-green-900/30 dark:text-green-400' => ($tx['type_mouvement'] ?? '') === 'ENCASHMENT',
                                        'bg-red-100 text-red-700 dark:bg-red-900/30 dark:text-red-400' => ($tx['type_mouvement'] ?? '') === 'DISBURSEMENT',
                                    ])>{{ match ($tx['type_mouvement'] ?? '') { 'ENCASHMENT' => 'Encaissement', 'DISBURSEMENT' => 'Décaissement', 'TRANSFER' => 'Transfert', default => $tx['type_mouvement'] ?? '-' } }}</span>
                                </td>
                                <td class="py-3 text-gray-900 dark:text-white font-medium">{{ usd((float)($tx['montant'] ?? 0)) }}</td>
                                <td class="py-3">
                                    <span @class([
                                        'px-2 py-1 rounded-full text-xs font-medium',
                                        'bg-yellow-100 text-yellow-700' => ($tx['statut'] ?? '') === 'EN_ATTENTE',
                                        'bg-green-100 text-green-700' => ($tx['statut'] ?? '') === 'valide',
                                        'bg-red-100 text-red-700' => in_array($tx['statut'] ?? '', ['rejete', 'ANNULE'], true),
                                    ])>{{ $tx['statut'] ?? 'EN_ATTENTE' }}</span>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="4" class="py-6 text-center text-gray-500 dark:text-gray-400">Aucune transaction récente</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 p-5">
                <h3 class="text-base font-semibold text-gray-900 dark:text-white mb-4">Actions Rapides</h3>
                <div class="space-y-3">
                    <a href="{{ route('comptabilite.ecritures') }}" wire:navigate class="flex items-center p-3 rounded-lg bg-indigo-50 dark:bg-indigo-900/20 text-indigo-700 dark:text-indigo-300 hover:bg-indigo-100 dark:hover:bg-indigo-900/40 transition">
                        <span class="text-sm font-medium">Nouvelle Écriture Comptable</span>
                    </a>
                    <a href="{{ route('tresorerie.mouvements') }}" wire:navigate class="flex items-center p-3 rounded-lg bg-green-50 dark:bg-green-900/20 text-green-700 dark:text-green-300 hover:bg-green-100 dark:hover:bg-green-900/40 transition">
                        <span class="text-sm font-medium">Nouveau Mouvement Trésorerie</span>
                    </a>
                    <a href="{{ route('rh.employes') }}" wire:navigate class="flex items-center p-3 rounded-lg bg-blue-50 dark:bg-blue-900/20 text-blue-700 dark:text-blue-300 hover:bg-blue-100 dark:hover:bg-blue-900/40 transition">
                        <span class="text-sm font-medium">Nouvel Employé</span>
                    </a>
                    <a href="{{ route('rh.conges') }}" wire:navigate class="flex items-center p-3 rounded-lg bg-purple-50 dark:bg-purple-900/20 text-purple-700 dark:text-purple-300 hover:bg-purple-100 dark:hover:bg-purple-900/40 transition">
                        <span class="text-sm font-medium">Nouvelle Demande Congé</span>
                    </a>
                </div>
            </div>
        </div>
    @else
        <div wire:init="loadStats" class="space-y-6" aria-busy="true">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
                @for ($i = 0; $i < 4; $i++)
                    <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 p-5">
                        <div class="h-4 w-24 bg-gray-200 dark:bg-gray-700 rounded animate-pulse"></div>
                        <div class="mt-3 h-7 w-32 bg-gray-200 dark:bg-gray-700 rounded animate-pulse"></div>
                    </div>
                @endfor
            </div>
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-4">
                <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 p-5">
                    <div class="h-5 w-48 bg-gray-200 dark:bg-gray-700 rounded animate-pulse mb-4"></div>
                    <div class="h-48 bg-gray-200 dark:bg-gray-700 rounded animate-pulse"></div>
                </div>
                <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 p-5">
                    <div class="h-5 w-48 bg-gray-200 dark:bg-gray-700 rounded animate-pulse mb-4"></div>
                    <div class="h-48 bg-gray-200 dark:bg-gray-700 rounded animate-pulse"></div>
                </div>
            </div>
            <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 p-5">
                <div class="h-5 w-48 bg-gray-200 dark:bg-gray-700 rounded animate-pulse mb-4"></div>
                <div class="space-y-3">
                    @for ($i = 0; $i < 4; $i++)
                        <div class="h-6 bg-gray-200 dark:bg-gray-700 rounded animate-pulse"></div>
                    @endfor
                </div>
            </div>
        </div>
    @endif
</div>

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js" defer></script>
<script>
window._dashboardCharts = [];
function initDashboardCharts() {
    if (typeof Chart === 'undefined') return setTimeout(initDashboardCharts, 400);
    window._dashboardCharts.forEach(c => c.destroy());
    window._dashboardCharts = [];

    const c1 = document.getElementById('recettesDepensesChart');
    const c2 = document.getElementById('budgetChart');
    if (!c1 || !c2) return;

    const isDark = document.documentElement.classList.contains('dark');
    const textColor = isDark ? '#e5e7eb' : '#374151';
    const gridColor = isDark ? '#374151' : '#e5e7eb';

    const recettes = @json($recettesParMois);
    const depenses = @json($depensesParMois);
    const budgetRepartition = @json($budgetRepartition);
    const mois = ['Jan', 'Fév', 'Mar', 'Avr', 'Mai', 'Juin', 'Jul', 'Aoû', 'Sep', 'Oct', 'Nov', 'Déc'];
    const moisActifs = mois.slice(0, Math.max(...[recettes, depenses].map(a => a.findLastIndex(v => v > 0) + 1), 1));

    window._dashboardCharts.push(new Chart(c1, {
        type: 'line',
        data: {
            labels: moisActifs,
            datasets: [{
                label: 'Recettes',
                data: recettes.slice(0, moisActifs.length),
                borderColor: '#10b981',
                backgroundColor: 'rgba(16,185,129,0.1)',
                tension: 0.4,
                fill: true
            }, {
                label: 'Dépenses',
                data: depenses.slice(0, moisActifs.length),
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

    window._dashboardCharts.push(new Chart(c2, {
        type: 'doughnut',
        data: {
            labels: budgetRepartition.map(b => b.label),
            datasets: [{
                data: budgetRepartition.map(b => b.value),
                backgroundColor: ['#6366f1', '#f59e0b', '#10b981', '#3b82f6', '#8b5cf6']
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: { legend: { position: 'bottom', labels: { color: textColor } } }
        }
    }));
}
document.addEventListener('livewire:navigated', initDashboardCharts);
document.addEventListener('DOMContentLoaded', initDashboardCharts);
document.addEventListener('livewire:init', () => {
    Livewire.on('stats-loaded', () => setTimeout(initDashboardCharts, 50));
});
</script>
@endpush
