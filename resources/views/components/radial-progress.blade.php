@props([
    'value' => 0,
    'size' => '4rem',
    'thickness' => '4px',
    'color' => 'primary',
    'class' => '',
])

@php
    $max = 100;
    $dashArray = 2 * M_PI * 45; // radius=45
    $dashOffset = $dashArray - ($dashArray * min($value, $max) / $max);
    $colorClass = match($color) {
        'primary' => 'text-primary',
        'secondary' => 'text-secondary',
        'accent' => 'text-accent',
        'success' => 'text-success',
        'warning' => 'text-warning',
        'error' => 'text-error',
        'info' => 'text-info',
        'neutral' => 'text-neutral',
        default => 'text-primary',
    };
@endphp

<div {{ $attributes->merge(['class' => 'radial-progress inline-flex items-center justify-center relative ' . $colorClass . ' ' . $class]) }}
     style="width: {{ $size }}; height: {{ $size }};"
     role="progressbar"
     aria-valuenow="{{ $value }}"
     aria-valuemin="0"
     aria-valuemax="{{ $max }}">
    <svg class="absolute inset-0 w-full h-full -rotate-90" viewBox="0 0 100 100">
        <circle cx="50" cy="50" r="45"
                fill="none"
                stroke="currentColor"
                stroke-width="{{ $thickness }}"
                stroke-dasharray="{{ $dashArray }}"
                stroke-dashoffset="0"
                class="opacity-20" />
        <circle cx="50" cy="50" r="45"
                fill="none"
                stroke="currentColor"
                stroke-width="{{ $thickness }}"
                stroke-dasharray="{{ $dashArray }}"
                stroke-dashoffset="{{ $dashOffset }}"
                stroke-linecap="round"
                class="transition-all duration-500" />
    </svg>
    <span class="text-xs font-bold" style="font-size: calc({{ $size }} * 0.22);">{{ $value }}%</span>
</div>
