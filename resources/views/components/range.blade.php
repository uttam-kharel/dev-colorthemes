@props([
    'name' => null,
    'id' => null,
    'label' => null,
    'min' => 0,
    'max' => 100,
    'step' => 1,
    'value' => 50,
    'color' => 'primary', // primary, secondary, accent, error
    'showValue' => false,
    'disabled' => false,
    'class' => '',
])

@php
    $inputId = $id ?? ($name ? 'input-' . $name : 'input-' . uniqid());
@endphp

<div {{ $attributes->except('class') }}>
    @if($label || $showValue)
        <div class="flex items-center justify-between mb-1.5">
            @if($label)<label for="{{ $inputId }}" class="text-xs font-medium text-base-content/70">{{ $label }}</label>@endif
            @if($showValue)<span id="val-{{ $inputId }}" class="text-xs font-medium text-primary">{{ $value }}</span>@endif
        </div>
    @endif
    <input type="range"
           name="{{ $name }}"
           id="{{ $inputId }}"
           min="{{ $min }}"
           max="{{ $max }}"
           step="{{ $step }}"
           value="{{ $value }}"
           {{ $disabled ? 'disabled' : '' }}
           @if($showValue) oninput="document.getElementById('val-{{ $inputId }}').textContent = this.value" @endif
           class="range range-{{ $color }} w-full {{ $class }}">
    <div class="flex justify-between text-[10px] text-base-content/30 mt-1">
        <span>{{ $min }}</span>
        <span>{{ $max }}</span>
    </div>
</div>
