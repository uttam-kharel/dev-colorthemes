@props([
    'position' => 'top-end', // top-start, top-end, bottom-start, bottom-end
    'color' => 'error', // primary, secondary, accent, info, success, warning, error, neutral
    'size' => 'md', // sm, md, lg
    'href' => null,
    'class' => '',
])

@php
    $pos = explode('-', $position);
    $posClass = 'indicator-' . ($pos[0] ?? 'top') . ' indicator-' . ($pos[1] ?? 'end');
    $colorClass = 'badge-' . $color;
    $sizeClass = match($size) { 'sm' => 'badge-sm', 'lg' => 'badge-lg', default => 'badge-md' };
    $tag = $href ? 'a' : 'span';
@endphp

<div {{ $attributes->merge(['class' => 'indicator ' . $class]) }}>
    @if(!$slot->isEmpty())
        <{{ $tag }} class="indicator-item {{ $posClass }} {{ $colorClass }} {{ $sizeClass }}" @if($href) href="{{ $href }}" @endif>
            {{ $slot }}
        </{{ $tag }}>
    @endif
    {{ $trigger ?? '' }}
</div>
