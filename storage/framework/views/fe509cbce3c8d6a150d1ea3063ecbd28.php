<!DOCTYPE html>
<html lang="<?php echo e(str_replace('_', '-', app()->getLocale())); ?>" x-data="{ showPassword: false, sidebarOpen: true, darkMode: localStorage.getItem('darkMode') === 'true' }" :class="{ 'dark': darkMode }">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <link rel="icon" type="image/jpeg" href="/images/apv/logo-apv.jpeg">
    <title><?php echo e(config('app.name', 'APV ERP')); ?></title>
    <?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css', 'resources/js/app.js']); ?>
    <?php echo \Livewire\Mechanisms\FrontendAssets\FrontendAssets::styles(); ?>

</head>
<body class="font-sans antialiased bg-gray-950 text-white">
    <div wire:loading.class="opacity-100" class="fixed top-0 left-0 right-0 z-[200] h-1 bg-gradient-to-r from-emerald-500 to-green-500 opacity-0 transition-opacity duration-200">
        <div class="h-full bg-gradient-to-r from-emerald-400 to-green-400 animate-pulse"></div>
    </div>
    <div class="min-h-screen flex">
        <div class="hidden lg:flex lg:w-3/5 relative overflow-hidden">
            <div class="absolute inset-0 bg-cover bg-center" style="background-image: url('/images/apv/slider1.jpeg');"></div>
            <div class="absolute inset-0 bg-gradient-to-br from-green-950/90 via-green-900/80 to-emerald-950/90"></div>
            <div class="absolute top-20 -left-20 w-96 h-96 bg-emerald-500/15 rounded-full blur-3xl"></div>
            <div class="absolute bottom-20 -right-20 w-80 h-80 bg-green-500/15 rounded-full blur-3xl"></div>
            <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[500px] h-[500px] bg-gradient-to-tr from-lime-500/10 via-green-500/10 to-transparent rounded-full blur-2xl"></div>

            <div class="relative z-10 flex flex-col justify-between p-16 w-full">
                <div>
                    <div class="flex items-center space-x-3">
                        <img src="/images/apv/logo-apv.jpeg" alt="APV Logo" class="h-12 w-auto rounded-lg">
                        <span class="text-2xl font-bold tracking-tight text-white">APV ERP</span>
                    </div>
                </div>

                <div class="space-y-8" x-data="{ slide: 0 }" x-init="setInterval(() => slide = (slide + 1) % 3, 5000)">
                    <template x-for="(item, i) in [
                        { icon: 'check', title: 'Gestion ERP Intégrée', text: 'Pilotez la comptabilité, RH, trésorerie et paie de votre organisation depuis une plateforme unifiée.' },
                        { icon: 'bolt', title: 'Conforme SYSCOHADA', text: 'Une comptabilité rigoureuse, budgets maîtrisés et rapports financiers en temps réel.' },
                        { icon: 'users', title: 'Collaboration & Permissions', text: 'Gérez les rôles par module : comptabilité, RH, trésorerie, audit, paie et immobilisations.' },
                    ]" :key="i">
                        <div x-show="slide === i" x-transition:enter="transition duration-500 ease-out" x-transition:enter-start="opacity-0 translate-y-4" x-transition:enter-end="opacity-100 translate-y-0" x-transition:leave="transition duration-300 ease-in" x-transition:leave-start="opacity-100 translate-y-0" x-transition:leave-end="opacity-0 -translate-y-4" class="max-w-lg">
                            <div class="w-14 h-14 rounded-2xl bg-white/10 backdrop-blur-sm flex items-center justify-center mb-6">
                                <svg class="w-7 h-7 text-green-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            </div>
                            <h2 class="text-3xl font-bold mb-3" x-text="item.title"></h2>
                            <p class="text-green-200/80 text-lg leading-relaxed" x-text="item.text"></p>
                        </div>
                    </template>
                    <div class="flex space-x-2">
                        <template x-for="(_, i) in [0,1,2]" :key="i">
                            <button @click="slide = i" :class="slide === i ? 'w-8 bg-green-400' : 'w-3 bg-white/30'" class="h-3 rounded-full transition-all duration-300"></button>
                        </template>
                    </div>
                </div>

                <div class="space-y-2 text-green-300/60 text-sm">
                    <p>contact@apv-rdc.org | +243 819 557 523</p>
                    <p>&copy; <?php echo e(date('Y')); ?> <span @click="alert('eaglesnetsoft@gmail.com')" class="cursor-pointer hover:text-green-300 transition-colors">Eaglenetsoft</span>. Tous droits réservés.</p>
                </div>
            </div>
        </div>

        <div class="flex-1 flex items-center justify-center p-6 lg:p-12 bg-gray-950">
            <div class="w-full max-w-md">
                <div class="lg:hidden flex flex-col items-center space-y-3 mb-10">
                    <img src="/images/apv/logo-apv.jpeg" alt="APV Logo" class="h-16 w-auto rounded-xl">
                    <span class="text-2xl font-bold text-white"><?php echo e(config('app.name', 'APV ERP')); ?></span>
                </div>

                <div class="bg-gray-900/80 backdrop-blur-xl rounded-3xl border border-gray-800 p-8 shadow-2xl shadow-black/50">
                    <?php echo e($slot); ?>

                </div>
            </div>
        </div>
    </div>
    <?php echo \Livewire\Mechanisms\FrontendAssets\FrontendAssets::scriptConfig(); ?>

</body>
</html>
<?php /**PATH C:\xampp\htdocs\app_apvong\resources\views\layouts\guest.blade.php ENDPATH**/ ?>