@props([
    'text' => '',
    'position' => 'top', // top, bottom, left, right
    'color' => null, // null, primary, secondary, accent, error
    'class' => '',
])

@php
    $positionClass = match($position) {
        'bottom' => 'tooltip-bottom',
        'left' => 'tooltip-left',
        'right' => 'tooltip-right',
        default => 'tooltip-top',
    };
    $colorClass = $color ? 'tooltip-' . $color : '';
@endphp

<span class="tooltip {{ $positionClass }} {{ $colorClass }} {{ $class }}"
      data-tip="{{ $text }}"
      tabindex="0"
      {{ $attributes }}>
    {{ $slot }}
</span>
