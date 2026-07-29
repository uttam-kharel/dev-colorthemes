@props([
    'logo' => 'L',
    'title' => 'Welcome Back',
    'description' => 'Sign in to your account',
    'cardClass' => '',
    'class' => '',
    'background' => null,
])
<div {{ $attributes->merge(['class' => 'layout-auth ' . $class]) }}
     @if($background) style="background: {{ $background }};" @endif
     x-data="{ showPassword: false }">
    <div class="layout-auth-card rounded-xl border border-base-200 bg-base-100 shadow-card {{ $cardClass }}">
        <div class="text-center mb-6">
            <div class="flex h-12 w-12 items-center justify-center rounded-field bg-primary text-primary-content text-lg font-bold mx-auto">{{ $logo }}</div>
            <h1 class="text-lg font-bold mt-3">{{ $title }}</h1>
            <p class="text-xs text-base-content/40 mt-1">{{ $description }}</p>
        </div>
        {{ $slot }}
        @if(isset($footer))
            <div class="mt-6 text-center text-xs text-base-content/40">
                {{ $footer }}
            </div>
        @endif
    </div>
</div>
