@props([
    'id' => 'dropdown-' . uniqid(),
    'align' => 'left', // left, right
    'label' => 'Menu',
    'items' => [],
    'class' => '',
])

@php
    $alignClasses = $align === 'right' ? 'right-0' : 'left-0';
@endphp

<div x-data="{ open: false }"
     @click.outside="open = false"
     @keydown.escape.window="open = false"
     {{ $attributes->merge(['class' => 'relative inline-flex ' . $class]) }}>

    {{-- Trigger --}}
    <button @click="open = !open"
            :aria-expanded="open"
            class="inline-flex items-center gap-2 rounded-field bg-primary px-4 py-2 text-xs font-medium text-primary-content hover:bg-primary/80 transition-colors">
        {{ $label ?? $slot }}
        <svg :class="open ? 'rotate-180' : ''" class="h-3 w-3 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
    </button>

    {{-- Menu --}}
    <div x-show="open"
         x-transition:enter="transition ease-out duration-150"
         x-transition:enter-start="opacity-0 scale-95 translate-y-1"
         x-transition:enter-end="opacity-100 scale-100 translate-y-0"
         x-transition:leave="transition ease-in duration-100"
         x-transition:leave-start="opacity-100 scale-100"
         x-transition:leave-end="opacity-0 scale-95"
         x-cloak
         @click="open = false"
         class="absolute top-full mt-1 {{ $alignClasses }} z-50 min-w-[12rem] rounded-box border border-base-200 bg-base-100 p-1.5 shadow-dropdown">

        @if(count($items) > 0)
            @foreach($items as $item)
                @if(isset($item['divider']) && $item['divider'])
                    <div class="my-1 border-t border-base-200"></div>
                @elseif(isset($item['label']) && !isset($item['action']) && !isset($item['href']))
                    <div class="px-3 py-1.5 text-[10px] font-semibold text-base-content/40 uppercase tracking-wider">{{ $item['label'] }}</div>
                @else
                    @php
                        $itemTag = isset($item['href']) ? 'a' : 'button';
                        $itemHref = $item['href'] ?? null;
                        $itemClass = 'flex w-full items-center gap-2 rounded-field px-3 py-1.5 text-xs text-base-content/70 transition-colors hover:bg-base-200 hover:text-base-content';
                        if(isset($item['danger']) && $item['danger']) $itemClass .= ' text-error hover:bg-error/10';
                        if(isset($item['active']) && $item['active']) $itemClass .= ' bg-primary/10 text-primary font-medium';
                    @endphp
                    <{{ $itemTag }} {{ $itemHref ? "href=$itemHref" : '' }} class="{{ $itemClass }}">
                        @if(isset($item['icon']))<span class="text-sm">{{ $item['icon'] }}</span>@endif
                        {{ $item['label'] ?? $item['text'] ?? '' }}
                    </{{ $itemTag }}>
                @endif
            @endforeach
        @elseif(!$slot->isEmpty())
            {{ $slot }}
        @else
            {{ $menu ?? '' }}
        @endif
    </div>
</div>
