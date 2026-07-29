@props([
    'class' => '',
    'gridClass' => '',
])
<div {{ $attributes->merge(['class' => 'layout-team-grid ' . $class]) }} {{ $gridClass ? 'style="' . $gridClass . '"' : '' }}>
    {{ $slot }}
</div>
