@props([
    'class' => '',
    'columns' => 4,
])
<div {{ $attributes->merge(['class' => 'layout-asymmetric ' . $class]) }}
     style="grid-template-columns: repeat({{ $columns }}, 1fr);">
    {{ $slot }}
</div>
