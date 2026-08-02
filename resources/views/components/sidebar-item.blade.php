@props(['icon' => '', 'label' => '', 'route' => '', 'active' => false])
@php $path = route($route, [], false); @endphp
<a href="{{ $path }}" wire:navigate
   x-data="{ path: '{{ $path }}', active: false, check() { this.active = location.pathname === this.path || location.pathname.startsWith(this.path + '/') } }"
   x-init="check()"
    x-on:livewire:navigated.window="check()"
   :class="active ? 'bg-indigo-50 text-indigo-700 dark:bg-indigo-900/50 dark:text-indigo-300' : 'text-gray-600 hover:bg-gray-100 dark:text-gray-400 dark:hover:bg-gray-700/50'"
   class="flex items-center px-3 py-2.5 rounded-lg text-sm font-medium transition-colors duration-150">
    <x-dynamic-component :component="'icon-' . $icon" class="w-5 h-5 mr-3 flex-shrink-0" />
    {{ $label }}
</a>
