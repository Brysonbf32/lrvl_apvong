<div x-data="{ show: true }" x-show="show" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 -translate-y-2" x-transition:enter-end="opacity-100 translate-y-0" x-transition:leave="transition ease-in duration-200" x-transition:leave-start="opacity-100 translate-y-0" x-transition:leave-end="opacity-0 -translate-y-2" class="rounded-xl border p-4 shadow-lg <?php echo e($type === 'success' ? 'bg-green-50 border-green-200 dark:bg-green-900/30 dark:border-green-800' : ''); ?><?php echo e($type === 'info' ? 'bg-blue-50 border-blue-200 dark:bg-blue-900/30 dark:border-blue-800' : ''); ?><?php echo e($type === 'warning' ? 'bg-yellow-50 border-yellow-200 dark:bg-yellow-900/30 dark:border-yellow-800' : ''); ?><?php echo e($type === 'error' ? 'bg-red-50 border-red-200 dark:bg-red-900/30 dark:border-red-800' : ''); ?>" role="alert">
    <div class="flex items-start gap-3">
        <div class="flex-shrink-0 mt-0.5">
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($type === 'success'): ?>
            <svg class="w-5 h-5 text-green-600 dark:text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            <?php elseif($type === 'info'): ?>
            <svg class="w-5 h-5 text-blue-600 dark:text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            <?php elseif($type === 'warning'): ?>
            <svg class="w-5 h-5 text-yellow-600 dark:text-yellow-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L3.34 16.5c-.77.833.192 2.5 1.732 2.5z"/></svg>
            <?php elseif($type === 'error'): ?>
            <svg class="w-5 h-5 text-red-600 dark:text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        </div>
        <div class="flex-1 min-w-0">
            <p class="text-sm font-medium <?php echo e($type === 'success' ? 'text-green-800 dark:text-green-200' : ''); ?><?php echo e($type === 'info' ? 'text-blue-800 dark:text-blue-200' : ''); ?><?php echo e($type === 'warning' ? 'text-yellow-800 dark:text-yellow-200' : ''); ?><?php echo e($type === 'error' ? 'text-red-800 dark:text-red-200' : ''); ?>">
                <?php echo e($title); ?>

            </p>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($slot->isNotEmpty()): ?>
            <div class="mt-1 text-sm <?php echo e($type === 'success' ? 'text-green-700 dark:text-green-300' : ''); ?><?php echo e($type === 'info' ? 'text-blue-700 dark:text-blue-300' : ''); ?><?php echo e($type === 'warning' ? 'text-yellow-700 dark:text-yellow-300' : ''); ?><?php echo e($type === 'error' ? 'text-red-700 dark:text-red-300' : ''); ?>">
                <?php echo e($slot); ?>

            </div>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        </div>
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($dismissible ?? true): ?>
        <button @click="show = false" class="flex-shrink-0 <?php echo e($type === 'success' ? 'text-green-500 hover:text-green-700 dark:text-green-400 dark:hover:text-green-200' : ''); ?><?php echo e($type === 'info' ? 'text-blue-500 hover:text-blue-700 dark:text-blue-400 dark:hover:text-blue-200' : ''); ?><?php echo e($type === 'warning' ? 'text-yellow-500 hover:text-yellow-700 dark:text-yellow-400 dark:hover:text-yellow-200' : ''); ?><?php echo e($type === 'error' ? 'text-red-500 hover:text-red-700 dark:text-red-400 dark:hover:text-red-200' : ''); ?>">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
        </button>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
    </div>
</div>
<?php /**PATH C:\xampp\htdocs\app_apvong\resources\views/components/alert.blade.php ENDPATH**/ ?>