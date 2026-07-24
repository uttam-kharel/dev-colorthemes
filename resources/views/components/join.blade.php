@props([
    'vertical' => false,
    'class' => '',
])

<div {{ $attributes->merge(['class' => 'join flex ' . ($vertical ? 'flex-col' : 'flex-row') . ' ' . $class]) }}>
    {{ $slot }}
</div>
