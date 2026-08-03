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

    <?php
$__split = function ($name, $params = []) {
    return [$name, $params];
};
[$__name, $__params] = $__split('comptabilite.balance-auxiliaire-list');

$__key = null;

$__key ??= \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::generateKey('lw-3531629649-0', $__key);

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
<?php endif; ?><?php /**PATH C:\xampp\htdocs\app_apvong\resources\views\livewire\comptabilite\balance-auxiliaire.blade.php ENDPATH**/ ?>