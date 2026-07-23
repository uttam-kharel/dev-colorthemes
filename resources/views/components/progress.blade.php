@props([
    'value' => 0,
    'max' => 100,
    'color' => 'primary', // primary, secondary, accent, info, success, warning, error, neutral
    'size' => 'md', // xs, sm, md, lg, xl
    'showLabel' => false,
    'indeterminate' => false,
    'class' => '',
])

@php
    $percent = $max > 0 ? min(100, max(0, ($value / $max) * 100)) : 0;
    $sizeClasses = match($size) {
        'xs' => 'progress-xs',
        'sm' => 'progress-sm',
        'md' => 'progress-md',
        'lg' => 'progress-lg',
        'xl' => 'progress-xl',
        default => 'progress-md',
    };
@endphp

<div {{ $attributes->merge(['class' => 'progress ' . $sizeClasses . ' ' . ($indeterminate ? 'progress-indeterminate' : '') . ' progress-' . $color . ' ' . $class]) }}>
    <div class="progress-bar" style="width: {{ $percent }}%;" role="progressbar" aria-valuenow="{{ $value }}" aria-valuemin="0" aria-valuemax="{{ $max }}">
        @if($showLabel && $size === 'lg' || $size === 'xl')
            <span class="flex h-full items-center justify-end px-2 text-[9px] font-bold text-primary-content">{{ round($percent) }}%</span>
        @endif
    </div>
</div>
