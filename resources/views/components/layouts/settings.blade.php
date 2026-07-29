@props([
    'navClass' => '',
    'contentClass' => '',
    'class' => '',
    'activeTab' => 'profile',
])
<div {{ $attributes->merge(['class' => 'layout-settings ' . $class]) }}
     x-data="{ activeTab: '{{ $activeTab }}' }">
    {{-- Navigation --}}
    <nav class="{{ $navClass ?: 'bg-base-200/50 border-r border-base-200 p-3 space-y-1 overflow-y-auto' }}">
        {{ $nav ?? '' }}
    </nav>
    {{-- Content --}}
    <div class="{{ $contentClass ?: 'p-4 sm:p-6 overflow-y-auto' }}">
        {{ $slot }}
    </div>
</div>
