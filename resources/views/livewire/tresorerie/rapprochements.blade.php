<x-layouts.erp>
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

    @livewire('tresorerie.rapprochement-bancaire-list')
</div>
</x-layouts.erp>
