@props(['icon' => '', 'label' => '', 'items' => []])
@php $isOpen = collect($items)->contains(fn($item) => request()->routeIs($item['route'] . '*')); @endphp
<div x-data="{
    open: {{ $isOpen ? 'true' : 'false' }},
    paths: [@foreach($items as $item)'{{ route($item['route'], [], false) }}',@endforeach],
    checkOpen() {
        this.open = this.paths.some(p => location.pathname === p || location.pathname.startsWith(p + '/'));
    }
}" x-on:livewire:navigated.window="checkOpen()" class="space-y-1">
    <button @click="open = !open" class="w-full flex items-center px-3 py-2.5 rounded-lg text-sm font-medium text-gray-600 hover:bg-gray-100 dark:text-gray-400 dark:hover:bg-gray-700/50 transition-colors duration-150">
        <x-dynamic-component :component="'icon-' . $icon" class="w-5 h-5 mr-3 flex-shrink-0" />
        <span class="flex-1 text-left">{{ $label }}</span>
        <svg class="w-4 h-4 transition-transform duration-200" :class="{ 'rotate-180': open }" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
    </button>
    <div x-show="open" x-collapse class="ml-4 space-y-1">
        @foreach($items as $item)
            @php $p = route($item['route'], [], false); @endphp
            <a href="{{ $p }}" wire:navigate
               x-data="{ p: '{{ $p }}', active: false, check() { this.active = location.pathname === this.p || location.pathname.startsWith(this.p + '/') } }"
               x-init="check()"
               x-on:livewire:navigated.window="check()"
               :class="active ? 'bg-indigo-50 text-indigo-700 dark:bg-indigo-900/50 dark:text-indigo-300' : 'text-gray-500 hover:bg-gray-100 dark:text-gray-400 dark:hover:bg-gray-700/50'"
               class="block px-3 py-2 rounded-lg text-sm transition-colors duration-150">{{ $item['label'] }}</a>
        @endforeach
    </div>
</div>
