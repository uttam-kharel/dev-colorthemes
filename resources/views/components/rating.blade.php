@props([
    'value' => 0,
    'max' => 5,
    'size' => 'md', // xs, sm, md, lg, xl
    'color' => 'warning', // warning (default), primary, secondary, accent
    'disabled' => false,
    'name' => 'rating-' . uniqid(),
    'class' => '',
])

@php
    $sizeClass = 'rating-' . (in_array($size, ['xs','sm','md','lg','xl']) ? $size : 'md');
@endphp

<div {{ $attributes->merge(['class' => 'rating ' . $sizeClass . ' ' . $class]) }}>
    @for($i = $max; $i >= 1; $i--)
        <input type="radio"
               name="{{ $name }}"
               value="{{ $i }}"
               {{ $i === (int)$value ? 'checked' : '' }}
               {{ $disabled ? 'disabled' : '' }}
               aria-label="{{ $i }} star{{ $i > 1 ? 's' : '' }}"
               class="rating-star">
    @endfor
</div>
