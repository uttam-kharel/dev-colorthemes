@props([
    'variant' => 'text', // text, circle, card, avatar
    'width' => null,
    'height' => null,
    'lines' => 3,
    'class' => '',
])

@php
    $style = '';
    if($width) $style .= "width: $width; ";
    if($height) $style .= "height: $height; ";
    $variantClasses = match($variant) {
        'circle' => 'rounded-full',
        'card' => 'rounded-box h-48 w-full',
        'avatar' => 'rounded-full h-10 w-10',
        default => 'rounded-field',
    };
@endphp

@if($variant === 'text' && $lines > 1)
    <div {{ $attributes->merge(['class' => 'space-y-2 ' . $class]) }}>
        @for($i = 0; $i < $lines; $i++)
            <div class="skeleton {{ $variantClasses }}" style="{{ $style }}width: {{ $i === $lines - 1 ? '60%' : '100%' }}; height: {{ $height ?: '0.75rem' }};"></div>
        @endfor
    </div>
@else
    <div {{ $attributes->merge(['class' => 'skeleton ' . $variantClasses . ' ' . $class]) }} style="{{ $style }}">{{ $slot }}</div>
@endif
