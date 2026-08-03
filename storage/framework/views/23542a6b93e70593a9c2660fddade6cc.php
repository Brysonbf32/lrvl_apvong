<div class="space-y-6">
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-900 dark:text-white">États Financiers</h1>
            <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">Consultation des états financiers par exercice</p>
        </div>
    </div>

    <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700">
        <div class="p-4 border-b border-gray-200 dark:border-gray-700">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Exercice</label>
                    <select wire:model.change="exercice" class="w-full rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100 px-3 py-2 text-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                        <option value="">Sélectionnez</option>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $exercices; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $annee): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($annee); ?>"><?php echo e($annee); ?></option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Type d'état</label>
                    <select wire:model.change="selectedType" class="w-full rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100 px-3 py-2 text-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                        <option value="BILAN">Bilan</option>
                        <option value="RESULTAT">Compte de Résultat</option>
                        <option value="TRESORERIE">Tableau de Trésorerie</option>
                    </select>
                </div>
            </div>
        </div>

        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($exercice): ?>
            <div class="p-6">
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = ['1' => ['label' => 'Classe 1', 'desc' => 'Ressources', 'color' => 'blue'],
                               '2' => ['label' => 'Classe 2', 'desc' => 'Emplois', 'color' => 'purple'],
                               '6' => ['label' => 'Classe 6', 'desc' => 'Charges', 'color' => 'red'],
                               '7' => ['label' => 'Classe 7', 'desc' => 'Produits', 'color' => 'green']]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $classe => $info): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <?php
                            $classeTotaux = $totaux[$classe] ?? [];
                            $soldeClasse = array_sum(array_column($classeTotaux, 'solde'));
                        ?>
                        <div class="rounded-xl border border-gray-200 dark:border-gray-700 p-4 bg-gradient-to-br from-<?php echo e($info['color']); ?>-50 to-white dark:from-<?php echo e($info['color']); ?>-900/20 dark:to-gray-800">
                            <p class="text-sm font-medium text-gray-500 dark:text-gray-400"><?php echo e($info['label']); ?> - <?php echo e($info['desc']); ?></p>
                            <p class="text-2xl font-bold text-gray-900 dark:text-white mt-1"><?php echo e(number_format($soldeClasse, 2, ',', ' ')); ?></p>
                        </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </div>

                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($selectedType === 'BILAN' && $bilan): ?>
                    <div class="rounded-xl border border-gray-200 dark:border-gray-700 p-4 mb-8 grid grid-cols-1 md:grid-cols-3 gap-4">
                        <div>
                            <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Actif</p>
                            <p class="text-xl font-bold text-gray-900 dark:text-white"><?php echo e(number_format($bilan['actif'], 2, ',', ' ')); ?></p>
                        </div>
                        <div>
                            <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Passif</p>
                            <p class="text-xl font-bold text-gray-900 dark:text-white"><?php echo e(number_format($bilan['passif'], 2, ',', ' ')); ?></p>
                        </div>
                        <div>
                            <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Équilibre</p>
                            <p class="text-xl font-bold <?php echo e($bilan['equilibre'] ? 'text-green-600 dark:text-green-400' : 'text-red-600 dark:text-red-400'); ?>">
                                <?php echo e($bilan['equilibre'] ? 'Équilibré' : 'Écart ' . number_format($bilan['ecart'], 2, ',', ' ')); ?>

                            </p>
                        </div>
                    </div>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($selectedType === 'RESULTAT' && $resultat): ?>
                    <div class="rounded-xl border border-gray-200 dark:border-gray-700 p-4 mb-8 grid grid-cols-1 md:grid-cols-3 gap-4">
                        <div>
                            <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Charges</p>
                            <p class="text-xl font-bold text-red-600 dark:text-red-400"><?php echo e(number_format($resultat['charges'], 2, ',', ' ')); ?></p>
                        </div>
                        <div>
                            <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Produits</p>
                            <p class="text-xl font-bold text-green-600 dark:text-green-400"><?php echo e(number_format($resultat['produits'], 2, ',', ' ')); ?></p>
                        </div>
                        <div>
                            <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Résultat net</p>
                            <p class="text-xl font-bold <?php echo e($resultat['resultat'] >= 0 ? 'text-green-600 dark:text-green-400' : 'text-red-600 dark:text-red-400'); ?>">
                                <?php echo e(number_format($resultat['resultat'], 2, ',', ' ')); ?>

                            </p>
                        </div>
                    </div>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($selectedType === 'TRESORERIE' && $flux): ?>
                    <div class="rounded-xl border border-gray-200 dark:border-gray-700 p-4 mb-8 grid grid-cols-1 md:grid-cols-3 gap-4">
                        <div>
                            <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Encaissements</p>
                            <p class="text-xl font-bold text-green-600 dark:text-green-400"><?php echo e(number_format($flux['encaissements'], 2, ',', ' ')); ?></p>
                        </div>
                        <div>
                            <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Décaissements</p>
                            <p class="text-xl font-bold text-red-600 dark:text-red-400"><?php echo e(number_format($flux['decaissements'], 2, ',', ' ')); ?></p>
                        </div>
                        <div>
                            <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Flux net</p>
                            <p class="text-xl font-bold <?php echo e($flux['flux_net'] >= 0 ? 'text-green-600 dark:text-green-400' : 'text-red-600 dark:text-red-400'); ?>">
                                <?php echo e(number_format($flux['flux_net'], 2, ',', ' ')); ?>

                            </p>
                        </div>
                    </div>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                <div class="overflow-x-auto">
                    <table class="w-full text-sm">
                        <thead>
                            <tr class="bg-gray-50 dark:bg-gray-700/50">
                                <th class="px-4 py-3 text-left font-semibold text-gray-600 dark:text-gray-300">Code</th>
                                <th class="px-4 py-3 text-left font-semibold text-gray-600 dark:text-gray-300">Libellé</th>
                                <th class="px-4 py-3 text-left font-semibold text-gray-600 dark:text-gray-300">Classe</th>
                                <th class="px-4 py-3 text-right font-semibold text-gray-600 dark:text-gray-300">Solde</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $totaux; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $classe => $comptes): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $comptes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <tr wire:key="compte-<?php echo e($item['compte']->id); ?>" class="hover:bg-gray-50 dark:hover:bg-gray-700/30 transition-colors">
                                        <td class="px-4 py-3 font-mono font-medium text-indigo-600 dark:text-indigo-400"><?php echo e($item['compte']->code); ?></td>
                                        <td class="px-4 py-3 text-gray-900 dark:text-gray-100"><?php echo e($item['compte']->libelle); ?></td>
                                        <td class="px-4 py-3">
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800 dark:bg-blue-900 dark:text-blue-200">
                                                Classe <?php echo e($item['compte']->classe); ?>

                                            </span>
                                        </td>
                                        <td class="px-4 py-3 text-right font-mono <?php echo e($item['solde'] >= 0 ? 'text-green-600 dark:text-green-400' : 'text-red-600 dark:text-red-400'); ?>">
                                            <?php echo e(number_format($item['solde'], 2, ',', ' ')); ?>

                                        </td>
                                    </tr>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                <tr>
                                    <td colspan="4" class="px-4 py-12 text-center">
                                        <svg class="w-12 h-12 mx-auto text-gray-300 dark:text-gray-600 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                                        <p class="text-gray-500 dark:text-gray-400 font-medium">Aucune donnée financière</p>
                                        <p class="text-gray-400 dark:text-gray-500 text-sm mt-1">Aucune écriture comptable pour l'exercice <?php echo e($exercice); ?>.</p>
                                    </td>
                                </tr>
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </tbody>
                        <tfoot>
                            <tr class="bg-gray-50 dark:bg-gray-700/50 font-semibold">
                                <td colspan="3" class="px-4 py-3 text-right text-gray-700 dark:text-gray-300">Total Général</td>
                                <td class="px-4 py-3 text-right font-mono text-gray-900 dark:text-white">
                                    <?php echo e(number_format($grandTotal, 2, ',', ' ')); ?>

                                </td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        <?php else: ?>
            <div class="p-12 text-center">
                <svg class="w-16 h-16 mx-auto text-gray-300 dark:text-gray-600 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                <h2 class="text-xl font-semibold text-gray-700 dark:text-gray-300 mb-2">Sélectionnez un exercice</h2>
                <p class="text-gray-500 dark:text-gray-400">Choisissez un exercice comptable pour visualiser les états financiers.</p>
            </div>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
    </div>
</div><?php /**PATH C:\xampp\htdocs\app_apvong\resources\views\livewire\rapports\etats-list.blade.php ENDPATH**/ ?>