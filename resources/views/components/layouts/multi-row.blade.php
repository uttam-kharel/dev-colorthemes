@props([
    'class' => '',
])
<div {{ $attributes->merge(['class' => 'divide-y divide-base-200 rounded-xl border border-base-200 overflow-hidden ' . $class]) }}>
    {{ $slot }}
</div>
