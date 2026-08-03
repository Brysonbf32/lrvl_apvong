<div class="space-y-6">
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-900 dark:text-white">Budgets</h1>
            <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">Gestion budgétaire</p>
        </div>
        <button wire:click="$dispatch('openCreateBudget')" class="inline-flex items-center px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-medium rounded-lg transition-colors">
            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
            Nouveau Budget
        </button>
    </div>

    <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700">
        <div class="p-4 border-b border-gray-200 dark:border-gray-700">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Recherche</label>
                    <input type="text" wire:model.live="search" placeholder="Compte ou libellé..." class="w-full rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100 px-3 py-2 text-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Exercice</label>
                    <select wire:model.change="selectedExercice" class="w-full rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100 px-3 py-2 text-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                        <option value="">Tous les exercices</option>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $this->exercices; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $exercice): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($exercice->id); ?>"><?php echo e($exercice->annee); ?></option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </select>
                </div>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="bg-gray-50 dark:bg-gray-700/50">
                        <th class="px-4 py-3 text-left font-semibold text-gray-600 dark:text-gray-300">Compte</th>
                        <th class="px-4 py-3 text-left font-semibold text-gray-600 dark:text-gray-300">Exercice</th>
                        <th class="px-4 py-3 text-left font-semibold text-gray-600 dark:text-gray-300">Période</th>
                        <th class="px-4 py-3 text-right font-semibold text-gray-600 dark:text-gray-300">Prévu</th>
                        <th class="px-4 py-3 text-right font-semibold text-gray-600 dark:text-gray-300">Engagé</th>
                        <th class="px-4 py-3 text-right font-semibold text-gray-600 dark:text-gray-300">Réalisé</th>
                        <th class="px-4 py-3 text-right font-semibold text-gray-600 dark:text-gray-300">Écart</th>
                        <th class="px-4 py-3 text-left font-semibold text-gray-600 dark:text-gray-300">Exécution</th>
                        <th class="px-4 py-3 text-right font-semibold text-gray-600 dark:text-gray-300">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $budgets; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $budget): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <tr wire:key="budget-<?php echo e($budget->id); ?>" class="hover:bg-gray-50 dark:hover:bg-gray-700/30 transition-colors">
                            <td class="px-4 py-3 font-mono font-medium text-indigo-600 dark:text-indigo-400"><?php echo e($budget->compte?->code ?? '—'); ?></td>
                            <td class="px-4 py-3 text-gray-900 dark:text-gray-100"><?php echo e($budget->exercice?->annee ?? '—'); ?></td>
                            <td class="px-4 py-3 text-gray-500 dark:text-gray-400"><?php echo e($budget->periode); ?></td>
                            <td class="px-4 py-3 text-right font-mono text-gray-900 dark:text-gray-100"><?php echo e(number_format($budget->montant_prevu, 2, ',', ' ')); ?></td>
                            <td class="px-4 py-3 text-right font-mono text-gray-900 dark:text-gray-100"><?php echo e(number_format($budget->montant_engage, 2, ',', ' ')); ?></td>
                            <td class="px-4 py-3 text-right font-mono text-gray-900 dark:text-gray-100"><?php echo e(number_format($budget->montant_realise, 2, ',', ' ')); ?></td>
                            <td class="px-4 py-3 text-right font-mono <?php echo e($budget->ecart >= 0 ? 'text-green-600 dark:text-green-400' : 'text-red-600 dark:text-red-400'); ?>"><?php echo e(number_format($budget->ecart, 2, ',', ' ')); ?></td>
                            <td class="px-4 py-3">
                                <div class="flex items-center gap-2">
                                    <div class="w-24 h-2 rounded-full bg-gray-200 dark:bg-gray-700 overflow-hidden">
                                        <div class="h-2 rounded-full <?php echo e($budget->taux_execution > 100 ? 'bg-red-500' : ($budget->taux_execution >= 80 ? 'bg-green-500' : 'bg-amber-500')); ?>" style="width: <?php echo e(min($budget->taux_execution, 100)); ?>%"></div>
                                    </div>
                                    <span class="text-xs font-medium text-gray-600 dark:text-gray-300"><?php echo e(number_format($budget->taux_execution, 1)); ?>%</span>
                                </div>
                            </td>
                            <td class="px-4 py-3 text-right">
                                <div class="flex items-center justify-end space-x-2">
                                    <button wire:click="$dispatch('openEditBudget', { id: <?php echo e($budget->id); ?> })" class="inline-flex items-center px-3 py-1.5 bg-indigo-50 hover:bg-indigo-100 text-indigo-700 text-xs font-medium rounded-lg transition-colors dark:bg-indigo-900/30 dark:text-indigo-300 dark:hover:bg-indigo-900/50">
                                        <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                        Éditer
                                    </button>
                                    <button wire:click="delete(<?php echo e($budget->id); ?>)" wire:confirm="Êtes-vous sûr de vouloir supprimer ce budget ?" class="inline-flex items-center px-3 py-1.5 bg-red-50 hover:bg-red-100 text-red-700 text-xs font-medium rounded-lg transition-colors dark:bg-red-900/30 dark:text-red-300 dark:hover:bg-red-900/50">
                                        <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                        Supprimer
                                    </button>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <tr>
                            <td colspan="7" class="px-4 py-12 text-center">
                                <svg class="w-12 h-12 mx-auto text-gray-300 dark:text-gray-600 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                                <p class="text-gray-500 dark:text-gray-400 font-medium">Aucun budget trouvé</p>
                                <p class="text-gray-400 dark:text-gray-500 text-sm mt-1">Modifiez vos filtres ou créez un nouveau budget.</p>
                            </td>
                        </tr>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </tbody>
            </table>
        </div>

        <div class="px-4 py-3 border-t border-gray-200 dark:border-gray-700 flex items-center justify-between">
            <p class="text-sm text-gray-500 dark:text-gray-400">
                Total : <span class="font-medium text-gray-700 dark:text-gray-300"><?php echo e($budgets->total()); ?></span> budget(s)
            </p>
            <div class="flex items-center space-x-2">
                <?php echo e($budgets->links()); ?>

            </div>
        </div>
    </div>

    <div wire:loading wire:target="search, selectedExercice, filter" class="fixed inset-0 bg-black/20 z-40 flex items-center justify-center">
        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-xl p-6 flex items-center space-x-3">
            <svg class="animate-spin h-5 w-5 text-indigo-600" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
            <span class="text-sm font-medium text-gray-700 dark:text-gray-300">Chargement...</span>
        </div>
    </div>

    <?php
$__split = function ($name, $params = []) {
    return [$name, $params];
};
[$__name, $__params] = $__split('comptabilite.budget-form');

$__key = null;

$__key ??= \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::generateKey('lw-1478888365-0', $__key);

$__html = app('livewire')->mount($__name, $__params, $__key);

echo $__html;

unset($__html);
unset($__key);
unset($__name);
unset($__params);
unset($__split);
if (isset($__slots)) unset($__slots);
?>
</div><?php /**PATH C:\xampp\htdocs\app_apvong\resources\views\livewire\comptabilite\budget-list.blade.php ENDPATH**/ ?>