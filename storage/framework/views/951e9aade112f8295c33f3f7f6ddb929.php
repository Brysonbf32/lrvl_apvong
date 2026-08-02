<!DOCTYPE html>
<html lang="<?php echo e(str_replace('_', '-', app()->getLocale())); ?>" x-data="{ sidebarOpen: true, darkMode: localStorage.getItem('darkMode') === 'true' }" :class="{ 'dark': darkMode }">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="icon" type="image/jpeg" href="/images/apv/logo-apv.jpeg">
    <title><?php echo e(config('app.name', 'APV ERP')); ?></title>
    <?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css', 'resources/js/app.js']); ?>
    <?php echo \Livewire\Mechanisms\FrontendAssets\FrontendAssets::styles(); ?>

</head>
<body class="font-sans antialiased bg-gray-50 dark:bg-gray-900 text-gray-800 dark:text-gray-200">
    <div wire:loading.class="opacity-100" class="fixed top-0 left-0 right-0 z-[200] h-1 bg-gradient-to-r from-emerald-500 to-green-500 opacity-0 transition-opacity duration-200">
        <div class="h-full bg-gradient-to-r from-emerald-400 to-green-400 animate-pulse"></div>
    </div>
    <div x-data="{
        notifications: [],
        add(type, message) {
            this.notifications.push({ id: Date.now(), type, message });
            setTimeout(() => { this.notifications.shift(); }, 4000);
        }
    }" @notify.window="add($event.detail.type, $event.detail.message)">
    <template x-for="notif in notifications" x-key="notif.id">
        <div x-show="notif" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-2" x-transition:enter-end="opacity-100 translate-y-0" x-transition:leave="transition ease-in duration-200" x-transition:leave-start="opacity-100 translate-y-0" x-transition:leave-end="opacity-0 translate-y-2" class="fixed top-4 right-4 z-[100] px-4 py-3 rounded-lg shadow-lg text-sm font-medium"
            :class="notif.type === 'success' ? 'bg-green-600 text-white' : notif.type === 'error' ? 'bg-red-600 text-white' : 'bg-indigo-600 text-white'"
            x-text="notif.message">
        </div>
    </template>
    <div class="flex h-screen overflow-hidden">
        <?php app("livewire")->forceAssetInjection(); ?><div x-persist="<?php echo e('sidebar'); ?>">
        <aside wire:ignore x-show="sidebarOpen" x-transition:enter="transition ease-in-out duration-300" x-transition:enter-start="-translate-x-full" x-transition:enter-end="translate-x-0" class="fixed inset-y-0 left-0 z-30 w-64 bg-white dark:bg-gray-800 border-r border-gray-200 dark:border-gray-700 shadow-sm lg:static lg:translate-x-0">
            <div class="flex items-center justify-between h-16 px-4 border-b border-gray-200 dark:border-gray-700">
                <div class="flex items-center space-x-2">
                    <img src="/images/apv/logo-apv.jpeg" alt="APV" class="h-9 w-auto rounded-lg">
                    <span class="text-lg font-bold text-indigo-600 dark:text-indigo-400">APV ERP</span>
                </div>
                <button @click="sidebarOpen = false" class="lg:hidden text-gray-500 hover:text-gray-700 dark:text-gray-400 dark:hover:text-gray-200">&times;</button>
            </div>
            <nav class="overflow-y-auto h-[calc(100vh-4rem)] px-2 py-4 space-y-1">
                <?php if (isset($component)) { $__componentOriginal5bfd3bb159ce0000260348a653d76773 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal5bfd3bb159ce0000260348a653d76773 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.sidebar-item','data' => ['icon' => 'grid','label' => 'Dashboard','route' => 'dashboard']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('sidebar-item'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['icon' => 'grid','label' => 'Dashboard','route' => 'dashboard']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal5bfd3bb159ce0000260348a653d76773)): ?>
<?php $attributes = $__attributesOriginal5bfd3bb159ce0000260348a653d76773; ?>
<?php unset($__attributesOriginal5bfd3bb159ce0000260348a653d76773); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal5bfd3bb159ce0000260348a653d76773)): ?>
<?php $component = $__componentOriginal5bfd3bb159ce0000260348a653d76773; ?>
<?php unset($__componentOriginal5bfd3bb159ce0000260348a653d76773); ?>
<?php endif; ?>
                <?php
                    $userPerms = auth()->user()->getAllPermissions()->pluck('name')->toArray();
                    $has = fn($p) => in_array($p, $userPerms);
                    $comptaItems = array_values(array_filter([['label' => 'Plan Comptable', 'route' => 'comptabilite.plan-comptable', 'perm' => 'compabilite.plan-comptable.lister'], ['label' => 'Journaux', 'route' => 'comptabilite.journaux', 'perm' => 'compabilite.journal.lister'], ['label' => 'Écritures', 'route' => 'comptabilite.ecritures', 'perm' => 'compabilite.ecriture.lister'], ['label' => 'Balance', 'route' => 'comptabilite.balance', 'perm' => 'compabilite.etat.balance'], ['label' => 'TVA', 'route' => 'comptabilite.tva', 'perm' => 'compabilite.tva.lister'], ['label' => 'Budgets', 'route' => 'comptabilite.budgets', 'perm' => 'compabilite.budget.lister']], fn($i) => $has($i['perm'])));
                    $tresoItems = array_values(array_filter([['label' => 'Caisses', 'route' => 'tresorerie.caisses', 'perm' => 'tresorerie.caisse.lister'], ['label' => 'Banques', 'route' => 'tresorerie.banques', 'perm' => 'tresorerie.banque.lister'], ['label' => 'Journal', 'route' => 'tresorerie.journal', 'perm' => 'tresorerie.mouvement.lister'], ['label' => 'Encaissements', 'route' => 'tresorerie.encaissements', 'perm' => 'tresorerie.mouvement.lister'], ['label' => 'Décaissements', 'route' => 'tresorerie.decaissements', 'perm' => 'tresorerie.mouvement.lister'], ['label' => 'Transferts', 'route' => 'tresorerie.transferts', 'perm' => 'tresorerie.mouvement.lister'], ['label' => 'Demandes Paiement', 'route' => 'tresorerie.demandes-paiement', 'perm' => 'tresorerie.mouvement.lister'], ['label' => 'Rapprochements', 'route' => 'tresorerie.rapprochements', 'perm' => 'tresorerie.rapprochement.lister'], ['label' => 'Bailleurs', 'route' => 'tresorerie.bailleurs', 'perm' => 'tresorerie.bailleur.lister'], ['label' => 'Financements', 'route' => 'tresorerie.financements', 'perm' => 'tresorerie.financement.lister'], ['label' => 'AGR', 'route' => 'tresorerie.agr', 'perm' => 'tresorerie.agr.lister']], fn($i) => $has($i['perm'])));
                    $rhItems = array_values(array_filter([['label' => 'Employés', 'route' => 'rh.employes', 'perm' => 'rh.employe.lister'], ['label' => 'Départements', 'route' => 'rh.departements', 'perm' => 'rh.departement.lister'], ['label' => 'Présences', 'route' => 'rh.presences', 'perm' => 'rh.presence.lister'], ['label' => 'Congés', 'route' => 'rh.conges', 'perm' => 'rh.conge.lister'], ['label' => 'Évaluations', 'route' => 'rh.evaluations', 'perm' => 'rh.evaluation.lister'], ['label' => 'Recrutements', 'route' => 'rh.recrutements', 'perm' => 'rh.recrutement.lister'], ['label' => 'Formations', 'route' => 'rh.formations', 'perm' => 'rh.formation.lister']], fn($i) => $has($i['perm'])));
                    $immoItems = array_values(array_filter([['label' => 'Inventaire', 'route' => 'immobilisations.index', 'perm' => 'immobilisation.lister'], ['label' => 'Amortissements', 'route' => 'immobilisations.amortissements', 'perm' => 'immobilisation.amortissement.calculer'], ['label' => 'Maintenances', 'route' => 'immobilisations.maintenances', 'perm' => 'immobilisation.lister'], ['label' => 'Cessions', 'route' => 'immobilisations.cessions', 'perm' => 'immobilisation.cession.creer']], fn($i) => $has($i['perm'])));
                    $paieItems = array_values(array_filter([['label' => 'Rubriques', 'route' => 'paie.rubriques', 'perm' => 'paie.rubrique.lister'], ['label' => 'Bulletins', 'route' => 'paie.bulletins', 'perm' => 'paie.bulletin.lister'], ['label' => 'Primes', 'route' => 'paie.primes', 'perm' => 'paie.rubrique.lister'], ['label' => 'Paiements', 'route' => 'paie.paiements', 'perm' => 'paie.paiement.effectuer'], ['label' => 'Clôtures', 'route' => 'paie.clotures', 'perm' => 'paie.cloture.ouvrir']], fn($i) => $has($i['perm'])));
                    $auditItems = array_values(array_filter([['label' => 'Missions', 'route' => 'audit.missions', 'perm' => 'audit.mission.lister'], ['label' => 'Contrôles', 'route' => 'audit.controles', 'perm' => 'audit.controle.lister'], ['label' => 'Anomalies', 'route' => 'audit.anomalies', 'perm' => 'audit.anomalie.lister'], ['label' => 'Recommandations', 'route' => 'audit.recommandations', 'perm' => 'audit.recommandation.lister']], fn($i) => $has($i['perm'])));
                    $rapportItems = array_values(array_filter([['label' => 'États Financiers', 'route' => 'rapports.etats', 'perm' => 'compabilite.etat.bilan'], ['label' => 'KPIs', 'route' => 'rapports.kpis', 'perm' => 'compabilite.etat.resultat'], ['label' => 'Export PDF', 'route' => 'rapports.pdf', 'perm' => 'compabilite.etat.bilan'], ['label' => 'Export Excel', 'route' => 'rapports.excel', 'perm' => 'compabilite.etat.bilan']], fn($i) => $has($i['perm'])));
                ?>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(count($comptaItems)): ?>
                <?php if (isset($component)) { $__componentOriginalcd06974277d3867b1546f1effcc38030 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalcd06974277d3867b1546f1effcc38030 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.sidebar-dropdown','data' => ['icon' => 'book-open','label' => 'Comptabilité','items' => $comptaItems]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('sidebar-dropdown'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['icon' => 'book-open','label' => 'Comptabilité','items' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($comptaItems)]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalcd06974277d3867b1546f1effcc38030)): ?>
<?php $attributes = $__attributesOriginalcd06974277d3867b1546f1effcc38030; ?>
<?php unset($__attributesOriginalcd06974277d3867b1546f1effcc38030); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalcd06974277d3867b1546f1effcc38030)): ?>
<?php $component = $__componentOriginalcd06974277d3867b1546f1effcc38030; ?>
<?php unset($__componentOriginalcd06974277d3867b1546f1effcc38030); ?>
<?php endif; ?>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(count($tresoItems)): ?>
                <?php if (isset($component)) { $__componentOriginalcd06974277d3867b1546f1effcc38030 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalcd06974277d3867b1546f1effcc38030 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.sidebar-dropdown','data' => ['icon' => 'wallet','label' => 'Trésorerie','items' => $tresoItems]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('sidebar-dropdown'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['icon' => 'wallet','label' => 'Trésorerie','items' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($tresoItems)]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalcd06974277d3867b1546f1effcc38030)): ?>
<?php $attributes = $__attributesOriginalcd06974277d3867b1546f1effcc38030; ?>
<?php unset($__attributesOriginalcd06974277d3867b1546f1effcc38030); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalcd06974277d3867b1546f1effcc38030)): ?>
<?php $component = $__componentOriginalcd06974277d3867b1546f1effcc38030; ?>
<?php unset($__componentOriginalcd06974277d3867b1546f1effcc38030); ?>
<?php endif; ?>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(count($rhItems)): ?>
                <?php if (isset($component)) { $__componentOriginalcd06974277d3867b1546f1effcc38030 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalcd06974277d3867b1546f1effcc38030 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.sidebar-dropdown','data' => ['icon' => 'users','label' => 'Ressources Humaines','items' => $rhItems]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('sidebar-dropdown'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['icon' => 'users','label' => 'Ressources Humaines','items' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($rhItems)]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalcd06974277d3867b1546f1effcc38030)): ?>
<?php $attributes = $__attributesOriginalcd06974277d3867b1546f1effcc38030; ?>
<?php unset($__attributesOriginalcd06974277d3867b1546f1effcc38030); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalcd06974277d3867b1546f1effcc38030)): ?>
<?php $component = $__componentOriginalcd06974277d3867b1546f1effcc38030; ?>
<?php unset($__componentOriginalcd06974277d3867b1546f1effcc38030); ?>
<?php endif; ?>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(count($immoItems)): ?>
                <?php if (isset($component)) { $__componentOriginalcd06974277d3867b1546f1effcc38030 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalcd06974277d3867b1546f1effcc38030 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.sidebar-dropdown','data' => ['icon' => 'monitor','label' => 'Immobilisations','items' => $immoItems]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('sidebar-dropdown'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['icon' => 'monitor','label' => 'Immobilisations','items' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($immoItems)]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalcd06974277d3867b1546f1effcc38030)): ?>
<?php $attributes = $__attributesOriginalcd06974277d3867b1546f1effcc38030; ?>
<?php unset($__attributesOriginalcd06974277d3867b1546f1effcc38030); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalcd06974277d3867b1546f1effcc38030)): ?>
<?php $component = $__componentOriginalcd06974277d3867b1546f1effcc38030; ?>
<?php unset($__componentOriginalcd06974277d3867b1546f1effcc38030); ?>
<?php endif; ?>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(count($paieItems)): ?>
                <?php if (isset($component)) { $__componentOriginalcd06974277d3867b1546f1effcc38030 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalcd06974277d3867b1546f1effcc38030 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.sidebar-dropdown','data' => ['icon' => 'file-text','label' => 'Paie','items' => $paieItems]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('sidebar-dropdown'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['icon' => 'file-text','label' => 'Paie','items' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($paieItems)]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalcd06974277d3867b1546f1effcc38030)): ?>
<?php $attributes = $__attributesOriginalcd06974277d3867b1546f1effcc38030; ?>
<?php unset($__attributesOriginalcd06974277d3867b1546f1effcc38030); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalcd06974277d3867b1546f1effcc38030)): ?>
<?php $component = $__componentOriginalcd06974277d3867b1546f1effcc38030; ?>
<?php unset($__componentOriginalcd06974277d3867b1546f1effcc38030); ?>
<?php endif; ?>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(count($auditItems)): ?>
                <?php if (isset($component)) { $__componentOriginalcd06974277d3867b1546f1effcc38030 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalcd06974277d3867b1546f1effcc38030 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.sidebar-dropdown','data' => ['icon' => 'search','label' => 'Audit','items' => $auditItems]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('sidebar-dropdown'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['icon' => 'search','label' => 'Audit','items' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($auditItems)]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalcd06974277d3867b1546f1effcc38030)): ?>
<?php $attributes = $__attributesOriginalcd06974277d3867b1546f1effcc38030; ?>
<?php unset($__attributesOriginalcd06974277d3867b1546f1effcc38030); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalcd06974277d3867b1546f1effcc38030)): ?>
<?php $component = $__componentOriginalcd06974277d3867b1546f1effcc38030; ?>
<?php unset($__componentOriginalcd06974277d3867b1546f1effcc38030); ?>
<?php endif; ?>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(count($rapportItems)): ?>
                <?php if (isset($component)) { $__componentOriginalcd06974277d3867b1546f1effcc38030 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalcd06974277d3867b1546f1effcc38030 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.sidebar-dropdown','data' => ['icon' => 'bar-chart','label' => 'Rapports','items' => $rapportItems]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('sidebar-dropdown'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['icon' => 'bar-chart','label' => 'Rapports','items' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($rapportItems)]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalcd06974277d3867b1546f1effcc38030)): ?>
<?php $attributes = $__attributesOriginalcd06974277d3867b1546f1effcc38030; ?>
<?php unset($__attributesOriginalcd06974277d3867b1546f1effcc38030); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalcd06974277d3867b1546f1effcc38030)): ?>
<?php $component = $__componentOriginalcd06974277d3867b1546f1effcc38030; ?>
<?php unset($__componentOriginalcd06974277d3867b1546f1effcc38030); ?>
<?php endif; ?>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($has('parametres.utilisateur.lister')): ?>
                <?php if (isset($component)) { $__componentOriginal5bfd3bb159ce0000260348a653d76773 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal5bfd3bb159ce0000260348a653d76773 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.sidebar-item','data' => ['icon' => 'settings','label' => 'Paramètres','route' => 'parametres']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('sidebar-item'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['icon' => 'settings','label' => 'Paramètres','route' => 'parametres']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal5bfd3bb159ce0000260348a653d76773)): ?>
<?php $attributes = $__attributesOriginal5bfd3bb159ce0000260348a653d76773; ?>
<?php unset($__attributesOriginal5bfd3bb159ce0000260348a653d76773); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal5bfd3bb159ce0000260348a653d76773)): ?>
<?php $component = $__componentOriginal5bfd3bb159ce0000260348a653d76773; ?>
<?php unset($__componentOriginal5bfd3bb159ce0000260348a653d76773); ?>
<?php endif; ?>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </nav>
        </aside>
        </div>
        <div class="flex-1 flex flex-col overflow-hidden">
            <header class="h-16 bg-white dark:bg-gray-800 border-b border-gray-200 dark:border-gray-700 shadow-sm flex items-center justify-between px-4 lg:px-6">
                <div class="flex items-center space-x-4">
                    <button @click="sidebarOpen = !sidebarOpen" class="text-gray-500 hover:text-gray-700 dark:text-gray-400 dark:hover:text-gray-200">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
                    </button>
                </div>
                <div class="flex items-center space-x-4">
                    <a href="<?php echo e(route('profile')); ?>" class="relative text-gray-500 hover:text-gray-700 dark:text-gray-400 dark:hover:text-gray-200">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/></svg>
                    </a>
                    <button @click="darkMode = !darkMode; localStorage.setItem('darkMode', darkMode)" class="text-gray-500 hover:text-gray-700 dark:text-gray-400 dark:hover:text-gray-200">
                        <svg x-show="!darkMode" class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"/></svg>
                        <svg x-show="darkMode" class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                    </button>
                    <div x-data="{ open: false }" class="relative">
                        <button @click="open = !open" class="flex items-center space-x-2 text-sm focus:outline-none">
                            <span class="hidden md:block text-gray-700 dark:text-gray-300"><?php echo e(auth()->user()->prenom); ?> <?php echo e(auth()->user()->nom); ?></span>
                            <div class="w-8 h-8 rounded-full bg-indigo-600 flex items-center justify-center text-white text-sm font-medium"><?php echo e(substr(auth()->user()->prenom, 0, 1)); ?><?php echo e(substr(auth()->user()->nom, 0, 1)); ?></div>
                        </button>
                        <div x-show="open" @click.away="open = false" class="absolute right-0 mt-2 w-48 bg-white dark:bg-gray-800 rounded-md shadow-lg border border-gray-200 dark:border-gray-700 z-50">
                            <a href="<?php echo e(route('profile')); ?>" wire:navigate class="block px-4 py-2 text-sm text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700">Profil</a>
                            <button type="button" @click.prevent="fetch('<?php echo e(route('logout')); ?>', { method: 'POST', headers: { 'X-CSRF-TOKEN': '<?php echo e(csrf_token()); ?>' } }).then(() => Livewire.navigate('<?php echo e(route('login')); ?>'))" class="w-full text-left px-4 py-2 text-sm text-red-600 hover:bg-gray-100 dark:hover:bg-gray-700">Déconnexion</button>
                        </div>
                    </div>
                </div>
            </header>
            <main class="flex-1 overflow-y-auto p-4 lg:p-6">
                <?php echo e($slot); ?>

            </main>
        </div>
    </div>
    </div>
    <?php echo \Livewire\Mechanisms\FrontendAssets\FrontendAssets::scriptConfig(); ?>

    <?php echo $__env->yieldPushContent('scripts'); ?>
</body>
</html>
<?php /**PATH C:\xampp\htdocs\app_apvong\resources\views\components\layouts\erp.blade.php ENDPATH**/ ?>