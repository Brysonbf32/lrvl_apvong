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
<div class="space-y-6">
    <?php
$__split = function ($name, $params = []) {
    return [$name, $params];
};
[$__name, $__params] = $__split('rapports.etat-financier-list');

$__key = null;

$__key ??= \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::generateKey('lw-4008702482-0', $__key);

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
<?php endif; ?><?php /**PATH C:\xampp\htdocs\app_apvong\resources\views\livewire\rapports\etats.blade.php ENDPATH**/ ?>