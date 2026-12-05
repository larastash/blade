@blaze(fold: true)

@php
$classes = Flux::classes([
    'flex items-center px-4 text-sm whitespace-nowrap',
    'text-gray-800 dark:text-gray-200',
    'bg-gray-800/5 dark:bg-white/20',
    'border-gray-200 dark:border-white/10',
    'border border-x-gray-100 shadow-xs',
]);
@endphp

<div {{ $attributes->class($classes) }} data-flux-input-group-label>
    {{ $slot }}
</div>
