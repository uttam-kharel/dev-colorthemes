@props([
    'heroClass' => '',
    'bottomClass' => '',
    'class' => '',
])
<div {{ $attributes->merge(['class' => $class]) }}>
    <div class="layout-magazine-hero {{ $heroClass }}">
        <div class="col-span-2">
            {{ $featured ?? $slot }}
        </div>
        <div class="space-y-4">
            {{ $side ?? '' }}
        </div>
    </div>
    @if(isset($bottom))
        <div class="layout-magazine-bottom mt-6 {{ $bottomClass }}">
            {{ $bottom }}
        </div>
    @endif
</div>
