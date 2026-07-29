@props([
    'class' => '',
    'columns' => 'auto',
])
<div {{ $attributes->merge(['class' => 'layout-gallery ' . $class]) }}
     x-data="{ lightbox: null }">
    {{ $slot }}
    {{-- Lightbox --}}
    <div x-show="lightbox" x-cloak
         @keydown.escape.window="lightbox = null"
         class="fixed inset-0 z-50 flex items-center justify-center bg-black/70 p-4"
         @click="lightbox = null">
        <div class="max-w-2xl max-h-[80vh]" @click.stop>
            <img :src="lightbox" class="w-full h-auto rounded-xl shadow-2xl">
            <button @click="lightbox = null" class="mt-3 text-white/60 text-xs hover:text-white">Close [Esc]</button>
        </div>
    </div>
</div>
