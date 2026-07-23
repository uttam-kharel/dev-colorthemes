@props([
    'title' => null,
    'value' => null,
    'icon' => null,
    'description' => null,
    'trend' => null,
    'trendUp' => true,
    'color' => 'primary', // primary, secondary, accent, info, success, warning, error
    'class' => '',
])

@php
    $iconBg = match($color) {
        'primary' => 'bg-primary/10',
        'secondary' => 'bg-secondary/10',
        'accent' => 'bg-accent/10',
        'info' => 'bg-info/10',
        'success' => 'bg-success/10',
        'warning' => 'bg-warning/10',
        'error' => 'bg-error/10',
        default => 'bg-primary/10',
    };
    $trendColor = $trendUp ? 'text-success' : 'text-error';
@endphp

<div {{ $attributes->merge(['class' => 'rounded-box border border-base-200 bg-base-100 p-4 shadow-sm ' . $class]) }}>
    <div class="flex items-center justify-between">
        @if($title)
            <span class="text-xs text-base-content/50">{{ $title }}</span>
        @endif
        @if($icon)
            <span class="flex h-8 w-8 items-center justify-center rounded-field {{ $iconBg }} text-sm">{{ $icon }}</span>
        @endif
    </div>
    @if($value)
        <p class="mt-2 text-2xl font-bold">{{ $value }}</p>
    @endif
    @if($description || $trend)
        <div class="mt-1 flex items-center gap-1 text-xs">
            @if($trend)
                <span class="{{ $trendColor }}">{{ $trendUp ? '↑' : '↓' }} {{ $trend }}</span>
            @endif
            @if($description)
                <span class="text-base-content/40">{{ $description }}</span>
            @endif
        </div>
    @endif
    {{ $slot }}
</div>
