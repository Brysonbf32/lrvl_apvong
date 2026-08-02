<div class="space-y-6">
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-900 dark:text-white">Bonjour, <?php echo e($userName); ?> 👋</h1>
            <p class="text-sm text-gray-500 dark:text-gray-400"><?php echo e(now()->locale('fr')->isoFormat('dddd D MMMM YYYY')); ?></p>
        </div>
        <div class="flex space-x-2">
            <button class="px-4 py-2 bg-indigo-600 text-white text-sm font-medium rounded-lg hover:bg-indigo-700 transition">Nouvelle Écriture</button>
        </div>
    </div>

    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($loaded): ?>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
            <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 p-5">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-gray-500 dark:text-gray-400">Solde Banque</p>
                        <p class="text-xl font-bold text-gray-900 dark:text-white"><?php echo e(usd($soldeBanque)); ?></p>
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
                        <p class="text-xl font-bold text-gray-900 dark:text-white"><?php echo e(usd($soldeCaisse)); ?></p>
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
                        <p class="text-xl font-bold text-gray-900 dark:text-white"><?php echo e($totalEmployes); ?></p>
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
                        <p class="text-xl font-bold text-gray-900 dark:text-white"><?php echo e($projetsActifs); ?></p>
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
                <p class="text-xl font-bold text-green-600"><?php echo e(usd($totalProduits)); ?></p>
            </div>
            <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 p-5">
                <p class="text-sm text-gray-500 dark:text-gray-400">Charges (Année)</p>
                <p class="text-xl font-bold text-red-600"><?php echo e(usd($totalCharges)); ?></p>
            </div>
            <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 p-5">
                <p class="text-sm text-gray-500 dark:text-gray-400">Résultat Net</p>
                <p class="text-xl font-bold text-indigo-600"><?php echo e(usd($resultatNet)); ?></p>
            </div>
            <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 p-5">
                <p class="text-sm text-gray-500 dark:text-gray-400">Budget Disponible</p>
                <p class="text-xl font-bold text-purple-600"><?php echo e(usd($budgetDisponible)); ?></p>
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
                    <a href="#" class="text-sm text-indigo-600 hover:text-indigo-800 dark:text-indigo-400">Voir tout</a>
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
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $recentTransactions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $tx): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <tr class="border-b border-gray-100 dark:border-gray-700/50">
                                <td class="py-3 text-gray-900 dark:text-white"><?php echo e($tx['date_mouvement'] ?? '-'); ?></td>
                                <td class="py-3">
                                    <span class="<?php echo \Illuminate\Support\Arr::toCssClasses([
                                        'px-2 py-1 rounded-full text-xs font-medium',
                                        'bg-green-100 text-green-700 dark:bg-green-900/30 dark:text-green-400' => ($tx['type_mouvement'] ?? '') === 'ENCAISSEMENT',
                                        'bg-red-100 text-red-700 dark:bg-red-900/30 dark:text-red-400' => ($tx['type_mouvement'] ?? '') === 'DECAISSEMENT',
                                    ]); ?>"><?php echo e($tx['type_mouvement'] ?? '-'); ?></span>
                                </td>
                                <td class="py-3 text-gray-900 dark:text-white font-medium"><?php echo e(usd((float)($tx['montant'] ?? 0))); ?></td>
                                <td class="py-3">
                                    <span class="<?php echo \Illuminate\Support\Arr::toCssClasses([
                                        'px-2 py-1 rounded-full text-xs font-medium',
                                        'bg-yellow-100 text-yellow-700' => ($tx['statut'] ?? '') === 'EN_ATTENTE',
                                        'bg-green-100 text-green-700' => ($tx['statut'] ?? '') === 'VALIDE',
                                    ]); ?>"><?php echo e($tx['statut'] ?? 'EN_ATTENTE'); ?></span>
                                </td>
                            </tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                            <tr>
                                <td colspan="4" class="py-6 text-center text-gray-500 dark:text-gray-400">Aucune transaction récente</td>
                            </tr>
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 p-5">
                <h3 class="text-base font-semibold text-gray-900 dark:text-white mb-4">Actions Rapides</h3>
                <div class="space-y-3">
                    <a href="<?php echo e(route('comptabilite.ecritures')); ?>" wire:navigate class="flex items-center p-3 rounded-lg bg-indigo-50 dark:bg-indigo-900/20 text-indigo-700 dark:text-indigo-300 hover:bg-indigo-100 dark:hover:bg-indigo-900/40 transition">
                        <span class="text-sm font-medium">Nouvelle Écriture Comptable</span>
                    </a>
                    <a href="<?php echo e(route('tresorerie.mouvements')); ?>" wire:navigate class="flex items-center p-3 rounded-lg bg-green-50 dark:bg-green-900/20 text-green-700 dark:text-green-300 hover:bg-green-100 dark:hover:bg-green-900/40 transition">
                        <span class="text-sm font-medium">Nouveau Mouvement Trésorerie</span>
                    </a>
                    <a href="<?php echo e(route('rh.employes')); ?>" wire:navigate class="flex items-center p-3 rounded-lg bg-blue-50 dark:bg-blue-900/20 text-blue-700 dark:text-blue-300 hover:bg-blue-100 dark:hover:bg-blue-900/40 transition">
                        <span class="text-sm font-medium">Nouvel Employé</span>
                    </a>
                    <a href="<?php echo e(route('rh.conges')); ?>" wire:navigate class="flex items-center p-3 rounded-lg bg-purple-50 dark:bg-purple-900/20 text-purple-700 dark:text-purple-300 hover:bg-purple-100 dark:hover:bg-purple-900/40 transition">
                        <span class="text-sm font-medium">Nouvelle Demande Congé</span>
                    </a>
                </div>
            </div>
        </div>
    <?php else: ?>
        <div wire:init="loadStats" class="space-y-6" aria-busy="true">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php for($i = 0; $i < 4; $i++): ?>
                    <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 p-5">
                        <div class="h-4 w-24 bg-gray-200 dark:bg-gray-700 rounded animate-pulse"></div>
                        <div class="mt-3 h-7 w-32 bg-gray-200 dark:bg-gray-700 rounded animate-pulse"></div>
                    </div>
                <?php endfor; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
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
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php for($i = 0; $i < 4; $i++): ?>
                        <div class="h-6 bg-gray-200 dark:bg-gray-700 rounded animate-pulse"></div>
                    <?php endfor; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </div>
            </div>
        </div>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
</div>

<?php $__env->startPush('scripts'); ?>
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

    const recettes = <?php echo json_encode($recettesParMois, 15, 512) ?>;
    const depenses = <?php echo json_encode($depensesParMois, 15, 512) ?>;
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
            labels: ['Personnel', 'Fonctionnement', 'Programmes', 'Investissements', 'Réserves'],
            datasets: [{
                data: [35, 20, 30, 10, 5],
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
<?php $__env->stopPush(); ?>
<?php /**PATH C:\xampp\htdocs\app_apvong\resources\views/livewire/core/dashboard.blade.php ENDPATH**/ ?>