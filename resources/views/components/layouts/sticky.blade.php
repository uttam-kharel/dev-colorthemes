@props([
    'class' => '',
    'offset' => '0',
    'zIndex' => '30',
])
<div {{ $attributes->merge(['class' => $class]) }}
     style="position: sticky; top: {{ $offset }}; z-index: {{ $zIndex }};">
    {{ $slot }}
</div>
