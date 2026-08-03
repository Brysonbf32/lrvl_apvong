<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames(([
    'leftLabel' => 'Signature et cachet du responsable',
    'leftName' => null,
    'rightLabel' => 'Signature et cachet du bénéficiaire',
    'rightName' => null,
]));

foreach ($attributes->all() as $__key => $__value) {
    if (in_array($__key, $__propNames)) {
        $$__key = $$__key ?? $__value;
    } else {
        $__newAttributes[$__key] = $__value;
    }
}

$attributes = new \Illuminate\View\ComponentAttributeBag($__newAttributes);

unset($__propNames);
unset($__newAttributes);

foreach (array_filter(([
    'leftLabel' => 'Signature et cachet du responsable',
    'leftName' => null,
    'rightLabel' => 'Signature et cachet du bénéficiaire',
    'rightName' => null,
]), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>
<div class="signatures">
    <div class="sig-col">
        <div class="sig-space"><?php echo e($leftLabel); ?><?php echo $leftName ? ' — <b>' . e($leftName) . '</b>' : ''; ?></div>
    </div>
    <div class="sig-col" style="margin-left:10%;">
        <div class="sig-space"><?php echo e($rightLabel); ?><?php echo $rightName ? ' — <b>' . e($rightName) . '</b>' : ''; ?></div>
    </div>
</div>
<?php /**PATH C:\xampp\htdocs\app_apvong\resources\views\components\document\signatures.blade.php ENDPATH**/ ?>