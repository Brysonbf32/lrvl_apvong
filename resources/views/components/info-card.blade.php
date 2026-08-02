<div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 p-4">
    <div class="flex items-center justify-between gap-2 mb-1">
        <p class="text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wider truncate">{{ $label }}</p>
        @if(isset($icon))
        <div class="flex-shrink-0 w-8 h-8 rounded-lg flex items-center justify-center {{ $iconBg ?? 'bg-indigo-100 dark:bg-indigo-900/30' }}">
            {!! $icon !!}
        </div>
        @endif
    </div>
    @if(isset($value))
    <p class="text-lg font-extrabold {{ $color ?? 'text-gray-900 dark:text-white' }} leading-tight">{{ $value }}</p>
    @endif
    @if(isset($subtext))
    <p class="mt-0.5 text-xs text-gray-500 dark:text-gray-400">{{ $subtext }}</p>
    @endif
    @if(isset($progress))
    <div class="mt-3">
        <div class="flex items-center justify-between text-xs text-gray-500 dark:text-gray-400 mb-1">
            <span>{{ $progressLabel ?? '' }}</span>
            <span>{{ $progressValue ?? '' }}</span>
        </div>
        <div class="w-full bg-gray-200 dark:bg-gray-700 rounded-full h-2">
            <div class="h-2 rounded-full transition-all duration-500 {{ $progressColor ?? 'bg-indigo-500' }}" style="width: {{ min(100, max(0, $progress)) }}%"></div>
        </div>
    </div>
    @endif
</div>
