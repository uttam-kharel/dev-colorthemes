<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script>
        (function(){
            var s = localStorage.getItem('theme');
            if (s === 'dark' || (!s && window.matchMedia('(prefers-color-scheme: dark)').matches))
                document.documentElement.classList.add('dark');
        })();
    </script>
    <title>Usage Guide — Skeletons, Components & Real-World Patterns</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @include('partials.font-preload')
    <style>
        .demo-card { transition: all 0.2s cubic-bezier(0.34, 1.56, 0.64, 1); }
        .demo-card:hover { transform: translateY(-2px); box-shadow: 0 8px 24px rgba(0,0,0,0.08); }
        .pattern-card { transition: all 0.2s ease; }
        .pattern-card:hover { border-color: var(--color-primary); }
        .live-demo-transition { transition: all 0.3s ease; }
        .shimmer-demo { background-size: 200% 100%; animation: shimmer-demo 2s infinite; }
        @keyframes shimmer-demo {
            0% { background-position: 200% 0; }
            100% { background-position: -200% 0; }
        }
        @keyframes skeleton-pulse {
            0%, 100% { opacity: 1; }
            50% { opacity: 0.4; }
        }
        .skeleton-anim { animation: skeleton-pulse 1.5s ease-in-out infinite; }
        .loading-overlay { transition: opacity 0.3s ease; }
        .loading-overlay.loaded { opacity: 0; pointer-events: none; }
        .scroll-sm::-webkit-scrollbar { width: 4px; height: 4px; }
        .scroll-sm::-webkit-scrollbar-track { background: transparent; }
        .scroll-sm::-webkit-scrollbar-thumb { background: var(--color-base-300); border-radius: 999px; }
    </style>
</head>
<body class="bg-base-100 text-base-content font-sans scroll-sm">

    {{-- HEADER --}}
    <header class="sticky top-0 z-50 border-b border-base-200/80 bg-base-100/80 backdrop-blur-lg">
        <div class="mx-auto flex max-w-7xl items-center justify-between px-4 py-2.5 sm:px-6">
            <div class="flex items-center gap-2.5">
                <a href="/" class="flex h-8 w-8 items-center justify-center rounded-field bg-gradient-to-br from-primary to-secondary text-xs font-bold text-white shadow-sm transition-transform hover:scale-105">L</a>
                <span class="text-sm font-semibold hidden sm:inline">Usage Guide</span>
                <span class="hidden rounded-selector bg-primary/10 px-2 py-0.5 text-[10px] font-medium text-primary sm:inline-block">v3.0</span>
            </div>
            <div class="flex items-center gap-2 sm:gap-3">
                <a href="/layouts" class="text-xs text-base-content/50 hover:text-base-content transition-colors">Layouts</a>
                <a href="/responsive-patterns" class="text-xs text-base-content/50 hover:text-base-content transition-colors">Responsive</a>
                <a href="/guide" class="text-xs text-base-content/50 hover:text-base-content transition-colors">CSS Guide</a>
                <a href="/components-demo" class="text-xs text-base-content/50 hover:text-base-content transition-colors">Components</a>
                <span class="text-base-content/20 hidden sm:inline">|</span>
                <button onclick="var d=document.documentElement;d.classList.toggle('dark');localStorage.setItem('theme',d.classList.contains('dark')?'dark':'light')"
                    class="flex h-8 w-8 items-center justify-center rounded-field text-base-content/40 hover:bg-base-200 hover:text-base-content transition-colors"
                    aria-label="Toggle dark mode">
                    <svg class="block dark:hidden h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"/></svg>
                    <svg class="hidden dark:block h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                </button>
            </div>
        </div>
    </header>

    {{-- HERO --}}
    <section class="relative overflow-hidden border-b border-base-200/80">
        <div class="absolute inset-0 bg-gradient-to-b from-primary/[0.03] to-transparent pointer-events-none"></div>
        <div class="mx-auto max-w-6xl px-4 py-16 sm:px-6 sm:py-20 text-center">
            <span class="inline-flex items-center gap-1.5 rounded-selector bg-primary/10 px-3 py-1 text-xs font-medium text-primary border border-primary/10">Practical Guide · 20+ Patterns</span>
            <h1 class="mt-6 text-4xl font-extrabold tracking-tight sm:text-5xl bg-gradient-to-r from-base-content via-primary to-secondary bg-clip-text text-transparent">
                How to Use Skeletons & All Components
            </h1>
            <p class="mx-auto mt-4 max-w-3xl text-base sm:text-lg text-base-content/50 leading-relaxed">
                A <strong class="text-base-content">hands-on, practical guide</strong> — from loading skeletons and loading states
                to composing real-world pages from <strong class="text-base-content">34+ reusable Blade components</strong>.
            </p>
            <div class="mt-6 flex flex-wrap justify-center gap-2 text-[9px]">
                <span class="rounded-selector bg-base-200 px-2 py-0.5 text-base-content/50">💀 Skeletons</span>
                <span class="rounded-selector bg-base-200 px-2 py-0.5 text-base-content/50">⏳ Loading States</span>
                <span class="rounded-selector bg-base-200 px-2 py-0.5 text-base-content/50">🧩 Composition</span>
                <span class="rounded-selector bg-base-200 px-2 py-0.5 text-base-content/50">📋 Dashboards</span>
                <span class="rounded-selector bg-base-200 px-2 py-0.5 text-base-content/50">🔗 Forms</span>
                <span class="rounded-selector bg-base-200 px-2 py-0.5 text-base-content/50">📊 Stats</span>
                <span class="rounded-selector bg-base-200 px-2 py-0.5 text-base-content/50">🃏 Cards</span>
                <span class="rounded-selector bg-base-200 px-2 py-0.5 text-base-content/50">📑 Tabs+Modals</span>
                <span class="rounded-selector bg-base-200 px-2 py-0.5 text-base-content/50">🎨 Theme</span>
            </div>
        </div>
    </section>

    {{-- LAYOUT --}}
    <div class="mx-auto max-w-6xl px-4 py-8 sm:px-6 sm:py-12 lg:grid lg:grid-cols-[16rem_1fr] lg:gap-10">

        {{-- SIDEBAR --}}
        <nav class="hidden lg:block">
            <div class="sticky top-20 space-y-1 text-sm max-h-[calc(100vh-8rem)] overflow-y-auto scroll-sm">
                <div class="text-[9px] font-semibold uppercase tracking-widest text-base-content/30 mb-2 px-3">Loading & Skeletons</div>
                <a href="#skeletons" class="block rounded-field px-3 py-1.5 text-base-content/60 transition-colors hover:bg-base-200 hover:text-base-content">💀 Skeleton Component</a>
                <a href="#skeleton-api" class="block rounded-field px-3 py-1.5 text-base-content/60 transition-colors hover:bg-base-200 hover:text-base-content">📖 Component API</a>
                <a href="#skeleton-variants" class="block rounded-field px-3 py-1.5 text-base-content/60 transition-colors hover:bg-base-200 hover:text-base-content">🎨 All Variants</a>
                <a href="#loading-states" class="block rounded-field px-3 py-1.5 text-base-content/60 transition-colors hover:bg-base-200 hover:text-base-content">⏳ Loading with Alpine</a>
                <a href="#real-demos" class="block rounded-field px-3 py-1.5 text-base-content/60 transition-colors hover:bg-base-200 hover:text-base-content">🔴 Live Loading Demos</a>

                <div class="text-[9px] font-semibold uppercase tracking-widest text-base-content/30 mb-2 mt-4 px-3">Component Composition</div>
                <a href="#composition" class="block rounded-field px-3 py-1.5 text-base-content/60 transition-colors hover:bg-base-200 hover:text-base-content">🧩 Why Compose?</a>
                <a href="#card-grids" class="block rounded-field px-3 py-1.5 text-base-content/60 transition-colors hover:bg-base-200 hover:text-base-content">🃏 Cards + Grid</a>
                <a href="#forms" class="block rounded-field px-3 py-1.5 text-base-content/60 transition-colors hover:bg-base-200 hover:text-base-content">📝 Forms + Modal + Select</a>
                <a href="#tabs-cards" class="block rounded-field px-3 py-1.5 text-base-content/60 transition-colors hover:bg-base-200 hover:text-base-content">📑 Tabs + Cards</a>
                <a href="#stats-progress" class="block rounded-field px-3 py-1.5 text-base-content/60 transition-colors hover:bg-base-200 hover:text-base-content">📊 Stats + Progress</a>
                <a href="#dropdown-menu" class="block rounded-field px-3 py-1.5 text-base-content/60 transition-colors hover:bg-base-200 hover:text-base-content">📋 Dropdown + Menu</a>

                <div class="text-[9px] font-semibold uppercase tracking-widest text-base-content/30 mb-2 mt-4 px-3">Real-World Pages</div>
                <a href="#page-dashboard" class="block rounded-field px-3 py-1.5 text-base-content/60 transition-colors hover:bg-base-200 hover:text-base-content">📊 Dashboard Page</a>
                <a href="#page-profile" class="block rounded-field px-3 py-1.5 text-base-content/60 transition-colors hover:bg-base-200 hover:text-base-content">👤 Profile Page</a>
                <a href="#page-settings" class="block rounded-field px-3 py-1.5 text-base-content/60 transition-colors hover:bg-base-200 hover:text-base-content">⚙️ Settings Page</a>
                <a href="#page-blog" class="block rounded-field px-3 py-1.5 text-base-content/60 transition-colors hover:bg-base-200 hover:text-base-content">📰 Blog Listing</a>

                <div class="mt-4 pt-4 border-t border-base-200 space-y-1">
                    <a href="/components-demo" class="block rounded-field px-3 py-1.5 text-primary font-medium hover:bg-primary/5">🎯 Browse All Components →</a>
                    <a href="/guide" class="block rounded-field px-3 py-1.5 text-base-content/60 hover:text-base-content">📖 CSS Architecture Guide →</a>
                </div>
            </div>
        </nav>

        {{-- MAIN CONTENT --}}
        <div class="min-w-0">

            {{-- ============================================================ --}}
            {{-- SECTION 1: SKELETONS DEEP DIVE --}}
            {{-- ============================================================ --}}

            <section id="skeletons" class="mb-14 scroll-mt-20">
                <h2 class="text-2xl font-bold">💀 Skeleton Loading — Complete Guide</h2>
                <p class="mt-2 text-sm text-base-content/60 leading-relaxed">
                    Skeleton screens are <strong class="text-base-content">placeholder UI</strong> that show while content loads.
                    They improve <strong class="text-base-content">perceived performance</strong> by up to 40% compared to spinning loaders
                    because users <em>see the layout forming</em> rather than waiting blindly.
                </p>

                <div class="mt-6 grid gap-4 sm:grid-cols-3">
                    <div class="rounded-box border border-base-200 bg-base-100 p-4 demo-card">
                        <span class="text-xl">⚡</span>
                        <h4 class="text-xs font-semibold mt-2">Perceived Speed</h4>
                        <p class="text-[11px] text-base-content/50 mt-1">Users feel pages load <strong>faster</strong> even when actual load time is the same.</p>
                    </div>
                    <div class="rounded-box border border-base-200 bg-base-100 p-4 demo-card">
                        <span class="text-xl">📉</span>
                        <h4 class="text-xs font-semibold mt-2">Reduces Bounce Rate</h4>
                        <p class="text-[11px] text-base-content/50 mt-1">Users are <strong>43% more likely</strong> to wait for content they can see forming.</p>
                    </div>
                    <div class="rounded-box border border-base-200 bg-base-100 p-4 demo-card">
                        <span class="text-xl">🔄</span>
                        <h4 class="text-xs font-semibold mt-2">Zero Layout Shift</h4>
                        <p class="text-[11px] text-base-content/50 mt-1">Skeletons match final layout dimensions — no CLS penalty.</p>
                    </div>
                </div>

                <div class="mt-4 rounded-lg border border-accent/20 bg-accent/5 p-4">
                    <p class="text-xs text-accent">💡 <strong>UX Insight:</strong> Replace spinners with skeleton screens wherever possible. Spinners say "wait" — skeletons say "something is coming, get ready."</p>
                </div>
            </section>

            {{-- COMPONENT API --}}
            <section id="skeleton-api" class="mb-14 scroll-mt-20">
                <h2 class="text-2xl font-bold">📖 <code class="rounded bg-base-200 px-2 py-0.5 text-xl">&lt;x-skeleton&gt;</code> Component API</h2>
                <p class="mt-2 text-sm text-base-content/60">Every prop, variant, and slot available on the skeleton component.</p>

                <div class="mt-6 rounded-box border border-base-300 bg-base-100 shadow-sm overflow-hidden">
                    <table class="w-full text-[11px]">
                        <thead>
                            <tr class="bg-base-200/70 text-left">
                                <th class="px-4 py-3 font-semibold text-base-content/60">Prop</th>
                                <th class="px-4 py-3 font-semibold text-base-content/60">Type</th>
                                <th class="px-4 py-3 font-semibold text-base-content/60">Default</th>
                                <th class="px-4 py-3 font-semibold text-base-content/60">Description</th>
                            </tr>
                        </thead>
                        <tbody class="text-base-content/70">
                            <tr class="border-t border-base-200"><td class="px-4 py-2.5 font-mono text-primary">variant</td><td class="px-4 py-2.5">string</td><td class="px-4 py-2.5 font-mono">'text'</td><td class="px-4 py-2.5">text, circle, card, avatar</td></tr>
                            <tr class="border-t border-base-200"><td class="px-4 py-2.5 font-mono text-primary">lines</td><td class="px-4 py-2.5">int</td><td class="px-4 py-2.5 font-mono">3</td><td class="px-4 py-2.5">Number of text lines (text variant only)</td></tr>
                            <tr class="border-t border-base-200"><td class="px-4 py-2.5 font-mono text-primary">width</td><td class="px-4 py-2.5">string</td><td class="px-4 py-2.5 font-mono">null</td><td class="px-4 py-2.5">Custom CSS width (e.g., '60%', '200px')</td></tr>
                            <tr class="border-t border-base-200"><td class="px-4 py-2.5 font-mono text-primary">height</td><td class="px-4 py-2.5">string</td><td class="px-4 py-2.5 font-mono">null</td><td class="px-4 py-2.5">Custom CSS height (e.g., '1rem', '3rem')</td></tr>
                            <tr class="border-t border-base-200"><td class="px-4 py-2.5 font-mono text-primary">class</td><td class="px-4 py-2.5">string</td><td class="px-4 py-2.5 font-mono">''</td><td class="px-4 py-2.5">Additional CSS classes</td></tr>
                            <tr class="border-t border-base-200"><td class="px-4 py-2.5 font-mono text-base-content/30">slot</td><td class="px-4 py-2.5">HTML</td><td class="px-4 py-2.5 font-mono">—</td><td class="px-4 py-2.5">Custom content inside skeleton container</td></tr>
                        </tbody>
                    </table>
                </div>

                {{-- Quick usage examples --}}
                <div class="mt-6 grid gap-4 sm:grid-cols-2">
                    <div class="rounded-box border border-base-200 bg-base-100 p-4">
                        <h4 class="text-xs font-semibold mb-2">Basic Usage</h4>
                        <pre class="overflow-x-auto text-[10px] leading-relaxed text-base-content/70"><code>{{-- Text skeleton --}}
&lt;x-skeleton variant="text" :lines="3" /&gt;

{{-- Card skeleton --}}
&lt;x-skeleton variant="card" /&gt;

{{-- Avatar skeleton --}}
&lt;x-skeleton variant="avatar" /&gt;</code></pre>
                    </div>
                    <div class="rounded-box border border-base-200 bg-base-100 p-4">
                        <h4 class="text-xs font-semibold mb-2">Custom Dimensions</h4>
                        <pre class="overflow-x-auto text-[10px] leading-relaxed text-base-content/70"><code>{{-- Circle with custom size --}}
&lt;x-skeleton variant="circle"
    width="4rem" height="4rem" /&gt;

{{-- Single text line at 60% width --}}
&lt;x-skeleton variant="text"
    :lines="1" width="60%" /&gt;

{{-- Card with custom height --}}
&lt;x-skeleton variant="card"
    height="16rem" /&gt;</code></pre>
                    </div>
                </div>
            </section>

            {{-- ALL VARIANTS --}}
            <section id="skeleton-variants" class="mb-14 scroll-mt-20">
                <h2 class="text-2xl font-bold">🎨 All Skeleton Variants — Live</h2>
                <p class="mt-2 text-sm text-base-content/60 mb-6">Every skeleton variant rendered live. Resize your browser to see them adapt.</p>

                <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
                    {{-- Text --}}
                    <div class="rounded-box border border-base-200 bg-base-100 p-5 shadow-sm pattern-card demo-card">
                        <span class="rounded-selector bg-primary/10 px-2 py-0.5 text-[9px] font-medium text-primary">text</span>
                        <h4 class="text-xs font-semibold mt-3 mb-3">Multi-line Text</h4>
                        <x-skeleton variant="text" :lines="4" />
                        <pre class="mt-4 overflow-x-auto text-[9px] leading-relaxed text-base-content/50">&lt;x-skeleton variant="text"
    :lines="4" /&gt;</pre>
                    </div>

                    {{-- Card --}}
                    <div class="rounded-box border border-base-200 bg-base-100 p-5 shadow-sm pattern-card demo-card">
                        <span class="rounded-selector bg-secondary/10 px-2 py-0.5 text-[9px] font-medium text-secondary">card</span>
                        <h4 class="text-xs font-semibold mt-3 mb-3">Card Placeholder</h4>
                        <x-skeleton variant="card" />
                        <div class="mt-3 space-y-2">
                            <x-skeleton variant="text" />
                            <x-skeleton variant="text" width="60%" />
                        </div>
                        <pre class="mt-4 overflow-x-auto text-[9px] leading-relaxed text-base-content/50">&lt;x-skeleton variant="card" /&gt;
&lt;x-skeleton variant="text" /&gt;
&lt;x-skeleton variant="text"
    width="60%" /&gt;</pre>
                    </div>

                    {{-- Avatar --}}
                    <div class="rounded-box border border-base-200 bg-base-100 p-5 shadow-sm pattern-card demo-card">
                        <span class="rounded-selector bg-accent/10 px-2 py-0.5 text-[9px] font-medium text-accent">avatar</span>
                        <h4 class="text-xs font-semibold mt-3 mb-3">Avatar + Text Row</h4>
                        <div class="flex items-center gap-3">
                            <x-skeleton variant="avatar" />
                            <div class="space-y-2 flex-1">
                                <x-skeleton variant="text" />
                                <x-skeleton variant="text" width="50%" />
                            </div>
                        </div>
                        <pre class="mt-4 overflow-x-auto text-[9px] leading-relaxed text-base-content/50">&lt;div class="flex gap-3"&gt;
  &lt;x-skeleton variant="avatar"/&gt;
  &lt;div class="flex-1 space-y-2"&gt;
    &lt;x-skeleton variant="text"/&gt;
    &lt;x-skeleton variant="text"
        width="50%"/&gt;
  &lt;/div&gt;
&lt;/div&gt;</pre>
                    </div>

                    {{-- Circle --}}
                    <div class="rounded-box border border-base-200 bg-base-100 p-5 shadow-sm pattern-card demo-card">
                        <span class="rounded-selector bg-neutral/10 px-2 py-0.5 text-[9px] font-medium text-neutral">circle</span>
                        <h4 class="text-xs font-semibold mt-3 mb-3">Circle / Icon Placeholder</h4>
                        <div class="flex items-center gap-3">
                            <x-skeleton variant="circle" width="3rem" height="3rem" />
                            <x-skeleton variant="circle" width="2rem" height="2rem" />
                            <x-skeleton variant="circle" width="1.5rem" height="1.5rem" />
                        </div>
                        <pre class="mt-4 overflow-x-auto text-[9px] leading-relaxed text-base-content/50">&lt;x-skeleton variant="circle"
    width="3rem" height="3rem"/&gt;</pre>
                    </div>
                </div>

                {{-- Composed skeleton pattern --}}
                <div class="mt-6 rounded-box border border-primary/20 bg-primary/[0.03] p-5 shadow-sm">
                    <span class="rounded-selector bg-primary/10 px-2 py-0.5 text-[9px] font-medium text-primary">💡 Pattern</span>
                    <h4 class="text-xs font-semibold mt-2">Full Blog Card Skeleton</h4>
                    <p class="text-[10px] text-base-content/50 mt-1">Combine variants to create realistic placeholder content:</p>
                    <div class="mt-4 rounded-box border border-base-200 bg-base-100 p-4 max-w-sm">
                        <x-skeleton variant="card" height="10rem" />
                        <div class="mt-4 space-y-2">
                            <x-skeleton variant="text" width="75%" />
                            <x-skeleton variant="text" :lines="2" />
                            <div class="flex gap-2 mt-3">
                                <x-skeleton variant="circle" width="1.5rem" height="1.5rem" />
                                <x-skeleton variant="text" width="30%" />
                            </div>
                        </div>
                    </div>
                    <pre class="mt-4 overflow-x-auto text-[9px] leading-relaxed text-base-content/50"><code>&lt;div class="rounded-box border p-4 max-w-sm"&gt;
    &lt;x-skeleton variant="card" height="10rem" /&gt;
    &lt;div class="mt-4 space-y-2"&gt;
        &lt;x-skeleton variant="text" width="75%" /&gt;
        &lt;x-skeleton variant="text" :lines="2" /&gt;
        &lt;div class="flex gap-2 mt-3"&gt;
            &lt;x-skeleton variant="circle"
                width="1.5rem" height="1.5rem" /&gt;
            &lt;x-skeleton variant="text" width="30%" /&gt;
        &lt;/div&gt;
    &lt;/div&gt;
&lt;/div&gt;</code></pre>
                </div>
            </section>

            {{-- LOADING WITH ALPINE --}}
            <section id="loading-states" class="mb-14 scroll-mt-20">
                <h2 class="text-2xl font-bold">⏳ Loading States with Alpine.js</h2>
                <p class="mt-2 text-sm text-base-content/60">The real power — toggle between skeleton and real content using Alpine's reactivity.</p>

                <div class="mt-6 grid gap-6 sm:grid-cols-2">
                    {{-- Pattern 1 --}}
                    <div class="rounded-box border border-base-200 bg-base-100 p-5 shadow-sm">
                        <h4 class="text-xs font-semibold mb-2">Pattern 1: x-if toggle</h4>
                        <p class="text-[10px] text-base-content/50 mb-3">Swap between skeleton and content:</p>
                        <pre class="overflow-x-auto text-[10px] leading-relaxed text-base-content/70"><code>&lt;div x-data="{ loaded: false }"
     x-init="setTimeout(() => loaded = true, 2000)"&gt;

    &lt;template x-if="!loaded"&gt;
        &lt;x-skeleton variant="card" /&gt;
    &lt;/template&gt;

    &lt;template x-if="loaded"&gt;
        &lt;div&gt;Real content here&lt;/div&gt;
    &lt;/template&gt;
&lt;/div&gt;</code></pre>
                    </div>

                    {{-- Pattern 2 --}}
                    <div class="rounded-box border border-base-200 bg-base-100 p-5 shadow-sm">
                        <h4 class="text-xs font-semibold mb-2">Pattern 2: x-show overlay</h4>
                        <p class="text-[10px] text-base-content/50 mb-3">Skeleton layer disappears when content loads:</p>
                        <pre class="overflow-x-auto text-[10px] leading-relaxed text-base-content/70"><code>&lt;div x-data="{ loaded: false }"&gt;
    &lt;div class="relative"&gt;
        &lt;!-- Real content always renders --&gt;
        &lt;div&gt;Content...&lt;/div&gt;

        &lt;!-- Skeleton overlay fades out --&gt;
        &lt;div x-show="!loaded"
             x-transition.opacity&gt;
            &lt;x-skeleton variant="card"/&gt;
        &lt;/div&gt;
    &lt;/div&gt;
&lt;/div&gt;</code></pre>
                    </div>

                    {{-- Pattern 3 --}}
                    <div class="rounded-box border border-base-200 bg-base-100 p-5 shadow-sm">
                        <h4 class="text-xs font-semibold mb-2">Pattern 3: Named loading states</h4>
                        <p class="text-[10px] text-base-content/50 mb-3">Multiple skeletons controlled independently:</p>
                        <pre class="overflow-x-auto text-[10px] leading-relaxed text-base-content/70"><code>&lt;div x-data="{
    loading: { profile: true, posts: true, stats: true }
}"&gt;
    &lt;template x-if="loading.profile"&gt;
        &lt;x-skeleton variant="avatar"/&gt;
    &lt;/template&gt;

    &lt;template x-if="loading.posts"&gt;
        &lt;x-skeleton variant="text"
            :lines="3"/&gt;
    &lt;/template&gt;
&lt;/div&gt;</code></pre>
                    </div>

                    {{-- Pattern 4 --}}
                    <div class="rounded-box border border-base-200 bg-base-100 p-5 shadow-sm">
                        <h4 class="text-xs font-semibold mb-2">Pattern 4: Fetch + skeleton</h4>
                        <p class="text-[10px] text-base-content/50 mb-3">Real data fetching with loading state:</p>
                        <pre class="overflow-x-auto text-[10px] leading-relaxed text-base-content/70"><code>&lt;div x-data="{ data: null, loading: true }"
     x-init="fetch('/api/data')
        .then(r => r.json())
        .then(d => { data = d; loading = false; })"&gt;

    &lt;template x-if="loading"&gt;
        &lt;x-skeleton variant="card"/&gt;
    &lt;/template&gt;

    &lt;template x-if="!loading"&gt;
        &lt;div x-text="data.title"&gt;&lt;/div&gt;
    &lt;/template&gt;
&lt;/div&gt;</code></pre>
                    </div>
                </div>

                <div class="mt-4 rounded-lg border border-accent/20 bg-accent/5 p-4">
                    <p class="text-xs text-accent">💡 <strong>Pro Tip:</strong> Use <code class="rounded bg-accent/10 px-1 py-0.5 text-[10px]">x-transition.opacity</code> on the skeleton wrapper for a smooth fade-out when content loads. This avoids the jarring "pop-in" effect.</p>
                </div>
            </section>

            {{-- LIVE LOADING DEMOS --}}
            <section id="real-demos" class="mb-14 scroll-mt-20">
                <h2 class="text-2xl font-bold">🔴 Live Loading Demos</h2>
                <p class="mt-2 text-sm text-base-content/60 mb-6">Real Alpine.js-driven loading states. Each demo loads after <strong>2 seconds</strong> — watch the skeletons transition into real content.</p>

                {{-- Demo 1: Profile Card --}}
                <div class="rounded-box border border-base-300 bg-base-100 p-5 shadow-sm mb-6 demo-card" x-data="{ loaded: false }" x-init="setTimeout(() => loaded = true, 2000)">
                    <div class="flex items-center justify-between mb-4">
                        <span class="rounded-selector bg-primary/10 px-2 py-0.5 text-[9px] font-medium text-primary">Demo #1</span>
                        <span class="text-[9px] text-base-content/30" x-text="loaded ? '✅ Loaded' : '⏳ Loading...'"></span>
                    </div>
                    <div class="relative">
                        {{-- Real content --}}
                        <div x-show="loaded" x-cloak x-transition.opacity.duration.300ms>
                            <div class="flex items-center gap-4">
                                <x-avatar initials="JD" size="lg" status="online" />
                                <div>
                                    <h4 class="text-sm font-semibold">Jane Doe</h4>
                                    <p class="text-xs text-base-content/50">Senior UI Engineer</p>
                                    <div class="flex gap-1.5 mt-1.5">
                                        <x-badge color="primary" size="xs">React</x-badge>
                                        <x-badge color="secondary" size="xs">Laravel</x-badge>
                                        <x-badge color="accent" size="xs">Tailwind</x-badge>
                                    </div>
                                </div>
                            </div>
                        </div>
                        {{-- Skeleton --}}
                        <div x-show="!loaded" x-transition.opacity.duration.300ms>
                            <div class="flex items-center gap-4">
                                <x-skeleton variant="avatar" />
                                <div class="flex-1 space-y-2">
                                    <x-skeleton variant="text" width="40%" />
                                    <x-skeleton variant="text" width="30%" />
                                    <div class="flex gap-2">
                                        <x-skeleton variant="text" width="4rem" />
                                        <x-skeleton variant="text" width="4rem" />
                                        <x-skeleton variant="text" width="4rem" />
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <pre class="mt-4 overflow-x-auto text-[9px] leading-relaxed text-base-content/40 border-t border-base-200 pt-3"><code>&lt;div x-data="{ loaded: false }" x-init="setTimeout(() => loaded = true, 2000)"&gt;
    &lt;div x-show="loaded" x-cloak x-transition.opacity&gt;
        &lt;x-avatar initials="JD" size="lg" /&gt;
        ...
    &lt;/div&gt;
    &lt;div x-show="!loaded"&gt;
        &lt;x-skeleton variant="avatar" /&gt;
        &lt;x-skeleton variant="text" /&gt;
    &lt;/div&gt;
&lt;/div&gt;</code></pre>
                </div>

                {{-- Demo 2: Dashboard Stats --}}
                <div class="rounded-box border border-base-300 bg-base-100 p-5 shadow-sm mb-6 demo-card"
                     x-data="{ loaded: false }" x-init="setTimeout(() => loaded = true, 2000)">
                    <div class="flex items-center justify-between mb-4">
                        <span class="rounded-selector bg-secondary/10 px-2 py-0.5 text-[9px] font-medium text-secondary">Demo #2</span>
                        <span class="text-[9px] text-base-content/30" x-text="loaded ? '✅ Loaded' : '⏳ Loading...'"></span>
                    </div>
                    <div x-show="loaded" x-cloak x-transition.opacity.duration.300ms>
                        <div class="grid gap-4 sm:grid-cols-4">
                            <x-stat title="Users" value="2,847" icon="👥" color="primary" trend="12%" :trend-up="true" />
                            <x-stat title="Revenue" value="$48K" icon="💰" color="success" trend="7%" :trend-up="true" />
                            <x-stat title="Orders" value="1,203" icon="📦" color="info" trend="3%" :trend-up="true" />
                            <x-stat title="Bounce" value="23%" icon="⚠️" color="error" trend="2%" :trend-up="false" />
                        </div>
                    </div>
                    <div x-show="!loaded">
                        <div class="grid gap-4 sm:grid-cols-4">
                            <div class="rounded-box border border-base-200 p-4"><x-skeleton variant="text" /><x-skeleton variant="text" width="50%" class="mt-2" /><x-skeleton variant="text" width="30%" class="mt-1" /></div>
                            <div class="rounded-box border border-base-200 p-4"><x-skeleton variant="text" /><x-skeleton variant="text" width="50%" class="mt-2" /><x-skeleton variant="text" width="30%" class="mt-1" /></div>
                            <div class="rounded-box border border-base-200 p-4"><x-skeleton variant="text" /><x-skeleton variant="text" width="50%" class="mt-2" /><x-skeleton variant="text" width="30%" class="mt-1" /></div>
                            <div class="rounded-box border border-base-200 p-4"><x-skeleton variant="text" /><x-skeleton variant="text" width="50%" class="mt-2" /><x-skeleton variant="text" width="30%" class="mt-1" /></div>
                        </div>
                    </div>
                </div>

                {{-- Demo 3: Comments Feed --}}
                <div class="rounded-box border border-base-300 bg-base-100 p-5 shadow-sm mb-6 demo-card"
                     x-data="{ loaded: false }" x-init="setTimeout(() => loaded = true, 2000)">
                    <div class="flex items-center justify-between mb-4">
                        <span class="rounded-selector bg-accent/10 px-2 py-0.5 text-[9px] font-medium text-accent">Demo #3</span>
                        <span class="text-[9px] text-base-content/30" x-text="loaded ? '✅ Loaded' : '⏳ Loading...'"></span>
                    </div>
                    <div x-show="loaded" x-cloak x-transition.opacity.duration.300ms>
                        <div class="space-y-4">
                            <x-chat position="start" avatar="AL" name="Alice" time="2 min ago" message="Great work on the dashboard! The loading skeletons look smooth." />
                            <x-chat position="end" avatar="ME" name="Me" time="1 min ago" message="Thanks! I used Alpine x-transition for the fade effect." />
                            <x-chat position="start" avatar="BO" name="Bob" time="Just now" message="Can you share the skeleton component code?" />
                        </div>
                    </div>
                    <div x-show="!loaded">
                        <div class="space-y-4">
                            <div class="flex gap-3 items-start"><x-skeleton variant="avatar" /><div class="flex-1 space-y-2"><x-skeleton variant="text" width="30%" /><x-skeleton variant="text" :lines="2" /></div></div>
                            <div class="flex gap-3 items-start justify-end"><x-skeleton variant="avatar" /><div class="flex-1 space-y-2"><x-skeleton variant="text" width="50%" /><x-skeleton variant="text" /></div></div>
                            <div class="flex gap-3 items-start"><x-skeleton variant="avatar" /><div class="flex-1 space-y-2"><x-skeleton variant="text" width="40%" /><x-skeleton variant="text" :lines="2" /></div></div>
                        </div>
                    </div>
                </div>
            </section>

            {{-- ============================================================ --}}
            {{-- SECTION 2: COMPONENT COMPOSITION --}}
            {{-- ============================================================ --}}

            <section id="composition" class="mb-14 scroll-mt-20 border-t border-base-200 pt-10">
                <h2 class="text-2xl font-bold">🧩 Why Compose Components?</h2>
                <p class="mt-2 text-sm text-base-content/60 leading-relaxed">
                    The real power of a component library isn't individual components — it's how they <strong class="text-base-content">combine</strong>.
                    A card inside a grid. A form inside a modal. A badge on a stat. Tabs containing cards.
                    This section shows <strong class="text-base-content">proven composition patterns</strong> you can copy-paste.
                </p>

                <div class="mt-6 grid gap-4 sm:grid-cols-3">
                    <div class="rounded-box border border-base-200 bg-base-100 p-4 demo-card">
                        <span class="flex h-10 w-10 items-center justify-center rounded-field bg-primary/10 text-lg">📐</span>
                        <h4 class="text-xs font-semibold mt-2">Pattern Library</h4>
                        <p class="text-[10px] text-base-content/50 mt-1">Reusable composition patterns you can use in any page.</p>
                    </div>
                    <div class="rounded-box border border-base-200 bg-base-100 p-4 demo-card">
                        <span class="flex h-10 w-10 items-center justify-center rounded-field bg-secondary/10 text-lg">📋</span>
                        <h4 class="text-xs font-semibold mt-2">Copy-Paste Ready</h4>
                        <p class="text-[10px] text-base-content/50 mt-1">Every example shows the full code — just copy and adapt.</p>
                    </div>
                    <div class="rounded-box border border-base-200 bg-base-100 p-4 demo-card">
                        <span class="flex h-10 w-10 items-center justify-center rounded-field bg-accent/10 text-lg">🎯</span>
                        <h4 class="text-xs font-semibold mt-2">Real-World Ready</h4>
                        <p class="text-[10px] text-base-content/50 mt-1">These patterns power the dashboard, profile, and settings pages.</p>
                    </div>
                </div>
            </section>

            {{-- COMPOSITION: Cards + Grid --}}
            <section id="card-grids" class="mb-14 scroll-mt-20">
                <h2 class="text-xl font-bold">🃏 Pattern: Card Grid</h2>
                <p class="mt-1 text-xs text-base-content/50 mb-4">Cards inside a responsive grid — the most common layout pattern.</p>

                <div class="rounded-box border border-base-200 bg-base-100 p-5 shadow-sm">
                    <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
                        <x-card title="Getting Started" description="Quick start guide for new users. Covers setup and first steps." badge="New" badge-color="primary" icon="🚀" />
                        <x-card title="Documentation" description="Full API reference and usage examples for all components." badge="Docs" badge-color="info" icon="📄" />
                        <x-card title="Tutorials" description="Video and text tutorials for building real applications." badge="10+" badge-color="accent" icon="🎓" />
                    </div>
                </div>
                <pre class="mt-3 overflow-x-auto text-[10px] leading-relaxed text-base-content/50 rounded-box border border-base-200 bg-base-100 p-3"><code>&lt;div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3"&gt;
    &lt;x-card title="Getting Started" description="..."
        badge="New" badge-color="primary" icon="🚀" /&gt;
    &lt;x-card title="Documentation" description="..."
        badge="Docs" badge-color="info" icon="📄" /&gt;
    &lt;x-card title="Tutorials" description="..."
        badge="10+" badge-color="accent" icon="🎓" /&gt;
&lt;/div&gt;</code></pre>

                <div class="mt-6 rounded-box border border-base-200 bg-base-100 p-5 shadow-sm">
                    <h4 class="text-xs font-semibold mb-3">Alternative: Card Grid with Image</h4>
                    <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
                        <x-card variant="compact" title="Card 1" image="https://picsum.photos/seed/a/400/250" badge="Photo" badge-color="primary" />
                        <x-card variant="compact" title="Card 2" image="https://picsum.photos/seed/b/400/250" badge="Photo" badge-color="secondary" />
                        <x-card variant="compact" title="Card 3" image="https://picsum.photos/seed/c/400/250" badge="Photo" badge-color="accent" />
                        <x-card variant="compact" title="Card 4" image="https://picsum.photos/seed/d/400/250" badge="Photo" badge-color="info" />
                    </div>
                </div>
            </section>

            {{-- COMPOSITION: Forms + Modal --}}
            <section id="forms" class="mb-14 scroll-mt-20">
                <h2 class="text-xl font-bold">📝 Pattern: Forms Inside Modals</h2>
                <p class="mt-1 text-xs text-base-content/50 mb-4">Forms inside modals — input, select, button, all composed together.</p>

                <div class="rounded-box border border-base-200 bg-base-100 p-5 shadow-sm">
                    <div class="flex flex-wrap gap-3 items-center">
                        <x-modal size="lg" title="New Patient Registration">
                            @slot('trigger')
                                <x-button variant="primary">➕ New Patient</x-button>
                            @endslot
                            <div class="space-y-4">
                                <div class="grid gap-4 sm:grid-cols-2">
                                    <x-input name="first_name" label="First Name" placeholder="John" />
                                    <x-input name="last_name" label="Last Name" placeholder="Doe" />
                                </div>
                                <div class="grid gap-4 sm:grid-cols-2">
                                    <x-input name="email" type="email" label="Email" placeholder="john@example.com" icon="📧" />
                                    <x-input name="phone" type="tel" label="Phone" placeholder="+1 (555) 000-0000" icon="📞" />
                                </div>
                                <x-select name="department" label="Department" placeholder="Select..." :options="['cardio' => 'Cardiology', 'neuro' => 'Neurology', 'peds' => 'Pediatrics']" />
                                <x-input name="notes" type="textarea" label="Notes" placeholder="Any additional information..." :rows="3" />
                                <x-input name="agree" type="checkbox" label="I confirm the information is accurate" />
                            </div>
                            @slot('footer')
                                <x-button variant="ghost" size="sm" @click="open = false">Cancel</x-button>
                                <x-button size="sm" variant="primary" @click="open = false">Save Patient</x-button>
                            @endslot
                        </x-modal>

                        <x-modal size="sm" title="Quick Action">
                            @slot('trigger')
                                <x-button variant="outline">✏️ Quick Edit</x-button>
                            @endslot
                            <div class="space-y-3">
                                <x-input name="name" label="Name" placeholder="Enter name" />
                                <x-select name="status" label="Status" :options="['active' => 'Active', 'inactive' => 'Inactive']" />
                            </div>
                            @slot('footer')
                                <x-button variant="ghost" size="sm" @click="open = false">Cancel</x-button>
                                <x-button size="sm" @click="open = false">Save</x-button>
                            @endslot
                        </x-modal>
                    </div>
                </div>
                <pre class="mt-3 overflow-x-auto text-[10px] leading-relaxed text-base-content/50 rounded-box border border-base-200 bg-base-100 p-3"><code>&lt;x-modal size="lg" title="New Patient Registration"&gt;
    @slot('trigger')
        &lt;x-button variant="primary"&gt;➕ New Patient&lt;/x-button&gt;
    @endslot
    &lt;div class="space-y-4"&gt;
        &lt;div class="grid gap-4 sm:grid-cols-2"&gt;
            &lt;x-input name="first_name" label="First Name" /&gt;
            &lt;x-input name="last_name" label="Last Name" /&gt;
        &lt;/div&gt;
        &lt;x-select name="department" label="Department"
            :options="['cardio'=>'Cardiology','neuro'=>'Neurology']" /&gt;
        &lt;x-input name="notes" type="textarea" label="Notes" /&gt;
    &lt;/div&gt;
    @slot('footer')
        &lt;x-button variant="ghost" @click="open = false"&gt;Cancel&lt;/x-button&gt;
        &lt;x-button @click="open = false"&gt;Save&lt;/x-button&gt;
    @endslot
&lt;/x-modal&gt;</code></pre>
            </section>

            {{-- COMPOSITION: Tabs + Cards --}}
            <section id="tabs-cards" class="mb-14 scroll-mt-20">
                <h2 class="text-xl font-bold">📑 Pattern: Tabs Containing Cards</h2>
                <p class="mt-1 text-xs text-base-content/50 mb-4">Tabs organize content — each tab panel contains cards, stats, or any other component.</p>

                <div class="rounded-box border border-base-200 bg-base-100 p-5 shadow-sm">
                    @php
                        $tabContentCards = [
                            ['id' => 'overview', 'label' => ' 📊 Overview', 'content' => '
                                <div class="grid gap-4 sm:grid-cols-3 mt-3">
                                    <div class="rounded-box border border-base-200 p-4"><div class="text-xs font-semibold">Total Users</div><div class="text-2xl font-bold mt-1">2,847</div><div class="text-[10px] text-success mt-1">↑ 12% this month</div></div>
                                    <div class="rounded-box border border-base-200 p-4"><div class="text-xs font-semibold">Revenue</div><div class="text-2xl font-bold mt-1">$48K</div><div class="text-[10px] text-success mt-1">↑ 7.2% this month</div></div>
                                    <div class="rounded-box border border-base-200 p-4"><div class="text-xs font-semibold">Active Today</div><div class="text-2xl font-bold mt-1">1,203</div><div class="text-[10px] text-info mt-1">47 appointments scheduled</div></div>
                                </div>
                            '],
                            ['id' => 'patients', 'label' => ' 👥 Patients', 'content' => '
                                <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3 mt-3">
                                    <x-card variant="compact" title="John Smith" description="Cardiology · Age 45" badge="Stable" badge-color="success" image="https://i.pravatar.cc/100?img=1" />
                                    <x-card variant="compact" title="Sarah Johnson" description="Neurology · Age 32" badge="Critical" badge-color="error" image="https://i.pravatar.cc/100?img=5" />
                                    <x-card variant="compact" title="Mike Brown" description="Orthopedics · Age 28" badge="New" badge-color="primary" image="https://i.pravatar.cc/100?img=3" />
                                </div>
                            '],
                            ['id' => 'reports', 'label' => ' 📈 Reports', 'content' => '
                                <div class="mt-3 space-y-3">
                                    <div class="flex items-center justify-between rounded-box border border-base-200 p-3"><span class="text-xs font-medium">Monthly Report</span><x-badge color="primary" size="sm">PDF</x-badge></div>
                                    <div class="flex items-center justify-between rounded-box border border-base-200 p-3"><span class="text-xs font-medium">Quarterly Analysis</span><x-badge color="secondary" size="sm">DOC</x-badge></div>
                                    <div class="flex items-center justify-between rounded-box border border-base-200 p-3"><span class="text-xs font-medium">Annual Summary</span><x-badge color="accent" size="sm">PDF</x-badge></div>
                                </div>
                            '],
                        ];
                    @endphp
                    <x-tabs variant="bordered" :tabs="$tabContentCards" active="overview" />
                </div>
                <pre class="mt-3 overflow-x-auto text-[10px] leading-relaxed text-base-content/50 rounded-box border border-base-200 bg-base-100 p-3"><code>@php $tabs = [
    ['id' => 'overview', 'label' => ' 📊 Overview', 'content' => '&lt;div&gt;...&lt;/div&gt;'],
    ['id' => 'patients', 'label' => ' 👥 Patients', 'content' => '&lt;div&gt;...&lt;/div&gt;'],
]; @endphp
&lt;x-tabs variant="bordered" :tabs="$tabs" active="overview" /&gt;</code></pre>
            </section>

            {{-- COMPOSITION: Stats + Progress --}}
            <section id="stats-progress" class="mb-14 scroll-mt-20">
                <h2 class="text-xl font-bold">📊 Pattern: Stats Dashboard Row</h2>
                <p class="mt-1 text-xs text-base-content/50 mb-4">Combine x-stat and x-progress for a data-rich dashboard row.</p>

                <div class="rounded-box border border-base-200 bg-base-100 p-5 shadow-sm">
                    <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4 mb-6">
                        <x-stat title="Project Progress" value="75%" icon="🎯" color="primary" description="On track" trend="5%" :trend-up="true" />
                        <x-stat title="Team Capacity" value="60%" icon="👥" color="info" description="12/20 used" />
                        <x-stat title="Budget Used" value="$180K" icon="💰" color="warning" description="$250K total" trend="72%" :trend-up="true" />
                        <x-stat title="Completed Tasks" value="143" icon="✅" color="success" description="23 remaining" />
                    </div>
                    <div class="space-y-3">
                        <div><div class="flex justify-between text-[10px] mb-1"><span>Frontend</span><span>90%</span></div><x-progress :value="90" color="success" size="sm" /></div>
                        <div><div class="flex justify-between text-[10px] mb-1"><span>Backend</span><span>65%</span></div><x-progress :value="65" color="info" size="sm" /></div>
                        <div><div class="flex justify-between text-[10px] mb-1"><span>Testing</span><span>40%</span></div><x-progress :value="40" color="warning" size="sm" /></div>
                        <div><div class="flex justify-between text-[10px] mb-1"><span>Deployment</span><span>20%</span></div><x-progress :value="20" color="error" size="sm" /></div>
                    </div>
                </div>
                <pre class="mt-3 overflow-x-auto text-[10px] leading-relaxed text-base-content/50 rounded-box border border-base-200 bg-base-100 p-3"><code>&lt;div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4"&gt;
    &lt;x-stat title="Progress" value="75%" icon="🎯" color="primary" trend="5%" :trend-up="true" /&gt;
    &lt;x-stat title="Capacity" value="60%" icon="👥" color="info" /&gt;
    &lt;x-stat title="Budget" value="$180K" icon="💰" color="warning" /&gt;
    &lt;x-stat title="Tasks" value="143" icon="✅" color="success" /&gt;
&lt;/div&gt;

&lt;x-progress :value="90" color="success" size="sm" /&gt;
&lt;x-progress :value="65" color="info" size="sm" /&gt;</code></pre>
            </section>

            {{-- COMPOSITION: Dropdown + Menu --}}
            <section id="dropdown-menu" class="mb-14 scroll-mt-20">
                <h2 class="text-xl font-bold">📋 Pattern: Navigation & Actions</h2>
                <p class="mt-1 text-xs text-base-content/50 mb-4">Dropdowns and menus for navigation and action collections.</p>

                <div class="rounded-box border border-base-200 bg-base-100 p-5 shadow-sm">
                    <div class="flex flex-wrap gap-4 items-start">
                        <div>
                            <p class="text-[10px] text-base-content/40 mb-2">Actions Dropdown</p>
                            <x-dropdown label="Actions" :items="[['label' => 'View Details', 'icon' => '👁️', 'href' => '#'],['label' => 'Edit', 'icon' => '✏️', 'href' => '#'],['divider' => true],['label' => 'Archive', 'icon' => '📦', 'href' => '#'],['label' => 'Delete', 'icon' => '🗑️', 'danger' => true, 'href' => '#'],]" />
                        </div>
                        <div>
                            <p class="text-[10px] text-base-content/40 mb-2">Menu Component</p>
                            <div class="w-44">
                                <x-menu :items="[['title' => 'Navigation'],['label' => 'Dashboard', 'icon' => '📊', 'active' => true, 'href' => '#'],['label' => 'Patients', 'icon' => '👥', 'href' => '#'],['label' => 'Appointments', 'icon' => '📅', 'href' => '#'],['divider' => true],['label' => 'Settings', 'icon' => '⚙️', 'href' => '#'],]" />
                            </div>
                        </div>
                    </div>
                </div>
                <pre class="mt-3 overflow-x-auto text-[10px] leading-relaxed text-base-content/50 rounded-box border border-base-200 bg-base-100 p-3"><code>{{-- Dropdown --}}
&lt;x-dropdown label="Actions" :items="[
    ['label' => 'Edit', 'icon' => '✏️'],
    ['divider' => true],
    ['label' => 'Delete', 'icon' => '🗑️', 'danger' => true],
]" /&gt;

{{-- Menu --}}
&lt;x-menu :items="[
    ['title' => 'Navigation'],
    ['label' => 'Dashboard', 'icon' => '📊', 'active' => true],
    ['label' => 'Settings', 'icon' => '⚙️'],
]" /&gt;</code></pre>
            </section>

            {{-- ============================================================ --}}
            {{-- SECTION 3: REAL-WORLD PAGES --}}
            {{-- ============================================================ --}}

            <section id="page-dashboard" class="mb-14 scroll-mt-20 border-t border-base-200 pt-10">
                <h2 class="text-2xl font-bold">📊 Real Page: Analytics Dashboard</h2>
                <p class="mt-2 text-sm text-base-content/60 mb-6">A complete analytics dashboard built from components — with loading state.</p>

                <div class="rounded-box border border-base-300 bg-base-100 p-5 shadow-sm"
                     x-data="{ loaded: false }" x-init="setTimeout(() => loaded = true, 2000)">
                    <div class="flex items-center justify-between mb-4">
                        <h4 class="text-sm font-semibold">📈 Dashboard Preview</h4>
                        <span class="text-[9px] text-base-content/30" x-text="loaded ? '✅ Loaded' : '⏳ Loading...'"></span>
                    </div>

                    {{-- Loading state --}}
                    <div x-show="!loaded">
                        <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4 mb-6">
                            <div class="rounded-box border border-base-200 p-4"><x-skeleton variant="text" /><x-skeleton variant="text" width="40%" class="mt-2" /></div>
                            <div class="rounded-box border border-base-200 p-4"><x-skeleton variant="text" /><x-skeleton variant="text" width="40%" class="mt-2" /></div>
                            <div class="rounded-box border border-base-200 p-4"><x-skeleton variant="text" /><x-skeleton variant="text" width="40%" class="mt-2" /></div>
                            <div class="rounded-box border border-base-200 p-4"><x-skeleton variant="text" /><x-skeleton variant="text" width="40%" class="mt-2" /></div>
                        </div>
                        <div class="grid gap-4 lg:grid-cols-[1fr_16rem]">
                            <div><x-skeleton variant="card" height="12rem" /></div>
                            <div class="space-y-3"><x-skeleton variant="text" :lines="5" /></div>
                        </div>
                    </div>

                    {{-- Loaded content --}}
                    <div x-show="loaded" x-cloak x-transition.opacity.duration.500ms>
                        <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4 mb-6">
                            <x-stat title="Page Views" value="128.4K" icon="👁️" color="primary" description="Last 30 days" trend="12.5%" :trend-up="true" />
                            <x-stat title="Visitors" value="45.2K" icon="👥" color="info" description="Unique" trend="8.3%" :trend-up="true" />
                            <x-stat title="Conversion" value="3.24%" icon="📈" color="success" description="+0.5% vs last month" />
                            <x-stat title="Bounce Rate" value="24.1%" icon="📉" color="warning" description="-2.1% improvement" trend="2.1%" :trend-up="false" />
                        </div>
                        <div class="grid gap-4 lg:grid-cols-[1fr_16rem]">
                            <div class="rounded-box border border-base-200 p-4">
                                <h4 class="text-xs font-semibold mb-3">Weekly Visitors</h4>
                                <div class="flex items-end gap-2 h-32">
                                    <div class="flex-1 bg-primary/30 rounded-t" style="height: 60%"></div>
                                    <div class="flex-1 bg-primary/40 rounded-t" style="height: 75%"></div>
                                    <div class="flex-1 bg-primary/50 rounded-t" style="height: 45%"></div>
                                    <div class="flex-1 bg-primary/60 rounded-t" style="height: 85%"></div>
                                    <div class="flex-1 bg-primary/70 rounded-t" style="height: 70%"></div>
                                    <div class="flex-1 bg-primary/80 rounded-t" style="height: 95%"></div>
                                    <div class="flex-1 bg-primary rounded-t" style="height: 80%"></div>
                                </div>
                                <div class="flex justify-between mt-2 text-[9px] text-base-content/30">
                                    <span>Mon</span><span>Tue</span><span>Wed</span><span>Thu</span><span>Fri</span><span>Sat</span><span>Sun</span>
                                </div>
                            </div>
                            <div class="rounded-box border border-base-200 p-4">
                                <h4 class="text-xs font-semibold mb-3">Top Pages</h4>
                                <div class="space-y-2">
                                    <div class="flex justify-between text-[10px]"><span class="text-base-content/70">/dashboard</span><span class="font-medium">12.4K</span></div>
                                    <div class="flex justify-between text-[10px]"><span class="text-base-content/70">/pricing</span><span class="font-medium">8.2K</span></div>
                                    <div class="flex justify-between text-[10px]"><span class="text-base-content/70">/docs</span><span class="font-medium">6.1K</span></div>
                                    <div class="flex justify-between text-[10px]"><span class="text-base-content/70">/blog</span><span class="font-medium">4.8K</span></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <pre class="mt-3 overflow-x-auto text-[10px] leading-relaxed text-base-content/50 rounded-box border border-base-200 bg-base-100 p-3"><code>&lt;div x-data="{ loaded: false }" x-init="setTimeout(() => loaded = true, 2000)"&gt;
    {{-- Skeletons shown while loading --}}
    &lt;template x-if="!loaded"&gt;
        &lt;div class="grid gap-4 sm:grid-cols-4"&gt;
            &lt;x-skeleton variant="card"/&gt; ...
        &lt;/div&gt;
    &lt;/template&gt;

    {{-- Real content when loaded --}}
    &lt;template x-if="loaded"&gt;
        &lt;x-stat title="Page Views" value="128.4K" /&gt; ...
    &lt;/template&gt;
&lt;/div&gt;</code></pre>
            </section>

            {{-- Profile Page --}}
            <section id="page-profile" class="mb-14 scroll-mt-20">
                <h2 class="text-2xl font-bold">👤 Real Page: User Profile</h2>
                <p class="mt-2 text-sm text-base-content/60 mb-6">A profile page with avatar, stats, badges, progress, and tabs — all composed together.</p>

                <div class="rounded-box border border-base-300 bg-base-100 p-5 shadow-sm">
                    <div class="flex flex-col sm:flex-row items-start gap-6">
                        <x-avatar initials="JD" size="xl" status="online" />
                        <div class="flex-1">
                            <h3 class="text-lg font-bold">Dr. Jane Doe</h3>
                            <p class="text-xs text-base-content/50 mb-3">Senior Cardiologist · 12 years experience</p>
                            <div class="flex flex-wrap gap-1.5 mb-4">
                                <x-badge color="primary" size="sm">Cardiology</x-badge>
                                <x-badge color="success" size="sm">Available</x-badge>
                                <x-badge color="info" size="sm">Verified</x-badge>
                                <x-badge color="accent" size="sm">Top Rated</x-badge>
                            </div>
                            <div class="grid gap-4 sm:grid-cols-2 mb-4">
                                <x-stat title="Patients Treated" value="2,847" icon="👥" color="primary" />
                                <x-stat title="Success Rate" value="98.5%" icon="🎯" color="success" />
                                <x-stat title="Reviews" value="4.9 ⭐" icon="⭐" color="accent" />
                                <x-stat title="Years Active" value="12" icon="📅" color="info" />
                            </div>
                            <div class="flex gap-2">
                                <x-button variant="primary" size="sm">📅 Schedule</x-button>
                                <x-button variant="outline" size="sm">💬 Message</x-button>
                                <x-button variant="ghost" size="sm">🔗 Share</x-button>
                            </div>
                        </div>
                    </div>
                </div>
                <pre class="mt-3 overflow-x-auto text-[10px] leading-relaxed text-base-content/50 rounded-box border border-base-200 bg-base-100 p-3"><code>&lt;div class="flex flex-col sm:flex-row items-start gap-6"&gt;
    &lt;x-avatar initials="JD" size="xl" status="online" /&gt;
    &lt;div class="flex-1"&gt;
        &lt;h3&gt;Dr. Jane Doe&lt;/h3&gt;
        &lt;p&gt;Senior Cardiologist&lt;/p&gt;
        &lt;div class="flex flex-wrap gap-1.5"&gt;
            &lt;x-badge color="primary"&gt;Cardiology&lt;/x-badge&gt;
            &lt;x-badge color="success"&gt;Available&lt;/x-badge&gt;
        &lt;/div&gt;
        &lt;div class="grid gap-4 sm:grid-cols-2"&gt;
            &lt;x-stat title="Patients" value="2,847" icon="👥" /&gt;
            &lt;x-stat title="Success" value="98.5%" icon="🎯" /&gt;
        &lt;/div&gt;
    &lt;/div&gt;
&lt;/div&gt;</code></pre>
            </section>

            {{-- Settings Page --}}
            <section id="page-settings" class="mb-14 scroll-mt-20">
                <h2 class="text-2xl font-bold">⚙️ Real Page: Settings Panel</h2>
                <p class="mt-2 text-sm text-base-content/60 mb-6">Settings with tabs, inputs, toggles, selects, and alerts.</p>

                <div class="rounded-box border border-base-300 bg-base-100 p-5 shadow-sm">
                    @php
                        $settingsTabs = [
                            ['id' => 'general', 'label' => ' ⚙️ General', 'content' => '
                                <div class="space-y-4 mt-3">
                                    <x-input name="name" label="Display Name" placeholder="Jane Doe" icon="👤" />
                                    <x-input name="email" type="email" label="Email" placeholder="jane@example.com" icon="📧" />
                                    <x-select name="lang" label="Language" :options="[\'en\' => \'English\', \'es\' => \'Spanish\', \'fr\' => \'French\']" />
                                    <x-input name="bio" type="textarea" label="Bio" placeholder="Tell us about yourself..." :rows="3" />
                                    <x-button variant="primary">Save Changes</x-button>
                                </div>
                            '],
                            ['id' => 'notifications', 'label' => ' 🔔 Notifications', 'content' => '
                                <div class="space-y-3 mt-3">
                                    <x-alert type="info" dismissible>Configure which notifications you receive.</x-alert>
                                    <x-input name="email_notif" type="toggle" label="Email Notifications" checked />
                                    <x-input name="push_notif" type="toggle" label="Push Notifications" checked />
                                    <x-input name="sms_notif" type="toggle" label="SMS Notifications" />
                                    <x-select name="frequency" label="Digest Frequency" :options="[\'daily\' => \'Daily\', \'weekly\' => \'Weekly\', \'monthly\' => \'Monthly\']" />
                                    <x-button variant="primary">Update Preferences</x-button>
                                </div>
                            '],
                            ['id' => 'security', 'label' => ' 🔒 Security', 'content' => '
                                <div class="space-y-4 mt-3">
                                    <x-input name="current_pw" type="password" label="Current Password" placeholder="••••••••" />
                                    <x-input name="new_pw" type="password" label="New Password" placeholder="••••••••" />
                                    <x-input name="confirm_pw" type="password" label="Confirm Password" placeholder="••••••••" />
                                    <x-input name="two_factor" type="toggle" label="Two-Factor Authentication" />
                                    <x-button variant="primary">Update Password</x-button>
                                </div>
                            '],
                        ];
                    @endphp
                    <x-tabs variant="underline" :tabs="$settingsTabs" active="general" />
                </div>
            </section>

            {{-- Blog Listing --}}
            <section id="page-blog" class="mb-14 scroll-mt-20">
                <h2 class="text-2xl font-bold">📰 Real Page: Blog Listing</h2>
                <p class="mt-2 text-sm text-base-content/60 mb-6">Blog cards with avatars, badges, and breadcrumb navigation.</p>

                <div class="rounded-box border border-base-300 bg-base-100 p-5 shadow-sm">
                    <x-breadcrumb :items="[['label' => 'Home', 'href' => '#'],['label' => 'Blog', 'href' => '#'],['label' => 'Articles', 'active' => true],]" />
                    <div class="mt-4 grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
                        <x-card variant="compact" title="Getting Started with Components" image="https://picsum.photos/seed/blog1/400/250" badge="Tutorial" badge-color="primary" description="Learn how to use our 34 reusable Blade components in your Laravel project." />
                        <x-card variant="compact" title="Building a Dashboard" image="https://picsum.photos/seed/blog2/400/250" badge="Guide" badge-color="success" description="Step-by-step guide to building a complete analytics dashboard." />
                        <x-card variant="compact" title="CSS Architecture Tips" image="https://picsum.photos/seed/blog3/400/250" badge="Advanced" badge-color="accent" description="Best practices for organizing and scaling your CSS in large projects." />
                    </div>
                    <div class="mt-4 flex justify-center">
                        <x-pagination :current="1" :total="5" :show-pages="5" />
                    </div>
                </div>
            </section>

            {{-- QUICK REFERENCE --}}
            <section class="mb-14 scroll-mt-20 border-t border-base-200 pt-10">
                <h2 class="text-2xl font-bold">📋 Quick Reference: When to Use What</h2>
                <p class="mt-2 text-sm text-base-content/60 mb-6">A cheat-sheet for choosing the right component for common UI scenarios.</p>

                <div class="overflow-x-auto rounded-box border border-base-200">
                    <table class="w-full text-[11px]">
                        <thead>
                            <tr class="bg-base-200/70 text-left">
                                <th class="px-4 py-3 font-semibold text-base-content/60">Need This?</th>
                                <th class="px-4 py-3 font-semibold text-base-content/60">Use This Component</th>
                                <th class="px-4 py-3 font-semibold text-base-content/60">Plus This Pattern</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr class="border-t border-base-200"><td class="px-4 py-2.5 font-medium">Show content loading</td><td class="px-4 py-2.5"><x-badge color="primary" size="sm">x-skeleton</x-badge></td><td class="px-4 py-2.5 text-base-content/50">Alpine x-if/x-show toggle</td></tr>
                            <tr class="border-t border-base-200"><td class="px-4 py-2.5 font-medium">Display a stat</td><td class="px-4 py-2.5"><x-badge color="info" size="sm">x-stat</x-badge></td><td class="px-4 py-2.5 text-base-content/50">Grid of 2-4 stats per row</td></tr>
                            <tr class="border-t border-base-200"><td class="px-4 py-2.5 font-medium">Show progress</td><td class="px-4 py-2.5"><x-badge color="success" size="sm">x-progress</x-badge></td><td class="px-4 py-2.5 text-base-content/50">Stacked with labels</td></tr>
                            <tr class="border-t border-base-200"><td class="px-4 py-2.5 font-medium">Collect form data</td><td class="px-4 py-2.5"><x-badge color="accent" size="sm">x-input</x-badge> + <x-badge color="accent" size="sm">x-select</x-badge></td><td class="px-4 py-2.5 text-base-content/50">Inside x-modal or x-card</td></tr>
                            <tr class="border-t border-base-200"><td class="px-4 py-2.5 font-medium">Show card content</td><td class="px-4 py-2.5"><x-badge color="secondary" size="sm">x-card</x-badge></td><td class="px-4 py-2.5 text-base-content/50">grid grid-cols-{n}</td></tr>
                            <tr class="border-t border-base-200"><td class="px-4 py-2.5 font-medium">Organize sections</td><td class="px-4 py-2.5"><x-badge color="primary" size="sm">x-tabs</x-badge></td><td class="px-4 py-2.5 text-base-content/50">Tabs containing cards/forms</td></tr>
                            <tr class="border-t border-base-200"><td class="px-4 py-2.5 font-medium">Notify users</td><td class="px-4 py-2.5"><x-badge color="warning" size="sm">x-alert</x-badge></td><td class="px-4 py-2.5 text-base-content/50">Dismissible + title</td></tr>
                            <tr class="border-t border-base-200"><td class="px-4 py-2.5 font-medium">Show user avatar</td><td class="px-4 py-2.5"><x-badge color="neutral" size="sm">x-avatar</x-badge></td><td class="px-4 py-2.5 text-base-content/50">With status indicator</td></tr>
                            <tr class="border-t border-base-200"><td class="px-4 py-2.5 font-medium">Confirm action</td><td class="px-4 py-2.5"><x-badge color="error" size="sm">x-modal</x-badge></td><td class="px-4 py-2.5 text-base-content/50">Small size, footer buttons</td></tr>
                            <tr class="border-t border-base-200"><td class="px-4 py-2.5 font-medium">List navigation</td><td class="px-4 py-2.5"><x-badge color="info" size="sm">x-menu</x-badge> / <x-badge color="info" size="sm">x-dropdown</x-badge></td><td class="px-4 py-2.5 text-base-content/50">With icons and dividers</td></tr>
                            <tr class="border-t border-base-200"><td class="px-4 py-2.5 font-medium">Show timeline</td><td class="px-4 py-2.5"><x-badge color="accent" size="sm">x-timeline</x-badge></td><td class="px-4 py-2.5 text-base-content/50">With badges and descriptions</td></tr>
                            <tr class="border-t border-base-200"><td class="px-4 py-2.5 font-medium">FAQ / expandable</td><td class="px-4 py-2.5"><x-badge color="secondary" size="sm">x-accordion</x-badge></td><td class="px-4 py-2.5 text-base-content/50">Multiple open with Alpine</td></tr>
                        </tbody>
                    </table>
                </div>
            </section>

            {{-- FOOTER --}}
            <section class="mb-14 scroll-mt-20">
                <div class="rounded-box border border-primary/20 bg-gradient-to-br from-primary/[0.03] to-secondary/[0.03] p-8 text-center shadow-sm">
                    <span class="text-4xl">🚀</span>
                    <h3 class="text-xl font-bold mt-3">Now Go Build Something Great!</h3>
                    <p class="text-sm text-base-content/50 mt-2 max-w-xl mx-auto">
                        You've learned how to use skeletons, compose components, and build real pages.
                        Head over to the component demo or browse the layouts for more inspiration.
                    </p>
                    <div class="mt-6 flex flex-wrap justify-center gap-3">
                        <a href="/components-demo" class="rounded-field bg-primary px-4 py-2 text-xs font-medium text-white shadow-sm hover:bg-primary/90 transition-colors">🎯 Browse All Components</a>
                        <a href="/layouts" class="rounded-field border border-base-300 px-4 py-2 text-xs font-medium text-base-content hover:bg-base-200 transition-colors">📐 Layout Patterns</a>
                        <a href="/guide" class="rounded-field border border-base-300 px-4 py-2 text-xs font-medium text-base-content hover:bg-base-200 transition-colors">📖 CSS Guide</a>
                    </div>
                </div>
            </section>

        </div>{{-- /main content --}}
    </div>{{-- /layout wrapper --}}

    <footer class="border-t border-base-200/80 bg-base-100/80 backdrop-blur-lg">
        <div class="mx-auto max-w-7xl px-4 py-6 text-center text-[10px] text-base-content/30">
            <p>Component Atlas v3.0 · Built with Laravel, Alpine.js & Tailwind CSS</p>
        </div>
    </footer>

</body>
</html>
