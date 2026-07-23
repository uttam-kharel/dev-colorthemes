@props([
    'tag' => 'button',
    'type' => 'button',
    'variant' => 'primary', // primary, secondary, accent, neutral, info, success, warning, error, ghost, outline, link, soft, dash
    'size' => 'md', // xs, sm, md, lg, xl
    'loading' => false,
    'disabled' => false,
    'block' => false,
    'circle' => false,
    'square' => false,
    'icon' => null,
    'iconPosition' => 'left', // left, right
    'href' => null,
    'class' => '',
    'attributes' => '',
])

@php
    $tag = $href ? 'a' : ($tag === 'button' ? 'button' : $tag);

    $variantClasses = [
        'primary' => 'btn-primary',
        'secondary' => 'btn-secondary',
        'accent' => 'btn-accent',
        'neutral' => 'btn-neutral',
        'info' => 'btn-info',
        'success' => 'btn-success',
        'warning' => 'btn-warning',
        'error' => 'btn-error',
        'ghost' => 'btn-ghost',
        'outline' => 'btn-outline',
        'link' => 'btn-link',
        'soft' => 'btn-soft',
        'dash' => 'btn-dash',
    ][$variant] ?? 'btn-primary';

    $sizeClasses = match($size) {
        'xs' => 'btn-xs',
        'sm' => 'btn-sm',
        'md' => 'btn-md',
        'lg' => 'btn-lg',
        'xl' => 'btn-xl',
        default => 'btn-md',
    };

    $classes = trim('btn ' . $variantClasses . ' ' . $sizeClasses
        . ($block ? ' btn-block' : '')
        . ($circle ? ' btn-circle' : '')
        . ($square ? ' btn-square' : '')
        . ($loading ? ' btn-loading' : '')
        . ($disabled ? ' btn-disabled' : '')
        . ' ' . $class);
@endphp

<{{ $tag }}
    {{ $attributes->merge(['class' => $classes]) }}
    @if($tag === 'button' && !$href) type="{{ $type }}" @endif
    @if($disabled && !$href) disabled @endif
    @if($href) href="{{ $href }}" @endif
    {!! $attributes !!}
>
    @if($loading)
        <span class="loading loading-sm"></span>
    @endif
    @if($icon && $iconPosition === 'left')
        <span class="btn-icon">{!! $icon !!}</span>
    @endif
    {{ $slot }}
    @if($icon && $iconPosition === 'right')
        <span class="btn-icon">{!! $icon !!}</span>
    @endif
</{{ $tag }}>
