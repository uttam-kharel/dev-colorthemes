@props([
    'variant' => 'normal', // normal, compact, bordered, side, imageFull
    'padding' => null, // xs, sm, md, lg, xl
    'shadow' => 'sm', // none, sm, md, lg, xl
    'class' => '',
    'title' => null,
    'description' => null,
    'image' => null,
    'icon' => null,
    'actions' => null,
    'badge' => null,
    'badgeColor' => 'primary',
])

@php
    $variantClasses = match($variant) {
        'compact' => 'card-compact',
        'bordered' => 'card-bordered',
        'side' => 'card-side',
        'imageFull' => 'card-image-full',
        default => 'card-normal',
    };

    if ($variant === 'bordered') {
        $variantClasses .= ' card-normal';
    }
    if ($variant === 'imageFull') {
        $variantClasses .= ' card-normal';
    }

    $paddingClasses = $padding ? match($padding) {
        'xs' => 'p-2',
        'sm' => 'p-3',
        'md' => 'p-4',
        'lg' => 'p-5',
        'xl' => 'p-6',
        default => '',
    } : '';

    $shadowClasses = match($shadow) {
        'none' => 'shadow-none',
        'sm' => 'shadow-sm',
        'md' => 'shadow-md',
        'lg' => 'shadow-lg',
        'xl' => 'shadow-xl',
        default => 'shadow-sm',
    };
@endphp

<div {{ $attributes->merge(['class' => 'card ' . $variantClasses . ' ' . $shadowClasses . ' ' . $paddingClasses . ' ' . $class]) }}>
    @if($image)
        <figure class="overflow-hidden">
            <img src="{{ $image }}" alt="{{ $title ?? '' }}" class="w-full h-48 object-cover">
        </figure>
    @endif

    @if($icon || $title || $description || $badge || !$slot->isEmpty())
        <div class="card-body">
            @if($icon || $title || $badge)
                <div class="flex items-center justify-between">
                    @if($icon)
                        <span class="flex h-12 w-12 items-center justify-center rounded-field bg-primary/10 text-xl">{!! $icon !!}</span>
                    @endif
                    @if($title)
                        <h3 class="card-title font-semibold {{ $badge ? 'flex-1' : '' }}">{{ $title }}</h3>
                    @endif
                    @if($badge)
                        <span class="badge badge-{{ $badgeColor }} badge-sm">{{ $badge }}</span>
                    @endif
                </div>
            @endif

            @if($description)
                <p class="text-xs text-base-content/70 leading-relaxed">{{ $description }}</p>
            @endif

            {{ $slot }}

            @if($actions)
                <div class="card-actions">
                    {!! $actions !!}
                </div>
            @endif
        </div>
    @endif
</div>
