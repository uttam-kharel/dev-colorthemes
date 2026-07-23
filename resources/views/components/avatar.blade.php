@props([
    'src' => null,
    'alt' => '',
    'initials' => null,
    'size' => 'md', // xs, sm, md, lg, xl
    'status' => null, // online, offline, away, busy
    'shape' => 'circle', // circle, squircle, hexagon, star
    'class' => '',
])

@php
    $sizeClasses = match($size) {
        'xs' => 'avatar-xs',
        'sm' => 'avatar-sm',
        'md' => 'avatar-md',
        'lg' => 'avatar-lg',
        'xl' => 'avatar-xl',
        default => 'avatar-md',
    };

    $statusClass = match($status) {
        'online' => 'avatar-online',
        'offline' => 'avatar-offline',
        'away' => 'avatar-away',
        'busy' => 'avatar-busy',
        default => '',
    };

    $maskClass = match($shape) {
        'squircle' => 'mask mask-squircle',
        'hexagon' => 'mask mask-hexagon',
        'star' => 'mask mask-star',
        default => '',
    };

    // Use inline styles for dimensions to avoid Tailwind v4 JIT dynamic class issues
    $dimensions = match($size) {
        'xs' => ['size' => '24px', 'font' => '8px'],
        'sm' => ['size' => '32px', 'font' => '10px'],
        'md' => ['size' => '40px', 'font' => '12px'],
        'lg' => ['size' => '48px', 'font' => '14px'],
        'xl' => ['size' => '64px', 'font' => '18px'],
        default => ['size' => '40px', 'font' => '12px'],
    };

    $bgColors = ['bg-primary/20 text-primary', 'bg-secondary/20 text-secondary', 'bg-accent/20 text-accent', 'bg-info/20 text-info', 'bg-success/20 text-success', 'bg-warning/20 text-warning', 'bg-error/20 text-error'];
    $bgColor = $bgColors[crc32($initials ?? $alt) % count($bgColors)];
@endphp

<div {{ $attributes->merge(['class' => 'avatar ' . $sizeClasses . ' ' . $statusClass . ' ' . $class]) }}>
    @if($src)
        <div class="{{ $maskClass }} flex items-center justify-center overflow-hidden" style="width: {{ $dimensions['size'] }}; height: {{ $dimensions['size'] }};">
            <img src="{{ $src }}" alt="{{ $alt }}" class="object-cover w-full h-full">
        </div>
    @else
        <div class="flex items-center justify-center {{ $maskClass ?: 'rounded-full' }} {{ $bgColor }} font-bold" style="width: {{ $dimensions['size'] }}; height: {{ $dimensions['size'] }}; font-size: {{ $dimensions['font'] }};">
            {{ $initials ?? substr($alt, 0, 2) }}
        </div>
    @endif
    @if($status)
        <span class="avatar-status"></span>
    @endif
</div>
