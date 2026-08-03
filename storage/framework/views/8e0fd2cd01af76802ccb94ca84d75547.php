<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames(([
    'mouvement' => null,
    'mouvements' => [],
    'montant' => null,
    'tiers' => null,
    'motif' => null,
    'date' => null,
    'reference' => null,
    'caisse' => null,
    'banque' => null,
    'moyen' => null,
    'emetteur' => null,
    'beneficiaire' => null,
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
    'mouvement' => null,
    'mouvements' => [],
    'montant' => null,
    'tiers' => null,
    'motif' => null,
    'date' => null,
    'reference' => null,
    'caisse' => null,
    'banque' => null,
    'moyen' => null,
    'emetteur' => null,
    'beneficiaire' => null,
]), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>
<?php if (isset($component)) { $__componentOriginal104b32c90243a40aa4f683ea228dde8c = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal104b32c90243a40aa4f683ea228dde8c = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.document.layout','data' => ['type' => 'Reçu d\'encaissement','reference' => $reference ?? $mouvement?->reference_number ?? $mouvement?->reference,'statut' => $mouvement?->statut ?? 'valide','organisation' => $organisation ?? [],'generateur' => $generateur ?? null,'dateImpression' => $date_impression ?? now()]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('document.layout'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['type' => 'Reçu d\'encaissement','reference' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($reference ?? $mouvement?->reference_number ?? $mouvement?->reference),'statut' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($mouvement?->statut ?? 'valide'),'organisation' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($organisation ?? []),'generateur' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($generateur ?? null),'date_impression' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($date_impression ?? now())]); ?>
    <?php
        $montant = $montant ?? $mouvement?->montant;
        $date = $date ?? $mouvement?->date_mouvement?->format('d/m/Y');
        $tiers = $tiers ?? $mouvement?->tiers;
        $motif = $motif ?? $mouvement?->motif;
        $caisse = $caisse ?? $mouvement?->caisse?->nom;
        $banque = $banque ?? $mouvement?->banque?->nom_banque;
        $devise = $organisation['devise'] ?? 'USD';
    ?>

    <?php if (isset($component)) { $__componentOriginalad0d92f64925aadacb56bf800935e73a = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalad0d92f64925aadacb56bf800935e73a = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.document.meta','data' => ['items' => [
        'Date de l\'opération' => $date,
        'Tiers / Client' => $tiers,
        'Compte de destination' => $caisse ? 'Caisse — ' . $caisse : ($banque ? 'Banque — ' . $banque : '—'),
        'Motif' => $motif,
        'Mode de paiement' => $moyen ?? $mouvement?->payment_method,
        'Opérateur' => $mouvement?->creePar ? ($mouvement->creePar->prenom . ' ' . $mouvement->creePar->nom) : ($emetteur ?? '—'),
    ]]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('document.meta'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['items' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute([
        'Date de l\'opération' => $date,
        'Tiers / Client' => $tiers,
        'Compte de destination' => $caisse ? 'Caisse — ' . $caisse : ($banque ? 'Banque — ' . $banque : '—'),
        'Motif' => $motif,
        'Mode de paiement' => $moyen ?? $mouvement?->payment_method,
        'Opérateur' => $mouvement?->creePar ? ($mouvement->creePar->prenom . ' ' . $mouvement->creePar->nom) : ($emetteur ?? '—'),
    ])]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalad0d92f64925aadacb56bf800935e73a)): ?>
<?php $attributes = $__attributesOriginalad0d92f64925aadacb56bf800935e73a; ?>
<?php unset($__attributesOriginalad0d92f64925aadacb56bf800935e73a); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalad0d92f64925aadacb56bf800935e73a)): ?>
<?php $component = $__componentOriginalad0d92f64925aadacb56bf800935e73a; ?>
<?php unset($__componentOriginalad0d92f64925aadacb56bf800935e73a); ?>
<?php endif; ?>

    <table class="data">
        <thead>
            <tr>
                <th>Désignation</th>
                <th style="text-align:right;">Montant</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>Encaissement — <?php echo e($motif ?? 'Opération de trésorerie'); ?></td>
                <td class="num"><?php echo e(number_format((float) $montant, 2, ',', ' ')); ?> <?php echo e($devise); ?></td>
            </tr>
        </tbody>
    </table>

    <?php if (isset($component)) { $__componentOriginal8772ae7ba9e9a3a2e806e63c2d6b35f0 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal8772ae7ba9e9a3a2e806e63c2d6b35f0 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.document.totals','data' => ['rows' => [['label' => 'Montant encaissé', 'value' => number_format((float) $montant, 2, ',', ' ') . ' ' . $devise]],'grandLabel' => 'Total reçu','grandValue' => number_format((float) $montant, 2, ',', ' ') . ' ' . $devise]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('document.totals'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['rows' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute([['label' => 'Montant encaissé', 'value' => number_format((float) $montant, 2, ',', ' ') . ' ' . $devise]]),'grand-label' => 'Total reçu','grand-value' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(number_format((float) $montant, 2, ',', ' ') . ' ' . $devise)]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal8772ae7ba9e9a3a2e806e63c2d6b35f0)): ?>
<?php $attributes = $__attributesOriginal8772ae7ba9e9a3a2e806e63c2d6b35f0; ?>
<?php unset($__attributesOriginal8772ae7ba9e9a3a2e806e63c2d6b35f0); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal8772ae7ba9e9a3a2e806e63c2d6b35f0)): ?>
<?php $component = $__componentOriginal8772ae7ba9e9a3a2e806e63c2d6b35f0; ?>
<?php unset($__componentOriginal8772ae7ba9e9a3a2e806e63c2d6b35f0); ?>
<?php endif; ?>

    <p style="font-size:10px;color:#374151;margin-top:6px;">
        Montant en lettres : <b><?php echo e(\App\Helpers\MontantEnLettres::convertir((float) $montant, $devise)); ?></b>
    </p>

    <?php if (isset($component)) { $__componentOriginald0798a8611543a7d794dd094b62919d9 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginald0798a8611543a7d794dd094b62919d9 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.document.signatures','data' => ['leftLabel' => 'Le caissier / Trésorier','leftName' => $mouvement?->creePar ? ($mouvement->creePar->prenom . ' ' . $mouvement->creePar->nom) : null,'rightLabel' => 'Le déposant','rightName' => $tiers]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('document.signatures'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['left-label' => 'Le caissier / Trésorier','left-name' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($mouvement?->creePar ? ($mouvement->creePar->prenom . ' ' . $mouvement->creePar->nom) : null),'right-label' => 'Le déposant','right-name' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($tiers)]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginald0798a8611543a7d794dd094b62919d9)): ?>
<?php $attributes = $__attributesOriginald0798a8611543a7d794dd094b62919d9; ?>
<?php unset($__attributesOriginald0798a8611543a7d794dd094b62919d9); ?>
<?php endif; ?>
<?php if (isset($__componentOriginald0798a8611543a7d794dd094b62919d9)): ?>
<?php $component = $__componentOriginald0798a8611543a7d794dd094b62919d9; ?>
<?php unset($__componentOriginald0798a8611543a7d794dd094b62919d9); ?>
<?php endif; ?>
 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal104b32c90243a40aa4f683ea228dde8c)): ?>
<?php $attributes = $__attributesOriginal104b32c90243a40aa4f683ea228dde8c; ?>
<?php unset($__attributesOriginal104b32c90243a40aa4f683ea228dde8c); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal104b32c90243a40aa4f683ea228dde8c)): ?>
<?php $component = $__componentOriginal104b32c90243a40aa4f683ea228dde8c; ?>
<?php unset($__componentOriginal104b32c90243a40aa4f683ea228dde8c); ?>
<?php endif; ?><?php /**PATH C:\xampp\htdocs\app_apvong\resources\views\pdf\tresorerie\recu-encaissement.blade.php ENDPATH**/ ?>