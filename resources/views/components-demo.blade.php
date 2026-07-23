<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <script>
        (function() {
            var stored = localStorage.getItem('theme-class');
            if (stored && stored !== 'light') {
                stored.split(' ').forEach(function(c) { document.documentElement.classList.add(c); });
            } else if (window.matchMedia('(prefers-color-scheme: dark)').matches) {
                document.documentElement.classList.add('dark');
            }
        })();
    </script>

    <link rel="preconnect" href="https://fonts.googleapis.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

    <title>Component Demo — 34 Blade Components</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-base-100 text-base-content font-sans" x-data="{
    activeSection: 'buttons',
    showCode: {},
    toggleCode(id) { this.showCode[id] = !this.showCode[id]; },
    searchQuery: '',
    searchResults: [],
    searchComponent(query) {
        if (!query) { this.searchResults = []; return; }
        const q = query.toLowerCase();
        const components = [
            { id: 'buttons', name: 'Button', desc: '13 variants, 5 sizes, loading, icons, groups' },
            { id: 'cards', name: 'Card', desc: '5 variants, image, badge, actions, shadow' },
            { id: 'badges', name: 'Badge', desc: '8 colors, 4 sizes, soft/solid/outline/dash' },
            { id: 'alerts', name: 'Alert', desc: '5 types, dismissible, custom icons' },
            { id: 'modals', name: 'Modal', desc: '5 sizes, Alpine focus trap, transitions, ARIA' },
            { id: 'tabs', name: 'Tabs', desc: '4 variants, Alpine transitions, disabled' },
            { id: 'accordions', name: 'Accordion', desc: 'Multiple/single, x-collapse animation' },
            { id: 'inputs', name: 'Input', desc: '10+ types, label, icon, error, help text' },
            { id: 'selects', name: 'Select', desc: 'Label, placeholder, error state' },
            { id: 'dropdowns', name: 'Dropdown', desc: 'Alpine, items array, dividers, danger items' },
            { id: 'avatars', name: 'Avatar', desc: '5 sizes, 4 status dots, image or initials' },
            { id: 'progress', name: 'Progress', desc: '8 colors, 5 sizes, indeterminate, label' },
            { id: 'breadcrumbs', name: 'Breadcrumb', desc: 'Active/href states, home icon' },
            { id: 'pagination', name: 'Pagination', desc: 'Smart page range, prev/next, ellipsis' },
            { id: 'stats', name: 'Stat', desc: 'Trend up/down, color, icon' },
            { id: 'spinners', name: 'Spinner', desc: '4 types, 5 sizes, color, label' },
            { id: 'tooltips', name: 'Tooltip', desc: '4 positions, 4 colors, CSS-only' },
            { id: 'timelines', name: 'Timeline', desc: 'Items array, badge, color dot' },
            { id: 'steps', name: 'Steps', desc: 'Complete/current/upcoming states' },
            { id: 'icons', name: 'Icon', desc: 'Emoji or SVG, 6 sizes' },
            { id: 'indicators', name: 'Indicator', desc: '4 positions, badge count, dot, trigger' },
            { id: 'kbds', name: 'Kbd', desc: 'Single/array keys, shortcut combos' },
            { id: 'dividers', name: 'Divider', desc: 'Center/start/end with optional text' },
            { id: 'skeletons', name: 'Skeleton', desc: '4 variants, multi-line text' },
            { id: 'ratings', name: 'Rating', desc: 'Star rating, 5 sizes, disabled' },
            { id: 'swaps', name: 'Swap', desc: 'Rotate/flip, checkbox toggle' },
            { id: 'menus', name: 'Menu', desc: 'Vertical/horizontal, compact, sub-items' },
            { id: 'mockups', name: 'Mockup', desc: 'Window/code/phone device frames' },
            { id: 'chats', name: 'Chat', desc: 'Start/end, avatar, name, time, footer' },
            { id: 'heros', name: 'Hero', desc: 'Image background, overlay, centered content' },
            { id: 'carousels', name: 'Carousel', desc: 'Horizontal scroll, image cards' },
            { id: 'drawers', name: 'Drawer', desc: 'Alpine x-show, start/end, backdrop' },
            { id: 'file-inputs', name: 'File Input', desc: 'Drag/drop, preview, icon variant' },
            { id: 'ranges', name: 'Range', desc: '8 colors, 5 sizes, step, tooltip' }
        ];
        this.searchResults = components.filter(c =>
            c.name.toLowerCase().includes(q) || c.desc.toLowerCase().includes(q) || c.id.includes(q)
        );
    },
    scrollTo(id) {
        this.activeSection = id;
        this.searchQuery = '';
        this.searchResults = [];
        document.getElementById('section-' + id)?.scrollIntoView({ behavior: 'smooth', block: 'start' });
    }
}">

    {{-- Header --}}
    <header class="sticky top-0 z-50 border-b border-base-200/80 bg-base-100/80 backdrop-blur-lg">
        <div class="mx-auto flex max-w-7xl items-center justify-between px-4 py-3 sm:px-6">
            <div class="flex items-center gap-3">
                <a href="/" class="flex h-8 w-8 items-center justify-center rounded-field bg-primary text-xs font-bold text-primary-content">L</a>
                <span class="text-sm font-semibold hidden sm:inline">Component Demo</span>
                <span class="hidden rounded-selector bg-primary/10 px-2 py-0.5 text-[10px] font-medium text-primary sm:inline">34 Components</span>
            </div>

            {{-- Search --}}
            <div class="relative flex-1 max-w-md mx-4" @click.outside="searchResults = []">
                <input type="text"
                       x-model="searchQuery"
                       @input="searchComponent(searchQuery)"
                       aria-label="Search components"
                       placeholder="Search components..."
                       class="w-full rounded-field border border-base-300 bg-base-100 px-3 py-1.5 text-xs text-base-content outline-none transition-colors placeholder:text-base-content/30 focus:border-primary focus:ring-2 focus:ring-primary/20">
                <svg class="absolute right-2.5 top-1/2 -translate-y-1/2 h-3 w-3 text-base-content/30" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>

                {{-- Search results dropdown --}}
                <div x-show="searchResults.length > 0"
                     x-cloak
                     class="absolute top-full mt-1 left-0 right-0 z-50 rounded-box border border-base-200 bg-base-100 p-1.5 shadow-dropdown max-h-60 overflow-y-auto">
                    <template x-for="result in searchResults" :key="result.id">
                        <button @click="scrollTo(result.id)"
                                class="flex w-full items-center gap-2 rounded-field px-3 py-2 text-xs text-base-content/70 transition-colors hover:bg-base-200 hover:text-base-content">
                            <span class="font-medium text-primary" x-text="result.name"></span>
                            <span class="text-base-content/40" x-text="result.desc"></span>
                        </button>
                    </template>
                </div>
            </div>

            <div class="flex items-center gap-2">
                <button @click="document.getElementById('nav-sidebar').classList.toggle('hidden')"
                        class="flex h-8 w-8 items-center justify-center rounded-field bg-base-200 text-base-content/60 hover:bg-base-300 transition-colors lg:hidden">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
                </button>
                <button id="theme-toggle"
                        class="flex h-8 w-8 items-center justify-center rounded-field bg-base-200 text-base-content/60 transition-colors hover:bg-base-300"
                        aria-label="Toggle dark mode">
                    <svg class="hidden dark:block h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z"/>
                    </svg>
                    <svg class="block dark:hidden h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"/>
                    </svg>
                </button>
            </div>
        </div>
    </header>

    <div class="mx-auto flex max-w-7xl px-4 py-8 sm:px-6 lg:gap-8">

        {{-- Sidebar --}}
        <nav id="nav-sidebar" class="hidden lg:block lg:w-56 shrink-0">
            <div class="sticky top-20 space-y-0.5 text-xs max-h-[calc(100vh-6rem)] overflow-y-auto">
                <div class="mb-2 px-3 text-[10px] font-semibold uppercase tracking-wider text-base-content/30">Components</div>
                <button @click="scrollTo('buttons')" :class="activeSection === 'buttons' ? 'bg-base-200 text-base-content font-medium' : 'text-base-content/50 hover:text-base-content'" class="flex w-full items-center gap-2 rounded-field px-3 py-1.5 transition-colors">🔘 Buttons</button>
                <button @click="scrollTo('cards')" :class="activeSection === 'cards' ? 'bg-base-200 text-base-content font-medium' : 'text-base-content/50 hover:text-base-content'" class="flex w-full items-center gap-2 rounded-field px-3 py-1.5 transition-colors">🃏 Cards</button>
                <button @click="scrollTo('badges')" :class="activeSection === 'badges' ? 'bg-base-200 text-base-content font-medium' : 'text-base-content/50 hover:text-base-content'" class="flex w-full items-center gap-2 rounded-field px-3 py-1.5 transition-colors">🏷 Badges</button>
                <button @click="scrollTo('alerts')" :class="activeSection === 'alerts' ? 'bg-base-200 text-base-content font-medium' : 'text-base-content/50 hover:text-base-content'" class="flex w-full items-center gap-2 rounded-field px-3 py-1.5 transition-colors">⚠ Alerts</button>
                <button @click="scrollTo('modals')" :class="activeSection === 'modals' ? 'bg-base-200 text-base-content font-medium' : 'text-base-content/50 hover:text-base-content'" class="flex w-full items-center gap-2 rounded-field px-3 py-1.5 transition-colors">💬 Modals</button>
                <button @click="scrollTo('tabs')" :class="activeSection === 'tabs' ? 'bg-base-200 text-base-content font-medium' : 'text-base-content/50 hover:text-base-content'" class="flex w-full items-center gap-2 rounded-field px-3 py-1.5 transition-colors">📑 Tabs</button>
                <button @click="scrollTo('accordions')" :class="activeSection === 'accordions' ? 'bg-base-200 text-base-content font-medium' : 'text-base-content/50 hover:text-base-content'" class="flex w-full items-center gap-2 rounded-field px-3 py-1.5 transition-colors">🔽 Accordion</button>
                <button @click="scrollTo('inputs')" :class="activeSection === 'inputs' ? 'bg-base-200 text-base-content font-medium' : 'text-base-content/50 hover:text-base-content'" class="flex w-full items-center gap-2 rounded-field px-3 py-1.5 transition-colors">📝 Inputs</button>
                <button @click="scrollTo('selects')" :class="activeSection === 'selects' ? 'bg-base-200 text-base-content font-medium' : 'text-base-content/50 hover:text-base-content'" class="flex w-full items-center gap-2 rounded-field px-3 py-1.5 transition-colors">📋 Select</button>
                <button @click="scrollTo('dropdowns')" :class="activeSection === 'dropdowns' ? 'bg-base-200 text-base-content font-medium' : 'text-base-content/50 hover:text-base-content'" class="flex w-full items-center gap-2 rounded-field px-3 py-1.5 transition-colors">📂 Dropdowns</button>
                <button @click="scrollTo('avatars')" :class="activeSection === 'avatars' ? 'bg-base-200 text-base-content font-medium' : 'text-base-content/50 hover:text-base-content'" class="flex w-full items-center gap-2 rounded-field px-3 py-1.5 transition-colors">👤 Avatars</button>
                <button @click="scrollTo('progress')" :class="activeSection === 'progress' ? 'bg-base-200 text-base-content font-medium' : 'text-base-content/50 hover:text-base-content'" class="flex w-full items-center gap-2 rounded-field px-3 py-1.5 transition-colors">📊 Progress</button>
                <button @click="scrollTo('breadcrumbs')" :class="activeSection === 'breadcrumbs' ? 'bg-base-200 text-base-content font-medium' : 'text-base-content/50 hover:text-base-content'" class="flex w-full items-center gap-2 rounded-field px-3 py-1.5 transition-colors">🔗 Breadcrumb</button>
                <button @click="scrollTo('pagination')" :class="activeSection === 'pagination' ? 'bg-base-200 text-base-content font-medium' : 'text-base-content/50 hover:text-base-content'" class="flex w-full items-center gap-2 rounded-field px-3 py-1.5 transition-colors">📄 Pagination</button>
                <button @click="scrollTo('stats')" :class="activeSection === 'stats' ? 'bg-base-200 text-base-content font-medium' : 'text-base-content/50 hover:text-base-content'" class="flex w-full items-center gap-2 rounded-field px-3 py-1.5 transition-colors">📈 Stats</button>
                <button @click="scrollTo('spinners')" :class="activeSection === 'spinners' ? 'bg-base-200 text-base-content font-medium' : 'text-base-content/50 hover:text-base-content'" class="flex w-full items-center gap-2 rounded-field px-3 py-1.5 transition-colors">⏳ Spinners</button>
                <button @click="scrollTo('tooltips')" :class="activeSection === 'tooltips' ? 'bg-base-200 text-base-content font-medium' : 'text-base-content/50 hover:text-base-content'" class="flex w-full items-center gap-2 rounded-field px-3 py-1.5 transition-colors">💡 Tooltips</button>
                <button @click="scrollTo('timelines')" :class="activeSection === 'timelines' ? 'bg-base-200 text-base-content font-medium' : 'text-base-content/50 hover:text-base-content'" class="flex w-full items-center gap-2 rounded-field px-3 py-1.5 transition-colors">📅 Timeline</button>
                <button @click="scrollTo('steps')" :class="activeSection === 'steps' ? 'bg-base-200 text-base-content font-medium' : 'text-base-content/50 hover:text-base-content'" class="flex w-full items-center gap-2 rounded-field px-3 py-1.5 transition-colors">👣 Steps</button>
                <button @click="scrollTo('icons')" :class="activeSection === 'icons' ? 'bg-base-200 text-base-content font-medium' : 'text-base-content/50 hover:text-base-content'" class="flex w-full items-center gap-2 rounded-field px-3 py-1.5 transition-colors">🎯 Icons</button>
                <div class="my-2 border-t border-base-200"></div>
                <div class="mb-1 px-3 text-[10px] font-semibold uppercase tracking-wider text-base-content/30">Extra</div>
                <button @click="scrollTo('indicators')" :class="activeSection === 'indicators' ? 'bg-base-200 text-base-content font-medium' : 'text-base-content/50 hover:text-base-content'" class="flex w-full items-center gap-2 rounded-field px-3 py-1 transition-colors">🔔 Indicators</button>
                <button @click="scrollTo('kbds')" :class="activeSection === 'kbds' ? 'bg-base-200 text-base-content font-medium' : 'text-base-content/50 hover:text-base-content'" class="flex w-full items-center gap-2 rounded-field px-3 py-1 transition-colors">⌨ KBD</button>
                <button @click="scrollTo('dividers')" :class="activeSection === 'dividers' ? 'bg-base-200 text-base-content font-medium' : 'text-base-content/50 hover:text-base-content'" class="flex w-full items-center gap-2 rounded-field px-3 py-1 transition-colors">➖ Dividers</button>
                <button @click="scrollTo('skeletons')" :class="activeSection === 'skeletons' ? 'bg-base-200 text-base-content font-medium' : 'text-base-content/50 hover:text-base-content'" class="flex w-full items-center gap-2 rounded-field px-3 py-1 transition-colors">💀 Skeletons</button>
                <button @click="scrollTo('ratings')" :class="activeSection === 'ratings' ? 'bg-base-200 text-base-content font-medium' : 'text-base-content/50 hover:text-base-content'" class="flex w-full items-center gap-2 rounded-field px-3 py-1 transition-colors">⭐ Ratings</button>
                <button @click="scrollTo('swaps')" :class="activeSection === 'swaps' ? 'bg-base-200 text-base-content font-medium' : 'text-base-content/50 hover:text-base-content'" class="flex w-full items-center gap-2 rounded-field px-3 py-1 transition-colors">🔄 Swaps</button>
                <button @click="scrollTo('menus')" :class="activeSection === 'menus' ? 'bg-base-200 text-base-content font-medium' : 'text-base-content/50 hover:text-base-content'" class="flex w-full items-center gap-2 rounded-field px-3 py-1 transition-colors">📋 Menus</button>
                <button @click="scrollTo('mockups')" :class="activeSection === 'mockups' ? 'bg-base-200 text-base-content font-medium' : 'text-base-content/50 hover:text-base-content'" class="flex w-full items-center gap-2 rounded-field px-3 py-1 transition-colors">🖥 Mockups</button>
                <button @click="scrollTo('chats')" :class="activeSection === 'chats' ? 'bg-base-200 text-base-content font-medium' : 'text-base-content/50 hover:text-base-content'" class="flex w-full items-center gap-2 rounded-field px-3 py-1 transition-colors">💬 Chats</button>
                <button @click="scrollTo('heros')" :class="activeSection === 'heros' ? 'bg-base-200 text-base-content font-medium' : 'text-base-content/50 hover:text-base-content'" class="flex w-full items-center gap-2 rounded-field px-3 py-1 transition-colors">🦸 Heros</button>
                <button @click="scrollTo('carousels')" :class="activeSection === 'carousels' ? 'bg-base-200 text-base-content font-medium' : 'text-base-content/50 hover:text-base-content'" class="flex w-full items-center gap-2 rounded-field px-3 py-1 transition-colors">🎠 Carousels</button>
                <button @click="scrollTo('drawers')" :class="activeSection === 'drawers' ? 'bg-base-200 text-base-content font-medium' : 'text-base-content/50 hover:text-base-content'" class="flex w-full items-center gap-2 rounded-field px-3 py-1 transition-colors">🗄 Drawers</button>
                <button @click="scrollTo('file-inputs')" :class="activeSection === 'file-inputs' ? 'bg-base-200 text-base-content font-medium' : 'text-base-content/50 hover:text-base-content'" class="flex w-full items-center gap-2 rounded-field px-3 py-1 transition-colors">📁 File Input</button>
                <button @click="scrollTo('ranges')" :class="activeSection === 'ranges' ? 'bg-base-200 text-base-content font-medium' : 'text-base-content/50 hover:text-base-content'" class="flex w-full items-center gap-2 rounded-field px-3 py-1 transition-colors">🎚 Range</button>
            </div>
        </nav>

        {{-- Main Content --}}
        <div class="min-w-0 flex-1">

            {{-- Hero Section --}}
            <div class="mb-10 text-center">
                <span class="inline-flex items-center gap-1.5 rounded-selector bg-primary/10 px-3 py-1 text-xs font-medium text-primary">Blade + Alpine.js + Tailwind v4</span>
                <h1 class="mt-3 text-3xl font-bold tracking-tight sm:text-4xl">Component Library</h1>
                <p class="mt-2 max-w-xl mx-auto text-sm text-base-content/60">
                    <strong class="text-base-content">34 reusable Blade components</strong> built with <code class="rounded bg-base-200 px-1.5 py-0.5 text-[10px]">@@props</code>,
                    Alpine.js directives, and theme-aware CSS. Click "Show Code" to see usage examples.
                </p>
                <div class="mt-4 flex flex-wrap justify-center gap-2">
                    <span class="rounded-selector bg-base-200 px-2.5 py-1 text-[10px] font-medium text-base-content/60">x-button</span>
                    <span class="rounded-selector bg-base-200 px-2.5 py-1 text-[10px] font-medium text-base-content/60">x-card</span>
                    <span class="rounded-selector bg-base-200 px-2.5 py-1 text-[10px] font-medium text-base-content/60">x-badge</span>
                    <span class="rounded-selector bg-base-200 px-2.5 py-1 text-[10px] font-medium text-base-content/60">x-alert</span>
                    <span class="rounded-selector bg-base-200 px-2.5 py-1 text-[10px] font-medium text-base-content/60">x-modal</span>
                    <span class="rounded-selector bg-base-200 px-2.5 py-1 text-[10px] font-medium text-base-content/60">x-tabs</span>
                    <span class="rounded-selector bg-base-200 px-2.5 py-1 text-[10px] font-medium text-base-content/60">x-accordion</span>
                    <span class="rounded-selector bg-base-200 px-2.5 py-1 text-[10px] font-medium text-base-content/60">+27 more</span>
                </div>
            </div>

            {{-- ======= BUTTONS ======= --}}
            <section id="section-buttons" class="mb-12 scroll-mt-20">
                <div class="flex items-center gap-2 mb-1">
                    <span class="rounded-selector bg-primary/10 px-2 py-0.5 text-[10px] font-medium text-primary">x-button</span>
                    <h2 class="text-xl font-bold">Buttons</h2>
                </div>
                <p class="text-xs text-base-content/50 mb-4">13 variants · 5 sizes · loading state · icons · block · circle · square</p>

                {{-- Variants --}}
                <div class="rounded-box border border-base-200 bg-base-100 p-5 shadow-sm mb-4">
                    <h3 class="text-xs font-semibold text-base-content/60 mb-3 uppercase tracking-wider">Variants</h3>
                    <div class="flex flex-wrap gap-2">
                        <x-button variant="primary">Primary</x-button>
                        <x-button variant="secondary">Secondary</x-button>
                        <x-button variant="accent">Accent</x-button>
                        <x-button variant="neutral">Neutral</x-button>
                        <x-button variant="info">Info</x-button>
                        <x-button variant="success">Success</x-button>
                        <x-button variant="warning">Warning</x-button>
                        <x-button variant="error">Error</x-button>
                        <x-button variant="ghost">Ghost</x-button>
                        <x-button variant="outline">Outline</x-button>
                        <x-button variant="link">Link</x-button>
                        <x-button variant="soft">Soft</x-button>
                        <x-button variant="dash">Dash</x-button>
                    </div>
                    <button @click="toggleCode('buttons-variants')" class="mt-3 text-[10px] text-primary hover:text-primary/70 transition-colors">
                        <span x-text="showCode['buttons-variants'] ? 'Hide code' : 'Show code'"></span>
                    </button>
                    <div x-show="showCode['buttons-variants']" x-cloak x-collapse class="mt-3">
                        <pre class="overflow-x-auto rounded-lg bg-base-200/50 p-3 text-[10px] leading-relaxed"><code>&lt;x-button variant="primary"&gt;Primary&lt;/x-button&gt;
&lt;x-button variant="secondary"&gt;Secondary&lt;/x-button&gt;
&lt;x-button variant="accent"&gt;Accent&lt;/x-button&gt;
&lt;x-button variant="outline"&gt;Outline&lt;/x-button&gt;
&lt;x-button variant="ghost"&gt;Ghost&lt;/x-button&gt;
&lt;x-button variant="error"&gt;Error&lt;/x-button&gt;</code></pre>
                    </div>
                </div>

                {{-- Sizes --}}
                <div class="rounded-box border border-base-200 bg-base-100 p-5 shadow-sm mb-4">
                    <h3 class="text-xs font-semibold text-base-content/60 mb-3 uppercase tracking-wider">Sizes</h3>
                    <div class="flex flex-wrap items-end gap-2">
                        <x-button size="xs">XS</x-button>
                        <x-button size="sm">SM</x-button>
                        <x-button size="md">MD</x-button>
                        <x-button size="lg">LG</x-button>
                        <x-button size="xl">XL</x-button>
                    </div>
                    <button @click="toggleCode('buttons-sizes')" class="mt-3 text-[10px] text-primary hover:text-primary/70 transition-colors">
                        <span x-text="showCode['buttons-sizes'] ? 'Hide code' : 'Show code'"></span>
                    </button>
                    <div x-show="showCode['buttons-sizes']" x-cloak x-collapse class="mt-3">
                        <pre class="overflow-x-auto rounded-lg bg-base-200/50 p-3 text-[10px] leading-relaxed"><code>&lt;x-button size="xs"&gt;XS&lt;/x-button&gt;
&lt;x-button size="sm"&gt;SM&lt;/x-button&gt;
&lt;x-button size="lg"&gt;LG&lt;/x-button&gt;
&lt;x-button size="xl"&gt;XL&lt;/x-button&gt;</code></pre>
                    </div>
                </div>

                {{-- States & Modifiers --}}
                <div class="rounded-box border border-base-200 bg-base-100 p-5 shadow-sm mb-4">
                    <h3 class="text-xs font-semibold text-base-content/60 mb-3 uppercase tracking-wider">States & Modifiers</h3>
                    <div class="flex flex-wrap gap-2">
                        <x-button loading>Loading</x-button>
                        <x-button disabled>Disabled</x-button>
                        <x-button block>Block</x-button>
                        <x-button circle icon="→" size="sm"></x-button>
                        <x-button square icon="⋮" size="sm"></x-button>
                        <x-button icon="👋" icon-position="left" variant="primary">Wave</x-button>
                        <x-button icon="→" icon-position="right" variant="accent">Next</x-button>
                        <x-button variant="outline" href="javascript:void(0)">Link Button</x-button>
                    </div>
                    <button @click="toggleCode('buttons-states')" class="mt-3 text-[10px] text-primary hover:text-primary/70 transition-colors">
                        <span x-text="showCode['buttons-states'] ? 'Hide code' : 'Show code'"></span>
                    </button>
                    <div x-show="showCode['buttons-states']" x-cloak x-collapse class="mt-3">
                        <pre class="overflow-x-auto rounded-lg bg-base-200/50 p-3 text-[10px] leading-relaxed"><code>&lt;x-button loading&gt;Loading&lt;/x-button&gt;
&lt;x-button disabled&gt;Disabled&lt;/x-button&gt;
&lt;x-button block variant="primary"&gt;Full Width&lt;/x-button&gt;
&lt;x-button circle icon="→" size="sm"&gt;&lt;/x-button&gt;
&lt;x-button icon="👋" iconPosition="left"&gt;Wave&lt;/x-button&gt;
&lt;x-button variant="outline" href="/page"&gt;Link&lt;/x-button&gt;</code></pre>
                    </div>
                </div>
            </section>

            {{-- ======= CARDS ======= --}}
            <section id="section-cards" class="mb-12 scroll-mt-20">
                <div class="flex items-center gap-2 mb-1">
                    <span class="rounded-selector bg-primary/10 px-2 py-0.5 text-[10px] font-medium text-primary">x-card</span>
                    <h2 class="text-xl font-bold">Cards</h2>
                </div>
                <p class="text-xs text-base-content/50 mb-4">5 variants · image · badge · icon · actions · shadow levels</p>

                <div class="grid gap-4 sm:grid-cols-2 mb-4">
                    <x-card title="Standard Card" description="The default card variant with normal padding and subtle shadow. Perfect for content sections." badge="New" badge-color="primary">
                        <p class="text-xs text-base-content/60">This card uses the normal variant with a badge and shadow.</p>
                    </x-card>

                    <x-card variant="compact" title="Compact Card" description="Less padding, ideal for dense layouts and dashboard widgets." image="https://picsum.photos/seed/card1/400/200" badge="Compact" badge-color="secondary" />

                    <x-card variant="bordered" title="Bordered Card" description="Emphasized borders instead of shadow. Great for settings panels." icon="⚙️" shadow="none">
                        <p class="text-xs text-base-content/60">Bordered card with an icon header and no shadow.</p>
                    </x-card>

                    <x-card variant="side" title="Side Card" image="https://picsum.photos/seed/card2/200/200" description="Image sits beside content on desktop, stacked on mobile." badge="Side" badge-color="accent" actions="<x-button size='sm'>Action</x-button>" />
                </div>
                <button @click="toggleCode('card-code')" class="text-[10px] text-primary hover:text-primary/70 transition-colors">
                    <span x-text="showCode['card-code'] ? 'Hide code' : 'Show code'"></span>
                </button>
                <div x-show="showCode['card-code']" x-cloak x-collapse class="mt-2">
                    <pre class="overflow-x-auto rounded-lg bg-base-200/50 p-3 text-[10px] leading-relaxed"><code>{{-- Standard --}}
&lt;x-card title="Title" description="..." badge="New" badgeColor="primary"&gt;
    &lt;p&gt;Content&lt;/p&gt;
&lt;/x-card&gt;

{{-- Compact with image --}}
&lt;x-card variant="compact" title="..." image="url" /&gt;

{{-- Bordered --}}
&lt;x-card variant="bordered" title="..." icon="⚙️" shadow="none" /&gt;

{{-- Side by side --}}
&lt;x-card variant="side" title="..." image="url" /&gt;</code></pre>
                </div>
            </section>

            {{-- ======= BADGES ======= --}}
            <section id="section-badges" class="mb-12 scroll-mt-20">
                <div class="flex items-center gap-2 mb-1">
                    <span class="rounded-selector bg-primary/10 px-2 py-0.5 text-[10px] font-medium text-primary">x-badge</span>
                    <h2 class="text-xl font-bold">Badges</h2>
                </div>
                <p class="text-xs text-base-content/50 mb-4">8 colors · 4 variants · 4 sizes · dot indicator</p>

                {{-- Soft badges --}}
                <div class="rounded-box border border-base-200 bg-base-100 p-5 shadow-sm mb-4">
                    <h3 class="text-xs font-semibold text-base-content/60 mb-3 uppercase tracking-wider">Soft (default)</h3>
                    <div class="flex flex-wrap gap-1.5">
                        <x-badge color="primary">Primary</x-badge>
                        <x-badge color="secondary">Secondary</x-badge>
                        <x-badge color="accent">Accent</x-badge>
                        <x-badge color="neutral">Neutral</x-badge>
                        <x-badge color="info">Info</x-badge>
                        <x-badge color="success">Success</x-badge>
                        <x-badge color="warning">Warning</x-badge>
                        <x-badge color="error">Error</x-badge>
                    </div>
                </div>

                {{-- Variants --}}
                <div class="rounded-box border border-base-200 bg-base-100 p-5 shadow-sm mb-4">
                    <h3 class="text-xs font-semibold text-base-content/60 mb-3 uppercase tracking-wider">Variants & Sizes</h3>
                    <div class="space-y-3">
                        <div class="flex flex-wrap gap-1.5 items-center">
                            <span class="text-[10px] text-base-content/40 w-12">Solid</span>
                            <x-badge variant="solid" color="primary">Solid</x-badge>
                            <x-badge variant="solid" color="success">Live</x-badge>
                            <x-badge variant="solid" color="error">Error</x-badge>
                        </div>
                        <div class="flex flex-wrap gap-1.5 items-center">
                            <span class="text-[10px] text-base-content/40 w-12">Outline</span>
                            <x-badge variant="outline" color="primary">Outline</x-badge>
                            <x-badge variant="outline" color="accent">Outline</x-badge>
                        </div>
                        <div class="flex flex-wrap gap-1.5 items-center">
                            <span class="text-[10px] text-base-content/40 w-12">Dash</span>
                            <x-badge variant="dash" color="primary">Dash</x-badge>
                            <x-badge variant="dash" color="warning">Dash</x-badge>
                        </div>
                        <div class="flex flex-wrap gap-1.5 items-center">
                            <span class="text-[10px] text-base-content/40 w-12">Dot</span>
                            <x-badge color="success" dot dot-color="success">Online</x-badge>
                            <x-badge color="warning" dot dot-color="warning">Away</x-badge>
                            <x-badge color="error" dot dot-color="error">Offline</x-badge>
                        </div>
                        <div class="flex flex-wrap gap-1.5 items-center">
                            <span class="text-[10px] text-base-content/40 w-12">Sizes</span>
                            <x-badge size="xs">XS</x-badge>
                            <x-badge size="sm">SM</x-badge>
                            <x-badge size="md">MD</x-badge>
                            <x-badge size="lg">LG</x-badge>
                        </div>
                    </div>
                    <button @click="toggleCode('badge-code')" class="mt-3 text-[10px] text-primary hover:text-primary/70 transition-colors">
                        <span x-text="showCode['badge-code'] ? 'Hide code' : 'Show code'"></span>
                    </button>
                    <div x-show="showCode['badge-code']" x-cloak x-collapse class="mt-3">
                        <pre class="overflow-x-auto rounded-lg bg-base-200/50 p-3 text-[10px] leading-relaxed"><code>&lt;x-badge color="success"&gt;Active&lt;/x-badge&gt;
&lt;x-badge variant="solid" color="primary"&gt;Solid&lt;/x-badge&gt;
&lt;x-badge variant="outline" color="accent"&gt;Outline&lt;/x-badge&gt;
&lt;x-badge variant="dash" color="warning"&gt;Dash&lt;/x-badge&gt;
&lt;x-badge color="success" dot dotColor="success"&gt;Online&lt;/x-badge&gt;
&lt;x-badge size="xs"&gt;Tiny&lt;/x-badge&gt;</code></pre>
                    </div>
                </div>
            </section>

            {{-- ======= ALERTS ======= --}}
            <section id="section-alerts" class="mb-12 scroll-mt-20">
                <div class="flex items-center gap-2 mb-1">
                    <span class="rounded-selector bg-primary/10 px-2 py-0.5 text-[10px] font-medium text-primary">x-alert</span>
                    <h2 class="text-xl font-bold">Alerts</h2>
                </div>
                <p class="text-xs text-base-content/50 mb-4">5 types · dismissible · optional title · custom icons</p>

                <div class="space-y-3 mb-4">
                    <x-alert type="info" title="Information" dismissible>Your appointment is confirmed for tomorrow at 10:00 AM.</x-alert>
                    <x-alert type="success" title="Payment Received" dismissible>Thank you! Your payment of $250 has been processed.</x-alert>
                    <x-alert type="warning" title="Expiring Soon" dismissible>Your prescription will expire in 7 days. Please renew.</x-alert>
                    <x-alert type="error" title="Error" dismissible>Unable to process your request. Please try again later.</x-alert>
                    <x-alert type="outline" title="Custom Message">This is an outlined alert with a custom message.</x-alert>
                </div>
                <button @click="toggleCode('alert-code')" class="text-[10px] text-primary hover:text-primary/70 transition-colors">
                    <span x-text="showCode['alert-code'] ? 'Hide code' : 'Show code'"></span>
                </button>
                <div x-show="showCode['alert-code']" x-cloak x-collapse class="mt-2">
                    <pre class="overflow-x-auto rounded-lg bg-base-200/50 p-3 text-[10px] leading-relaxed"><code>&lt;x-alert type="info" title="Information" dismissible&gt;
    Your appointment is confirmed.
&lt;/x-alert&gt;
&lt;x-alert type="success" title="Success" dismissible&gt;Done!&lt;/x-alert&gt;
&lt;x-alert type="warning" title="Warning"&gt;Expiring soon&lt;/x-alert&gt;
&lt;x-alert type="error" title="Error" dismissible&gt;Failed&lt;/x-alert&gt;
&lt;x-alert type="outline" title="Note"&gt;Custom message&lt;/x-alert&gt;</code></pre>
                </div>
            </section>

            {{-- ======= MODALS ======= --}}
            <section id="section-modals" class="mb-12 scroll-mt-20">
                <div class="flex items-center gap-2 mb-1">
                    <span class="rounded-selector bg-primary/10 px-2 py-0.5 text-[10px] font-medium text-primary">x-modal</span>
                    <h2 class="text-xl font-bold">Modals</h2>
                </div>
                <p class="text-xs text-base-content/50 mb-4">5 sizes · focus trap · escape to close · backdrop blur</p>

                <div class="flex flex-wrap gap-2 mb-4">
                    <x-modal size="sm" title="Small Modal">
                        <x-slot:trigger>
                            <x-button variant="outline" size="sm">Small</x-button>
                        </x-slot:trigger>
                        <p class="text-xs text-base-content/70">This is a small modal with minimal content.</p>
                        <x-slot:footer>
                            <x-button size="sm" variant="ghost" @click="open = false">Cancel</x-button>
                            <x-button size="sm" @click="open = false">Confirm</x-button>
                        </x-slot:footer>
                    </x-modal>

                    <x-modal size="lg" title="Large Modal">
                        <x-slot:trigger>
                            <x-button variant="outline" size="sm">Large</x-button>
                        </x-slot:trigger>
                        <p class="text-xs text-base-content/70 mb-3">Large modal with form content.</p>
                        <div class="space-y-3">
                            <x-input name="name" label="Full Name" placeholder="John Doe" />
                            <x-input name="email" label="Email" placeholder="john@example.com" />
                            <x-select name="department" label="Department" placeholder="Select..." :options="['cardio' => 'Cardiology', 'neuro' => 'Neurology']" />
                        </div>
                        <x-slot:footer>
                            <x-button size="sm" variant="ghost" @click="open = false">Cancel</x-button>
                            <x-button size="sm" @click="open = false">Submit</x-button>
                        </x-slot:footer>
                    </x-modal>

                    <x-modal title="No Footer" size="sm">
                        <x-slot:trigger>
                            <x-button variant="soft" size="sm">No Footer</x-button>
                        </x-slot:trigger>
                        <p class="text-xs text-base-content/70">This modal has no footer section — just a title, close button, and body content.</p>
                    </x-modal>
                </div>
                <button @click="toggleCode('modal-code')" class="text-[10px] text-primary hover:text-primary/70 transition-colors">
                    <span x-text="showCode['modal-code'] ? 'Hide code' : 'Show code'"></span>
                </button>
                <div x-show="showCode['modal-code']" x-cloak x-collapse class="mt-2">
                    <pre class="overflow-x-auto rounded-lg bg-base-200/50 p-3 text-[10px] leading-relaxed"><code>&lt;x-modal size="md" title="Confirm"&gt;
    &lt;x-slot:trigger&gt;
        &lt;x-button&gt;Open Modal&lt;/x-button&gt;
    &lt;/x-slot:trigger&gt;
    &lt;p&gt;Modal body content...&lt;/p&gt;
    &lt;x-slot:footer&gt;
        &lt;x-button variant="ghost" @click="open = false"&gt;Cancel&lt;/x-button&gt;
        &lt;x-button @click="open = false"&gt;Confirm&lt;/x-button&gt;
    &lt;/x-slot:footer&gt;
&lt;/x-modal&gt;</code></pre>
                </div>
            </section>

            {{-- ======= TABS ======= --}}
            <section id="section-tabs" class="mb-12 scroll-mt-20">
                <div class="flex items-center gap-2 mb-1">
                    <span class="rounded-selector bg-primary/10 px-2 py-0.5 text-[10px] font-medium text-primary">x-tabs</span>
                    <h2 class="text-xl font-bold">Tabs</h2>
                </div>
                <p class="text-xs text-base-content/50 mb-4">4 variants · Alpine transitions · disabled tabs · icons</p>

                <div class="rounded-box border border-base-200 bg-base-100 p-5 shadow-sm mb-4">
                    <x-tabs variant="underline" :tabs="[
                        ['id' => 'details', 'label' => '📋 Details', 'content' => '<p class=\"text-xs text-base-content/70\">Tab content for Details. Alpine.js handles the active state switching with smooth transitions.</p>'],
                        ['id' => 'settings', 'label' => '⚙️ Settings', 'content' => '<p class=\"text-xs text-base-content/70\">Settings tab content. Each panel transitions with fade + slide animation.</p>'],
                        ['id' => 'disabled', 'label' => '🚫 Disabled', 'disabled' => true, 'content' => ''],
                        ['id' => 'activity', 'label' => '📈 Activity', 'content' => '<p class=\"text-xs text-base-content/70\">Activity and log content goes here.</p>'],
                    ]" active="details" />
                </div>
                <button @click="toggleCode('tab-code')" class="text-[10px] text-primary hover:text-primary/70 transition-colors">
                    <span x-text="showCode['tab-code'] ? 'Hide code' : 'Show code'"></span>
                </button>
                <div x-show="showCode['tab-code']" x-cloak x-collapse class="mt-2">
                    <pre class="overflow-x-auto rounded-lg bg-base-200/50 p-3 text-[10px] leading-relaxed"><code>&lt;x-tabs variant="underline" :tabs="[
    ['id' => 'tab1', 'label' => 'First', 'content' => '&lt;p&gt;Content 1&lt;/p&gt;'],
    ['id' => 'tab2', 'label' => 'Second', 'content' => '&lt;p&gt;Content 2&lt;/p&gt;'],
    ['id' => 'tab3', 'label' => 'Disabled', 'disabled' => true],
]" active="tab1" /&gt;</code></pre>
                </div>
            </section>

            {{-- ======= ACCORDION ======= --}}
            <section id="section-accordions" class="mb-12 scroll-mt-20">
                <div class="flex items-center gap-2 mb-1">
                    <span class="rounded-selector bg-primary/10 px-2 py-0.5 text-[10px] font-medium text-primary">x-accordion</span>
                    <h2 class="text-xl font-bold">Accordion</h2>
                </div>
                <p class="text-xs text-base-content/50 mb-4">Multiple/single mode · x-collapse · bordered option · open state</p>

                <div class="grid gap-4 sm:grid-cols-2 mb-4">
                    <div>
                        <h3 class="text-xs font-semibold text-base-content/60 mb-2">Single (default)</h3>
                        <x-accordion :items="[
                            ['title' => 'What is this component library?', 'content' => '<p>A collection of 34 reusable Blade components built with Laravel, Alpine.js, and Tailwind CSS v4. Designed for the Lis theme system.</p>'],
                            ['title' => 'How do I use these components?', 'content' => '<p>Simply call <code>&lt;x-button&gt;</code>, <code>&lt;x-card&gt;</code>, etc. in any Blade view. All props are documented with defaults.</p>', 'open' => true],
                            ['title' => 'Can I customize the styles?', 'content' => '<p>Yes! Each component accepts a <code>class</code> prop to add custom classes. The theme variables handle dark mode automatically.</p>'],
                        ]" :multiple="false" />
                    </div>
                    <div>
                        <h3 class="text-xs font-semibold text-base-content/60 mb-2">Multiple open</h3>
                        <x-accordion :items="[
                            ['title' => 'Item One', 'content' => '<p>Multiple accordion items can be open simultaneously when <code>multiple</code> is true.</p>', 'id' => 1],
                            ['title' => 'Item Two', 'content' => '<p>Each item tracks its own open/close state independently.</p>', 'id' => 2],
                            ['title' => 'Item Three', 'content' => '<p>Try opening multiple items at once!</p>', 'id' => 3],
                        ]" :multiple="true" />
                    </div>
                </div>
                <button @click="toggleCode('accordion-code')" class="text-[10px] text-primary hover:text-primary/70 transition-colors">
                    <span x-text="showCode['accordion-code'] ? 'Hide code' : 'Show code'"></span>
                </button>
                <div x-show="showCode['accordion-code']" x-cloak x-collapse class="mt-2">
                    <pre class="overflow-x-auto rounded-lg bg-base-200/50 p-3 text-[10px] leading-relaxed"><code>{{-- Single mode (default) --}}
&lt;x-accordion :items="[
    ['title' => 'FAQ 1', 'content' => '&lt;p&gt;Answer...&lt;/p&gt;'],
    ['title' => 'FAQ 2', 'content' => '&lt;p&gt;Answer...&lt;/p&gt;', 'open' => true],
]" /&gt;

{{-- Multiple mode --}}
&lt;x-accordion :items="[...]" :multiple="true" /&gt;</code></pre>
                </div>
            </section>

            {{-- ======= INPUTS ======= --}}
            <section id="section-inputs" class="mb-12 scroll-mt-20">
                <div class="flex items-center gap-2 mb-1">
                    <span class="rounded-selector bg-primary/10 px-2 py-0.5 text-[10px] font-medium text-primary">x-input</span>
                    <h2 class="text-xl font-bold">Inputs</h2>
                </div>
                <p class="text-xs text-base-content/50 mb-4">10+ input types · labels · icons · error states · help text · toggle · file</p>

                <div class="grid gap-4 sm:grid-cols-2 mb-4">
                    <x-input name="fullname" label="Full Name" placeholder="John Doe" icon="👤" />
                    <x-input name="email" type="email" label="Email Address" placeholder="john@example.com" icon="📧" />
                    <x-input name="password" type="password" label="Password" placeholder="••••••••" />
                    <x-input name="phone" type="tel" label="Phone Number" placeholder="+1 (555) 000-0000" icon="📞" />
                    <x-input name="bio" type="textarea" label="Bio" placeholder="Tell us about yourself..." :rows="3" />
                    <x-input name="error" label="With Error" placeholder="Bad value" error="This field is required" />
                    <x-input name="agree" type="checkbox" label="I agree to the terms and conditions" />
                    <div class="flex flex-col gap-3">
                        <x-input name="opt1" type="radio" label="Option A" value="a" />
                        <x-input name="opt1" type="radio" label="Option B" value="b" />
                    </div>
                    <x-input name="wifi" type="toggle" label="Enable Wi-Fi" />
                    <x-input name="file" type="file" label="Upload Avatar" help="PNG, JPG up to 2MB" />
                    <x-input name="search" type="search" placeholder="Search..." icon="🔍" />
                    <x-input name="date" type="date" label="Appointment Date" />
                </div>
                <button @click="toggleCode('input-code')" class="text-[10px] text-primary hover:text-primary/70 transition-colors">
                    <span x-text="showCode['input-code'] ? 'Hide code' : 'Show code'"></span>
                </button>
                <div x-show="showCode['input-code']" x-cloak x-collapse class="mt-2">
                    <pre class="overflow-x-auto rounded-lg bg-base-200/50 p-3 text-[10px] leading-relaxed"><code>&lt;x-input name="name" label="Name" placeholder="John" /&gt;
&lt;x-input name="email" type="email" label="Email" icon="📧" /&gt;
&lt;x-input name="bio" type="textarea" label="Bio" :rows="4" /&gt;
&lt;x-input name="password" type="password" label="Password" /&gt;
&lt;x-input name="error" label="Error" error="Required" /&gt;
&lt;x-input name="agree" type="checkbox" label="I agree" /&gt;
&lt;x-input name="wifi" type="toggle" label="Enable" /&gt;
&lt;x-input name="file" type="file" label="Upload" /&gt;</code></pre>
                </div>
            </section>

            {{-- ======= SELECT ======= --}}
            <section id="section-selects" class="mb-12 scroll-mt-20">
                <div class="flex items-center gap-2 mb-1">
                    <span class="rounded-selector bg-primary/10 px-2 py-0.5 text-[10px] font-medium text-primary">x-select</span>
                    <h2 class="text-xl font-bold">Select</h2>
                </div>
                <p class="text-xs text-base-content/50 mb-4">Label · placeholder · options · error state</p>

                <div class="grid gap-4 sm:grid-cols-2 mb-4">
                    <x-select name="department" label="Department" placeholder="Select department..." :options="['cardio' => 'Cardiology', 'neuro' => 'Neurology', 'peds' => 'Pediatrics', 'ortho' => 'Orthopedics']" />
                    <x-select name="doctor" label="Doctor" placeholder="Choose..." :options="['1' => 'Dr. Smith', '2' => 'Dr. Johnson', '3' => 'Dr. Williams']" error="Please select a doctor" />
                </div>
                <button @click="toggleCode('select-code')" class="text-[10px] text-primary hover:text-primary/70 transition-colors">
                    <span x-text="showCode['select-code'] ? 'Hide code' : 'Show code'"></span>
                </button>
                <div x-show="showCode['select-code']" x-cloak x-collapse class="mt-2">
                    <pre class="overflow-x-auto rounded-lg bg-base-200/50 p-3 text-[10px] leading-relaxed"><code>&lt;x-select name="dept" label="Department"
    :options="['cardio' => 'Cardiology', 'neuro' => 'Neurology']"
    placeholder="Select..." /&gt;

&lt;x-select name="dept" label="Department"
    :options="$departments"
    error="Required" /&gt;</code></pre>
                </div>
            </section>

            {{-- ======= DROPDOWN ======= --}}
            <section id="section-dropdowns" class="mb-12 scroll-mt-20">
                <div class="flex items-center gap-2 mb-1">
                    <span class="rounded-selector bg-primary/10 px-2 py-0.5 text-[10px] font-medium text-primary">x-dropdown</span>
                    <h2 class="text-xl font-bold">Dropdowns</h2>
                </div>
                <p class="text-xs text-base-content/50 mb-4">Alpine.js · items array · dividers · danger items · align left/right</p>

                <div class="flex flex-wrap gap-2 mb-4">
                    <x-dropdown label="Actions Menu" :items="[
                        ['label' => 'Edit', 'icon' => '✏️', 'href' => '#'],
                        ['label' => 'Duplicate', 'icon' => '📋', 'href' => '#'],
                        ['divider' => true],
                        ['label' => 'Settings', 'icon' => '⚙️', 'href' => '#'],
                        ['divider' => true],
                        ['label' => 'Delete', 'icon' => '🗑️', 'danger' => true, 'href' => '#'],
                    ]" />

                    <x-dropdown label="Right Align" align="right" :items="[
                        ['label' => 'Profile', 'icon' => '👤'],
                        ['label' => 'Account', 'icon' => '🔒', 'active' => true],
                        ['divider' => true],
                        ['label' => 'Logout', 'icon' => '🚪', 'danger' => true],
                    ]" />
                </div>
                <button @click="toggleCode('dropdown-code')" class="text-[10px] text-primary hover:text-primary/70 transition-colors">
                    <span x-text="showCode['dropdown-code'] ? 'Hide code' : 'Show code'"></span>
                </button>
                <div x-show="showCode['dropdown-code']" x-cloak x-collapse class="mt-2">
                    <pre class="overflow-x-auto rounded-lg bg-base-200/50 p-3 text-[10px] leading-relaxed"><code>&lt;x-dropdown label="Actions" :items="[
    ['label' => 'Edit', 'icon' => '✏️'],
    ['label' => 'Save', 'icon' => '💾'],
    ['divider' => true],
    ['label' => 'Delete', 'icon' => '🗑️', 'danger' => true],
]" /&gt;

&lt;x-dropdown label="Menu" align="right" :items="[...]" /&gt;</code></pre>
                </div>
            </section>

            {{-- ======= AVATARS ======= --}}
            <section id="section-avatars" class="mb-12 scroll-mt-20">
                <div class="flex items-center gap-2 mb-1">
                    <span class="rounded-selector bg-primary/10 px-2 py-0.5 text-[10px] font-medium text-primary">x-avatar</span>
                    <h2 class="text-xl font-bold">Avatars</h2>
                </div>
                <p class="text-xs text-base-content/50 mb-4">5 sizes · 4 status indicators · image or initials · shapes</p>

                <div class="rounded-box border border-base-200 bg-base-100 p-5 shadow-sm mb-4">
                    <h3 class="text-xs font-semibold text-base-content/60 mb-3 uppercase tracking-wider">Sizes</h3>
                    <div class="flex flex-wrap items-center gap-3">
                        <x-avatar initials="XS" size="xs" />
                        <x-avatar initials="SM" size="sm" />
                        <x-avatar initials="MD" size="md" />
                        <x-avatar initials="LG" size="lg" />
                        <x-avatar initials="XL" size="xl" />
                    </div>
                </div>
                <div class="rounded-box border border-base-200 bg-base-100 p-5 shadow-sm mb-4">
                    <h3 class="text-xs font-semibold text-base-content/60 mb-3 uppercase tracking-wider">Status & Shapes</h3>
                    <div class="flex flex-wrap items-center gap-4">
                        <x-avatar initials="JD" size="lg" status="online" />
                        <x-avatar initials="AB" size="lg" status="offline" />
                        <x-avatar initials="CD" size="lg" status="away" />
                        <x-avatar initials="EF" size="lg" status="busy" />
                        <x-avatar src="https://i.pravatar.cc/100?img=1" size="lg" alt="User" />
                    </div>
                </div>
                <button @click="toggleCode('avatar-code')" class="text-[10px] text-primary hover:text-primary/70 transition-colors">
                    <span x-text="showCode['avatar-code'] ? 'Hide code' : 'Show code'"></span>
                </button>
                <div x-show="showCode['avatar-code']" x-cloak x-collapse class="mt-2">
                    <pre class="overflow-x-auto rounded-lg bg-base-200/50 p-3 text-[10px] leading-relaxed"><code>&lt;x-avatar initials="JD" size="lg" /&gt;
&lt;x-avatar initials="AB" size="lg" status="online" /&gt;
&lt;x-avatar src="https://..." size="xl" alt="User" /&gt;</code></pre>
                </div>
            </section>

            {{-- ======= PROGRESS ======= --}}
            <section id="section-progress" class="mb-12 scroll-mt-20">
                <div class="flex items-center gap-2 mb-1">
                    <span class="rounded-selector bg-primary/10 px-2 py-0.5 text-[10px] font-medium text-primary">x-progress</span>
                    <h2 class="text-xl font-bold">Progress Bars</h2>
                </div>
                <p class="text-xs text-base-content/50 mb-4">8 colors · 5 sizes · indeterminate · percentage label</p>

                <div class="space-y-3 mb-4">
                    <x-progress :value="75" color="primary" size="md" />
                    <x-progress :value="45" color="secondary" size="sm" />
                    <x-progress :value="90" color="success" size="lg" :show-label="true" />
                    <x-progress :value="30" color="warning" size="xs" />
                    <x-progress :value="60" color="error" size="md" />
                    <x-progress :value="100" color="accent" size="lg" :show-label="true" />
                    <x-progress :indeterminate="true" color="info" size="md" />
                </div>
                <button @click="toggleCode('progress-code')" class="text-[10px] text-primary hover:text-primary/70 transition-colors">
                    <span x-text="showCode['progress-code'] ? 'Hide code' : 'Show code'"></span>
                </button>
                <div x-show="showCode['progress-code']" x-cloak x-collapse class="mt-2">
                    <pre class="overflow-x-auto rounded-lg bg-base-200/50 p-3 text-[10px] leading-relaxed"><code>&lt;x-progress :value="75" color="primary" size="md" /&gt;
&lt;x-progress :value="90" color="success" size="lg" :showLabel="true" /&gt;
&lt;x-progress :indeterminate="true" color="info" /&gt;
&lt;x-progress :value="30" color="warning" size="xs" /&gt;</code></pre>
                </div>
            </section>

            {{-- ======= BREADCRUMB ======= --}}
            <section id="section-breadcrumbs" class="mb-12 scroll-mt-20">
                <div class="flex items-center gap-2 mb-1">
                    <span class="rounded-selector bg-primary/10 px-2 py-0.5 text-[10px] font-medium text-primary">x-breadcrumb</span>
                    <h2 class="text-xl font-bold">Breadcrumbs</h2>
                </div>
                <p class="text-xs text-base-content/50 mb-4">Home icon · active state · href support</p>

                <x-breadcrumb class="mb-4" :items="[
                    ['label' => 'Docs', 'href' => '#'],
                    ['label' => 'Components', 'href' => '#'],
                    ['label' => 'Buttons', 'active' => true],
                ]" />
                <button @click="toggleCode('breadcrumb-code')" class="text-[10px] text-primary hover:text-primary/70 transition-colors">
                    <span x-text="showCode['breadcrumb-code'] ? 'Hide code' : 'Show code'"></span>
                </button>
                <div x-show="showCode['breadcrumb-code']" x-cloak x-collapse class="mt-2">
                    <pre class="overflow-x-auto rounded-lg bg-base-200/50 p-3 text-[10px] leading-relaxed"><code>&lt;x-breadcrumb :items="[
    ['label' => 'Home', 'href' => '/'],
    ['label' => 'Section', 'href' => '/section'],
    ['label' => 'Current', 'active' => true],
]" /&gt;</code></pre>
                </div>
            </section>

            {{-- ======= PAGINATION ======= --}}
            <section id="section-pagination" class="mb-12 scroll-mt-20">
                <div class="flex items-center gap-2 mb-1">
                    <span class="rounded-selector bg-primary/10 px-2 py-0.5 text-[10px] font-medium text-primary">x-pagination</span>
                    <h2 class="text-xl font-bold">Pagination</h2>
                </div>
                <p class="text-xs text-base-content/50 mb-4">Smart page range · prev/next · ellipsis · current page highlight</p>

                <x-pagination :current="4" :total="10" class="mb-4" />
                <button @click="toggleCode('pagination-code')" class="text-[10px] text-primary hover:text-primary/70 transition-colors">
                    <span x-text="showCode['pagination-code'] ? 'Hide code' : 'Show code'"></span>
                </button>
                <div x-show="showCode['pagination-code']" x-cloak x-collapse class="mt-2">
                    <pre class="overflow-x-auto rounded-lg bg-base-200/50 p-3 text-[10px] leading-relaxed"><code>&lt;x-pagination :current="4" :total="10" /&gt;</code></pre>
                </div>
            </section>

            {{-- ======= STATS ======= --}}
            <section id="section-stats" class="mb-12 scroll-mt-20">
                <div class="flex items-center gap-2 mb-1">
                    <span class="rounded-selector bg-primary/10 px-2 py-0.5 text-[10px] font-medium text-primary">x-stat</span>
                    <h2 class="text-xl font-bold">Stats</h2>
                </div>
                <p class="text-xs text-base-content/50 mb-4">Trend up/down · icon · color · description</p>

                <div class="grid gap-4 sm:grid-cols-4 mb-4">
                    <x-stat title="Total Patients" value="2,847" icon="👥" trend="12.5%" :trend-up="true" description="vs last month" color="primary" />
                    <x-stat title="Revenue" value="$48,290" icon="💰" trend="8.2%" :trend-up="true" color="success" />
                    <x-stat title="Appointments" value="164" icon="📅" trend="3.1%" :trend-up="false" color="warning" />
                    <x-stat title="Active Beds" value="42/60" icon="🛏️" trend="2 beds" :trend-up="false" color="error" />
                </div>
                <button @click="toggleCode('stat-code')" class="text-[10px] text-primary hover:text-primary/70 transition-colors">
                    <span x-text="showCode['stat-code'] ? 'Hide code' : 'Show code'"></span>
                </button>
                <div x-show="showCode['stat-code']" x-cloak x-collapse class="mt-2">
                    <pre class="overflow-x-auto rounded-lg bg-base-200/50 p-3 text-[10px] leading-relaxed"><code>&lt;x-stat title="Revenue" value="$48K" icon="💰"
    trend="12.5%" :trendUp="true" color="success" /&gt;</code></pre>
                </div>
            </section>

            {{-- ======= SPINNERS ======= --}}
            <section id="section-spinners" class="mb-12 scroll-mt-20">
                <div class="flex items-center gap-2 mb-1">
                    <span class="rounded-selector bg-primary/10 px-2 py-0.5 text-[10px] font-medium text-primary">x-spinner</span>
                    <h2 class="text-xl font-bold">Spinners</h2>
                </div>
                <p class="text-xs text-base-content/50 mb-4">4 types · 5 sizes · color · optional label</p>

                <div class="rounded-box border border-base-200 bg-base-100 p-5 shadow-sm mb-4">
                    <h3 class="text-xs font-semibold text-base-content/60 mb-3 uppercase tracking-wider">Types</h3>
                    <div class="flex flex-wrap items-center gap-6">
                        <div class="flex flex-col items-center gap-1"><x-spinner type="spinner" size="lg" color="primary" /><span class="text-[10px] text-base-content/40">Spinner</span></div>
                        <div class="flex flex-col items-center gap-1"><x-spinner type="dots" size="lg" color="secondary" /><span class="text-[10px] text-base-content/40">Dots</span></div>
                        <div class="flex flex-col items-center gap-1"><x-spinner type="ring" size="lg" color="accent" /><span class="text-[10px] text-base-content/40">Ring</span></div>
                        <div class="flex flex-col items-center gap-1"><x-spinner type="ball" size="lg" color="warning" /><span class="text-[10px] text-base-content/40">Ball</span></div>
                    </div>
                </div>
                <div class="rounded-box border border-base-200 bg-base-100 p-5 shadow-sm mb-4">
                    <h3 class="text-xs font-semibold text-base-content/60 mb-3 uppercase tracking-wider">Sizes & Label</h3>
                    <div class="flex flex-wrap items-center gap-3">
                        <x-spinner size="xs" />
                        <x-spinner size="sm" />
                        <x-spinner size="md" />
                        <x-spinner size="lg" />
                        <x-spinner size="xl" />
                        <x-spinner type="dots" label="Loading..." />
                    </div>
                </div>
                <button @click="toggleCode('spinner-code')" class="text-[10px] text-primary hover:text-primary/70 transition-colors">
                    <span x-text="showCode['spinner-code'] ? 'Hide code' : 'Show code'"></span>
                </button>
                <div x-show="showCode['spinner-code']" x-cloak x-collapse class="mt-2">
                    <pre class="overflow-x-auto rounded-lg bg-base-200/50 p-3 text-[10px] leading-relaxed"><code>&lt;x-spinner type="spinner" size="lg" color="primary" /&gt;
&lt;x-spinner type="dots" /&gt;
&lt;x-spinner type="ring" color="accent" /&gt;
&lt;x-spinner type="dots" label="Loading..." /&gt;</code></pre>
                </div>
            </section>

            {{-- ======= TOOLTIPS ======= --}}
            <section id="section-tooltips" class="mb-12 scroll-mt-20">
                <div class="flex items-center gap-2 mb-1">
                    <span class="rounded-selector bg-primary/10 px-2 py-0.5 text-[10px] font-medium text-primary">x-tooltip</span>
                    <h2 class="text-xl font-bold">Tooltips</h2>
                </div>
                <p class="text-xs text-base-content/50 mb-4">4 positions · 4 colors · CSS-only (no JS) · hover to reveal</p>

                <div class="flex flex-wrap items-start gap-6 mb-4">
                    <div class="flex flex-col items-center gap-1">
                        <x-tooltip text="Top tooltip" position="top"><x-button size="sm" variant="outline">Top</x-button></x-tooltip>
                        <span class="text-[10px] text-base-content/40">tooltip-top</span>
                    </div>
                    <div class="flex flex-col items-center gap-1">
                        <x-tooltip text="Bottom tooltip" position="bottom"><x-button size="sm" variant="outline">Bottom</x-button></x-tooltip>
                        <span class="text-[10px] text-base-content/40">tooltip-bottom</span>
                    </div>
                    <div class="flex flex-col items-center gap-1">
                        <x-tooltip text="Left tooltip" position="left"><x-button size="sm" variant="outline">Left</x-button></x-tooltip>
                        <span class="text-[10px] text-base-content/40">tooltip-left</span>
                    </div>
                    <div class="flex flex-col items-center gap-1">
                        <x-tooltip text="Right tooltip" position="right"><x-button size="sm" variant="outline">Right</x-button></x-tooltip>
                        <span class="text-[10px] text-base-content/40">tooltip-right</span>
                    </div>
                    <div class="flex flex-col items-center gap-1">
                        <x-tooltip text="Primary color" position="top" color="primary"><x-button size="sm" variant="outline">Primary</x-button></x-tooltip>
                        <span class="text-[10px] text-base-content/40">color variant</span>
                    </div>
                </div>
                <button @click="toggleCode('tooltip-code')" class="text-[10px] text-primary hover:text-primary/70 transition-colors">
                    <span x-text="showCode['tooltip-code'] ? 'Hide code' : 'Show code'"></span>
                </button>
                <div x-show="showCode['tooltip-code']" x-cloak x-collapse class="mt-2">
                    <pre class="overflow-x-auto rounded-lg bg-base-200/50 p-3 text-[10px] leading-relaxed"><code>&lt;x-tooltip text="Help text" position="top"&gt;
    &lt;x-button&gt;Hover me&lt;/x-button&gt;
&lt;/x-tooltip&gt;

&lt;x-tooltip text="Primary" position="bottom" color="primary"&gt;
    &lt;span&gt;Hover&lt;/span&gt;
&lt;/x-tooltip&gt;</code></pre>
                </div>
            </section>

            {{-- ======= TIMELINE ======= --}}
            <section id="section-timelines" class="mb-12 scroll-mt-20">
                <div class="flex items-center gap-2 mb-1">
                    <span class="rounded-selector bg-primary/10 px-2 py-0.5 text-[10px] font-medium text-primary">x-timeline</span>
                    <h2 class="text-xl font-bold">Timeline</h2>
                </div>
                <p class="text-xs text-base-content/50 mb-4">Items array · color dot · badge · description</p>

                <x-timeline class="mb-4" :items="[
                    ['title' => 'Appointment Scheduled', 'time' => '2 hours ago', 'description' => 'Dr. Smith - Cardiology', 'badge' => 'New', 'badgeColor' => 'primary', 'color' => 'var(--color-primary)'],
                    ['title' => 'Lab Results Uploaded', 'time' => '1 day ago', 'description' => 'Blood work completed', 'badge' => 'Complete', 'badgeColor' => 'success', 'color' => 'var(--color-success)'],
                    ['title' => 'Prescription Renewed', 'time' => '3 days ago', 'description' => 'Metformin 500mg', 'badge' => 'Renewed', 'badgeColor' => 'warning', 'color' => 'var(--color-warning)'],
                    ['title' => 'Insurance Verified', 'time' => '1 week ago', 'description' => 'Coverage confirmed', 'color' => 'var(--color-info)'],
                ]" />
                <button @click="toggleCode('timeline-code')" class="text-[10px] text-primary hover:text-primary/70 transition-colors">
                    <span x-text="showCode['timeline-code'] ? 'Hide code' : 'Show code'"></span>
                </button>
                <div x-show="showCode['timeline-code']" x-cloak x-collapse class="mt-2">
                    <pre class="overflow-x-auto rounded-lg bg-base-200/50 p-3 text-[10px] leading-relaxed"><code>&lt;x-timeline :items="[
    ['title' => 'Event', 'time' => '2h ago', 'description' => 'Details', 'badge' => 'New'],
    ['title' => 'Event 2', 'time' => '1d ago', 'color' => 'var(--color-success)'],
]" /&gt;</code></pre>
                </div>
            </section>

            {{-- ======= STEPS ======= --}}
            <section id="section-steps" class="mb-12 scroll-mt-20">
                <div class="flex items-center gap-2 mb-1">
                    <span class="rounded-selector bg-primary/10 px-2 py-0.5 text-[10px] font-medium text-primary">x-steps</span>
                    <h2 class="text-xl font-bold">Steps / Progress Stepper</h2>
                </div>
                <p class="text-xs text-base-content/50 mb-4">Complete · current · upcoming · vertical mode</p>

                <x-steps class="mb-4" :steps="[
                    ['label' => 'Registration', 'description' => 'Patient info'],
                    ['label' => 'Insurance', 'description' => 'Verify coverage'],
                    ['label' => 'Appointment', 'description' => 'Schedule visit'],
                    ['label' => 'Consultation', 'description' => 'Doctor visit'],
                    ['label' => 'Follow-up', 'description' => 'Post care'],
                ]" :current="3" />
                <button @click="toggleCode('steps-code')" class="text-[10px] text-primary hover:text-primary/70 transition-colors">
                    <span x-text="showCode['steps-code'] ? 'Hide code' : 'Show code'"></span>
                </button>
                <div x-show="showCode['steps-code']" x-cloak x-collapse class="mt-2">
                    <pre class="overflow-x-auto rounded-lg bg-base-200/50 p-3 text-[10px] leading-relaxed"><code>&lt;x-steps :steps="[
    ['label' => 'Step 1', 'description' => 'Info'],
    ['label' => 'Step 2', 'description' => 'Verify'],
    ['label' => 'Step 3'],
]" :current="2" /&gt;</code></pre>
                </div>
            </section>

            {{-- ======= ICONS ======= --}}
            <section id="section-icons" class="mb-12 scroll-mt-20">
                <div class="flex items-center gap-2 mb-1">
                    <span class="rounded-selector bg-primary/10 px-2 py-0.5 text-[10px] font-medium text-primary">x-icon</span>
                    <h2 class="text-xl font-bold">Icons</h2>
                </div>
                <p class="text-xs text-base-content/50 mb-4">Emoji or SVG · 6 sizes · inline · shrink-0</p>

                <div class="flex flex-wrap items-center gap-3 mb-4">
                    <x-icon icon="🚀" size="xs" />
                    <x-icon icon="🚀" size="sm" />
                    <x-icon icon="🚀" size="md" />
                    <x-icon icon="🚀" size="lg" />
                    <x-icon icon="🚀" size="xl" />
                    <x-icon icon="🚀" size="2xl" />
                    <x-icon icon="🚀" size="3xl" />
                </div>
                <button @click="toggleCode('icon-code')" class="text-[10px] text-primary hover:text-primary/70 transition-colors">
                    <span x-text="showCode['icon-code'] ? 'Hide code' : 'Show code'"></span>
                </button>
                <div x-show="showCode['icon-code']" x-cloak x-collapse class="mt-2">
                    <pre class="overflow-x-auto rounded-lg bg-base-200/50 p-3 text-[10px] leading-relaxed"><code>&lt;x-icon icon="🚀" size="lg" /&gt;
&lt;x-icon icon="🚀" size="xl" /&gt;

{{-- SVG icons --}}
&lt;x-icon type="svg" size="md"&gt;
    &lt;path stroke-linecap="round" stroke-linejoin="round"
          stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/&gt;
&lt;/x-icon&gt;</code></pre>
                </div>
            </section>

            {{-- Divider --}}
            <div class="my-8 border-t border-base-200"></div>
            <div class="mb-8 text-center">
                <span class="rounded-selector bg-secondary/10 px-3 py-1 text-[10px] font-medium text-secondary">Extra Components</span>
                <p class="mt-2 text-xs text-base-content/50">14 additional utility and layout components</p>
            </div>

            {{-- ======= INDICATOR ======= --}}
            <section id="section-indicators" class="mb-12 scroll-mt-20">
                <div class="flex items-center gap-2 mb-1">
                    <span class="rounded-selector bg-secondary/10 px-2 py-0.5 text-[10px] font-medium text-secondary">x-indicator</span>
                    <h2 class="text-xl font-bold">Indicators</h2>
                </div>
                <p class="text-xs text-base-content/50 mb-4">4 positions · badge count · dot · notification badge</p>

                <div class="flex flex-wrap gap-8 mb-4">
                    <div class="flex flex-col items-center gap-1">
                        <x-indicator position="top-end" color="error" size="sm">3</x-indicator>
                        <span class="text-[10px] text-base-content/40">top-end</span>
                    </div>
                    <div class="flex flex-col items-center gap-1">
                        <x-indicator position="top-start" color="primary" size="sm">!</x-indicator>
                        <span class="text-[10px] text-base-content/40">top-start</span>
                    </div>
                    <div class="flex flex-col items-center gap-1">
                        <x-indicator position="bottom-end" color="success" size="sm"><x-icon icon="✓" size="xs" /></x-indicator>
                        <span class="text-[10px] text-base-content/40">bottom-end</span>
                    </div>
                    <div class="flex flex-col items-center gap-1">
                        <x-indicator position="bottom-start" color="warning" size="sm">!</x-indicator>
                        <span class="text-[10px] text-base-content/40">bottom-start</span>
                    </div>
                </div>
                <button @click="toggleCode('indicator-code')" class="text-[10px] text-primary hover:text-primary/70 transition-colors">
                    <span x-text="showCode['indicator-code'] ? 'Hide code' : 'Show code'"></span>
                </button>
                <div x-show="showCode['indicator-code']" x-cloak x-collapse class="mt-2">
                    <pre class="overflow-x-auto rounded-lg bg-base-200/50 p-3 text-[10px] leading-relaxed"><code>&lt;x-indicator position="top-end" color="error"&gt;3&lt;/x-indicator&gt;
&lt;x-indicator position="top-start" color="primary"&gt;!&lt;/x-indicator&gt;</code></pre>
                </div>
            </section>

            {{-- ======= KBD ======= --}}
            <section id="section-kbds" class="mb-12 scroll-mt-20">
                <div class="flex items-center gap-2 mb-1">
                    <span class="rounded-selector bg-secondary/10 px-2 py-0.5 text-[10px] font-medium text-secondary">x-kbd</span>
                    <h2 class="text-xl font-bold">Keyboard Shortcuts</h2>
                </div>
                <p class="text-xs text-base-content/50 mb-4">Single key · key combos · size variants</p>

                <div class="flex flex-wrap items-center gap-3 mb-4">
                    <x-kbd :keys="['⌘', 'K']" />
                    <x-kbd :keys="['Ctrl', 'S']" />
                    <x-kbd :keys="['⌘', 'Shift', 'P']" />
                    <x-kbd :keys="['Esc']" />
                    <x-kbd>F2</x-kbd>
                    <x-kbd :keys="['Alt', 'Tab']" />
                </div>
                <button @click="toggleCode('kbd-code')" class="text-[10px] text-primary hover:text-primary/70 transition-colors">
                    <span x-text="showCode['kbd-code'] ? 'Hide code' : 'Show code'"></span>
                </button>
                <div x-show="showCode['kbd-code']" x-cloak x-collapse class="mt-2">
                    <pre class="overflow-x-auto rounded-lg bg-base-200/50 p-3 text-[10px] leading-relaxed"><code>&lt;x-kbd :keys="['⌘', 'K']" /&gt;
&lt;x-kbd :keys="['Ctrl', 'S']" /&gt;
&lt;x-kbd&gt;F2&lt;/x-kbd&gt;</code></pre>
                </div>
            </section>

            {{-- ======= DIVIDER ======= --}}
            <section id="section-dividers" class="mb-12 scroll-mt-20">
                <div class="flex items-center gap-2 mb-1">
                    <span class="rounded-selector bg-secondary/10 px-2 py-0.5 text-[10px] font-medium text-secondary">x-divider</span>
                    <h2 class="text-xl font-bold">Dividers</h2>
                </div>
                <p class="text-xs text-base-content/50 mb-4">Center · start · end with optional text</p>

                <div class="space-y-4 mb-4">
                    <x-divider />
                    <x-divider position="start">Start</x-divider>
                    <x-divider>Center Text</x-divider>
                    <x-divider position="end">End</x-divider>
                </div>
                <button @click="toggleCode('divider-code')" class="text-[10px] text-primary hover:text-primary/70 transition-colors">
                    <span x-text="showCode['divider-code'] ? 'Hide code' : 'Show code'"></span>
                </button>
                <div x-show="showCode['divider-code']" x-cloak x-collapse class="mt-2">
                    <pre class="overflow-x-auto rounded-lg bg-base-200/50 p-3 text-[10px] leading-relaxed"><code>&lt;x-divider /&gt;
&lt;x-divider&gt;OR&lt;/x-divider&gt;
&lt;x-divider position="start"&gt;Start&lt;/x-divider&gt;
&lt;x-divider position="end"&gt;End&lt;/x-divider&gt;</code></pre>
                </div>
            </section>

            {{-- ======= SKELETON ======= --}}
            <section id="section-skeletons" class="mb-12 scroll-mt-20">
                <div class="flex items-center gap-2 mb-1">
                    <span class="rounded-selector bg-secondary/10 px-2 py-0.5 text-[10px] font-medium text-secondary">x-skeleton</span>
                    <h2 class="text-xl font-bold">Skeletons</h2>
                </div>
                <p class="text-xs text-base-content/50 mb-4">4 variants · multi-line text · loading placeholders</p>

                <div class="grid gap-4 sm:grid-cols-4 mb-4">
                    <div class="rounded-box border border-base-200 bg-base-100 p-4 shadow-sm">
                        <p class="text-[10px] text-base-content/40 mb-2">Text</p>
                        <x-skeleton variant="text" :lines="4" />
                    </div>
                    <div class="rounded-box border border-base-200 bg-base-100 p-4 shadow-sm">
                        <p class="text-[10px] text-base-content/40 mb-2">Card</p>
                        <x-skeleton variant="card" />
                    </div>
                    <div class="rounded-box border border-base-200 bg-base-100 p-4 shadow-sm">
                        <p class="text-[10px] text-base-content/40 mb-2">Avatar</p>
                        <div class="flex items-center gap-3">
                            <x-skeleton variant="avatar" />
                            <div class="flex-1"><x-skeleton variant="text" :lines="2" /></div>
                        </div>
                    </div>
                    <div class="rounded-box border border-base-200 bg-base-100 p-4 shadow-sm">
                        <p class="text-[10px] text-base-content/40 mb-2">Circle</p>
                        <div class="flex justify-center"><x-skeleton variant="circle" width="64px" height="64px" /></div>
                    </div>
                </div>
                <button @click="toggleCode('skeleton-code')" class="text-[10px] text-primary hover:text-primary/70 transition-colors">
                    <span x-text="showCode['skeleton-code'] ? 'Hide code' : 'Show code'"></span>
                </button>
                <div x-show="showCode['skeleton-code']" x-cloak x-collapse class="mt-2">
                    <pre class="overflow-x-auto rounded-lg bg-base-200/50 p-3 text-[10px] leading-relaxed"><code>&lt;x-skeleton variant="text" :lines="4" /&gt;
&lt;x-skeleton variant="card" /&gt;
&lt;x-skeleton variant="avatar" /&gt;
&lt;x-skeleton variant="circle" width="64px" height="64px" /&gt;</code></pre>
                </div>
            </section>

            {{-- ======= RATING ======= --}}
            <section id="section-ratings" class="mb-12 scroll-mt-20">
                <div class="flex items-center gap-2 mb-1">
                    <span class="rounded-selector bg-secondary/10 px-2 py-0.5 text-[10px] font-medium text-secondary">x-rating</span>
                    <h2 class="text-xl font-bold">Ratings</h2>
                </div>
                <p class="text-xs text-base-content/50 mb-4">Star rating · 5 sizes · max value · disabled state</p>

                <div class="space-y-3 mb-4">
                    <div><p class="text-[10px] text-base-content/40 mb-1">Default (5 stars, 4 selected)</p><x-rating :value="4" :max="5" /></div>
                    <div><p class="text-[10px] text-base-content/40 mb-1">Large (10 stars, 7 selected)</p><x-rating :value="7" :max="10" size="lg" /></div>
                    <div><p class="text-[10px] text-base-content/40 mb-1">Small & disabled</p><x-rating :value="3" :max="5" size="sm" :disabled="true" /></div>
                </div>
                <button @click="toggleCode('rating-code')" class="text-[10px] text-primary hover:text-primary/70 transition-colors">
                    <span x-text="showCode['rating-code'] ? 'Hide code' : 'Show code'"></span>
                </button>
                <div x-show="showCode['rating-code']" x-cloak x-collapse class="mt-2">
                    <pre class="overflow-x-auto rounded-lg bg-base-200/50 p-3 text-[10px] leading-relaxed"><code>&lt;x-rating :value="4" :max="5" /&gt;
&lt;x-rating :value="7" :max="10" size="lg" /&gt;
&lt;x-rating :value="3" :disabled="true" /&gt;</code></pre>
                </div>
            </section>

            {{-- ======= SWAP ======= --}}
            <section id="section-swaps" class="mb-12 scroll-mt-20">
                <div class="flex items-center gap-2 mb-1">
                    <span class="rounded-selector bg-secondary/10 px-2 py-0.5 text-[10px] font-medium text-secondary">x-swap</span>
                    <h2 class="text-xl font-bold">Swaps</h2>
                </div>
                <p class="text-xs text-base-content/50 mb-4">Rotate/flip · checkbox toggle · on/off states</p>

                <div class="flex flex-wrap gap-6 mb-4">
                    <div class="flex flex-col items-center gap-1">
                        <x-swap effect="rotate" on="☀️" off="🌙" />
                        <span class="text-[10px] text-base-content/40">Rotate (click)</span>
                    </div>
                    <div class="flex flex-col items-center gap-1">
                        <x-swap effect="flip" on="👍" off="👎" />
                        <span class="text-[10px] text-base-content/40">Flip</span>
                    </div>
                    <div class="flex flex-col items-center gap-1">
                        <x-swap effect="rotate" on="🔊" off="🔇" :checked="true" />
                        <span class="text-[10px] text-base-content/40">Default on</span>
                    </div>
                </div>
                <button @click="toggleCode('swap-code')" class="text-[10px] text-primary hover:text-primary/70 transition-colors">
                    <span x-text="showCode['swap-code'] ? 'Hide code' : 'Show code'"></span>
                </button>
                <div x-show="showCode['swap-code']" x-cloak x-collapse class="mt-2">
                    <pre class="overflow-x-auto rounded-lg bg-base-200/50 p-3 text-[10px] leading-relaxed"><code>&lt;x-swap effect="rotate" on="☀️" off="🌙" /&gt;
&lt;x-swap effect="flip" on="✅" off="❌" /&gt;
&lt;x-swap effect="rotate" on="🔊" off="🔇" :checked="true" /&gt;</code></pre>
                </div>
            </section>

            {{-- ======= MENU ======= --}}
            <section id="section-menus" class="mb-12 scroll-mt-20">
                <div class="flex items-center gap-2 mb-1">
                    <span class="rounded-selector bg-secondary/10 px-2 py-0.5 text-[10px] font-medium text-secondary">x-menu</span>
                    <h2 class="text-xl font-bold">Menus</h2>
                </div>
                <p class="text-xs text-base-content/50 mb-4">Vertical/horizontal · compact · titles · dividers · disabled items</p>

                <div class="grid gap-4 sm:grid-cols-2 mb-4">
                    <x-menu class="rounded-box border border-base-200 p-2" :items="[
                        ['title' => 'Navigation'],
                        ['label' => 'Dashboard', 'icon' => '📊', 'active' => true],
                        ['label' => 'Patients', 'icon' => '👥', 'href' => '#'],
                        ['label' => 'Appointments', 'icon' => '📅', 'href' => '#'],
                        ['divider' => true],
                        ['title' => 'Account'],
                        ['label' => 'Settings', 'icon' => '⚙️', 'href' => '#'],
                        ['label' => 'Logout', 'icon' => '🚪', 'href' => '#'],
                    ]" />
                    <x-menu class="rounded-box border border-base-200 p-2" :compact="true" :items="[
                        ['label' => 'Quick Actions', 'icon' => '⚡', 'href' => '#'],
                        ['label' => 'Notifications', 'icon' => '🔔', 'disabled' => true],
                        ['label' => 'Help Center', 'icon' => '❓', 'href' => '#'],
                    ]" />
                </div>
                <button @click="toggleCode('menu-code')" class="text-[10px] text-primary hover:text-primary/70 transition-colors">
                    <span x-text="showCode['menu-code'] ? 'Hide code' : 'Show code'"></span>
                </button>
                <div x-show="showCode['menu-code']" x-cloak x-collapse class="mt-2">
                    <pre class="overflow-x-auto rounded-lg bg-base-200/50 p-3 text-[10px] leading-relaxed"><code>&lt;x-menu :items="[
    ['title' => 'Section'],
    ['label' => 'Item 1', 'icon' => '📊', 'active' => true],
    ['label' => 'Item 2', 'href' => '#'],
    ['divider' => true],
    ['label' => 'Disabled', 'disabled' => true],
]" /&gt;

&lt;x-menu :compact="true" :items="[...]" /&gt;</code></pre>
                </div>
            </section>

            {{-- ======= MOCKUP ======= --}}
            <section id="section-mockups" class="mb-12 scroll-mt-20">
                <div class="flex items-center gap-2 mb-1">
                    <span class="rounded-selector bg-secondary/10 px-2 py-0.5 text-[10px] font-medium text-secondary">x-mockup</span>
                    <h2 class="text-xl font-bold">Mockups</h2>
                </div>
                <p class="text-xs text-base-content/50 mb-4">Window · code · phone device frames</p>

                <div class="grid gap-4 sm:grid-cols-3 mb-4">
                    <x-mockup type="window" title="My App">
                        <p class="text-xs text-base-content/70 text-center py-4">Browser window mockup</p>
                    </x-mockup>
                    <x-mockup type="code" title="app.js">
                        <code>function hello() {
    console.log("Hello, world!");
}</code>
                    </x-mockup>
                    <x-mockup type="phone">
                        <p class="text-xs text-base-content/70 text-center py-6">📱 Phone frame</p>
                    </x-mockup>
                </div>
                <button @click="toggleCode('mockup-code')" class="text-[10px] text-primary hover:text-primary/70 transition-colors">
                    <span x-text="showCode['mockup-code'] ? 'Hide code' : 'Show code'"></span>
                </button>
                <div x-show="showCode['mockup-code']" x-cloak x-collapse class="mt-2">
                    <pre class="overflow-x-auto rounded-lg bg-base-200/50 p-3 text-[10px] leading-relaxed"><code>&lt;x-mockup type="window" title="App"&gt;Content&lt;/x-mockup&gt;
&lt;x-mockup type="code" title="file.js"&gt;code here&lt;/x-mockup&gt;
&lt;x-mockup type="phone"&gt;📱 Content&lt;/x-mockup&gt;</code></pre>
                </div>
            </section>

            {{-- ======= CHAT ======= --}}
            <section id="section-chats" class="mb-12 scroll-mt-20">
                <div class="flex items-center gap-2 mb-1">
                    <span class="rounded-selector bg-secondary/10 px-2 py-0.5 text-[10px] font-medium text-secondary">x-chat</span>
                    <h2 class="text-xl font-bold">Chat Bubbles</h2>
                </div>
                <p class="text-xs text-base-content/50 mb-4">Start/end · avatar · name · time · footer</p>

                <div class="space-y-3 max-w-md mb-4">
                    <x-chat position="start" avatar="JD" name="Dr. Smith" time="10:32 AM" message="Good morning! How are you feeling today?" />
                    <x-chat position="end" avatar="ME" name="You" time="10:33 AM" message="Much better, thank you! The medication is working well." />
                    <x-chat position="start" avatar="JD" name="Dr. Smith" time="10:34 AM" message="Great to hear! Let's schedule a follow-up in 2 weeks." />
                </div>
                <button @click="toggleCode('chat-code')" class="text-[10px] text-primary hover:text-primary/70 transition-colors">
                    <span x-text="showCode['chat-code'] ? 'Hide code' : 'Show code'"></span>
                </button>
                <div x-show="showCode['chat-code']" x-cloak x-collapse class="mt-2">
                    <pre class="overflow-x-auto rounded-lg bg-base-200/50 p-3 text-[10px] leading-relaxed"><code>&lt;x-chat position="start" avatar="JD" name="John"
    time="10:32 AM" message="Hello!" /&gt;
&lt;x-chat position="end" avatar="ME" name="You"
    time="10:33 AM" message="Hi there!" /&gt;</code></pre>
                </div>
            </section>

            {{-- ======= HERO ======= --}}
            <section id="section-heros" class="mb-12 scroll-mt-20">
                <div class="flex items-center gap-2 mb-1">
                    <span class="rounded-selector bg-secondary/10 px-2 py-0.5 text-[10px] font-medium text-secondary">x-hero</span>
                    <h2 class="text-xl font-bold">Hero Sections</h2>
                </div>
                <p class="text-xs text-base-content/50 mb-4">Image background · overlay · centered content</p>

                <x-hero class="mb-4 bg-gradient-to-br from-primary/10 via-base-100 to-secondary/10 min-h-[12rem]">
                    <div class="text-center">
                        <h3 class="text-xl font-bold">Hero Section Title</h3>
                        <p class="mt-1 text-xs text-base-content/60">A flexible hero component with image, overlay, and centered content.</p>
                        <div class="mt-3 flex justify-center gap-2">
                            <x-button size="sm">Get Started</x-button>
                            <x-button size="sm" variant="outline">Learn More</x-button>
                        </div>
                    </div>
                </x-hero>
                <button @click="toggleCode('hero-code')" class="text-[10px] text-primary hover:text-primary/70 transition-colors">
                    <span x-text="showCode['hero-code'] ? 'Hide code' : 'Show code'"></span>
                </button>
                <div x-show="showCode['hero-code']" x-cloak x-collapse class="mt-2">
                    <pre class="overflow-x-auto rounded-lg bg-base-200/50 p-3 text-[10px] leading-relaxed"><code>{{-- Gradient background --}}
&lt;x-hero class="bg-gradient-to-br from-primary/10 to-base-100"&gt;
    &lt;div class="text-center"&gt;
        &lt;h3&gt;Title&lt;/h3&gt;
        &lt;p&gt;Description&lt;/p&gt;
        &lt;x-button&gt;Action&lt;/x-button&gt;
    &lt;/div&gt;
&lt;/x-hero&gt;

{{-- Image with overlay --}}
&lt;x-hero image="url" :overlay="true"&gt;
    &lt;h3 class="text-white"&gt;Overlayed Hero&lt;/h3&gt;
&lt;/x-hero&gt;</code></pre>
                </div>
            </section>

            {{-- ======= CAROUSEL ======= --}}
            <section id="section-carousels" class="mb-12 scroll-mt-20">
                <div class="flex items-center gap-2 mb-1">
                    <span class="rounded-selector bg-secondary/10 px-2 py-0.5 text-[10px] font-medium text-secondary">x-carousel</span>
                    <h2 class="text-xl font-bold">Carousels</h2>
                </div>
                <p class="text-xs text-base-content/50 mb-4">Horizontal scroll · image cards · responsive items</p>

                <x-carousel class="mb-4" width="280px" :items="[
                    ['image' => 'https://picsum.photos/seed/car1/300/200', 'title' => 'Cardiology', 'content' => 'Heart care specialists'],
                    ['image' => 'https://picsum.photos/seed/car2/300/200', 'title' => 'Neurology', 'content' => 'Brain & nervous system'],
                    ['image' => 'https://picsum.photos/seed/car3/300/200', 'title' => 'Pediatrics', 'content' => 'Children\'s healthcare'],
                    ['image' => 'https://picsum.photos/seed/car4/300/200', 'title' => 'Orthopedics', 'content' => 'Bone & joint care'],
                ]" />
                <button @click="toggleCode('carousel-code')" class="text-[10px] text-primary hover:text-primary/70 transition-colors">
                    <span x-text="showCode['carousel-code'] ? 'Hide code' : 'Show code'"></span>
                </button>
                <div x-show="showCode['carousel-code']" x-cloak x-collapse class="mt-2">
                    <pre class="overflow-x-auto rounded-lg bg-base-200/50 p-3 text-[10px] leading-relaxed"><code>&lt;x-carousel width="300px" :items="[
    ['image' => 'url', 'title' => 'Title', 'content' => 'Desc'],
    ['title' => 'Title 2', 'content' => 'Desc 2'],
]" /&gt;</code></pre>
                </div>
            </section>

            {{-- ======= DRAWER ======= --}}
            <section id="section-drawers" class="mb-12 scroll-mt-20">
                <div class="flex items-center gap-2 mb-1">
                    <span class="rounded-selector bg-secondary/10 px-2 py-0.5 text-[10px] font-medium text-secondary">x-drawer</span>
                    <h2 class="text-xl font-bold">Drawers</h2>
                </div>
                <p class="text-xs text-base-content/50 mb-4">Alpine x-show · left/right · backdrop · transitions</p>

                <div x-data="{ drawerOpen: false }">
                    <x-button size="sm" @click="drawerOpen = true">Open Drawer</x-button>
                    <p class="mt-2 text-xs text-base-content/40">Click to open a slide-in panel from the left side.</p>

                    <div x-show="drawerOpen"
                         x-cloak
                         x-transition:enter="transition ease-out duration-300"
                         x-transition:enter-start="opacity-0"
                         x-transition:enter-end="opacity-100"
                         x-transition:leave="transition ease-in duration-200"
                         x-transition:leave-start="opacity-100"
                         x-transition:leave-end="opacity-0"
                         @click="drawerOpen = false"
                         class="fixed inset-0 z-40 bg-base-300/60 backdrop-blur-sm">
                    </div>
                    <div x-show="drawerOpen"
                         x-cloak
                         x-transition:enter="transition ease-out duration-300"
                         x-transition:enter-start="-translate-x-full"
                         x-transition:enter-end="translate-x-0"
                         x-transition:leave="transition ease-in duration-200"
                         x-transition:leave-start="translate-x-0"
                         x-transition:leave-end="-translate-x-full"
                         @keydown.escape.window="drawerOpen = false"
                         class="fixed left-0 top-0 z-50 h-full w-72 border-r border-base-200 bg-base-100 shadow-modal p-6 overflow-y-auto">
                        <div class="flex items-center justify-between mb-6">
                            <h3 class="font-semibold">Drawer Menu</h3>
                            <button @click="drawerOpen = false" class="flex h-8 w-8 items-center justify-center rounded-field text-base-content/40 hover:bg-base-200 hover:text-base-content transition-colors">&times;</button>
                        </div>
                        <x-menu :items="[
                            ['label' => 'Dashboard', 'icon' => '📊', 'active' => true],
                            ['label' => 'Patients', 'icon' => '👥'],
                            ['label' => 'Appointments', 'icon' => '📅'],
                            ['divider' => true],
                            ['label' => 'Settings', 'icon' => '⚙️'],
                            ['label' => 'Logout', 'icon' => '🚪'],
                        ]" />
                    </div>
                </div>
                <button @click="toggleCode('drawer-code')" class="mt-4 text-[10px] text-primary hover:text-primary/70 transition-colors">
                    <span x-text="showCode['drawer-code'] ? 'Hide code' : 'Show code'"></span>
                </button>
                <div x-show="showCode['drawer-code']" x-cloak x-collapse class="mt-2">
                    <pre class="overflow-x-auto rounded-lg bg-base-200/50 p-3 text-[10px] leading-relaxed"><code>&lt;x-drawer side="left"&gt;
    &lt;x-button @click="\$store.drawer.open = true"&gt;Open&lt;/x-button&gt;
    &lt;x-slot:menu&gt;
        &lt;!-- Sidebar content --&gt;
    &lt;/x-slot:menu&gt;
&lt;/x-drawer&gt;

{{-- Right sided --}}
&lt;x-drawer side="right"&gt;...&lt;/x-drawer&gt;</code></pre>
                </div>
            </section>

            {{-- ======= FILE INPUT ======= --}}
            <section id="section-file-inputs" class="mb-12 scroll-mt-20">
                <div class="flex items-center gap-2 mb-1">
                    <span class="rounded-selector bg-secondary/10 px-2 py-0.5 text-[10px] font-medium text-secondary">x-file-input</span>
                    <h2 class="text-xl font-bold">File Inputs</h2>
                </div>
                <p class="text-xs text-base-content/50 mb-4">Drag/drop · preview · icon variant · multiple files</p>

                <div class="grid gap-4 sm:grid-cols-2 mb-4">
                    <x-file-input name="avatar" label="Profile Picture" accept="image/*" preview help="Upload a profile photo" />
                    <x-file-input name="docs" label="Documents" accept=".pdf,.doc" :multiple="true" help="Upload multiple files" />
                </div>
                <button @click="toggleCode('file-input-code')" class="text-[10px] text-primary hover:text-primary/70 transition-colors">
                    <span x-text="showCode['file-input-code'] ? 'Hide code' : 'Show code'"></span>
                </button>
                <div x-show="showCode['file-input-code']" x-cloak x-collapse class="mt-2">
                    <pre class="overflow-x-auto rounded-lg bg-base-200/50 p-3 text-[10px] leading-relaxed"><code>{{-- Standard --}}
&lt;x-file-input name="file" label="Upload" /&gt;

{{-- With preview & drag-drop zone --}}
&lt;x-file-input name="avatar" accept="image/*"
    preview help="PNG, JPG" /&gt;

{{-- Multiple files --}}
&lt;x-file-input name="docs" :multiple="true" /&gt;</code></pre>
                </div>
            </section>

            {{-- ======= RANGE ======= --}}
            <section id="section-ranges" class="mb-12 scroll-mt-20">
                <div class="flex items-center gap-2 mb-1">
                    <span class="rounded-selector bg-secondary/10 px-2 py-0.5 text-[10px] font-medium text-secondary">x-range</span>
                    <h2 class="text-xl font-bold">Range Sliders</h2>
                </div>
                <p class="text-xs text-base-content/50 mb-4">8 colors · 5 sizes · step · tooltip</p>

                <div class="space-y-4 mb-4 max-w-md">
                    <div><p class="text-[10px] text-base-content/40 mb-1">Default</p><x-range :min="0" :max="100" :value="50" /></div>
                    <div><p class="text-[10px] text-base-content/40 mb-1">Primary color, large</p><x-range :min="0" :max="100" :value="75" color="primary" size="lg" /></div>
                    <div><p class="text-[10px] text-base-content/40 mb-1">Success, with step 10</p><x-range :min="0" :max="100" :value="30" color="success" :step="10" size="md" /></div>
                    <div><p class="text-[10px] text-base-content/40 mb-1">Warning, small</p><x-range :min="0" :max="100" :value="60" color="warning" size="sm" /></div>
                </div>
                <button @click="toggleCode('range-code')" class="text-[10px] text-primary hover:text-primary/70 transition-colors">
                    <span x-text="showCode['range-code'] ? 'Hide code' : 'Show code'"></span>
                </button>
                <div x-show="showCode['range-code']" x-cloak x-collapse class="mt-2">
                    <pre class="overflow-x-auto rounded-lg bg-base-200/50 p-3 text-[10px] leading-relaxed"><code>&lt;x-range :min="0" :max="100" :value="50" /&gt;
&lt;x-range :min="0" :max="100" :value="75"
    color="primary" size="lg" /&gt;
&lt;x-range :min="0" :max="100" :value="30"
    color="success" :step="10" /&gt;</code></pre>
                </div>
            </section>

            {{-- Footer --}}
            <footer class="mt-16 border-t border-base-200 pt-8 pb-12 text-center text-sm text-base-content/40">
                <p>Built with <span class="text-error">❤</span> using <strong class="text-base-content/60">Laravel Blade</strong> + <strong class="text-base-content/60">Alpine.js</strong> + <strong class="text-base-content/60">Tailwind CSS v4</strong></p>
                <p class="mt-1 text-xs">34 components · Theme-aware · Dark mode ready</p>
                <div class="mt-4 flex justify-center gap-4 text-xs">
                    <a href="/" class="text-primary hover:text-primary/80 transition-colors">Home</a>
                    <a href="/docs" class="text-primary hover:text-primary/80 transition-colors">Docs</a>
                    <a href="/playground" class="text-primary hover:text-primary/80 transition-colors">Playground</a>
                    <a href="/components" class="text-primary hover:text-primary/80 transition-colors">Components</a>
                </div>
            </footer>

        </div>
    </div>

    {{-- Theme toggle script --}}
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            var toggle = document.getElementById('theme-toggle');
            if (toggle) {
                toggle.addEventListener('click', function() {
                    var html = document.documentElement;
                    var isDark = html.classList.toggle('dark');
                    var existing = localStorage.getItem('theme-class') || '';
                    var classes = existing.split(' ').filter(function(c) { return c && c !== 'dark'; });
                    if (isDark) classes.push('dark');
                    localStorage.setItem('theme-class', classes.join(' '));
                });
            }
        });
    </script>

    @include('partials.toast')
</body>
</html>
