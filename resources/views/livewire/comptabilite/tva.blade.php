<x-layouts.erp>
<div x-data="{
    notifications: [],
    activeTab: 'declarations',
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
            <h1 class="text-2xl font-bold text-gray-900 dark:text-white">TVA</h1>
            <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">Gestion de la TVA</p>
        </div>
    </div>

    <div class="border-b border-gray-200 dark:border-gray-700">
        <nav class="flex space-x-4">
            <button @click="activeTab = 'declarations'" :class="activeTab === 'declarations' ? 'border-indigo-500 text-indigo-600 dark:text-indigo-400' : 'border-transparent text-gray-500 dark:text-gray-400 hover:text-gray-700 dark:hover:text-gray-300'" class="pb-3 px-1 border-b-2 font-medium text-sm transition-colors">
                Déclarations
            </button>
            <button @click="activeTab = 'taux'" :class="activeTab === 'taux' ? 'border-indigo-500 text-indigo-600 dark:text-indigo-400' : 'border-transparent text-gray-500 dark:text-gray-400 hover:text-gray-700 dark:hover:text-gray-300'" class="pb-3 px-1 border-b-2 font-medium text-sm transition-colors">
                Taux TVA
            </button>
        </nav>
    </div>

    <div x-show="activeTab === 'declarations'" x-cloak>
        @livewire('comptabilite.declaration-tva-list')
    </div>

    <div x-show="activeTab === 'taux'" x-cloak>
        @livewire('comptabilite.taux-tva-list')
    </div>
</div>
</x-layouts.erp>
