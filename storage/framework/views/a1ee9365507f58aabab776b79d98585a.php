<?php if (isset($component)) { $__componentOriginal80855cc925f2b85eedeed7fe3700c6f8 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal80855cc925f2b85eedeed7fe3700c6f8 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.layouts.erp','data' => []] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('layouts.erp'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
<div x-data="{
    notifications: [],
    add(type, message) {
        this.notifications.push({ id: Date.now(), type, message });
        setTimeout(() => { this.notifications.shift(); }, 4000);
    }
}" @notify.window="add($event.detail.type, $event.detail.message)" class="space-y-6">
    <template x-for="notif in notifications" x-key="notif.id">
        <div x-show="notif" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-2" x-transition:enter-end="opacity-100 translate-y-0" x-transition:leave="transition ease-in duration-200" x-transition:leave-start="opacity-100 translate-y-0" x-transition:leave-end="opacity-0 translate-y-2" class="fixed top-4 right-4 z-[100] px-4 py-3 rounded-lg shadow-lg text-sm font-medium"
            :class="notif.type === 'success' ? 'bg-green-600 text-white' : notif.type === 'error' ? 'bg-red-600 text-white' : 'bg-indigo-600 text-white'"
            x-text="notif.message">
        </div>
    </template>

    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-900 dark:text-white">Encaissements</h1>
            <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">Saisie rapide des entrées de fonds</p>
        </div>
        <button wire:click="$dispatch('openCreateEncaissement')" class="inline-flex items-center px-4 py-2 bg-green-600 hover:bg-green-700 text-white text-sm font-medium rounded-lg transition-colors">
            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/></svg>
            Nouvel encaissement
        </button>
    </div>

    <?php
$__split = function ($name, $params = []) {
    return [$name, $params];
};
[$__name, $__params] = $__split('tresorerie.mouvement-tresorerie-list', ['selectedType' => 'encaissement']);

$__key = null;

$__key ??= \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::generateKey('lw-3059578222-0', $__key);

$__html = app('livewire')->mount($__name, $__params, $__key);

echo $__html;

unset($__html);
unset($__key);
unset($__name);
unset($__params);
unset($__split);
if (isset($__slots)) unset($__slots);
?>

    <?php
$__split = function ($name, $params = []) {
    return [$name, $params];
};
[$__name, $__params] = $__split('tresorerie.encaissement-form');

$__key = null;

$__key ??= \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::generateKey('lw-3059578222-1', $__key);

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
 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal80855cc925f2b85eedeed7fe3700c6f8)): ?>
<?php $attributes = $__attributesOriginal80855cc925f2b85eedeed7fe3700c6f8; ?>
<?php unset($__attributesOriginal80855cc925f2b85eedeed7fe3700c6f8); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal80855cc925f2b85eedeed7fe3700c6f8)): ?>
<?php $component = $__componentOriginal80855cc925f2b85eedeed7fe3700c6f8; ?>
<?php unset($__componentOriginal80855cc925f2b85eedeed7fe3700c6f8); ?>
<?php endif; ?>
<?php /**PATH C:\xampp\htdocs\app_apvong\resources\views/livewire/tresorerie/encaissements.blade.php ENDPATH**/ ?>