<div class="space-y-6">
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-900 dark:text-white">Balance auxiliaire</h1>
            <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">Ventilation des comptes collectifs par tiers</p>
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
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Compte collectif</label>
                    <select wire:model.change="compteCollectif" class="w-full rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100 px-3 py-2 text-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                        <option value="">Sélectionnez un compte collectif</option>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $collectifs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $c): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($c->code); ?>"><?php echo e($c->code); ?> - <?php echo e($c->libelle); ?></option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </select>
                </div>
            </div>
        </div>

        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(!$compteCollectif): ?>
            <div class="p-12 text-center">
                <svg class="w-16 h-16 mx-auto text-gray-300 dark:text-gray-600 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                <h2 class="text-xl font-semibold text-gray-700 dark:text-gray-300 mb-2">Sélectionnez un compte collectif</h2>
                <p class="text-gray-500 dark:text-gray-400">Ex. 40 (Fournisseurs), 41 (Clients), 42 (Personnel), 44 (État).</p>
            </div>
        <?php else: ?>
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead>
                        <tr class="bg-gray-50 dark:bg-gray-700/50">
                            <th class="px-4 py-3 text-left font-semibold text-gray-600 dark:text-gray-300">Tiers</th>
                            <th class="px-4 py-3 text-left font-semibold text-gray-600 dark:text-gray-300">Compte</th>
                            <th class="px-4 py-3 text-right font-semibold text-gray-600 dark:text-gray-300">Débit</th>
                            <th class="px-4 py-3 text-right font-semibold text-gray-600 dark:text-gray-300">Crédit</th>
                            <th class="px-4 py-3 text-right font-semibold text-gray-600 dark:text-gray-300">Solde</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $lignes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $ligne): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <tr wire:key="aux-<?php echo e($loop->index); ?>" class="hover:bg-gray-50 dark:hover:bg-gray-700/30 transition-colors">
                                <td class="px-4 py-3 text-gray-900 dark:text-gray-100"><?php echo e($ligne->tiers_label); ?></td>
                                <td class="px-4 py-3 font-mono font-medium text-indigo-600 dark:text-indigo-400"><?php echo e($ligne->compte); ?></td>
                                <td class="px-4 py-3 text-right font-mono text-gray-700 dark:text-gray-300"><?php echo e(number_format($ligne->debit, 2, ',', ' ')); ?></td>
                                <td class="px-4 py-3 text-right font-mono text-gray-700 dark:text-gray-300"><?php echo e(number_format($ligne->credit, 2, ',', ' ')); ?></td>
                                <td class="px-4 py-3 text-right font-mono font-medium <?php echo e($ligne->solde >= 0 ? 'text-green-600 dark:text-green-400' : 'text-red-600 dark:text-red-400'); ?>">
                                    <?php echo e(number_format($ligne->solde, 2, ',', ' ')); ?>

                                </td>
                            </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                            <tr>
                                <td colspan="5" class="px-4 py-12 text-center">
                                    <p class="text-gray-500 dark:text-gray-400 font-medium">Aucun mouvement</p>
                                    <p class="text-gray-400 dark:text-gray-500 text-sm mt-1">Aucune écriture ventilée sur ce collectif pour la période.</p>
                                </td>
                            </tr>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </tbody>
                    <tfoot>
                        <tr class="bg-gray-50 dark:bg-gray-700/50 font-semibold">
                            <td colspan="2" class="px-4 py-3 text-right text-gray-700 dark:text-gray-300">Total</td>
                            <td class="px-4 py-3 text-right font-mono text-gray-900 dark:text-white"><?php echo e(number_format($lignes->sum('debit'), 2, ',', ' ')); ?></td>
                            <td class="px-4 py-3 text-right font-mono text-gray-900 dark:text-white"><?php echo e(number_format($lignes->sum('credit'), 2, ',', ' ')); ?></td>
                            <td class="px-4 py-3 text-right font-mono text-gray-900 dark:text-white"><?php echo e(number_format($lignes->sum('solde'), 2, ',', ' ')); ?></td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
    </div>
</div><?php /**PATH C:\xampp\htdocs\app_apvong\resources\views\livewire\comptabilite\balance-auxiliaire-list.blade.php ENDPATH**/ ?>