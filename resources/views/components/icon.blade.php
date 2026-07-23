@props([
    'icon' => null,
    'type' => 'emoji', // emoji, svg
    'size' => 'md', // xs, sm, md, lg, xl
    'class' => '',
])

@php
    $sizeClasses = match($size) {
        'xs' => 'text-xs',
        'sm' => 'text-sm',
        'md' => 'text-base',
        'lg' => 'text-xl',
        'xl' => 'text-2xl',
        '2xl' => 'text-3xl',
        '3xl' => 'text-4xl',
        default => 'text-base',
    };
    $svgSize = match($size) {
        'xs' => 'h-3 w-3',
        'sm' => 'h-4 w-4',
        'md' => 'h-5 w-5',
        'lg' => 'h-6 w-6',
        'xl' => 'h-8 w-8',
        '2xl' => 'h-10 w-10',
        '3xl' => 'h-12 w-12',
        default => 'h-5 w-5',
    };
@endphp

@if($type === 'svg')
    <svg class="{{ $svgSize }} {{ $class }} inline-block shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" {{ $attributes }}>
        @if($icon)
            {!! $icon !!}
        @else
            {{ $slot }}
        @endif
    </svg>
@else
    <span class="{{ $sizeClasses }} {{ $class }} inline-block shrink-0 leading-none" {{ $attributes }}>
        {{ $icon ?? $slot }}
    </span>
@endif
