@props([
    'class' => '',
    'columns' => 3,
])
<div {{ $attributes->merge(['class' => 'layout-staggered ' . $class]) }}
     style="grid-template-columns: repeat({{ $columns }}, 1fr); grid-auto-rows: 4rem;">
    {{ $slot }}
</div>
