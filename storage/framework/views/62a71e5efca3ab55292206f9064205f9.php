<div class="space-y-6">
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-900 dark:text-white">Balance Générale</h1>
            <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">Situation des comptes après validation</p>
        </div>
    </div>

    <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700">
        <div class="p-4 border-b border-gray-200 dark:border-gray-700">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Exercice</label>
                    <select wire:model.change="selectedExercice" class="w-full rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100 px-3 py-2 text-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                        <option value="">Tous les exercices</option>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $exercices; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $exercice): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($exercice->id); ?>"><?php echo e($exercice->annee); ?> (<?php echo e($exercice->statut); ?>)</option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Recherche</label>
                    <input type="text" wire:model.live="search" placeholder="Code ou libellé..." class="w-full rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100 px-3 py-2 text-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                </div>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="bg-gray-50 dark:bg-gray-700/50">
                        <th class="px-4 py-3 text-left font-semibold text-gray-600 dark:text-gray-300">Compte</th>
                        <th class="px-4 py-3 text-left font-semibold text-gray-600 dark:text-gray-300">Libellé</th>
                        <th class="px-4 py-3 text-right font-semibold text-gray-600 dark:text-gray-300">Débit</th>
                        <th class="px-4 py-3 text-right font-semibold text-gray-600 dark:text-gray-300">Crédit</th>
                        <th class="px-4 py-3 text-right font-semibold text-gray-600 dark:text-gray-300">Solde</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $comptes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $compte): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <?php
                            $solde = $soldes[$compte->id] ?? ['debit' => 0, 'credit' => 0];
                            $net = $solde['debit'] - $solde['credit'];
                        ?>
                        <tr wire:key="compte-<?php echo e($compte->id); ?>" class="hover:bg-gray-50 dark:hover:bg-gray-700/30 transition-colors">
                            <td class="px-4 py-3 font-mono font-medium text-indigo-600 dark:text-indigo-400"><?php echo e($compte->code); ?></td>
                            <td class="px-4 py-3 text-gray-900 dark:text-gray-100"><?php echo e($compte->libelle); ?></td>
                            <td class="px-4 py-3 text-right font-mono text-gray-700 dark:text-gray-300"><?php echo e(number_format($solde['debit'], 2, ',', ' ')); ?></td>
                            <td class="px-4 py-3 text-right font-mono text-gray-700 dark:text-gray-300"><?php echo e(number_format($solde['credit'], 2, ',', ' ')); ?></td>
                            <td class="px-4 py-3 text-right font-mono font-medium <?php echo e($net >= 0 ? 'text-green-600 dark:text-green-400' : 'text-red-600 dark:text-red-400'); ?>">
                                <?php echo e(number_format($net, 2, ',', ' ')); ?>

                            </td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <tr>
                            <td colspan="5" class="px-4 py-12 text-center">
                                <svg class="w-12 h-12 mx-auto text-gray-300 dark:text-gray-600 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                                <p class="text-gray-500 dark:text-gray-400 font-medium">Aucun compte trouvé</p>
                            </td>
                        </tr>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </tbody>
            </table>
        </div>

        <div class="px-4 py-3 border-t border-gray-200 dark:border-gray-700 bg-gray-50 dark:bg-gray-700/50">
            <div class="grid grid-cols-3 gap-4 text-sm">
                <div>
                    <span class="text-gray-500 dark:text-gray-400">Total Débit :</span>
                    <span class="ml-2 font-mono font-semibold text-gray-900 dark:text-white"><?php echo e(number_format($totalDebit, 2, ',', ' ')); ?></span>
                </div>
                <div>
                    <span class="text-gray-500 dark:text-gray-400">Total Crédit :</span>
                    <span class="ml-2 font-mono font-semibold text-gray-900 dark:text-white"><?php echo e(number_format($totalCredit, 2, ',', ' ')); ?></span>
                </div>
                <div>
                    <span class="text-gray-500 dark:text-gray-400">Écart :</span>
                    <span class="ml-2 font-mono font-semibold <?php echo e(abs($totalDebit - $totalCredit) < 0.01 ? 'text-green-600 dark:text-green-400' : 'text-red-600 dark:text-red-400'); ?>">
                        <?php echo e(number_format($totalDebit - $totalCredit, 2, ',', ' ')); ?>

                    </span>
                </div>
            </div>
        </div>

        <div class="px-4 py-3 border-t border-gray-200 dark:border-gray-700 flex items-center justify-between">
            <p class="text-sm text-gray-500 dark:text-gray-400">
                Total : <span class="font-medium text-gray-700 dark:text-gray-300"><?php echo e($comptes->total()); ?></span> compte(s)
            </p>
            <div><?php echo e($comptes->links()); ?></div>
        </div>
    </div>
</div>
<?php /**PATH C:\xampp\htdocs\app_apvong\resources\views/livewire/comptabilite/balance-list.blade.php ENDPATH**/ ?>