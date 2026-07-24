@props([
    'variant' => 'spinner',
    'size' => 'md',
    'color' => 'current',
    'label' => '',
    'class' => '',
])

@php
    $sizeMap = ['xs' => 'h-3 w-3', 'sm' => 'h-4 w-4', 'md' => 'h-6 w-6', 'lg' => 'h-8 w-8', 'xl' => 'h-10 w-10'];
    $sizeClass = $sizeMap[$size] ?? 'h-6 w-6';
    $colorClass = match($color) {
        'primary' => 'text-primary',
        'secondary' => 'text-secondary',
        'accent' => 'text-accent',
        'success' => 'text-success',
        'warning' => 'text-warning',
        'error' => 'text-error',
        'info' => 'text-info',
        'neutral' => 'text-neutral',
        'current' => 'text-current',
        default => 'text-primary',
    };
@endphp

<span {{ $attributes->merge(['class' => 'loading inline-flex items-center gap-2 ' . $class]) }}>
    @if($variant === 'spinner')
        <svg class="animate-spin {{ $sizeClass }} {{ $colorClass }}" viewBox="0 0 24 24" fill="none">
            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4" />
            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z" />
        </svg>
    @elseif($variant === 'dots')
        <span class="flex gap-1 {{ $colorClass }}">
            <span class="{{ $sizeClass }} rounded-full bg-current animate-bounce" style="animation-delay:0s"></span>
            <span class="{{ $sizeClass }} rounded-full bg-current animate-bounce" style="animation-delay:0.1s"></span>
            <span class="{{ $sizeClass }} rounded-full bg-current animate-bounce" style="animation-delay:0.2s"></span>
        </span>
    @elseif($variant === 'ring')
        <svg class="animate-spin {{ $sizeClass }} {{ $colorClass }}" viewBox="0 0 24 24" fill="none">
            <circle cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4" stroke-dasharray="31.4 31.4" stroke-linecap="round" />
        </svg>
    @elseif($variant === 'ball')
        <span class="flex gap-1 {{ $colorClass }}">
            <span class="{{ $sizeClass }} rounded-full bg-current animate-bounce" style="animation-delay:0s"></span>
            <span class="{{ $sizeClass }} rounded-full bg-current animate-bounce" style="animation-delay:0.15s"></span>
            <span class="{{ $sizeClass }} rounded-full bg-current animate-bounce" style="animation-delay:0.3s"></span>
        </span>
    @elseif($variant === 'pulse')
        <span class="inline-flex {{ $colorClass }}">
            <span class="animate-ping {{ $sizeClass }} rounded-full bg-current opacity-75"></span>
        </span>
    @endif
    @if($label)
        <span class="text-xs text-base-content/60">{{ $label }}</span>
    @endif
</span>
