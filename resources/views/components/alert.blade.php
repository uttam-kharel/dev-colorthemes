@props([
    'type' => 'info', // info, success, warning, error, outline
    'dismissible' => false,
    'icon' => null,
    'title' => null,
    'class' => '',
])

@php
    $typeClasses = match($type) {
        'info' => 'alert-info',
        'success' => 'alert-success',
        'warning' => 'alert-warning',
        'error' => 'alert-error',
        'outline' => 'alert-outline',
        default => 'alert-info',
    };

    $defaultIcons = [
        'info' => 'ℹ',
        'success' => '✓',
        'warning' => '⚠',
        'error' => '✕',
        'outline' => 'ℹ',
    ];

    $iconContent = $icon ?? $defaultIcons[$type] ?? 'ℹ';
@endphp

<div x-data="{ visible: true }" x-show="visible" {{ $attributes->merge(['class' => 'alert ' . $typeClasses . ' ' . $class]) }}>
    @if($iconContent)
        <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-current/20 text-sm font-bold">{{ $iconContent }}</span>
    @endif
    <div class="flex-1 min-w-0">
        @if($title)
            <p class="font-medium">{{ $title }}</p>
        @endif
        @if(!$slot->isEmpty())
            <p class="text-sm opacity-90">{{ $slot }}</p>
        @endif
    </div>
    @if($dismissible)
        <button @click="visible = false" class="shrink-0 text-current/40 hover:text-current transition-colors">&times;</button>
    @endif
</div>
