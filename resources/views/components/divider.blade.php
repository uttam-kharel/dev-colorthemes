@props([
    'position' => 'center', // center, start, end
    'class' => '',
])

<div {{ $attributes->merge(['class' => 'divider divider-' . $position . ' ' . $class]) }}>{{ $slot }}</div>
