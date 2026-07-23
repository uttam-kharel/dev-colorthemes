@props([
    'image' => null,
    'overlay' => false,
    'class' => '',
])

<section {{ $attributes->merge(['class' => 'hero rounded-box overflow-hidden ' . $class]) }}>
    @if($image)
        <div class="absolute inset-0"><img src="{{ $image }}" alt="" class="w-full h-full object-cover"></div>
    @endif
    @if($overlay && $image)
        <div class="hero-overlay"></div>
    @endif
    <div class="hero-content relative z-10">
        {{ $slot }}
    </div>
</section>
