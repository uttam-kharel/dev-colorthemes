@props([
    'type' => 'spinner', // spinner, dots, ring, ball
    'size' => 'md', // xs, sm, md, lg, xl
    'color' => 'current', // current, primary, secondary, accent, white
    'label' => null,
    'class' => '',
])

@php
    $typeClasses = match($type) {
        'spinner' => 'loading-spinner',
        'dots' => 'loading-dots',
        'ring' => 'loading-ring',
        'ball' => 'loading-ball',
        default => 'loading-spinner',
    };
    $sizeClasses = match($size) {
        'xs' => 'loading-xs',
        'sm' => 'loading-sm',
        'md' => 'loading-md',
        'lg' => 'loading-lg',
        'xl' => 'loading-xl',
        default => 'loading-md',
    };
    $colorClasses = match($color) {
        'primary' => 'text-primary',
        'secondary' => 'text-secondary',
        'accent' => 'text-accent',
        'white' => 'text-white',
        default => 'text-current',
    };
@endphp

@if($label)
    <span class="inline-flex items-center gap-2 {{ $class }}">
@endif
<span class="loading {{ $typeClasses }} {{ $sizeClasses }} {{ $colorClasses }}" role="status" aria-label="{{ $label ?? 'Loading' }}"></span>
@if($label)
        <span class="text-sm text-base-content/60">{{ $label }}</span>
    </span>
@endif
