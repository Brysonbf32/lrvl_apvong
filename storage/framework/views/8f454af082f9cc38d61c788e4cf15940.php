<div class="space-y-6">
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-900 dark:text-white">Grand Livre</h1>
            <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">Chronologie des mouvements du compte sélectionné</p>
        </div>
    </div>

    <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700">
        <div class="p-4 border-b border-gray-200 dark:border-gray-700">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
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
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Compte</label>
                    <select wire:model.change="compteId" class="w-full rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100 px-3 py-2 text-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                        <option value="">Sélectionnez un compte</option>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $comptes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $c): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($c->id); ?>"><?php echo e($c->code); ?> - <?php echo e($c->libelle); ?></option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Du</label>
                    <input type="date" wire:model.live="from" class="w-full rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100 px-3 py-2 text-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Au</label>
                    <input type="date" wire:model.live="to" class="w-full rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100 px-3 py-2 text-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                </div>
            </div>
        </div>

        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(!$compteId): ?>
            <div class="p-12 text-center">
                <svg class="w-16 h-16 mx-auto text-gray-300 dark:text-gray-600 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                <h2 class="text-xl font-semibold text-gray-700 dark:text-gray-300 mb-2">Sélectionnez un compte</h2>
                <p class="text-gray-500 dark:text-gray-400">Choisissez un compte du plan comptable pour consulter son Grand Livre.</p>
            </div>
        <?php else: ?>
            <div class="p-6">
                <div class="mb-4">
                    <h2 class="text-lg font-semibold text-gray-900 dark:text-white"><?php echo e($compte->code); ?> - <?php echo e($compte->libelle); ?></h2>
                    <p class="text-sm text-gray-500 dark:text-gray-400">
                        Solde : <span class="font-mono font-medium <?php echo e($soldes['solde'] >= 0 ? 'text-green-600 dark:text-green-400' : 'text-red-600 dark:text-red-400'); ?>"><?php echo e(number_format($soldes['solde'], 2, ',', ' ')); ?></span>
                        | Débit : <span class="font-mono"><?php echo e(number_format($soldes['debit'], 2, ',', ' ')); ?></span>
                        | Crédit : <span class="font-mono"><?php echo e(number_format($soldes['credit'], 2, ',', ' ')); ?></span>
                    </p>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-sm">
                        <thead>
                            <tr class="bg-gray-50 dark:bg-gray-700/50">
                                <th class="px-4 py-3 text-left font-semibold text-gray-600 dark:text-gray-300">Date</th>
                                <th class="px-4 py-3 text-left font-semibold text-gray-600 dark:text-gray-300">N° Écriture</th>
                                <th class="px-4 py-3 text-left font-semibold text-gray-600 dark:text-gray-300">Pièce</th>
                                <th class="px-4 py-3 text-left font-semibold text-gray-600 dark:text-gray-300">Libellé</th>
                                <th class="px-4 py-3 text-right font-semibold text-gray-600 dark:text-gray-300">Débit</th>
                                <th class="px-4 py-3 text-right font-semibold text-gray-600 dark:text-gray-300">Crédit</th>
                                <th class="px-4 py-3 text-right font-semibold text-gray-600 dark:text-gray-300">Solde</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $lignes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $ligne): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                <tr wire:key="gl-<?php echo e($loop->index); ?>" class="hover:bg-gray-50 dark:hover:bg-gray-700/30 transition-colors">
                                    <td class="px-4 py-3 text-gray-700 dark:text-gray-300"><?php echo e(\Carbon\Carbon::parse($ligne->date)->format('d/m/Y')); ?></td>
                                    <td class="px-4 py-3 font-mono text-indigo-600 dark:text-indigo-400"><?php echo e($ligne->numero_ecriture); ?></td>
                                    <td class="px-4 py-3 text-gray-700 dark:text-gray-300"><?php echo e($ligne->reference_piece); ?></td>
                                    <td class="px-4 py-3 text-gray-900 dark:text-gray-100"><?php echo e($ligne->libelle); ?></td>
                                    <td class="px-4 py-3 text-right font-mono text-gray-700 dark:text-gray-300"><?php echo e($ligne->debit ? number_format($ligne->debit, 2, ',', ' ') : '-'); ?></td>
                                    <td class="px-4 py-3 text-right font-mono text-gray-700 dark:text-gray-300"><?php echo e($ligne->credit ? number_format($ligne->credit, 2, ',', ' ') : '-'); ?></td>
                                    <td class="px-4 py-3 text-right font-mono font-medium <?php echo e($ligne->solde >= 0 ? 'text-green-600 dark:text-green-400' : 'text-red-600 dark:text-red-400'); ?>">
                                        <?php echo e(number_format($ligne->solde, 2, ',', ' ')); ?>

                                    </td>
                                </tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                <tr>
                                    <td colspan="7" class="px-4 py-12 text-center">
                                        <p class="text-gray-500 dark:text-gray-400 font-medium">Aucun mouvement</p>
                                        <p class="text-gray-400 dark:text-gray-500 text-sm mt-1">Aucune écriture comptabilisée pour ce compte sur la période.</p>
                                    </td>
                                </tr>
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
    </div>
</div><?php /**PATH C:\xampp\htdocs\app_apvong\resources\views\livewire\comptabilite\grand-livre-list.blade.php ENDPATH**/ ?>