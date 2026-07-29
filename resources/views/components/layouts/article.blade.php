@props([
    'class' => '',
    'meta' => '',
    'title' => '',
])
<article {{ $attributes->merge(['class' => 'layout-article space-y-4 ' . $class]) }}>
    @if($title)
        <h1 class="text-3xl sm:text-4xl font-extrabold tracking-tight">{{ $title }}</h1>
    @endif
    @if($meta)
        <div class="flex items-center gap-3 text-xs text-base-content/30">{{ $meta }}</div>
    @endif
    <div class="text-sm sm:text-base text-base-content/60 leading-relaxed space-y-4">
        {{ $slot }}
    </div>
</article>
