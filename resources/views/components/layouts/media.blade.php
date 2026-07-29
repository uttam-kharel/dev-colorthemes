@props([
    'class' => '',
    'align' => 'start', // start, center, end
    'reverse' => false,
])
<div {{ $attributes->merge(['class' => 'flex gap-3 ' . ($reverse ? 'flex-row-reverse ' : '') . ($align === 'center' ? 'items-center ' : ($align === 'end' ? 'items-end ' : 'items-start ')) . $class]) }}>
    <div class="shrink-0">
        {{ $media ?? '' }}
    </div>
    <div class="flex-1 min-w-0">
        {{ $slot }}
    </div>
</div>
