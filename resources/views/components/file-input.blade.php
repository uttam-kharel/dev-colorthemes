@props([
    'name' => null,
    'id' => null,
    'label' => null,
    'accept' => null,
    'multiple' => false,
    'required' => false,
    'disabled' => false,
    'preview' => false,
    'error' => null,
    'help' => null,
    'class' => '',
])

@php
    $inputId = $id ?? ($name ? 'input-' . $name : 'input-' . uniqid());
    $hasError = $error ? true : false;
    $errorClass = $hasError ? 'border-error/50 bg-error/5 text-error' : 'border-base-300';
@endphp

<div {{ $attributes->except('class') }}>
    @if($label)
        <label for="{{ $inputId }}" class="block text-xs font-medium text-base-content/70 mb-1.5">{{ $label }} @if($required)<span class="text-error">*</span>@endif</label>
    @endif
    @if($preview)
        <div class="rounded-box border-2 border-dashed border-base-300 bg-base-100 p-6 text-center transition-colors hover:border-primary/50 hover:bg-primary/5 cursor-pointer" onclick="document.getElementById('{{ $inputId }}').click()">
            <div class="text-2xl">📄</div>
            <p class="mt-2 text-sm font-medium text-base-content">Click to upload or drag & drop</p>
            <p class="mt-1 text-xs text-base-content/40">@if($accept) Accepted: {{ $accept }} @else Any file @endif</p>
        </div>
    @endif
    <input type="file"
           name="{{ $name }}{{ $multiple ? '[]' : '' }}"
           id="{{ $inputId }}"
           {{ $multiple ? 'multiple' : '' }}
           {{ $accept ? "accept=$accept" : '' }}
           {{ $required ? 'required' : '' }}
           {{ $disabled ? 'disabled' : '' }}
           @if($preview) class="hidden" @else class="file-input {{ $errorClass }} {{ $class }}" @endif>
    @if($preview)
        <div id="preview-{{ $inputId }}" class="mt-3 space-y-2"></div>
    @endif
    @if($help)<p class="mt-1 text-[10px] text-base-content/40">{{ $help }}</p>@endif
    @if($error)<p class="mt-1 text-[10px] text-error">{{ $error }}</p>@endif
    {{ $slot }}
</div>
