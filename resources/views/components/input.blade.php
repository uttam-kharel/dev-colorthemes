@props([
    'type' => 'text', // text, email, password, number, tel, url, search, date, time, file
    'name' => null,
    'id' => null,
    'label' => null,
    'placeholder' => null,
    'value' => null,
    'help' => null,
    'error' => null,
    'icon' => null,
    'iconPosition' => 'left',
    'required' => false,
    'disabled' => false,
    'readonly' => false,
    'class' => '',
    'wrapperClass' => '',
    'rows' => 3,
    'options' => [], // for select
    'checked' => false, // for checkbox/radio
])

@php
    $inputId = $id ?? ($name ? 'input-' . $name : 'input-' . uniqid());
    $hasError = $error ? true : false;

    $baseClasses = 'w-full rounded-field border bg-base-100 px-4 py-2.5 text-sm text-base-content outline-none transition-colors placeholder:text-base-content/30 focus:ring-2';
    $errorClasses = $hasError ? 'border-error/50 bg-error/5 text-error focus:border-error focus:ring-error/20' : 'border-base-300 focus:border-primary focus:ring-primary/20';
    $disabledClasses = $disabled || $readonly ? 'opacity-50 cursor-not-allowed' : '';

    if ($icon && $iconPosition === 'left') {
        $baseClasses .= ' pl-10';
    } elseif ($icon && $iconPosition === 'right') {
        $baseClasses .= ' pr-10';
    }
@endphp

<div class="{{ $wrapperClass }}">
    {{-- Label --}}
    @if($label && $type !== 'checkbox' && $type !== 'radio')
        <label for="{{ $inputId }}" class="block text-xs font-medium text-base-content/70 mb-1.5">
            {{ $label }}
            @if($required) <span class="text-error">*</span> @endif
        </label>
    @endif

    {{-- File Input --}}
    @if($type === 'file')
        <input type="file"
               name="{{ $name }}"
               id="{{ $inputId }}"
               {{ $disabled ? 'disabled' : '' }}
               {{ $required ? 'required' : '' }}
               {{ $attributes->merge(['class' => 'file-input ' . $errorClasses . ' ' . ($disabled ? 'opacity-50 cursor-not-allowed' : '') . ' ' . $class]) }}>

    {{-- Checkbox --}}
    @elseif($type === 'checkbox')
        <label class="flex items-center gap-2 cursor-pointer group" for="{{ $inputId }}">
            <input type="checkbox"
                   name="{{ $name }}"
                   id="{{ $inputId }}"
                   value="{{ $value }}"
                   {{ $checked ? 'checked' : '' }}
                   {{ $disabled ? 'disabled' : '' }}
                   {{ $required ? 'required' : '' }}
                   {{ $attributes->merge(['class' => 'h-4 w-4 rounded border-base-300 text-primary focus:ring-primary/30 ' . $class]) }}>
            @if($label)
                <span class="text-sm text-base-content/80 group-hover:text-base-content">{{ $label }}</span>
            @endif
        </label>

    {{-- Radio --}}
    @elseif($type === 'radio')
        <label class="flex items-center gap-2 cursor-pointer group" for="{{ $inputId }}">
            <input type="radio"
                   name="{{ $name }}"
                   id="{{ $inputId }}"
                   value="{{ $value }}"
                   {{ $checked ? 'checked' : '' }}
                   {{ $disabled ? 'disabled' : '' }}
                   {{ $required ? 'required' : '' }}
                   {{ $attributes->merge(['class' => 'h-4 w-4 border-base-300 text-primary focus:ring-primary/30 ' . $class]) }}>
            @if($label)
                <span class="text-sm text-base-content/80 group-hover:text-base-content">{{ $label }}</span>
            @endif
        </label>

    {{-- Toggle --}}
    @elseif($type === 'toggle')
        <div class="flex items-center justify-between">
            @if($label)
                <span class="text-sm text-base-content/70">{{ $label }}</span>
            @endif
            <label class="relative cursor-pointer" for="{{ $inputId }}">
                <input type="checkbox"
                       name="{{ $name }}"
                       id="{{ $inputId }}"
                       {{ $checked ? 'checked' : '' }}
                       {{ $disabled ? 'disabled' : '' }}
                       {{ $attributes->merge(['class' => 'peer sr-only ' . $class]) }}>
                <div class="h-6 w-11 rounded-full bg-base-300 transition-colors peer-checked:bg-primary peer-focus:ring-2 peer-focus:ring-primary/30"></div>
                <div class="absolute left-0.5 top-0.5 h-5 w-5 rounded-full bg-white shadow-sm transition-transform peer-checked:translate-x-5"></div>
            </label>
        </div>

    {{-- Textarea --}}
    @elseif($type === 'textarea')
        <textarea name="{{ $name }}"
                  id="{{ $inputId }}"
                  rows="{{ $rows }}"
                  placeholder="{{ $placeholder }}"
                  {{ $disabled ? 'disabled' : '' }}
                  {{ $readonly ? 'readonly' : '' }}
                  {{ $required ? 'required' : '' }}
                  {{ $attributes->merge(['class' => $baseClasses . ' ' . $errorClasses . ' ' . $disabledClasses . ' resize-y min-h-[5rem] ' . $class]) }}>{{ $value ?? $slot }}</textarea>

    {{-- Default Input --}}
    @else
        @if($icon && $iconPosition === 'left')
        <div class="relative">
            <span class="absolute left-3 top-1/2 -translate-y-1/2 text-xs text-base-content/30 pointer-events-none">{{ $icon }}</span>
        @elseif($icon && $iconPosition === 'right')
        <div class="relative">
            <span class="absolute right-3 top-1/2 -translate-y-1/2 text-xs text-base-content/30 pointer-events-none">{{ $icon }}</span>
        @endif
            <input type="{{ $type === 'toggle' ? 'checkbox' : $type }}"
                   name="{{ $name }}"
                   id="{{ $inputId }}"
                   value="{{ $value }}"
                   placeholder="{{ $placeholder }}"
                   {{ $disabled ? 'disabled' : '' }}
                   {{ $readonly ? 'readonly' : '' }}
                   {{ $required ? 'required' : '' }}
                   {{ $attributes->merge(['class' => $baseClasses . ' ' . $errorClasses . ' ' . $disabledClasses . ' ' . $class]) }}>
        @if($icon)
        </div>
        @endif
    @endif

    {{-- Help text --}}
    @if($help && !$hasError)
        <p class="mt-1 text-[10px] text-base-content/40">{{ $help }}</p>
    @endif

    {{-- Error text --}}
    @if($hasError)
        <p class="mt-1 text-[10px] text-error">{{ $error }}</p>
    @endif
</div>
