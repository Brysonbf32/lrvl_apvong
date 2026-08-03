
<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames(([
    'type' => 'Document',
    'reference' => null,
    'statut' => null,
    'organisation' => [],
    'generateur' => null,
    'date_impression' => null,
    'soustitre' => null,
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
    'type' => 'Document',
    'reference' => null,
    'statut' => null,
    'organisation' => [],
    'generateur' => null,
    'date_impression' => null,
    'soustitre' => null,
]), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <title><?php echo e($type); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($reference): ?> — <?php echo e($reference); ?><?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?></title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: 'DejaVu Sans', Arial, sans-serif;
            font-size: 11px;
            color: #1f2937;
            line-height: 1.45;
        }
        .page { position: relative; }

        /* ===== En-tête ===== */
        .document-header {
            border-bottom: 3px solid #4f46e5;
            padding-bottom: 12px;
            margin-bottom: 18px;
            display: table;
            width: 100%;
        }
        .org-block { display: table-cell; vertical-align: middle; }
        .org-logo { display: table-cell; vertical-align: middle; width: 84px; text-align: left; }
        .org-logo img { max-width: 80px; max-height: 60px; }
        .org-name { font-size: 16px; font-weight: 700; color: #4f46e5; text-transform: uppercase; letter-spacing: 0.5px; }
        .org-line { font-size: 10px; color: #6b7280; }
        .doc-type { display: table-cell; vertical-align: middle; text-align: right; width: 45%; }
        .doc-type h1 { font-size: 15px; color: #111827; font-weight: 700; }
        .doc-type .ref { font-size: 11px; font-weight: 600; color: #4f46e5; }

        /* ===== Statut ===== */
        .status-badge {
            display: inline-block;
            padding: 2px 10px;
            border-radius: 10px;
            font-size: 9px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        .status-ACTIVE, .status-VALIDE, .status-ACTIF, .status-PAYE, .status-COMPTABILISE { background: #dcfce7; color: #166534; }
        .status-BROUILLON, .status-EN_ATTENTE, .status-ATTENDUE, .status-PREVU, .status-prevu { background: #fef9c3; color: #854d0e; }
        .status-ANNULE, .status-SUSPENDU, .status-REJETE { background: #fee2e2; color: #991b1b; }
        .status-INACTIVE, .status-TERMINE { background: #f3f4f6; color: #374151; }

        /* ===== Méta info ===== */
        .meta-table { width: 100%; border-collapse: collapse; margin-bottom: 16px; }
        .meta-table td { padding: 3px 6px; font-size: 10px; }
        .meta-label { color: #6b7280; width: 22%; }

        /* ===== Contenu ===== */
        .document-body { margin-bottom: 24px; }

        /* ===== Tableaux de lignes ===== */
        table.data { width: 100%; border-collapse: collapse; margin-bottom: 16px; }
        table.data th {
            background: #eef2ff;
            color: #3730a3;
            font-weight: 700;
            font-size: 10px;
            text-align: left;
            padding: 7px 8px;
            border: 1px solid #c7d2fe;
        }
        table.data td { padding: 6px 8px; border: 1px solid #e5e7eb; font-size: 10.5px; vertical-align: top; }
        table.data tr:nth-child(even) td { background: #fafafa; }
        .num { text-align: right; font-variant-numeric: tabular-nums; }
        .total-row td { font-weight: 700; background: #eef2ff !important; }

        /* ===== Totaux ===== */
        .totals { width: 100%; margin-bottom: 18px; }
        .totals table { width: 45%; margin-left: auto; border-collapse: collapse; }
        .totals td { padding: 4px 8px; border: 1px solid #e5e7eb; font-size: 10.5px; }
        .totals .label { background: #f9fafb; color: #374151; }
        .totals .grand { font-size: 13px; font-weight: 700; background: #4f46e5; color: #fff; }

        /* ===== Signatures ===== */
        .signatures { width: 100%; margin-top: 34px; }
        .signatures .sig-col { display: inline-block; width: 45%; vertical-align: top; }
        .signatures .sig-space { margin-top: 46px; border-top: 1px solid #9ca3af; padding-top: 4px; font-size: 10px; color: #374151; }

        /* ===== Pied de page ===== */
        .document-footer {
            margin-top: 26px;
            padding-top: 8px;
            border-top: 2px solid #4f46e5;
            font-size: 9px;
            color: #6b7280;
            display: table;
            width: 100%;
        }
        .document-footer .left, .document-footer .right { display: table-cell; }
        .document-footer .right { text-align: right; }

        .page-number {
            position: fixed;
            bottom: -8px;
            right: 0;
            font-size: 9px;
            color: #6b7280;
        }
        @page { margin: 20px 22px 26px 22px; }
    </style>
</head>
<body>
<div class="page">

    <!-- ===== EN-TÊTE ===== -->
    <div class="document-header">
        <div class="org-logo">
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($organisation['logo'] ?? null): ?>
                <img src="<?php echo e($organisation['logo']); ?>" alt="Logo">
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        </div>
        <div class="org-block">
            <div class="org-name"><?php echo e($organisation['nom'] ?? config('app.name')); ?></div>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(!empty($organisation['adresse'])): ?>
                <div class="org-line"><?php echo e($organisation['adresse']); ?></div>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            <div class="org-line">
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(!empty($organisation['telephone'])): ?> Tél : <?php echo e($organisation['telephone']); ?> <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(!empty($organisation['email'])): ?> | <?php echo e($organisation['email']); ?> <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(!empty($organisation['site_web'])): ?> | <?php echo e($organisation['site_web']); ?> <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </div>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(!empty($organisation['registre'])): ?>
                <div class="org-line">RCCM : <?php echo e($organisation['registre']); ?></div>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        </div>
        <div class="doc-type">
            <h1><?php echo e($type); ?></h1>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($reference): ?>
                <div class="ref">N° <?php echo e($reference); ?></div>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($statut): ?>
                <div style="margin-top:4px;">
                    <span class="status-badge status-<?php echo e(\Illuminate\Support\Str::upper((string) $statut)); ?>"><?php echo e($statut); ?></span>
                </div>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($soustitre): ?>
                <div style="font-size:10px;color:#6b7280;margin-top:3px;"><?php echo e($soustitre); ?></div>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        </div>
    </div>

    <!-- ===== CORPS ===== -->
    <div class="document-body">
        <?php echo e($slot); ?>

    </div>

    <!-- ===== PIED DE PAGE ===== -->
    <div class="document-footer">
        <div class="left">
            Document généré par l'ERP le <?php echo e(($date_impression ?? now())->format('d/m/Y à H:i')); ?>

            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($generateur): ?>
                par <?php echo e($generateur->prenom ?? ''); ?> <?php echo e($generateur->nom ?? ''); ?>

            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        </div>
        <div class="right">
            <?php echo e($organisation['nom'] ?? config('app.name')); ?> — Document traçable & sécurisé
        </div>
    </div>
</div>
</body>
</html>
<?php /**PATH C:\xampp\htdocs\app_apvong\resources\views\components\document\layout.blade.php ENDPATH**/ ?>