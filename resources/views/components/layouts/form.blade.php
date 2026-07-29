@props([
    'class' => '',
    'layout' => 'vertical', // vertical or inline
])
<div {{ $attributes->merge(['class' => $class]) }}>
    @if($layout === 'inline')
        <div class="flex flex-wrap gap-3 items-end">
            {{ $slot }}
        </div>
    @else
        <div class="space-y-4 max-w-2xl">
            {{ $slot }}
        </div>
    @endif
</div>
