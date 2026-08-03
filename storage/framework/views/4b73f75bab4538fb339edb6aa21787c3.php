<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <title>Journal des écritures comptables</title>
    <style>
        * { box-sizing: border-box; }
        body { font-family: 'Segoe UI', Arial, sans-serif; color: #111827; margin: 0; padding: 24px; font-size: 12px; }
        .header { text-align: center; margin-bottom: 20px; }
        .header h1 { font-size: 20px; margin: 0 0 4px; }
        .header p { margin: 2px 0; color: #374151; }
        table { width: 100%; border-collapse: collapse; }
        th { background: #f3f4f6; text-align: left; font-weight: 600; border: 1px solid #d1d5db; padding: 6px 8px; }
        td { border: 1px solid #d1d5db; padding: 5px 8px; }
        .num { text-align: right; font-variant-numeric: tabular-nums; }
        .footer { margin-top: 24px; font-size: 11px; color: #6b7280; text-align: center; }
        .actions { margin-bottom: 16px; }
        .actions button { padding: 8px 16px; background: #4f46e5; color: #fff; border: none; border-radius: 6px; cursor: pointer; font-size: 13px; }
        .no-print { display: block; }
        @media print {
            .no-print { display: none; }
            body { padding: 8px; }
            th { background: #f3f4f6 !important; -webkit-print-color-adjust: exact; }
        }
    </style>
</head>
<body>
    <div class="no-print actions">
        <button onclick="window.print()">Imprimer / Enregistrer en PDF</button>
    </div>

    <div class="header">
        <h1>Journal des écritures comptables</h1>
        <p><?php echo e(config('app.name')); ?> — Édité le <?php echo e(now()->format('d/m/Y H:i')); ?> par <?php echo e(auth()->user()->prenom); ?> <?php echo e(auth()->user()->nom); ?></p>
        <p><?php echo e($ecritures->count()); ?> écriture(s)</p>
    </div>

    <table>
        <thead>
            <tr>
                <th>N° Écriture</th>
                <th>Journal</th>
                <th>Date</th>
                <th>Libellé</th>
                <th>Pièce</th>
                <th>Module</th>
                <th>Débit</th>
                <th>Crédit</th>
                <th>Statut</th>
            </tr>
        </thead>
        <tbody>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $ecritures; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $ecriture): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <?php
                    $debit = (float) $ecriture->lignes->sum('debit');
                    $credit = (float) $ecriture->lignes->sum('credit');
                ?>
                <tr>
                    <td><?php echo e($ecriture->numero_ecriture); ?></td>
                    <td><?php echo e($ecriture->journal?->code); ?></td>
                    <td><?php echo e($ecriture->date_ecriture?->format('d/m/Y')); ?></td>
                    <td><?php echo e($ecriture->libelle); ?></td>
                    <td><?php echo e($ecriture->reference_piece ?? ''); ?></td>
                    <td><?php echo e($ecriture->module_source_label); ?></td>
                    <td class="num"><?php echo e(number_format($debit, 2, ',', ' ')); ?></td>
                    <td class="num"><?php echo e(number_format($credit, 2, ',', ' ')); ?></td>
                    <td><?php echo e($ecriture->statut); ?></td>
                </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        </tbody>
    </table>

    <div class="footer">
        Document généré par l'application ERP — Les montants sont exprimés en USD.
    </div>
</body>
</html>
<?php /**PATH C:\xampp\htdocs\app_apvong\resources\views/comptabilite/ecritures-impression.blade.php ENDPATH**/ ?>