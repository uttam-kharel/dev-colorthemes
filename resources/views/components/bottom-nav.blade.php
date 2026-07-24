@props([
    'items' => [],
    'active' => '',
    'class' => '',
])

<nav {{ $attributes->merge(['class' => 'btm-nav fixed bottom-0 left-0 right-0 z-40 flex border-t border-base-200 bg-base-100/90 backdrop-blur-lg shadow-dropdown ' . $class]) }}>
    @foreach($items as $item)
        @php
            $isActive = $active === $item['label'] || ($item['active'] ?? false);
            $href = $item['href'] ?? '#';
            $icon = $item['icon'] ?? '';
            $label = $item['label'] ?? '';
            $badge = $item['badge'] ?? null;
        @endphp
        <a href="{{ $href }}"
           class="flex flex-1 flex-col items-center justify-center gap-0.5 py-1.5 text-[10px] transition-colors relative
                  {{ $isActive ? 'text-primary' : 'text-base-content/40 hover:text-base-content/70' }}">
            @if($badge)
                <span class="absolute -top-0.5 right-1/4 rounded-selector bg-error px-1.5 py-0.5 text-[8px] font-bold text-error-content leading-none translate-x-1/2">{{ $badge }}</span>
            @endif
            <span class="text-base">{{ $icon }}</span>
            <span class="font-medium">{{ $label }}</span>
            @if($isActive)
                <span class="absolute top-0 left-1/4 right-1/4 h-0.5 rounded-full bg-primary"></span>
            @endif
        </a>
    @endforeach
</nav>
