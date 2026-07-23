@props([
    'items' => [],
    'vertical' => true,
    'compact' => false,
    'class' => '',
])

@php
    $dirClass = $vertical ? 'menu-vertical' : 'menu-horizontal';
    $compactClass = $compact ? 'menu-compact' : '';
@endphp

<ul {{ $attributes->merge(['class' => 'menu ' . $dirClass . ' ' . $compactClass . ' ' . $class]) }}>
    @foreach($items as $item)
        @if(isset($item['title']) && !isset($item['href']))
            <li class="menu-title">{{ $item['title'] }}</li>
        @elseif(isset($item['divider']))
            <li class="menu-divider"><hr class="border-base-200"></li>
        @else
            @php
                $active = isset($item['active']) && $item['active'];
                $disabled = isset($item['disabled']) && $item['disabled'];
                $itemClass = 'menu-item' . ($active ? ' active' : '') . ($disabled ? ' menu-item-disabled' : '');
                $tag = isset($item['href']) ? 'a' : 'button';
                $href = $item['href'] ?? null;
            @endphp
            <li>
                <{{ $tag }} {{ $href ? "href=$href" : '' }} class="{{ $itemClass }}" @if($disabled) disabled @endif>
                    @if(isset($item['icon']))<span>{{ $item['icon'] }}</span>@endif
                    <span>{{ $item['label'] ?? $item['text'] ?? '' }}</span>
                </{{ $tag }}>
            </li>
        @endif
    @endforeach
    @if(empty($items))
        {{ $slot }}
    @endif
</ul>
