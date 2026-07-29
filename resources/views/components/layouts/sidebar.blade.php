@props([
    'sidebarWidth' => '16rem',
    'sidebarClass' => '',
    'mainClass' => '',
    'headerClass' => '',
    'class' => '',
])
<div {{ $attributes->merge(['class' => 'min-h-dvh flex flex-col ' . $class]) }}
     x-data="{ sidebarOpen: false, isDesktop: window.matchMedia('(min-width: 1024px)').matches }"
     x-init="window.matchMedia('(min-width: 1024px)').addEventListener('change', e => isDesktop = e.matches)">
    {{-- Header --}}
    @if(isset($header))
        <header class="{{ $headerClass ?: 'border-b border-base-200 bg-base-100/80 backdrop-blur-lg px-4 sm:px-6 py-3' }}">
            <div class="flex items-center justify-between max-w-7xl mx-auto">
                <div class="flex items-center gap-3">
                    <button @click="sidebarOpen = !sidebarOpen" class="lg:hidden flex h-8 w-8 items-center justify-center rounded-field text-base-content/40 hover:bg-base-200 transition-colors" aria-label="Toggle sidebar">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
                    </button>
                    {{ $header }}
                </div>
            </div>
        </header>
    @endif
    {{-- Body --}}
    <div class="flex flex-1 overflow-hidden">
        {{-- Sidebar --}}
        <aside class="{{ $sidebarClass ?: 'bg-base-200/50 border-r border-base-200 p-4 overflow-y-auto' }} shrink-0"
               x-show="sidebarOpen || isDesktop"
               x-transition:enter="transition-all duration-200"
               x-transition:enter-start="-ml-64 opacity-0"
               x-transition:enter-end="ml-0 opacity-100"
               x-transition:leave="transition-all duration-200"
               x-transition:leave-start="ml-0 opacity-100"
               x-transition:leave-end="-ml-64 opacity-0"
               :class="{'fixed inset-y-0 left-0 z-40 w-64 pt-14 lg:relative lg:pt-0': !isDesktop}">
            {{ $sidebar ?? 'Sidebar Content' }}
        </aside>
        {{-- Mobile overlay --}}
        <div x-show="sidebarOpen && !isDesktop"
             @click="sidebarOpen = false"
             class="fixed inset-0 bg-black/20 z-30 lg:hidden"></div>
        {{-- Main --}}
        <main class="{{ $mainClass ?: 'flex-1 p-4 sm:p-6 overflow-y-auto' }}">
            {{ $slot }}
        </main>
    </div>
</div>
