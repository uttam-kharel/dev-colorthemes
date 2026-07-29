@props([
    'sidebarClass' => '',
    'mainClass' => '',
    'headerClass' => '',
    'class' => '',
])
<div {{ $attributes->merge(['class' => 'min-h-dvh flex flex-col ' . $class]) }}
     x-data="{ sidebarOpen: true, isDesktop: window.matchMedia('(min-width: 1024px)').matches }"
     x-init="window.matchMedia('(min-width: 1024px)').addEventListener('change', e => isDesktop = e.matches); sidebarOpen = isDesktop">
    {{-- Header --}}
    <header class="{{ $headerClass ?: 'bg-primary text-primary-content px-4 sm:px-6 py-3 shadow-sm' }}">
        <div class="flex items-center justify-between">
            <div class="flex items-center gap-3">
                <button @click="sidebarOpen = !sidebarOpen" class="flex h-8 w-8 items-center justify-center rounded-field hover:bg-primary/20 transition-colors" aria-label="Toggle sidebar">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
                </button>
                <span class="text-sm font-semibold">{{ $header ?? 'Dashboard' }}</span>
            </div>
            <div class="flex items-center gap-2">
                {{ $headerRight ?? '' }}
            </div>
        </div>
    </header>
    <div class="flex flex-1 overflow-hidden">
        {{-- Sidebar --}}
        <aside class="{{ $sidebarClass ?: 'bg-base-200/70 border-r border-base-200 p-4 overflow-y-auto' }} shrink-0"
               x-show="sidebarOpen"
               x-transition:enter="transition-all duration-200"
               x-transition:enter-start="-ml-64 opacity-0"
               x-transition:enter-end="ml-0 opacity-100"
               x-transition:leave="transition-all duration-200"
               x-transition:leave-start="ml-0 opacity-100"
               x-transition:leave-end="-ml-64 opacity-0"
               :class="{'fixed inset-y-0 left-0 z-40 w-64 pt-14 lg:relative lg:pt-0': true}">
            {{ $sidebar ?? '' }}
        </aside>
        {{-- Overlay --}}
        <div x-show="sidebarOpen && !isDesktop"
             @click="sidebarOpen = false"
             class="fixed inset-0 bg-black/20 z-30 lg:hidden"></div>
        {{-- Main --}}
        <main class="{{ $mainClass ?: 'flex-1 p-4 sm:p-6 overflow-y-auto' }}">
            @if(isset($stats))
                <div class="layout-stats-grid mb-6">{{ $stats }}</div>
            @endif
            @if(isset($charts))
                <div class="layout-chart-grid mb-6">{{ $charts }}</div>
            @endif
            {{ $slot }}
        </main>
    </div>
</div>
