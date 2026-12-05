@blaze(fold: true, unsafe: [
    'icon:class', 'on:icon', 'off:icon', 'on:label', 'off:label',
    'tooltip:position', 'tooltip:kbd', 'tooltip',
])

@php $onLabel ??= $attributes->pluck('on:label'); @endphp
@php $offLabel ??= $attributes->pluck('off:label'); @endphp
@php $onIcon ??= $attributes->pluck('on:icon'); @endphp
@php $offIcon ??= $attributes->pluck('off:icon'); @endphp

@props([
    'variant' => 'outline',
    'checked' => null,
    'size' => 'base',
    'name' => null,
    'icon' => null,
    'label' => null,
    'color' => null,
    'inset' => null,
    'onLabel' => null,
    'offLabel' => null,
    'onIcon' => null,
    'offIcon' => null,
])

@php
// We only want to show the name attribute if it has been set manually,
// but not if it has been inferred from the wire:model attribute...
$showName = isset($name);

if (! isset($name)) {
    $name = $attributes->whereStartsWith('wire:model')->first();
}

$onIcon = is_string($onIcon) && $onIcon !== '' ? $onIcon : null;
$offIcon = is_string($offIcon) && $offIcon !== '' ? $offIcon : null;

$square = $slot->isEmpty() && ! $onLabel && ! $label;
$hasIcon = $icon || $onIcon;

$iconClasses = Flux::classes()
    ->add(match ($variant) {
        'outline' => 'text-gray-500/85 dark:text-gray-300/80 in-data-checked:text-(--color-accent-content) dark:in-data-checked:text-(--color-accent-content)',
        'filled' => 'text-gray-500/85 dark:text-gray-300/80 in-data-checked:text-(--color-accent-content) dark:in-data-checked:text-(--color-accent-content)',
        'ghost' => 'text-gray-500/85 dark:text-gray-300/80 in-data-checked:text-(--color-accent-content) dark:in-data-checked:text-(--color-accent-content)',
        'subtle' => join(' ', [
            'text-gray-400/90 group-hover:text-gray-500 in-data-checked:text-gray-500 in-data-checked:group-hover:text-gray-800',
            'dark:text-gray-500/90 dark:group-hover:text-gray-400 dark:in-data-checked:text-gray-400 dark:in-data-checked:group-hover:text-white',
        ])
    })
    ->add($square && $size !== 'xs' ? 'size-5' : 'size-4')
    ->add($attributes->pluck('icon:class'))
    ;

$classes = Flux::classes()
    ->add('group relative inline-flex items-center font-medium justify-center whitespace-nowrap outline-offset-2')
    ->add('transition touch-manipulation')
    ->add('[&[disabled]]:opacity-50 dark:[&[disabled]]:opacity-50 [&[disabled]]:shadow-none [&[disabled]]:cursor-default [&[disabled]]:pointer-events-none')
    ->add(match ($size) {
        'base' => 'h-10 text-sm rounded-lg gap-2' . ' ' . ($square ? 'w-10' : ($hasIcon ? 'ps-3 pe-4' : 'px-4')),
        'sm' => 'h-8 text-sm rounded-md gap-2' . ' ' . ($square ? 'w-8' : ($hasIcon ? 'ps-2 pe-3' : 'px-3')),
        'xs' => 'h-6 text-xs rounded-md gap-1' . ' ' . ($square ? 'w-6' : ($hasIcon ? 'ps-1 pe-2' : 'px-2')),
    })
    ->add($inset ? match ($size) {
        'base' => $square
            ? Flux::applyInset($inset, top: '-mt-2.5', right: '-me-2.5', bottom: '-mb-2.5', left: '-ms-2.5')
            : Flux::applyInset($inset, top: '-mt-2.5', right: '-me-4', bottom: '-mb-3', left: ($hasIcon ? '-ms-3' : '-ms-4')),
        'sm' => $square
            ? Flux::applyInset($inset, top: '-mt-1.5', right: '-me-1.5', bottom: '-mb-1.5', left: '-ms-1.5')
            : Flux::applyInset($inset, top: '-mt-1.5', right: '-me-3', bottom: '-mb-1.5', left: ($hasIcon ? '-ms-2' : '-ms-3')),
        'xs' => $square
            ? Flux::applyInset($inset, top: '-mt-1', right: '-me-1', bottom: '-mb-1', left: '-ms-1')
            : Flux::applyInset($inset, top: '-mt-1', right: '-me-2', bottom: '-mb-1', left: ($hasIcon ? '-ms-1' : '-ms-2')),
    } : '')
    ->add(match ($variant) {
        'outline' => 'bg-white hover:bg-gray-50 dark:bg-gray-700 dark:hover:bg-gray-600/75',
        'filled' => 'bg-gray-800/5 hover:bg-gray-800/10 dark:bg-white/10 dark:hover:bg-white/20',
        'ghost' => 'bg-transparent hover:bg-gray-800/5 dark:hover:bg-white/15',
        'subtle' => 'bg-transparent hover:bg-gray-800/5 dark:hover:bg-white/15',
    })
    ->add(match ($variant) { // Text color...
        'outline' => 'text-gray-600/85 data-checked:text-gray-800 dark:text-gray-300/95 dark:data-checked:text-white',
        'filled' => 'text-gray-600/85 data-checked:text-gray-800 dark:text-gray-300/95 dark:data-checked:text-white',
        'ghost' => 'text-gray-600/85 data-checked:text-gray-800 dark:text-gray-300/95 dark:data-checked:text-white',
        'subtle' => join(' ', [
            'text-gray-500/85 hover:text-gray-500 data-checked:text-gray-500 data-checked:hover:text-gray-800',
            'dark:text-gray-400/80 dark:hover:text-gray-300 dark:data-checked:text-gray-400 dark:data-checked:hover:text-white',
        ])
    })
    ->add(match ($variant) {
        'outline' => 'border border-gray-200 hover:border-gray-200 border-b-gray-300/80 dark:border-gray-600 dark:hover:border-gray-600',
        default => '',
    })
    ->add(match ($variant) {
        'outline' => match ($size) {
            'base', 'sm' => 'shadow-xs',
            'xs' => 'shadow-none',
        },
        default => '',
    })
    ;
@endphp

<flux:accent :$color class="contents">
    <flux:with-tooltip :$attributes>
        <ui-switch {{ $attributes->class($classes) }} @if($showName) name="{{ $name }}" @endif @if($checked) checked data-checked @endif data-flux-control data-flux-toggle>
            <?php if ((is_string($icon) && $icon !== '') || $onIcon): ?>
                <flux:icon :icon="$onIcon ?? $icon" variant="solid" :class="$iconClasses->add('hidden group-data-checked:block')" />
                <flux:icon :icon="$offIcon ?? $onIcon ?? $icon" variant="outline" :class="$iconClasses->add('group-data-checked:hidden')" />
            <?php elseif ($icon): ?>
                {{ $icon }}
            <?php endif; ?>

            <?php if ($slot->isNotEmpty() || $onLabel || $label): ?>
                <?php $onLabel = $slot->isNotEmpty() ? $slot : ($onLabel ?? $label); ?>

                <span class="group-data-checked:hidden">{{ $offLabel ?? $onLabel }}</span>
                <span class="hidden group-data-checked:block">{{ $onLabel }}</span>
            <?php endif; ?>
        </ui-switch>
    </flux:with-tooltip>
</flux:accent>
