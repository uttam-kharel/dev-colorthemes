@props([
    'class' => '',
    'overlay' => true,
    'overlayClass' => '',
    'contentClass' => '',
])
<div {{ $attributes->merge(['class' => 'relative min-h-dvh flex items-center justify-center overflow-hidden ' . $class]) }}>
    {{-- Background --}}
    <div class="absolute inset-0">
        {{ $background ?? '' }}
    </div>
    {{-- Overlay --}}
    @if($overlay)
        <div class="absolute inset-0 bg-gradient-to-t from-base-100/60 to-transparent {{ $overlayClass }}"></div>
    @endif
    {{-- Content --}}
    <div class="relative z-10 text-center max-w-2xl px-4 {{ $contentClass }}">
        {{ $slot }}
    </div>
</div>
