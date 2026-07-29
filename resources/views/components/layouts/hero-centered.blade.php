@props([
    'badge' => null,
    'title' => 'Your Headline Here',
    'description' => 'A compelling subheading that explains the value proposition.',
    'primaryCta' => 'Get Started',
    'secondaryCta' => 'Learn More',
    'primaryAction' => '#',
    'secondaryAction' => '#',
    'fullscreen' => false,
    'class' => '',
])
<div {{ $attributes->merge(['class' => 'relative overflow-hidden ' . ($fullscreen ? 'min-h-dvh' : 'min-h-[32rem]') . ' flex items-center justify-center text-center px-4 ' . $class]) }}>
    <div class="absolute inset-0 bg-gradient-to-b from-primary/[0.04] to-transparent pointer-events-none"></div>
    <div class="relative z-10 max-w-2xl mx-auto py-16 sm:py-24">
        @if($badge)
            <span class="inline-flex items-center gap-1.5 rounded-selector bg-primary/10 px-3 py-1 text-xs font-medium text-primary border border-primary/10 mb-4">{{ $badge }}</span>
        @endif
        <h1 class="text-4xl sm:text-5xl lg:text-6xl font-extrabold tracking-tight bg-gradient-to-r from-base-content via-primary to-secondary bg-clip-text text-transparent">{{ $title }}</h1>
        <p class="mt-4 text-base sm:text-lg text-base-content/50 max-w-xl mx-auto">{{ $description }}</p>
        <div class="mt-8 flex flex-wrap justify-center gap-3">
            <a href="{{ $primaryAction }}" class="rounded-field bg-primary px-6 py-3 text-sm font-medium text-primary-content hover:bg-primary/80 transition-all hover:shadow-lg hover:shadow-primary/20">{{ $primaryCta }}</a>
            @if($secondaryCta)
                <a href="{{ $secondaryAction }}" class="rounded-field border border-base-300 bg-base-100 px-6 py-3 text-sm font-medium text-base-content/70 hover:bg-base-200 transition-all">{{ $secondaryCta }}</a>
            @endif
        </div>
        {{ $slot }}
    </div>
</div>
