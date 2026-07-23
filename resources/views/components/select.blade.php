@props([
    'name' => null,
    'id' => null,
    'label' => null,
    'placeholder' => 'Select an option',
    'value' => null,
    'options' => [],
    'required' => false,
    'disabled' => false,
    'error' => null,
    'class' => '',
])

@php
    $inputId = $id ?? ($name ? 'input-' . $name : 'input-' . uniqid());
    $hasError = $error ? true : false;
@endphp

<div {{ $attributes->except('class') }}>
    @if($label)
        <label for="{{ $inputId }}" class="block text-xs font-medium text-base-content/70 mb-1.5">
            {{ $label }}
            @if($required) <span class="text-error">*</span> @endif
        </label>
    @endif
    <select name="{{ $name }}"
            id="{{ $inputId }}"
            {{ $disabled ? 'disabled' : '' }}
            {{ $required ? 'required' : '' }}
            class="w-full rounded-field border bg-base-100 px-4 py-2.5 text-sm text-base-content outline-none transition-colors focus:ring-2
                   {{ $hasError ? 'border-error/50 bg-error/5 text-error focus:border-error focus:ring-error/20' : 'border-base-300 focus:border-primary focus:ring-primary/20' }}
                   {{ $disabled ? 'opacity-50 cursor-not-allowed' : '' }}
                   {{ $class }}">
        @if($placeholder)
            <option value="">{{ $placeholder }}</option>
        @endif
        @foreach($options as $key => $option)
            <option value="{{ $key }}" {{ $value == $key ? 'selected' : '' }}>{{ $option }}</option>
        @endforeach
    </select>
    @if($error)
        <p class="mt-1 text-[10px] text-error">{{ $error }}</p>
    @endif
</div>
