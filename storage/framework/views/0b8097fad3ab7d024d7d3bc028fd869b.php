<div class="space-y-6">
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-900 dark:text-white">Transferts de fonds</h1>
            <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">Transferts entre caisses et comptes bancaires</p>
        </div>
        <button wire:click="$dispatch('openCreateTransfert')" class="inline-flex items-center px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium rounded-lg transition-colors">
            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"/></svg>
            Nouveau transfert
        </button>
    </div>

    <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700">
        <div class="p-4 border-b border-gray-200 dark:border-gray-700">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Recherche</label>
                    <input type="text" wire:model.live="search" placeholder="Référence, motif..." class="w-full rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100 px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Type</label>
                    <select wire:model.change="selectedType" class="w-full rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100 px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                        <option value="">Tous</option>
                        <option value="caisse_to_caisse">Caisse → Caisse</option>
                        <option value="caisse_to_banque">Caisse → Banque</option>
                        <option value="banque_to_caisse">Banque → Caisse</option>
                        <option value="banque_to_banque">Banque → Banque</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Statut</label>
                    <select wire:model.change="selectedStatut" class="w-full rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100 px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                        <option value="">Tous</option>
                        <option value="BROUILLON">Brouillon</option>
                        <option value="VALIDE">Validé</option>
                        <option value="ANNULE">Annulé</option>
                    </select>
                </div>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="bg-gray-50 dark:bg-gray-700/50">
                        <th class="px-4 py-3 text-left font-semibold text-gray-600 dark:text-gray-300">Date</th>
                        <th class="px-4 py-3 text-left font-semibold text-gray-600 dark:text-gray-300">Type</th>
                        <th class="px-4 py-3 text-left font-semibold text-gray-600 dark:text-gray-300">Source</th>
                        <th class="px-4 py-3 text-left font-semibold text-gray-600 dark:text-gray-300">Destination</th>
                        <th class="px-4 py-3 text-right font-semibold text-gray-600 dark:text-gray-300">Montant</th>
                        <th class="px-4 py-3 text-left font-semibold text-gray-600 dark:text-gray-300">Statut</th>
                        <th class="px-4 py-3 text-right font-semibold text-gray-600 dark:text-gray-300">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $transferts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $t): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <tr wire:key="transfert-<?php echo e($t->id); ?>" class="hover:bg-gray-50 dark:hover:bg-gray-700/30 transition-colors">
                            <td class="px-4 py-3 text-gray-500 dark:text-gray-400 whitespace-nowrap"><?php echo e($t->date_transfert?->format('d/m/Y')); ?></td>
                            <td class="px-4 py-3">
                                <?php
                                    $typeColor = match($t->type_transfert) {
                                        'caisse_to_caisse' => 'bg-purple-100 text-purple-800 dark:bg-purple-900 dark:text-purple-200',
                                        'caisse_to_banque' => 'bg-blue-100 text-blue-800 dark:bg-blue-900 dark:text-blue-200',
                                        'banque_to_caisse' => 'bg-orange-100 text-orange-800 dark:bg-orange-900 dark:text-orange-200',
                                        'banque_to_banque' => 'bg-cyan-100 text-cyan-800 dark:bg-cyan-900 dark:text-cyan-200',
                                    };
                                ?>
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium <?php echo e($typeColor); ?>"><?php echo e($t->type_transfert_label); ?></span>
                            </td>
                            <td class="px-4 py-3 text-gray-900 dark:text-gray-100"><?php echo e($t->source_nom); ?></td>
                            <td class="px-4 py-3 text-gray-900 dark:text-gray-100"><?php echo e($t->destination_nom); ?></td>
                            <td class="px-4 py-3 text-right font-mono text-blue-600 dark:text-blue-400"><?php echo e(number_format($t->montant, 2)); ?></td>
                            <td class="px-4 py-3">
                                <?php
                                    $sBadge = match($t->statut) { 'VALIDE' => 'bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200', 'BROUILLON' => 'bg-gray-100 text-gray-800 dark:bg-gray-900 dark:text-gray-200', 'ANNULE' => 'bg-red-100 text-red-800 dark:bg-red-900 dark:text-red-200', default => 'bg-gray-100 text-gray-800' };
                                ?>
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium <?php echo e($sBadge); ?>"><?php echo e(ucfirst($t->statut)); ?></span>
                            </td>
                            <td class="px-4 py-3 text-right">
                                <button wire:click="$dispatch('openEditTransfert', { id: <?php echo e($t->id); ?> })" class="inline-flex items-center px-3 py-1.5 bg-blue-50 hover:bg-blue-100 text-blue-700 text-xs font-medium rounded-lg transition-colors dark:bg-blue-900/30 dark:text-blue-300 dark:hover:bg-blue-900/50">
                                    <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                    Détail
                                </button>
                            </td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <tr>
                            <td colspan="7" class="px-4 py-12 text-center">
                                <p class="text-gray-500 dark:text-gray-400 font-medium">Aucun transfert trouvé</p>
                            </td>
                        </tr>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </tbody>
            </table>
        </div>

        <div class="px-4 py-3 border-t border-gray-200 dark:border-gray-700">
            <div class="flex items-center justify-between">
                <p class="text-sm text-gray-500 dark:text-gray-400">Total : <?php echo e($transferts->total()); ?> transfert(s)</p>
                <div><?php echo e($transferts->links()); ?></div>
            </div>
        </div>
    </div>

    <?php
$__split = function ($name, $params = []) {
    return [$name, $params];
};
[$__name, $__params] = $__split('tresorerie.transfert-form');

$__key = null;

$__key ??= \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::generateKey('lw-1419813362-0', $__key);

$__html = app('livewire')->mount($__name, $__params, $__key);

echo $__html;

unset($__html);
unset($__key);
unset($__name);
unset($__params);
unset($__split);
if (isset($__slots)) unset($__slots);
?>
</div>
<?php /**PATH C:\xampp\htdocs\app_apvong\resources\views/livewire/tresorerie/transfert-list.blade.php ENDPATH**/ ?>