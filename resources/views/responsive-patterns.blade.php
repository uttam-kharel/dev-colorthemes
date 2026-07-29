<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script>
        (function(){ var s = localStorage.getItem('theme'); if (s === 'dark' || (!s && window.matchMedia('(prefers-color-scheme: dark)').matches)) document.documentElement.classList.add('dark'); })();
    </script>
    <title>Mobile-First Responsive Patterns — Complete Guide</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @include('partials.font-preload')
    <style>
        .demo-box { border-radius: var(--radius-field); display: flex; align-items: center; justify-content: center; font-size: 0.65rem; font-weight: 500; padding: 0.75rem; min-height: 2.5rem; }
        .bp-label { font-size: 0.6rem; padding: 0.125rem 0.5rem; border-radius: 999px; }
        .resize-demo { resize: horizontal; overflow: auto; min-width: 16rem; max-width: 100%; border: 2px dashed var(--color-base-300); }
        .demo-section { scroll-margin-top: 5rem; }
        .device-frame { border: 2px solid var(--color-base-300); border-radius: 12px; overflow: hidden; }
        .pattern-grid { display: grid; gap: 0.75rem; }
    </style>
</head>
<body class="bg-base-100 text-base-content font-sans">

    {{-- NAV --}}
    <header class="sticky top-0 z-50 border-b border-base-200/80 bg-base-100/80 backdrop-blur-lg">
        <div class="mx-auto flex max-w-7xl items-center justify-between px-4 py-3 sm:px-6">
            <div class="flex items-center gap-3">
                <a href="/" class="flex h-8 w-8 items-center justify-center rounded-field bg-gradient-to-br from-primary to-secondary text-xs font-bold text-white shadow-sm">L</a>
                <span class="text-sm font-semibold hidden sm:inline">Responsive Patterns</span>
                <span class="hidden rounded-selector bg-primary/10 px-2 py-0.5 text-[9px] font-medium text-primary sm:inline-block">Mobile-First</span>
            </div>
            <div class="flex items-center gap-2 sm:gap-3">
                <a href="/layouts" class="text-xs text-base-content/50 hover:text-base-content">Layouts</a>
                <a href="/layout-components" class="text-xs text-base-content/50 hover:text-base-content">Components</a>
                <a href="/guide" class="text-xs text-base-content/50 hover:text-base-content">Guide</a>
                <button onclick="var d=document.documentElement;d.classList.toggle('dark');localStorage.setItem('theme',d.classList.contains('dark')?'dark':'light')"
                    class="flex h-8 w-8 items-center justify-center rounded-field text-base-content/40 hover:bg-base-200 transition-colors">
                    <svg class="block dark:hidden h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"/></svg>
                    <svg class="hidden dark:block h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                </button>
            </div>
        </div>
    </header>

    {{-- HERO --}}
    <section class="relative overflow-hidden border-b border-base-200/80">
        <div class="absolute inset-0 bg-gradient-to-b from-primary/[0.03] to-transparent pointer-events-none"></div>
        <div class="mx-auto max-w-6xl px-4 py-14 sm:px-6 text-center">
            <span class="inline-flex items-center gap-1.5 rounded-selector bg-primary/10 px-3 py-1 text-xs font-medium text-primary border border-primary/10">📱 Comprehensive Reference</span>
            <h1 class="mt-6 text-4xl font-extrabold tracking-tight sm:text-5xl bg-gradient-to-r from-base-content via-primary to-secondary bg-clip-text text-transparent">
                Mobile-First Responsive Patterns
            </h1>
            <p class="mx-auto mt-4 max-w-3xl text-base text-base-content/50 leading-relaxed">
                <strong class="text-base-content">20+ responsive patterns</strong> following the mobile-first approach.
                Base styles = mobile. Media queries add complexity for larger screens.
                <strong class="text-base-content">Resize your browser</strong> to see each pattern adapt.
            </p>
            <div class="mt-6 flex flex-wrap justify-center gap-2 text-[10px]">
                <span class="rounded-field bg-primary/10 text-primary px-2.5 py-1">📱 Mobile First</span>
                <span class="rounded-field bg-secondary/10 text-secondary px-2.5 py-1">🔧 Resize to test</span>
                <span class="rounded-field bg-accent/10 text-accent px-2.5 py-1">🎨 5 breakpoints</span>
                <span class="rounded-field bg-success/10 text-success px-2.5 py-1">⚡ No JS needed</span>
            </div>
        </div>
    </section>

    {{-- BREAKPOINT REFERENCE BAR --}}
    <div class="sticky top-14 z-40 border-b border-base-200 bg-base-100/90 backdrop-blur-md">
        <div class="mx-auto max-w-6xl px-4 py-2 sm:px-6 overflow-x-auto">
            <div class="flex gap-1 text-[10px] whitespace-nowrap min-w-max">
                <a href="#principle" class="rounded-field px-2.5 py-1 text-base-content/60 hover:bg-base-200 transition-colors">📱 Principle</a>
                <a href="#stack-row" class="rounded-field px-2.5 py-1 text-base-content/60 hover:bg-base-200 transition-colors">Stack→Row</a>
                <a href="#grid" class="rounded-field px-2.5 py-1 text-base-content/60 hover:bg-base-200 transition-colors">Grids</a>
                <a href="#nav" class="rounded-field px-2.5 py-1 text-base-content/60 hover:bg-base-200 transition-colors">Nav</a>
                <a href="#sidebar" class="rounded-field px-2.5 py-1 text-base-content/60 hover:bg-base-200 transition-colors">Sidebar</a>
                <a href="#holy-grail" class="rounded-field px-2.5 py-1 text-base-content/60 hover:bg-base-200 transition-colors">Holy Grail</a>
                <a href="#stats" class="rounded-field px-2.5 py-1 text-base-content/60 hover:bg-base-200 transition-colors">Stats</a>
                <a href="#typography" class="rounded-field px-2.5 py-1 text-base-content/60 hover:bg-base-200 transition-colors">Typography</a>
                <a href="#table" class="rounded-field px-2.5 py-1 text-base-content/60 hover:bg-base-200 transition-colors">Tables</a>
                <a href="#card" class="rounded-field px-2.5 py-1 text-base-content/60 hover:bg-base-200 transition-colors">Cards</a>
                <a href="#form" class="rounded-field px-2.5 py-1 text-base-content/60 hover:bg-base-200 transition-colors">Forms</a>
                <a href="#hide-show" class="rounded-field px-2.5 py-1 text-base-content/60 hover:bg-base-200 transition-colors">Hide/Show</a>
                <a href="#split" class="rounded-field px-2.5 py-1 text-base-content/60 hover:bg-base-200 transition-colors">Split</a>
                <a href="#footer" class="rounded-field px-2.5 py-1 text-base-content/60 hover:bg-base-200 transition-colors">Footer</a>
                <a href="#bottom-nav" class="rounded-field px-2.5 py-1 text-base-content/60 hover:bg-base-200 transition-colors">Bottom Nav</a>
                <a href="#modal" class="rounded-field px-2.5 py-1 text-base-content/60 hover:bg-base-200 transition-colors">Modal</a>
                <a href="#container" class="rounded-field px-2.5 py-1 text-base-content/60 hover:bg-base-200 transition-colors">Container</a>
                <a href="#images" class="rounded-field px-2.5 py-1 text-base-content/60 hover:bg-base-200 transition-colors">Images</a>
                <a href="#touch" class="rounded-field px-2.5 py-1 text-base-content/60 hover:bg-base-200 transition-colors">Touch</a>
                <a href="#columns" class="rounded-field px-2.5 py-1 text-base-content/60 hover:bg-base-200 transition-colors">Columns</a>
                <a href="#cheatsheet" class="rounded-field px-2.5 py-1 text-base-content/60 hover:bg-base-200 transition-colors">Cheatsheet</a>
            </div>
        </div>
    </div>

    <div class="mx-auto max-w-6xl px-4 py-8 sm:px-6 sm:py-12">

        {{-- ===== PRINCIPLE ===== --}}
        <section id="principle" class="mb-14 demo-section">
            <h2 class="text-2xl font-bold">📱 The Mobile-First Principle</h2>
            <p class="mt-2 text-sm text-base-content/50">Start with the mobile layout, then add complexity as the viewport grows. This is <strong class="text-base-content">the standard</strong> for modern responsive design.</p>
            <div class="mt-6 grid gap-4 sm:grid-cols-3">
                <div class="rounded-xl border border-base-200 bg-base-100 p-5">
                    <span class="flex h-8 w-8 items-center justify-center rounded-field bg-base-300 text-xs font-bold text-base-content/40">1</span>
                    <h4 class="text-xs font-semibold mt-3">Mobile (base)</h4>
                    <p class="text-[11px] text-base-content/50 mt-1">Write styles for the smallest screen first. Single column, stacked, full-width. <strong class="text-base-content">No media query</strong> needed.</p>
                </div>
                <div class="rounded-xl border border-base-200 bg-base-100 p-5">
                    <span class="flex h-8 w-8 items-center justify-center rounded-field bg-base-300 text-xs font-bold text-base-content/40">2</span>
                    <h4 class="text-xs font-semibold mt-3">Tablet (sm/md)</h4>
                    <p class="text-[11px] text-base-content/50 mt-1">Add <code class="rounded bg-base-200 px-1 py-0.5 text-[10px]">@media (width >= 640px)</code> or <code class="rounded bg-base-200 px-1 py-0.5 text-[10px]">sm:</code> to upgrade to 2 columns.</p>
                </div>
                <div class="rounded-xl border border-base-200 bg-base-100 p-5">
                    <span class="flex h-8 w-8 items-center justify-center rounded-field bg-base-300 text-xs font-bold text-base-content/40">3</span>
                    <h4 class="text-xs font-semibold mt-3">Desktop (lg/xl)</h4>
                    <p class="text-[11px] text-base-content/50 mt-1">At <code class="rounded bg-base-200 px-1 py-0.5 text-[10px]">width >= 1024px</code>, go to 3-4 columns, show sidebar, reveal full nav.</p>
                </div>
            </div>
            <div class="mt-4 rounded-xl border border-accent/20 bg-accent/5 p-4">
                <p class="text-xs text-accent">💡 <strong>Remember:</strong> <code class="rounded bg-accent/10 px-1 py-0.5 text-[10px]">min-width</code> (mobile-first) or <code class="rounded bg-accent/10 px-1 py-0.5 text-[10px]">sm:/md:/lg:</code> (Tailwind). NEVER use <code class="rounded bg-accent/10 px-1 py-0.5 text-[10px]">max-width</code> for layout — that's desktop-first and creates more CSS.</p>
            </div>
        </section>

        {{-- ===== BREAKPOINTS VISUAL ===== --}}
        <section class="mb-14">
            <h2 class="text-xs font-semibold text-base-content/50 mb-3 uppercase tracking-wider">Tailwind v4 Breakpoints — Visual Reference</h2>
            <div class="grid gap-2 sm:grid-cols-5">
                <div class="rounded-lg border border-base-200 bg-base-100 p-3 text-center">
                    <span class="text-lg block">📱</span>
                    <span class="text-xs font-bold">Base</span>
                    <span class="text-[9px] text-base-content/40 block">0px</span>
                    <span class="text-[8px] text-base-content/30">No query needed</span>
                </div>
                <div class="rounded-lg border border-base-200 bg-base-100 p-3 text-center border-l-4 border-l-primary">
                    <span class="text-lg block">📲</span>
                    <span class="text-xs font-bold text-primary">sm</span>
                    <span class="text-[9px] text-base-content/40 block">640px</span>
                    <span class="text-[8px] text-base-content/30">Large phones</span>
                </div>
                <div class="rounded-lg border border-base-200 bg-base-100 p-3 text-center border-l-4 border-l-secondary">
                    <span class="text-lg block">📟</span>
                    <span class="text-xs font-bold text-secondary">md</span>
                    <span class="text-[9px] text-base-content/40 block">768px</span>
                    <span class="text-[8px] text-base-content/30">Tablets</span>
                </div>
                <div class="rounded-lg border border-base-200 bg-base-100 p-3 text-center border-l-4 border-l-accent">
                    <span class="text-lg block">💻</span>
                    <span class="text-xs font-bold text-accent">lg</span>
                    <span class="text-[9px] text-base-content/40 block">1024px</span>
                    <span class="text-[8px] text-base-content/30">Desktops</span>
                </div>
                <div class="rounded-lg border border-base-200 bg-base-100 p-3 text-center border-l-4 border-l-neutral">
                    <span class="text-lg block">🖥</span>
                    <span class="text-xs font-bold">xl/2xl</span>
                    <span class="text-[9px] text-base-content/40 block">1280px+</span>
                    <span class="text-[8px] text-base-content/30">Large screens</span>
                </div>
            </div>
        </section>

        {{-- ===== STACK → ROW ===== --}}
        <section id="stack-row" class="mb-14 demo-section">
            <div class="flex items-center gap-2 mb-2">
                <span class="rounded-selector bg-primary/10 px-2 py-0.5 text-[10px] font-medium text-primary">#1</span>
                <span class="inline-flex items-center gap-1 rounded-selector bg-success/10 px-2 py-0.5 text-[9px] font-medium text-success">🔥 Most Used</span>
                <h2 class="text-xl font-bold">Stack → Row</h2>
            </div>
            <p class="text-sm text-base-content/50 mb-3">The most common responsive pattern. Items stack vertically on mobile, then go into a row on larger screens. <strong class="text-base-content">Resize your browser</strong> to see it adapt.</p>

            {{-- Flexbox variant --}}
            <div class="rounded-xl border border-base-200 bg-base-100 p-5 shadow-sm mb-3">
                <div class="flex items-center justify-between mb-3">
                    <span class="text-xs font-semibold">Flexbox: <code class="rounded bg-base-200 px-1.5 py-0.5 text-[10px]">flex flex-col sm:flex-row</code></span>
                    <span class="bp-label bg-primary/10 text-primary">← Resize →</span>
                </div>
                <div class="flex flex-col gap-2 sm:flex-row sm:items-center resize-demo p-3 rounded-lg bg-base-200/30">
                    <div class="demo-box bg-primary/20 text-primary flex-1">Item 1</div>
                    <div class="demo-box bg-secondary/20 text-secondary flex-1">Item 2</div>
                    <div class="demo-box bg-accent/20 text-accent flex-1">Item 3</div>
                    <div class="demo-box bg-success/20 text-success flex-1">Item 4</div>
                </div>
            </div>

            {{-- Grid variant --}}
            <div class="rounded-xl border border-base-200 bg-base-100 p-5 shadow-sm">
                <div class="flex items-center justify-between mb-3">
                    <span class="text-xs font-semibold">Grid: <code class="rounded bg-base-200 px-1.5 py-0.5 text-[10px]">grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4</code></span>
                    <span class="bp-label bg-primary/10 text-primary">← Resize →</span>
                </div>
                <div class="grid grid-cols-1 gap-2 sm:grid-cols-2 lg:grid-cols-4 resize-demo p-3 rounded-lg bg-base-200/30">
                    <div class="demo-box bg-primary/20 text-primary">Col 1</div>
                    <div class="demo-box bg-secondary/20 text-secondary">Col 2</div>
                    <div class="demo-box bg-accent/20 text-accent">Col 3</div>
                    <div class="demo-box bg-success/20 text-success">Col 4</div>
                </div>
            </div>
        </section>

        {{-- ===== RESPONSIVE GRIDS ===== --}}
        <section id="grid" class="mb-14 demo-section">
            <div class="flex items-center gap-2 mb-2">
                <span class="rounded-selector bg-primary/10 px-2 py-0.5 text-[10px] font-medium text-primary">#2</span>
                <h2 class="text-xl font-bold">🔲 Responsive Grid Generators</h2>
            </div>
            <p class="text-sm text-base-content/50 mb-3">Use the <code class="rounded bg-base-200 px-1.5 py-0.5 text-xs">r-grid-*</code> utility classes that automatically adjust columns at each breakpoint.</p>
            <div class="grid gap-3 sm:grid-cols-3">
                <div class="rounded-xl border border-base-200 bg-base-100 p-4 shadow-sm">
                    <span class="text-xs font-semibold"><code class="rounded bg-base-200 px-1.5 py-0.5">r-grid-2</code></span>
                    <div class="r-grid-2 mt-2 gap-1.5">
                        <div class="demo-box bg-primary/20 text-primary text-[9px]">1</div>
                        <div class="demo-box bg-secondary/20 text-secondary text-[9px]">2</div>
                    </div>
                    <p class="text-[9px] text-base-content/40 mt-1">1 col → 2 col (sm+)</p>
                </div>
                <div class="rounded-xl border border-base-200 bg-base-100 p-4 shadow-sm">
                    <span class="text-xs font-semibold"><code class="rounded bg-base-200 px-1.5 py-0.5">r-grid-3</code></span>
                    <div class="r-grid-3 mt-2 gap-1.5">
                        <div class="demo-box bg-primary/20 text-primary text-[9px]">1</div>
                        <div class="demo-box bg-secondary/20 text-secondary text-[9px]">2</div>
                        <div class="demo-box bg-accent/20 text-accent text-[9px]">3</div>
                    </div>
                    <p class="text-[9px] text-base-content/40 mt-1">1 → 2 (sm+) → 3 (lg+)</p>
                </div>
                <div class="rounded-xl border border-base-200 bg-base-100 p-4 shadow-sm">
                    <span class="text-xs font-semibold"><code class="rounded bg-base-200 px-1.5 py-0.5">r-grid-4</code></span>
                    <div class="r-grid-4 mt-2 gap-1.5">
                        <div class="demo-box bg-primary/20 text-primary text-[9px]">1</div>
                        <div class="demo-box bg-secondary/20 text-secondary text-[9px]">2</div>
                        <div class="demo-box bg-accent/20 text-accent text-[9px]">3</div>
                        <div class="demo-box bg-success/20 text-success text-[9px]">4</div>
                    </div>
                    <p class="text-[9px] text-base-content/40 mt-1">1 → 2 (sm+) → 4 (lg+)</p>
                </div>
            </div>
        </section>

        {{-- ===== RESPONSIVE NAV ===== --}}
        <section id="nav" class="mb-14 demo-section">
            <div class="flex items-center gap-2 mb-2">
                <span class="rounded-selector bg-primary/10 px-2 py-0.5 text-[10px] font-medium text-primary">#3</span>
                <h2 class="text-xl font-bold">🧭 Responsive Navigation</h2>
            </div>
            <p class="text-sm text-base-content/50 mb-3">Mobile: hamburger + vertical menu. Desktop: horizontal row. This pattern is used by every major site.</p>
            <div class="rounded-xl border border-base-200 bg-base-100 p-5 shadow-sm">
                <div class="flex items-center justify-between mb-3">
                    <span class="text-xs font-semibold">Mobile hamburger → Desktop row</span>
                    <span class="bp-label bg-primary/10 text-primary">← Resize →</span>
                </div>
                <div class="resize-demo p-3 rounded-lg bg-base-200/30" x-data="{ open: false, isDesktop: window.matchMedia('(min-width: 1024px)').matches }"
                     x-init="window.matchMedia('(min-width: 1024px)').addEventListener('change', e => isDesktop = e.matches)">
                    {{-- Mobile: hamburger --}}
                    <div class="flex items-center justify-between lg:hidden">
                        <span class="text-xs font-bold">Logo</span>
                        <button @click="open = !open" class="flex h-8 w-8 items-center justify-center rounded-field hover:bg-base-200 transition-colors">
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
                        </button>
                    </div>
                    {{-- Nav links: mobile vertical, desktop horizontal --}}
                    <div class="mt-2 lg:mt-0"
                         :class="{'hidden': !(open || isDesktop), 'block': open || isDesktop}">
                        <div class="flex flex-col gap-1 lg:flex-row lg:gap-4 lg:items-center">
                            <a href="#" class="rounded px-2 py-1.5 text-xs text-primary font-medium">Home</a>
                            <a href="#" class="rounded px-2 py-1.5 text-xs text-base-content/60 hover:text-base-content">About</a>
                            <a href="#" class="rounded px-2 py-1.5 text-xs text-base-content/60 hover:text-base-content">Services</a>
                            <a href="#" class="rounded px-2 py-1.5 text-xs text-base-content/60 hover:text-base-content">Contact</a>
                        </div>
                    </div>
                </div>
            </div>
            <div class="mt-2 text-[10px] text-base-content/40">💡 Use <code class="rounded bg-base-200 px-1 py-0.5">lg:hidden</code> for hamburger, <code class="rounded bg-base-200 px-1 py-0.5">hidden lg:flex</code> for desktop nav, or Alpine.js for animated toggles.</div>
        </section>

        {{-- ===== RESPONSIVE SIDEBAR ===== --}}
        <section id="sidebar" class="mb-14 demo-section">
            <div class="flex items-center gap-2 mb-2">
                <span class="rounded-selector bg-primary/10 px-2 py-0.5 text-[10px] font-medium text-primary">#4</span>
                <h2 class="text-xl font-bold">📂 Responsive Sidebar (Off-Canvas)</h2>
            </div>
            <p class="text-sm text-base-content/50 mb-3">Mobile: sidebar slides in from left (off-canvas). Desktop: sidebar is always visible.</p>
            <div class="rounded-xl border border-base-200 bg-base-100 p-5 shadow-sm">
                <div class="flex items-center justify-between mb-3">
                    <span class="text-xs font-semibold">Off-canvas mobile → Fixed desktop</span>
                    <span class="bp-label bg-primary/10 text-primary">← Resize →</span>
                </div>
                <div class="resize-demo overflow-hidden rounded-lg border border-base-200" x-data="{ open: false, isDesktop: window.matchMedia('(min-width: 1024px)').matches }"
                     x-init="window.matchMedia('(min-width: 1024px)').addEventListener('change', e => { isDesktop = e.matches; if(e.matches) open = true; }); open = isDesktop"
                     style="min-height: 12rem;">
                    <div class="flex h-full min-h-[12rem]">
                        {{-- Sidebar --}}
                        <aside class="bg-base-200/70 border-r border-base-200 p-3 transition-all duration-300 overflow-hidden"
                               x-show="open"
                               x-transition:enter="transition-all duration-200"
                               x-transition:enter-start="-ml-48 opacity-0"
                               x-transition:enter-end="ml-0 opacity-100"
                               x-transition:leave="transition-all duration-200"
                               x-transition:leave-start="ml-0 opacity-100"
                               x-transition:leave-end="-ml-48 opacity-0"
                               :class="{'w-48': true}">
                            <div class="space-y-1 w-40 text-[10px]">
                                <div class="rounded bg-primary/10 px-2 py-1.5 text-primary font-medium">📊 Dashboard</div>
                                <div class="rounded px-2 py-1.5 text-base-content/50">👥 Users</div>
                                <div class="rounded px-2 py-1.5 text-base-content/50">📈 Analytics</div>
                                <div class="rounded px-2 py-1.5 text-base-content/50">⚙️ Settings</div>
                            </div>
                        </aside>
                        {{-- Main --}}
                        <main class="flex-1 p-3 text-[10px] text-base-content/50">
                            <div class="flex items-center gap-2 mb-2">
                                <button @click="open = !open" class="flex h-6 w-6 items-center justify-center rounded hover:bg-base-200">
                                    <svg class="h-3 w-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
                                </button>
                                <span class="text-xs font-semibold text-base-content">Dashboard</span>
                            </div>
                            <p>Main content area. Toggle the sidebar with the hamburger icon.</p>
                        </main>
                    </div>
                </div>
            </div>
        </section>

        {{-- ===== RESPONSIVE HOLY GRAIL ===== --}}
        <section id="holy-grail" class="mb-14 demo-section">
            <div class="flex items-center gap-2 mb-2">
                <span class="rounded-selector bg-primary/10 px-2 py-0.5 text-[10px] font-medium text-primary">#5</span>
                <h2 class="text-xl font-bold">🏛 Responsive Holy Grail</h2>
            </div>
            <p class="text-sm text-base-content/50 mb-3">Mobile: single column stack → Tablet: sidebar + main → Desktop: sidebar + main + aside. Three breakpoints, one layout.</p>
            <div class="r-holy-grail rounded-xl border border-base-200 shadow-sm overflow-hidden">
                <div class="bg-primary text-primary-content px-3 py-2 text-xs text-center">Header</div>
                <div class="r-holy-body">
                    <aside class="bg-secondary text-secondary-content p-3 text-[10px] flex items-center justify-center">Sidebar</aside>
                    <main class="p-4 text-xs text-base-content/60 flex items-center justify-center">
                        Main Content — grows to fill space
                    </main>
                    <aside class="bg-accent text-accent-content p-3 text-[10px] flex items-center justify-center hidden xl:block">Aside (xl+)</aside>
                </div>
                <div class="bg-neutral text-neutral-content px-3 py-2 text-xs text-center">Footer</div>
            </div>
        </section>

        {{-- ===== STATS GRID ===== --}}
        <section id="stats" class="mb-14 demo-section">
            <div class="flex items-center gap-2 mb-2">
                <span class="rounded-selector bg-primary/10 px-2 py-0.5 text-[10px] font-medium text-primary">#6</span>
                <h2 class="text-xl font-bold">📊 Responsive Stats/KPI Grid</h2>
            </div>
            <p class="text-sm text-base-content/50 mb-3">Mobile: 2 columns → sm: 4 columns. Stats cards automatically reflow.</p>
            <div class="rounded-xl border border-base-200 bg-base-100 p-5 shadow-sm">
                <div class="flex items-center justify-between mb-3">
                    <span class="text-xs font-semibold"><code class="rounded bg-base-200 px-1.5 py-0.5 text-[10px]">r-stats</code></span>
                    <span class="bp-label bg-primary/10 text-primary">← Resize →</span>
                </div>
                <div class="r-stats gap-2 resize-demo p-2 rounded-lg bg-base-200/30">
                    <div class="rounded-field bg-base-100 border border-base-200 p-3 text-center"><div class="text-lg font-bold text-primary">2,847</div><div class="text-[9px] text-base-content/40">Patients</div></div>
                    <div class="rounded-field bg-base-100 border border-base-200 p-3 text-center"><div class="text-lg font-bold text-secondary">1,203</div><div class="text-[9px] text-base-content/40">Appts</div></div>
                    <div class="rounded-field bg-base-100 border border-base-200 p-3 text-center"><div class="text-lg font-bold text-success">$48K</div><div class="text-[9px] text-base-content/40">Revenue</div></div>
                    <div class="rounded-field bg-base-100 border border-base-200 p-3 text-center"><div class="text-lg font-bold text-error">23</div><div class="text-[9px] text-base-content/40">Cancels</div></div>
                </div>
            </div>
        </section>

        {{-- ===== RESPONSIVE TYPOGRAPHY ===== --}}
        <section id="typography" class="mb-14 demo-section">
            <div class="flex items-center gap-2 mb-2">
                <span class="rounded-selector bg-primary/10 px-2 py-0.5 text-[10px] font-medium text-primary">#7</span>
                <h2 class="text-xl font-bold">🔤 Fluid / Responsive Typography</h2>
            </div>
            <p class="text-sm text-base-content/50 mb-3">Use <code class="rounded bg-base-200 px-1.5 py-0.5 text-xs">clamp()</code> to create fluid type that scales smoothly between viewport sizes — <strong class="text-base-content">no media queries needed</strong>.</p>

            <div class="rounded-xl border border-base-200 bg-base-100 p-5 shadow-sm">
                <div class="grid gap-4 sm:grid-cols-2">
                    <div class="space-y-3">
                        <span class="text-xs font-semibold">Fluid Scale (clamp)</span>
                        <div class="space-y-1"><div class="r-text-4xl font-extrabold">Heading 1</div><div class="r-text-3xl font-bold">Heading 2</div><div class="r-text-2xl font-semibold">Heading 3</div><div class="r-text-xl font-medium">Heading 4</div><div class="r-text-base">Body Text</div><div class="r-text-sm text-base-content/50">Small text</div><div class="r-text-xs text-base-content/40">Extra small</div></div>
                    </div>
                    <div class="space-y-3">
                        <span class="text-xs font-semibold">CSS Code</span>
                        <pre class="rounded-lg bg-base-200/50 p-3 text-[10px] leading-relaxed text-base-content/70 overflow-x-auto"><code>/* Fluid type — no media queries! */
.r-text-4xl {
  font-size: clamp(1.75rem, 6vw, 3rem);
}
.r-text-2xl {
  font-size: clamp(1.25rem, 4vw, 2rem);
}
.r-text-base {
  font-size: clamp(0.875rem, 2vw, 1rem);
}
/* Use: class="r-text-2xl font-bold" */</code></pre>
                    </div>
                </div>
                <div class="mt-3 rounded-lg border border-accent/20 bg-accent/5 p-3">
                    <p class="text-xs text-accent">💡 <code class="rounded bg-accent/10 px-1 py-0.5 text-[10px]">clamp(min, preferred, max)</code> — The <em>preferred</em> value uses viewport units (<code class="rounded bg-accent/10 px-1 py-0.5 text-[10px]">vw</code>) to scale fluidly, while <em>min</em> and <em>max</em> prevent it from going too small or too large.</p>
                </div>
            </div>
        </section>

        {{-- ===== RESPONSIVE TABLES ===== --}}
        <section id="table" class="mb-14 demo-section">
            <div class="flex items-center gap-2 mb-2">
                <span class="rounded-selector bg-primary/10 px-2 py-0.5 text-[10px] font-medium text-primary">#8</span>
                <h2 class="text-xl font-bold">📋 Responsive Tables</h2>
            </div>
            <p class="text-sm text-base-content/50 mb-3">Mobile: horizontal scroll. Desktop: full table. The <code class="rounded bg-base-200 px-1.5 py-0.5 text-xs">overflow-x: auto</code> approach works for all screen sizes.</p>
            <div class="r-table-wrap rounded-xl border border-base-200 bg-base-100 p-5 shadow-sm">
                <table class="w-full text-[10px]">
                    <thead><tr class="bg-base-200/70 text-left text-base-content/50"><th class="px-3 py-2 font-medium whitespace-nowrap">Name</th><th class="px-3 py-2 font-medium whitespace-nowrap">Role</th><th class="px-3 py-2 font-medium whitespace-nowrap">Department</th><th class="px-3 py-2 font-medium whitespace-nowrap">Status</th><th class="px-3 py-2 font-medium whitespace-nowrap">Email</th></tr></thead>
                    <tbody>
                        <tr class="border-t border-base-200"><td class="px-3 py-2 font-medium whitespace-nowrap">Sarah Chen</td><td class="px-3 py-2 text-base-content/50 whitespace-nowrap">Cardiologist</td><td class="px-3 py-2 whitespace-nowrap">Cardiology</td><td class="px-3 py-2"><span class="rounded-selector bg-success/10 px-2 py-0.5 text-success">Active</span></td><td class="px-3 py-2 text-base-content/40 whitespace-nowrap">sarah@hospital.com</td></tr>
                        <tr class="border-t border-base-200"><td class="px-3 py-2 font-medium whitespace-nowrap">Bob Johnson</td><td class="px-3 py-2 text-base-content/50 whitespace-nowrap">Neurologist</td><td class="px-3 py-2 whitespace-nowrap">Neurology</td><td class="px-3 py-2"><span class="rounded-selector bg-warning/10 px-2 py-0.5 text-warning">On Leave</span></td><td class="px-3 py-2 text-base-content/40 whitespace-nowrap">bob@hospital.com</td></tr>
                        <tr class="border-t border-base-200"><td class="px-3 py-2 font-medium whitespace-nowrap">Carol Davis</td><td class="px-3 py-2 text-base-content/50 whitespace-nowrap">Pediatrician</td><td class="px-3 py-2 whitespace-nowrap">Pediatrics</td><td class="px-3 py-2"><span class="rounded-selector bg-success/10 px-2 py-0.5 text-success">Active</span></td><td class="px-3 py-2 text-base-content/40 whitespace-nowrap">carol@hospital.com</td></tr>
                    </tbody>
                </table>
            </div>
        </section>

        {{-- ===== RESPONSIVE CARDS ===== --}}
        <section id="card" class="mb-14 demo-section">
            <div class="flex items-center gap-2 mb-2">
                <span class="rounded-selector bg-primary/10 px-2 py-0.5 text-[10px] font-medium text-primary">#9</span>
                <h2 class="text-xl font-bold">🃏 Responsive Card Grid</h2>
            </div>
            <p class="text-sm text-base-content/50 mb-3">Mobile: 1 card per row → sm: 2 cards → lg: 3 cards → xl: 4 cards. The <code class="rounded bg-base-200 px-1.5 py-0.5 text-xs">r-card-grid</code> utility handles all breakpoints.</p>
            <div class="rounded-xl border border-base-200 bg-base-100 p-5 shadow-sm">
                <div class="flex items-center justify-between mb-3">
                    <span class="text-xs font-semibold"><code class="rounded bg-base-200 px-1.5 py-0.5">r-card-grid</code></span>
                    <span class="bp-label bg-primary/10 text-primary">← Resize →</span>
                </div>
                <div class="r-card-grid resize-demo p-2 rounded-lg bg-base-200/30">
                    <div class="rounded-xl border border-base-200 bg-base-100 p-4 text-center"><div class="h-8 w-8 rounded bg-primary/10 mx-auto"></div><h4 class="text-xs font-semibold mt-2">Card One</h4><p class="text-[9px] text-base-content/40">Description</p></div>
                    <div class="rounded-xl border border-base-200 bg-base-100 p-4 text-center"><div class="h-8 w-8 rounded bg-secondary/10 mx-auto"></div><h4 class="text-xs font-semibold mt-2">Card Two</h4><p class="text-[9px] text-base-content/40">Description</p></div>
                    <div class="rounded-xl border border-base-200 bg-base-100 p-4 text-center"><div class="h-8 w-8 rounded bg-accent/10 mx-auto"></div><h4 class="text-xs font-semibold mt-2">Card Three</h4><p class="text-[9px] text-base-content/40">Description</p></div>
                    <div class="rounded-xl border border-base-200 bg-base-100 p-4 text-center"><div class="h-8 w-8 rounded bg-success/10 mx-auto"></div><h4 class="text-xs font-semibold mt-2">Card Four</h4><p class="text-[9px] text-base-content/40">Description</p></div>
                </div>
            </div>
        </section>

        {{-- ===== RESPONSIVE FORMS ===== --}}
        <section id="form" class="mb-14 demo-section">
            <div class="flex items-center gap-2 mb-2">
                <span class="rounded-selector bg-primary/10 px-2 py-0.5 text-[10px] font-medium text-primary">#10</span>
                <h2 class="text-xl font-bold">📝 Responsive Forms</h2>
            </div>
            <p class="text-sm text-base-content/50 mb-3">Mobile: stacked labels + full-width inputs. Desktop: inline fields in a row.</p>
            <div class="rounded-xl border border-base-200 bg-base-100 p-5 shadow-sm">
                <div class="space-y-4">
                    {{-- Vertical (mobile) --}}
                    <div>
                        <span class="text-[10px] font-medium text-base-content/50">Mobile: Stacked</span>
                        <div class="mt-1 space-y-2">
                            <div><label class="block text-[9px] font-medium text-base-content/60 mb-0.5">Name</label><div class="rounded-field border border-base-300 bg-base-100 h-8 w-full"></div></div>
                            <div><label class="block text-[9px] font-medium text-base-content/60 mb-0.5">Email</label><div class="rounded-field border border-base-300 bg-base-100 h-8 w-full"></div></div>
                        </div>
                    </div>
                    {{-- Inline (desktop) --}}
                    <div class="pt-3 border-t border-base-200">
                        <span class="text-[10px] font-medium text-base-content/50">Desktop: Inline <code class="rounded bg-base-200 px-1 py-0.5 text-[8px]">sm:flex sm:gap-3 sm:items-end</code></span>
                        <div class="mt-1 flex flex-col gap-2 sm:flex-row sm:items-end">
                            <div class="flex-1"><label class="block text-[9px] font-medium text-base-content/60 mb-0.5">Search</label><div class="rounded-field border border-base-300 bg-base-100 h-8"></div></div>
                            <div class="flex-1"><label class="block text-[9px] font-medium text-base-content/60 mb-0.5">Category</label><div class="rounded-field border border-base-300 bg-base-100 h-8"></div></div>
                            <div class="rounded-field bg-primary px-4 py-2 text-[10px] text-primary-content text-center h-8 flex items-center">Search</div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        {{-- ===== HIDE / SHOW ===== --}}
        <section id="hide-show" class="mb-14 demo-section">
            <div class="flex items-center gap-2 mb-2">
                <span class="rounded-selector bg-primary/10 px-2 py-0.5 text-[10px] font-medium text-primary">#11</span>
                <span class="inline-flex items-center gap-1 rounded-selector bg-success/10 px-2 py-0.5 text-[9px] font-medium text-success">Essential</span>
                <h2 class="text-xl font-bold">👁 Hide / Show Responsively</h2>
            </div>
            <p class="text-sm text-base-content/50 mb-3">Show or hide elements at specific breakpoints. The most practical responsive pattern.</p>
            <div class="grid gap-3 sm:grid-cols-3">
                <div class="rounded-xl border border-base-200 bg-base-100 p-4 shadow-sm">
                    <span class="text-xs font-semibold">Hidden on mobile</span>
                    <div class="mt-2 flex gap-1.5">
                        <span class="rounded-field bg-base-200 px-2 py-1 text-[10px] hidden sm:inline">sm:inline</span>
                        <span class="rounded-field bg-base-200 px-2 py-1 text-[10px] hidden md:inline">md:inline</span>
                        <span class="rounded-field bg-base-200 px-2 py-1 text-[10px] hidden lg:inline">lg:inline</span>
                    </div>
                    <pre class="mt-2 text-[9px] text-base-content/40">class="hidden sm:inline"</pre>
                </div>
                <div class="rounded-xl border border-base-200 bg-base-100 p-4 shadow-sm">
                    <span class="text-xs font-semibold">Shown only on mobile</span>
                    <div class="mt-2">
                        <span class="rounded-field bg-base-200 px-2 py-1 text-[10px] sm:hidden">📱 Mobile only</span>
                    </div>
                    <pre class="mt-2 text-[9px] text-base-content/40">class="sm:hidden"</pre>
                </div>
                <div class="rounded-xl border border-base-200 bg-base-100 p-4 shadow-sm">
                    <span class="text-xs font-semibold">r-hide-mobile / r-show-mobile</span>
                    <div class="mt-2 rounded-lg bg-base-200/50 p-2 text-center">
                        <span class="r-hide-mobile text-xs text-primary">🖥 Desktop content</span>
                        <span class="r-show-mobile text-xs text-secondary">📱 Mobile content</span>
                    </div>
                    <pre class="mt-2 text-[9px] text-base-content/40">r-hide-mobile or r-show-mobile</pre>
                </div>
            </div>
        </section>

        {{-- ===== RESPONSIVE SPLIT ===== --}}
        <section id="split" class="mb-14 demo-section">
            <div class="flex items-center gap-2 mb-2">
                <span class="rounded-selector bg-primary/10 px-2 py-0.5 text-[10px] font-medium text-primary">#12</span>
                <h2 class="text-xl font-bold">↔️ Responsive Split Screen</h2>
            </div>
            <p class="text-sm text-base-content/50 mb-3">Mobile: stacked content + image. Desktop: side-by-side split. Use <code class="rounded bg-base-200 px-1.5 py-0.5 text-xs">r-split</code> utility.</p>
            <div class="r-split rounded-xl border border-base-200 shadow-sm overflow-hidden">
                <div class="bg-gradient-to-br from-primary/[0.08] to-transparent p-6 flex items-center justify-center">
                    <div class="text-center"><span class="text-xl">📝</span><h4 class="text-xs font-bold mt-1">Content</h4><p class="text-[9px] text-base-content/40 mt-0.5">Appears first on mobile</p></div>
                </div>
                <div class="bg-gradient-to-bl from-secondary/[0.08] to-transparent p-6 flex items-center justify-center">
                    <div class="text-center"><span class="text-xl">🖼</span><h4 class="text-xs font-bold mt-1">Visual</h4><p class="text-[9px] text-base-content/40 mt-0.5">Below on mobile</p></div>
                </div>
            </div>
        </section>

        {{-- ===== RESPONSIVE FOOTER ===== --}}
        <section id="footer" class="mb-14 demo-section">
            <div class="flex items-center gap-2 mb-2">
                <span class="rounded-selector bg-primary/10 px-2 py-0.5 text-[10px] font-medium text-primary">#13</span>
                <h2 class="text-xl font-bold">📄 Responsive Footer</h2>
            </div>
            <p class="text-sm text-base-content/50 mb-3">Mobile: single column centered → sm: 2 columns → lg: 4 columns. Use <code class="rounded bg-base-200 px-1.5 py-0.5 text-xs">r-footer</code> utility.</p>
            <div class="r-footer rounded-xl border border-base-200 bg-base-100 p-5 shadow-sm gap-4">
                <div><h4 class="text-xs font-semibold">Product</h4><div class="mt-1 space-y-0.5 text-[10px] text-base-content/40"><div>Features</div><div>Pricing</div><div>Docs</div></div></div>
                <div><h4 class="text-xs font-semibold">Company</h4><div class="mt-1 space-y-0.5 text-[10px] text-base-content/40"><div>About</div><div>Blog</div><div>Careers</div></div></div>
                <div><h4 class="text-xs font-semibold">Resources</h4><div class="mt-1 space-y-0.5 text-[10px] text-base-content/40"><div>Community</div><div>Support</div><div>Status</div></div></div>
                <div><h4 class="text-xs font-semibold">Legal</h4><div class="mt-1 space-y-0.5 text-[10px] text-base-content/40"><div>Privacy</div><div>Terms</div><div>Cookies</div></div></div>
            </div>
        </section>

        {{-- ===== BOTTOM NAV → SIDEBAR ===== --}}
        <section id="bottom-nav" class="mb-14 demo-section">
            <div class="flex items-center gap-2 mb-2">
                <span class="rounded-selector bg-primary/10 px-2 py-0.5 text-[10px] font-medium text-primary">#14</span>
                <h2 class="text-xl font-bold">📱 Bottom Nav → Sidebar</h2>
            </div>
            <p class="text-sm text-base-content/50 mb-3">Mobile: tab bar at the bottom (thumb-friendly). Desktop: side navigation. Used by Instagram, Twitter, and most mobile apps.</p>
            <div class="rounded-xl border border-base-200 bg-base-100 p-5 shadow-sm">
                <div class="r-bottom-nav rounded-lg relative" style="position: relative; border: none;">
                    <a href="#" class="flex flex-col items-center gap-0.5 text-primary"><svg class="h-4 w-4" fill="currentColor" viewBox="0 0 24 24"><path d="M10 20v-6h4v6h5v-8h3L12 3 2 12h3v8z"/></svg><span class="text-[8px]">Home</span></a>
                    <a href="#" class="flex flex-col items-center gap-0.5 text-base-content/40"><svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg><span class="text-[8px]">Search</span></a>
                    <a href="#" class="flex flex-col items-center gap-0.5 text-base-content/40"><svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg><span class="text-[8px]">Add</span></a>
                    <a href="#" class="flex flex-col items-center gap-0.5 text-base-content/40"><svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg><span class="text-[8px]">Profile</span></a>
                </div>
                <div class="mt-2 text-[10px] text-base-content/40">💡 <code class="rounded bg-base-200 px-1 py-0.5">r-bottom-nav</code> — Bottom on mobile, side on desktop. Resize to see it transform.</div>
            </div>
        </section>

        {{-- ===== RESPONSIVE MODAL ===== --}}
        <section id="modal" class="mb-14 demo-section">
            <div class="flex items-center gap-2 mb-2">
                <span class="rounded-selector bg-primary/10 px-2 py-0.5 text-[10px] font-medium text-primary">#15</span>
                <h2 class="text-xl font-bold">🪟 Responsive Modal</h2>
            </div>
            <p class="text-sm text-base-content/50 mb-3">Mobile: slides up from bottom (full-width). Desktop: centered floating card. The standard UX pattern.</p>
            <div class="rounded-xl border border-base-200 bg-base-100 p-5 shadow-sm">
                <div class="flex flex-col gap-2" x-data="{ modalOpen: false }">
                    <button @click="modalOpen = true" class="self-start rounded-field bg-primary px-4 py-2 text-xs font-medium text-primary-content hover:bg-primary/80 transition-colors">Open Modal Demo</button>
                    <div x-show="modalOpen" x-cloak class="fixed inset-0 z-50 flex items-end sm:items-center sm:justify-center" @keydown.escape.window="modalOpen = false">
                        <div class="absolute inset-0 bg-black/30" @click="modalOpen = false"></div>
                        <div class="relative bg-base-100 w-full sm:max-w-md rounded-t-2xl sm:rounded-2xl p-5 shadow-xl">
                            <div class="flex items-center justify-between mb-3"><span class="text-sm font-semibold">Modal Title</span><button @click="modalOpen = false" class="text-base-content/40 hover:text-base-content text-lg">✕</button></div>
                            <p class="text-xs text-base-content/50">This modal is full-width at bottom on mobile, centered on desktop. Try resizing!</p>
                            <button @click="modalOpen = false" class="mt-4 rounded-field bg-primary px-4 py-2 text-xs text-primary-content w-full sm:w-auto">Close</button>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        {{-- ===== RESPONSIVE CONTAINER ===== --}}
        <section id="container" class="mb-14 demo-section">
            <div class="flex items-center gap-2 mb-2">
                <span class="rounded-selector bg-primary/10 px-2 py-0.5 text-[10px] font-medium text-primary">#16</span>
                <h2 class="text-xl font-bold">📦 Responsive Container & Spacing</h2>
            </div>
            <p class="text-sm text-base-content/50 mb-3">The container pattern with responsive padding — fluid on all screen sizes.</p>
            <div class="rounded-xl border border-base-200 bg-base-100 p-5 shadow-sm">
                <div class="grid gap-4 sm:grid-cols-2">
                    <div class="space-y-2">
                        <span class="text-xs font-semibold">Container: <code class="rounded bg-base-200 px-1.5 py-0.5 text-[10px]">r-container</code></span>
                        <div class="r-container rounded-lg bg-primary/10 border border-primary/20 p-3 text-[10px] text-primary">
                            This container is full-width fluid on mobile, then capped at each breakpoint.
                        </div>
                        <pre class="text-[9px] text-base-content/40">class="r-container"</pre>
                    </div>
                    <div class="space-y-2">
                        <span class="text-xs font-semibold">Responsive Padding: <code class="rounded bg-base-200 px-1.5 py-0.5 text-[10px]">r-px r-py</code></span>
                        <div class="r-px r-py rounded-lg bg-secondary/10 border border-secondary/20 text-[10px] text-secondary">
                            Padding scales with viewport: <code class="rounded bg-secondary/10 px-1 py-0.5">clamp(0.75rem, 3vw, 2rem)</code>
                        </div>
                        <pre class="text-[9px] text-base-content/40">class="r-px r-py"</pre>
                    </div>
                </div>
            </div>
        </section>

        {{-- ===== RESPONSIVE IMAGES ===== --}}
        <section id="images" class="mb-14 demo-section">
            <div class="flex items-center gap-2 mb-2">
                <span class="rounded-selector bg-primary/10 px-2 py-0.5 text-[10px] font-medium text-primary">#17</span>
                <h2 class="text-xl font-bold">🖼 Responsive Images & Aspect Ratio</h2>
            </div>
            <p class="text-sm text-base-content/50 mb-3">Images that adapt to their container using aspect-ratio and object-fit.</p>
            <div class="grid gap-3 sm:grid-cols-3">
                <div class="rounded-xl border border-base-200 bg-base-100 p-4 shadow-sm">
                    <span class="text-xs font-semibold">Square</span>
                    <div class="mt-2 aspect-square rounded-lg bg-gradient-to-br from-primary/20 to-primary/5 flex items-center justify-center text-primary text-[10px]">1:1</div>
                    <pre class="mt-1 text-[9px] text-base-content/40">aspect-square</pre>
                </div>
                <div class="rounded-xl border border-base-200 bg-base-100 p-4 shadow-sm">
                    <span class="text-xs font-semibold">16:9 Video</span>
                    <div class="mt-2 aspect-video rounded-lg bg-gradient-to-br from-secondary/20 to-secondary/5 flex items-center justify-center text-secondary text-[10px]">16:9</div>
                    <pre class="mt-1 text-[9px] text-base-content/40">aspect-video</pre>
                </div>
                <div class="rounded-xl border border-base-200 bg-base-100 p-4 shadow-sm">
                    <span class="text-xs font-semibold">4:3 Photo</span>
                    <div class="mt-2" style="aspect-ratio: 4/3"><div class="w-full h-full rounded-lg bg-gradient-to-br from-accent/20 to-accent/5 flex items-center justify-center text-accent text-[10px]">4:3</div></div>
                    <pre class="mt-1 text-[9px] text-base-content/40">aspect-[4/3]</pre>
                </div>
            </div>
        </section>

        {{-- ===== TOUCH TARGETS ===== --}}
        <section id="touch" class="mb-14 demo-section">
            <div class="flex items-center gap-2 mb-2">
                <span class="rounded-selector bg-primary/10 px-2 py-0.5 text-[10px] font-medium text-primary">#18</span>
                <h2 class="text-xl font-bold">👆 Touch-Friendly Design Patterns</h2>
            </div>
            <p class="text-sm text-base-content/50 mb-3">Apple's Human Interface Guidelines recommend minimum <strong class="text-base-content">44×44pt</strong> touch targets. Use <code class="rounded bg-base-200 px-1.5 py-0.5 text-xs">touch-target</code> and <code class="rounded bg-base-200 px-1.5 py-0.5 text-xs">touch-gap</code> utilities.</p>
            <div class="rounded-xl border border-base-200 bg-base-100 p-5 shadow-sm">
                <div class="flex flex-wrap gap-2">
                    <button class="touch-target rounded-field bg-primary px-4 text-xs font-medium text-primary-content">Primary</button>
                    <button class="touch-target rounded-field bg-secondary px-4 text-xs font-medium text-secondary-content">Secondary</button>
                    <button class="touch-target rounded-field border border-base-300 px-4 text-xs font-medium">Outline</button>
                </div>
                <div class="mt-4 grid gap-2 sm:grid-cols-2 text-[10px]">
                    <div class="rounded-lg bg-base-200/50 p-3"><span class="font-medium">Safe Areas (Notch)</span><pre class="mt-1 text-[9px] text-base-content/50">class="safe-top safe-bottom"<br>/* env(safe-area-inset-*) */</pre></div>
                    <div class="rounded-lg bg-base-200/50 p-3"><span class="font-medium">Touch Gap</span><pre class="mt-1 text-[9px] text-base-content/50">class="touch-gap"<br>/* gap: 0.75rem minimum */</pre></div>
                </div>
            </div>
        </section>

        {{-- ===== CSS COLUMNS ===== --}}
        <section id="columns" class="mb-14 demo-section">
            <div class="flex items-center gap-2 mb-2">
                <span class="rounded-selector bg-primary/10 px-2 py-0.5 text-[10px] font-medium text-primary">#19</span>
                <h2 class="text-xl font-bold">📰 Responsive Multi-Column Text</h2>
            </div>
            <p class="text-sm text-base-content/50 mb-3">CSS columns that automatically reflow — 1 column on mobile, 2 on tablet, 3 on desktop.</p>
            <div class="r-columns rounded-xl border border-base-200 bg-base-100 p-5 shadow-sm text-[11px] text-base-content/60 leading-relaxed">
                <p>CSS Grid is a 2-dimensional layout system that revolutionized web design. Unlike flexbox which works in one dimension, grid can control both rows and columns simultaneously. This makes it ideal for page layouts, card grids, and complex interfaces where alignment in both directions matters.</p>
                <p>When combined with container queries, grid becomes even more powerful. Container queries allow components to respond to their parent element's size rather than the viewport. This means a card component can adapt its layout whether it's placed in a narrow sidebar or a wide main area.</p>
                <p>The key to mastering Grid is understanding track sizing. Use fr units for flexible tracks, minmax() for responsive minimums, and auto-fill/auto-fit for self-regulating grids that need no media queries.</p>
            </div>
            <div class="mt-2 text-[10px] text-base-content/40">💡 <code class="rounded bg-base-200 px-1 py-0.5">r-columns</code> — 1 col (base) → 2 col (md+) → 3 col (lg+)</div>
        </section>

        {{-- ===== CONTAINER QUERIES DEMO ===== --}}
        <section class="mb-14 demo-section">
            <div class="flex items-center gap-2 mb-2">
                <span class="rounded-selector bg-primary/10 px-2 py-0.5 text-[10px] font-medium text-primary">#20</span>
                <span class="inline-flex items-center gap-1 rounded-selector bg-info/10 px-2 py-0.5 text-[9px] font-medium text-info">🆕 Modern</span>
                <h2 class="text-xl font-bold">📐 Container Queries</h2>
            </div>
            <p class="text-sm text-base-content/50 mb-3">Container queries respond to the <strong class="text-base-content">parent's size</strong>, not the viewport. This demo card reflows based on its container width — <strong class="text-base-content">resize the card below</strong>.</p>
            <div class="cq-card rounded-xl border border-base-200 bg-base-100 p-5 shadow-sm">
                <div class="cq-card-content resize-demo p-3 rounded-lg bg-base-200/30">
                    <div class="rounded-lg bg-gradient-to-br from-primary/15 to-primary/5 aspect-square flex items-center justify-center text-2xl">🎯</div>
                    <div class="space-y-2">
                        <h4 class="text-xs font-bold">Container Query Card</h4>
                        <p class="text-[10px] text-base-content/50">When the container is wide enough (≥400px), this card switches from stacked to side-by-side layout — without any viewport media queries!</p>
                    </div>
                </div>
            </div>
        </section>

        {{-- ===== QUICK REFERENCE CHEATSHEET ===== --}}
        <section id="cheatsheet" class="mb-14 demo-section">
            <div class="rounded-xl border border-primary/20 bg-primary/[0.02] p-6">
                <span class="text-2xl">📋</span>
                <h2 class="mt-2 text-lg font-bold">Mobile-First CSS Cheatsheet</h2>
                <p class="text-sm text-base-content/50 mt-1">The 10 most important responsive patterns — copy-paste ready.</p>
                <div class="mt-4 overflow-x-auto">
                    <table class="w-full text-[10px]">
                        <thead><tr class="text-left text-base-content/40"><th class="px-3 py-1.5 font-medium">Pattern</th><th class="px-3 py-1.5 font-medium">CSS / Tailwind</th><th class="px-3 py-1.5 font-medium">Behavior</th></tr></thead>
                        <tbody class="text-base-content/60">
                            <tr class="border-t border-base-200"><td class="px-3 py-1.5 font-medium text-base-content">Stack → Row</td><td class="px-3 py-1.5"><code class="rounded bg-base-200 px-1 py-0.5">flex flex-col sm:flex-row</code></td><td>Vertical → Horizontal</td></tr>
                            <tr class="border-t border-base-200"><td class="px-3 py-1.5 font-medium text-base-content">Responsive Grid</td><td class="px-3 py-1.5"><code class="rounded bg-base-200 px-1 py-0.5">grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4</code></td><td>1 → 2 → 4 columns</td></tr>
                            <tr class="border-t border-base-200"><td class="px-3 py-1.5 font-medium text-base-content">Auto-Fit Grid</td><td class="px-3 py-1.5"><code class="rounded bg-base-200 px-1 py-0.5">grid-cols-[repeat(auto-fill,minmax(16rem,1fr))]</code></td><td>Auto-wrap, no media queries</td></tr>
                            <tr class="border-t border-base-200"><td class="px-3 py-1.5 font-medium text-base-content">Hide Mobile</td><td class="px-3 py-1.5"><code class="rounded bg-base-200 px-1 py-0.5">hidden sm:block</code></td><td>Hidden → Visible</td></tr>
                            <tr class="border-t border-base-200"><td class="px-3 py-1.5 font-medium text-base-content">Show Only Mobile</td><td class="px-3 py-1.5"><code class="rounded bg-base-200 px-1 py-0.5">sm:hidden</code></td><td>Visible → Hidden</td></tr>
                            <tr class="border-t border-base-200"><td class="px-3 py-1.5 font-medium text-base-content">Responsive Padding</td><td class="px-3 py-1.5"><code class="rounded bg-base-200 px-1 py-0.5">px-4 sm:px-6 lg:px-8</code></td><td>Scales with screen</td></tr>
                            <tr class="border-t border-base-200"><td class="px-3 py-1.5 font-medium text-base-content">Fluid Font</td><td class="px-3 py-1.5"><code class="rounded bg-base-200 px-1 py-0.5">text-[clamp(1rem,3vw,2rem)]</code></td><td>Scales smoothly</td></tr>
                            <tr class="border-t border-base-200"><td class="px-3 py-1.5 font-medium text-base-content">Sticky Footer</td><td class="px-3 py-1.5"><code class="rounded bg-base-200 px-1 py-0.5">grid-rows-[auto_1fr_auto] min-h-dvh</code></td><td>Footer stays at bottom</td></tr>
                            <tr class="border-t border-base-200"><td class="px-3 py-1.5 font-medium text-base-content">Responsive Split</td><td class="px-3 py-1.5"><code class="rounded bg-base-200 px-1 py-0.5">grid grid-cols-1 md:grid-cols-2</code></td><td>Stacked → Side by side</td></tr>
                            <tr class="border-t border-base-200"><td class="px-3 py-1.5 font-medium text-base-content">Touch Target</td><td class="px-3 py-1.5"><code class="rounded bg-base-200 px-1 py-0.5">min-h-[44px] min-w-[44px]</code></td><td>Minimum 44×44px</td></tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </section>

        {{-- CTA --}}
        <div class="rounded-xl border border-base-200 bg-base-100 p-8 text-center shadow-sm">
            <span class="text-3xl">📱</span>
            <h3 class="mt-3 text-lg font-bold">Apply These Patterns to Your Layouts</h3>
            <p class="mt-1 text-sm text-base-content/50 max-w-lg mx-auto">All 30 layout components already include mobile-first responsive behavior. Combine them with these responsive utilities for complete control.</p>
            <div class="mt-5 flex flex-wrap justify-center gap-3">
                <a href="/layout-components" class="rounded-field bg-primary px-5 py-2.5 text-xs font-medium text-primary-content hover:bg-primary/80 transition-all">Browse Layout Components →</a>
                <a href="/guide" class="rounded-field border border-base-300 px-5 py-2.5 text-xs font-medium text-base-content/70 hover:bg-base-200 transition-all">CSS Architecture Guide</a>
            </div>
        </div>

    </div>
</body>
</html>
