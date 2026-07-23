@props([
    'variant' => 'soft', // soft, solid, outline, dash
    'color' => 'primary', // primary, secondary, accent, neutral, info, success, warning, error
    'size' => 'md', // xs, sm, md, lg
    'dot' => false,
    'dotColor' => null,
    'href' => null,
    'class' => '',
])

@php
    $colorMap = [
        'primary' => 'primary',
        'secondary' => 'secondary',
        'accent' => 'accent',
        'neutral' => 'neutral',
        'info' => 'info',
        'success' => 'success',
        'warning' => 'warning',
        'error' => 'error',
    ];

    $variantColor = match($variant) {
        'solid' => 'badge-' . ($colorMap[$color] ?? 'primary'),
        'outline' => 'badge-outline',
        'dash' => 'badge-dash',
        default => 'badge-soft-' . ($colorMap[$color] ?? 'primary'),
    };

    $sizeClasses = match($size) {
        'xs' => 'badge-xs',
        'sm' => 'badge-sm',
        'md' => 'badge-md',
        'lg' => 'badge-lg',
        default => 'badge-md',
    };

    if ($variant === 'solid') {
        $variantColor = match($color) {
            'primary' => 'badge-primary',
            'secondary' => 'badge-secondary',
            'accent' => 'badge-accent',
            'neutral' => 'badge-neutral',
            'info' => 'badge-info',
            'success' => 'badge-success',
            'warning' => 'badge-warning',
            'error' => 'badge-error',
            default => 'badge-primary',
        };
    }

    $dotColorMap = [
        'success' => 'dot-success',
        'warning' => 'dot-warning',
        'error' => 'dot-error',
        'info' => 'dot-info',
        'neutral' => 'dot-neutral',
    ];

    $tag = $href ? 'a' : 'span';
@endphp

<{{ $tag }}
    {{ $attributes->merge(['class' => 'badge ' . $variantColor . ' ' . $sizeClasses . ' ' . $class]) }}
    @if($href) href="{{ $href }}" @endif
>
    @if($dot)
        <span class="dot {{ $dotColorMap[$dotColor] ?? 'dot-success' }}"></span>
    @endif
    {{ $slot }}
</{{ $tag }}>
