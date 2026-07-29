@props([
    'class' => '',
    'icon' => '🔮',
    'title' => 'Page Not Found',
    'message' => 'The page you\'re looking for doesn\'t exist or has been moved.',
    'actionText' => 'Go Home',
    'actionUrl' => '/',
])
<div {{ $attributes->merge(['class' => 'min-h-[80dvh] flex items-center justify-center text-center px-4 ' . $class]) }}>
    <div class="max-w-md">
        <span class="text-6xl block">{{ $icon }}</span>
        <h1 class="text-4xl sm:text-5xl font-extrabold mt-4 bg-gradient-to-r from-primary to-secondary bg-clip-text text-transparent">404</h1>
        <h2 class="text-lg font-bold mt-2">{{ $title }}</h2>
        <p class="text-sm text-base-content/50 mt-2">{{ $message }}</p>
        <div class="mt-6 flex flex-wrap justify-center gap-3">
            <a href="{{ $actionUrl }}" class="rounded-field bg-primary px-5 py-2.5 text-xs font-medium text-primary-content hover:bg-primary/80 transition-all">{{ $actionText }}</a>
            {{ $actions ?? '' }}
        </div>
        @if(isset($search))
            <div class="mt-4">
                {{ $search }}
            </div>
        @endif
    </div>
</div>
