@props([
    'headerClass' => '',
    'sidebarClass' => '',
    'asideClass' => '',
    'footerClass' => '',
    'class' => '',
])
<div {{ $attributes->merge(['class' => 'layout-holy-grail ' . $class]) }}
     x-data="{ sidebarOpen: true, isDesktop: window.matchMedia('(min-width: 1024px)').matches }"
     x-init="window.matchMedia('(min-width: 1024px)').addEventListener('change', e => isDesktop = e.matches); sidebarOpen = isDesktop">
    {{-- Header --}}
    <header class="{{ $headerClass ?: 'bg-primary text-primary-content px-4 sm:px-6 py-3' }}">
        <div class="flex items-center justify-between max-w-7xl mx-auto">
            <div class="flex items-center gap-3">
                <button @click="sidebarOpen = !sidebarOpen" class="lg:hidden flex h-8 w-8 items-center justify-center rounded-field hover:bg-primary/20 transition-colors" aria-label="Toggle sidebar">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
                </button>
                {{ $header ?? 'Header Content' }}
            </div>
        </div>
    </header>
    {{-- Body --}}
    <div class="layout-holy-body">
        {{-- Sidebar --}}
        <aside class="{{ $sidebarClass ?: 'bg-secondary text-secondary-content p-4' }}"
               x-show="sidebarOpen"
               x-transition:enter="transition-transform duration-200"
               x-transition:enter-start="-translate-x-full"
               x-transition:enter-end="translate-x-0"
               x-transition:leave="transition-transform duration-200"
               x-transition:leave-start="translate-x-0"
               x-transition:leave-end="-translate-x-full"
               :class="{'fixed inset-y-0 left-0 z-40 w-64 lg:relative lg:w-auto lg:translate-x-0': true}">
            {{ $sidebar ?? 'Sidebar Content' }}
        </aside>
        {{-- Main --}}
        <main class="flex-1 p-4 sm:p-6 overflow-auto">
            {{ $slot }}
        </main>
        {{-- Aside --}}
        @if(isset($aside))
            <aside class="{{ $asideClass ?: 'bg-accent text-accent-content p-4 hidden lg:block' }}">
                {{ $aside }}
            </aside>
        @endif
    </div>
    {{-- Footer --}}
    <footer class="{{ $footerClass ?: 'bg-neutral text-neutral-content px-4 sm:px-6 py-4 text-center text-sm' }}">
        {{ $footer ?? 'Footer Content' }}
    </footer>
</div>
