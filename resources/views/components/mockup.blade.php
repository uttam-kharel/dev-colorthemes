@props([
    'type' => 'window', // window, code, phone
    'title' => null,
    'class' => '',
])

@php
    $mockupClass = match($type) {
        'code' => 'mockup-code',
        'phone' => 'mockup-phone',
        default => 'mockup-window',
    };
@endphp

@if($type === 'phone')
    <div {{ $attributes->merge(['class' => $mockupClass . ' ' . $class]) }}>
        <div class="mockup-phone-display">{{ $slot }}</div>
    </div>
@elseif($type === 'code')
    <div {{ $attributes->merge(['class' => $mockupClass . ' ' . $class]) }}>
        @if($title)<div class="mockup-code-title">{{ $title }}</div>@endif
        <pre class="mockup-code">{{ $slot }}</pre>
    </div>
@else
    <div {{ $attributes->merge(['class' => $mockupClass . ' ' . $class]) }}>
        <div class="mockup-window-header">
            <span class="mockup-window-dot" style="background:#ef4444"></span>
            <span class="mockup-window-dot" style="background:#eab308"></span>
            <span class="mockup-window-dot" style="background:#22c55e"></span>
            @if($title)<span class="text-[10px] text-base-content/30 ml-2">{{ $title }}</span>@endif
        </div>
        <div class="p-4">{{ $slot }}</div>
    </div>
@endif
