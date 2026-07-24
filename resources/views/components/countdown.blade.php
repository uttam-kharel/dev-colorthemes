@props([
    'value' => 0,
    'size' => '2rem',
    'color' => 'primary',
    'class' => '',
])

@php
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

<span {{ $attributes->merge(['class' => 'countdown font-mono tabular-nums ' . $colorClass . ' ' . $class]) }}
      style="font-variant: tabular-nums; font-size: {{ $size }};"
      x-data="{ val: {{ $value }} }"
      x-init="setInterval(() => { if(val > 0) val--; }, 1000)">
    <span x-text="String(val).padStart(2, '0').split('').join('')" style="--value: 0;"></span>
</span>
