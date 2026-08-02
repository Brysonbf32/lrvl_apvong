<div class="space-y-6">
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-900 dark:text-white">Recrutements</h1>
            <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">Gestion des offres de recrutement</p>
        </div>
        <button wire:click="$dispatch('openRecrutementForm')" class="inline-flex items-center px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-medium rounded-lg transition-colors">
            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
            Nouveau Recrutement
        </button>
    </div>

    <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700">
        <div class="p-4 border-b border-gray-200 dark:border-gray-700">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Recherche</label>
                    <input type="text" wire:model.live.debounce.300ms="search" placeholder="Titre de l'offre..." class="w-full pl-3 pr-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-gray-50 dark:bg-gray-700 text-gray-900 dark:text-gray-100 text-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Statut</label>
                    <select wire:model.live="selectedStatut" class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-gray-50 dark:bg-gray-700 text-gray-900 dark:text-gray-100 text-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                        <option value="">Tous les statuts</option>
                        <option value="PUBLIE">Publié</option>
                        <option value="EN_COURS">En cours</option>
                        <option value="CLOTURE">Clôturé</option>
                        <option value="ANNULE">Annulé</option>
                    </select>
                </div>
            </div>
        </div>

        <div wire:loading wire:target="search, selectedStatut" class="p-4 text-center text-sm text-gray-500 dark:text-gray-400 border-b border-gray-200 dark:border-gray-700">
            <svg class="inline w-5 h-5 mr-2 animate-spin text-indigo-600" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"/></svg>
            Chargement...
        </div>

        <div class="overflow-x-auto">
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($recrutements->count()): ?>
                <table class="w-full text-sm">
                    <thead class="bg-gray-50 dark:bg-gray-700/50 text-gray-600 dark:text-gray-300 text-xs uppercase tracking-wider">
                        <tr>
                            <th class="px-4 py-3 text-left font-medium">Titre de l'offre</th>
                            <th class="px-4 py-3 text-left font-medium">Poste</th>
                            <th class="px-4 py-3 text-left font-medium">Publication</th>
                            <th class="px-4 py-3 text-left font-medium">Clôture</th>
                            <th class="px-4 py-3 text-center font-medium">Candidats</th>
                            <th class="px-4 py-3 text-left font-medium">Statut</th>
                            <th class="px-4 py-3 text-right font-medium">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $recrutements; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $recrutement): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <tr wire:key="recrutement-<?php echo e($recrutement->id); ?>" class="hover:bg-gray-50 dark:hover:bg-gray-700/30 transition-colors">
                                <td class="px-4 py-3 font-medium text-gray-900 dark:text-white"><?php echo e($recrutement->titre_offre); ?></td>
                                <td class="px-4 py-3 text-gray-600 dark:text-gray-400"><?php echo e($recrutement->poste?->titre ?? '—'); ?></td>
                                <td class="px-4 py-3 text-gray-900 dark:text-gray-100"><?php echo e($recrutement->date_publication?->format('d/m/Y')); ?></td>
                                <td class="px-4 py-3 text-gray-900 dark:text-gray-100"><?php echo e($recrutement->date_cloture?->format('d/m/Y') ?? '—'); ?></td>
                                <td class="px-4 py-3 text-center font-mono text-gray-900 dark:text-gray-100"><?php echo e($recrutement->candidats_count); ?></td>
                                <td class="px-4 py-3">
                                    <?php
                                        $badge = match ($recrutement->statut) {
                                            'PUBLIE' => 'bg-green-100 text-green-700 dark:bg-green-900/30 dark:text-green-400',
                                            'EN_COURS' => 'bg-blue-100 text-blue-700 dark:bg-blue-900/30 dark:text-blue-400',
                                            'CLOTURE' => 'bg-gray-100 text-gray-700 dark:bg-gray-900/30 dark:text-gray-400',
                                            'ANNULE' => 'bg-red-100 text-red-700 dark:bg-red-900/30 dark:text-red-400',
                                            default => 'bg-gray-100 text-gray-700 dark:bg-gray-900/30 dark:text-gray-400',
                                        };
                                    ?>
                                    <span class="inline-flex px-2.5 py-0.5 rounded-full text-xs font-medium <?php echo e($badge); ?>">
                                        <?php echo e(str_replace('_', ' ', $recrutement->statut)); ?>

                                    </span>
                                </td>
                                <td class="px-4 py-3 text-right">
                                    <button wire:click="$dispatch('openEditRecrutement', { id: <?php echo e($recrutement->id); ?> })" class="text-indigo-600 hover:text-indigo-800 dark:text-indigo-400 dark:hover:text-indigo-200 font-medium text-sm mr-3">
                                        Modifier
                                    </button>
                                    <button wire:click="delete(<?php echo e($recrutement->id); ?>)" wire:confirm="Supprimer ce recrutement ?" class="text-red-600 hover:text-red-800 dark:text-red-400 dark:hover:text-red-200 font-medium text-sm">
                                        Supprimer
                                    </button>
                                </td>
                            </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </tbody>
                </table>
                <div class="p-4 border-t border-gray-200 dark:border-gray-700">
                    <?php echo e($recrutements->links()); ?>

                </div>
            <?php else: ?>
                <div class="p-12 text-center">
                    <svg class="w-16 h-16 mx-auto text-gray-400 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                    <h3 class="text-lg font-medium text-gray-700 dark:text-gray-300 mb-1">Aucun recrutement trouvé</h3>
                    <p class="text-gray-500 dark:text-gray-400">Modifiez vos filtres ou créez une nouvelle offre.</p>
                </div>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        </div>
    </div>

    <?php
$__split = function ($name, $params = []) {
    return [$name, $params];
};
[$__name, $__params] = $__split('rh.recrutement-form');

$__key = null;

$__key ??= \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::generateKey('lw-2896149304-0', $__key);

$__html = app('livewire')->mount($__name, $__params, $__key);

echo $__html;

unset($__html);
unset($__key);
unset($__name);
unset($__params);
unset($__split);
if (isset($__slots)) unset($__slots);
?>
</div><?php /**PATH C:\xampp\htdocs\app_apvong\resources\views\livewire\rh\recrutement-list.blade.php ENDPATH**/ ?>