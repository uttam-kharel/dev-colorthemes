@props([
    'id' => 'modal-' . uniqid(),
    'size' => 'md', // sm, md, lg, xl, full
    'title' => null,
    'closeable' => true,
    'footer' => null,
    'class' => '',
])

@php
    $sizeClasses = match($size) {
        'sm' => 'max-w-sm',
        'md' => 'max-w-md',
        'lg' => 'max-w-lg',
        'xl' => 'max-w-xl',
        'full' => 'max-w-4xl',
        default => 'max-w-md',
    };
@endphp

<div x-data="{ open: false }"
     x-id="['modal-title']"
     {{ $attributes->merge(['class' => '']) }}
>
    {{ $trigger ?? '' }}

    <div x-show="open"
         x-cloak
         x-trap.noscroll="open"
         x-transition:enter="transition ease-out duration-200"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="transition ease-in duration-150"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0"
         @keydown.escape.window="open = false"
         class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-base-300/60 backdrop-blur-sm"
         @click="open = false">

        <div x-show="open"
             x-transition:enter="transition ease-out duration-200"
             x-transition:enter-start="opacity-0 scale-95 translate-y-4"
             x-transition:enter-end="opacity-100 scale-100 translate-y-0"
             x-transition:leave="transition ease-in duration-150"
             x-transition:leave-start="opacity-100 scale-100"
             x-transition:leave-end="opacity-0 scale-95"
             @click.stop
             class="w-full {{ $sizeClasses }} rounded-box border border-base-200 bg-base-100 shadow-modal max-h-[90vh] flex flex-col">

            {{-- Header --}}
            @if($title || $closeable)
                <div class="flex items-center justify-between border-b border-base-200 px-6 py-4 shrink-0">
                    @if($title)
                        <h3 :id="$id('modal-title')" class="font-semibold text-base-content">{{ $title }}</h3>
                    @else
                        <div></div>
                    @endif
                    @if($closeable)
                        <button @click="open = false" class="flex h-8 w-8 items-center justify-center rounded-field text-base-content/40 hover:bg-base-200 hover:text-base-content transition-colors" aria-label="Close">
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                        </button>
                    @endif
                </div>
            @endif

            {{-- Body --}}
            <div class="overflow-y-auto p-6 flex-1">
                {{ $slot }}
            </div>

            {{-- Footer --}}
            @if($footer)
                <div class="flex items-center justify-end gap-3 border-t border-base-200 px-6 py-4 shrink-0">
                    {{ $footer }}
                </div>
            @endif
        </div>
    </div>
</div>
