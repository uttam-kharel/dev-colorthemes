@props([
    'class' => '',
    'itemWidth' => '20rem',
    'snap' => 'center',
])
<div {{ $attributes->merge(['class' => 'layout-carousel ' . $class]) }}
     x-ref="scroller"
     x-data="{ currentSlide: 0, totalSlides: 0 }"
     x-init="totalSlides = $refs.scroller.children.length"
     @scroll="currentSlide = Math.round($refs.scroller.scrollLeft / ($refs.scroller.children[0]?.offsetWidth || 1))">
    {{ $slot }}
    {{-- Dots --}}
    @if(isset($dots))
        <div class="flex gap-1.5 justify-center mt-3">
            <template x-for="(_, i) in totalSlides" :key="i">
                <button @click="$refs.scroller.scrollTo({ left: i * $refs.scroller.children[0]?.offsetWidth, behavior: 'smooth' })"
                        class="w-1.5 h-1.5 rounded-full transition-all cursor-pointer"
                        :class="currentSlide === i ? 'bg-primary w-4' : 'bg-base-300'">
                </button>
            </template>
        </div>
    @endif
</div>
