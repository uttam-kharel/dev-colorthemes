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

        
    <title>Docs — Theme Design System</title>
    @vite(['resources/css/app.css', 'resources/css/base/print.css', 'resources/js/app.js'])
    @include('partials.font-preload')
</head>

<body class="bg-base-100 text-base-content font-sans">

    {{-- Top nav --}}
    <header class="sticky top-0 z-40 border-b border-base-200 bg-base-100/90 backdrop-blur">
        <div class="mx-auto flex max-w-6xl items-center justify-between px-4 py-3 sm:px-6">
            <div class="flex items-center gap-3">
                <a href="/" class="flex h-8 w-8 items-center justify-center rounded-field bg-primary text-xs font-bold text-primary-content">L</a>
                <span class="text-sm font-semibold">Design System Docs</span>
            </div>
            <div class="flex items-center gap-3">
                <a href="/" class="text-xs text-base-content/50 transition-colors hover:text-base-content">Theme Demo</a>
                <span class="text-base-content/20">·</span>
                <span id="dm-label" class="text-xs text-base-content/50">Light</span>
                <button id="dark-toggle"
                    class="flex h-8 w-8 items-center justify-center rounded-field bg-base-200 text-base-content transition-colors hover:bg-base-300"
                    aria-label="Toggle dark mode">
                    <svg class="block h-3.5 w-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"/>
                    </svg>
                </button>
                <span id="dm-label-on" class="text-xs text-base-content/50">Dark</span>
            </div>
        </div>
    </header>

    <div class="mx-auto max-w-6xl px-4 py-8 sm:px-6 sm:py-12 lg:grid lg:grid-cols-[16rem_1fr] lg:gap-10">

        {{-- Sidebar nav --}}
        <nav class="hidden lg:block">
            <div class="sticky top-20 space-y-1 text-sm">
                <a href="#quickstart" class="block rounded-field px-3 py-1.5 text-base-content/60 transition-colors hover:bg-base-200 hover:text-base-content">🚀 Quick Start</a>
                <a href="#architecture" class="block rounded-field px-3 py-1.5 text-base-content/60 transition-colors hover:bg-base-200 hover:text-base-content">🏗 Architecture</a>
                <a href="#file-structure" class="block rounded-field px-3 py-1.5 text-base-content/60 transition-colors hover:bg-base-200 hover:text-base-content">📂 File Structure</a>
                <a href="#tokens" class="block rounded-field px-3 py-1.5 text-base-content/60 transition-colors hover:bg-base-200 hover:text-base-content">🎯 Design Tokens</a>
                <div class="ml-3 space-y-1">
                    <a href="#tokens-colors" class="block rounded-field px-3 py-1 text-xs text-base-content/40 transition-colors hover:text-base-content">Colors</a>
                    <a href="#tokens-radius" class="block rounded-field px-3 py-1 text-xs text-base-content/40 transition-colors hover:text-base-content">Radius</a>
                    <a href="#tokens-spacing" class="block rounded-field px-3 py-1 text-xs text-base-content/40 transition-colors hover:text-base-content">Spacing</a>
                    <a href="#tokens-shadows" class="block rounded-field px-3 py-1 text-xs text-base-content/40 transition-colors hover:text-base-content">Shadows</a>
                    <a href="#tokens-typography" class="block rounded-field px-3 py-1 text-xs text-base-content/40 transition-colors hover:text-base-content">Typography</a>
                </div>
                <a href="#themes" class="block rounded-field px-3 py-1.5 text-base-content/60 transition-colors hover:bg-base-200 hover:text-base-content">🎨 Theme System</a>
                <div class="ml-3 space-y-1">
                    <a href="#themes-how" class="block rounded-field px-3 py-1 text-xs text-base-content/40 transition-colors hover:text-base-content">How Themes Work</a>
                    <a href="#themes-dark" class="block rounded-field px-3 py-1 text-xs text-base-content/40 transition-colors hover:text-base-content">Dark Mode</a>
                    <a href="#themes-create" class="block rounded-field px-3 py-1 text-xs text-base-content/40 transition-colors hover:text-base-content">Creating a Theme</a>
                    <a href="#themes-list" class="block rounded-field px-3 py-1 text-xs text-base-content/40 transition-colors hover:text-base-content">Available Themes</a>
                </div>
                <a href="#usage" class="block rounded-field px-3 py-1.5 text-base-content/60 transition-colors hover:bg-base-200 hover:text-base-content">💻 Usage in Blade</a>
                <div class="ml-3 space-y-1">
                    <a href="#usage-components" class="block rounded-field px-3 py-1 text-xs text-base-content/40 transition-colors hover:text-base-content">Components</a>
                    <a href="#usage-table" class="block rounded-field px-3 py-1 text-xs text-base-content/40 transition-colors hover:text-base-content">Component List</a>
                </div>
                <a href="#charts" class="block rounded-field px-3 py-1.5 text-base-content/60 transition-colors hover:bg-base-200 hover:text-base-content">📊 Charts & Graphs</a>
                <div class="ml-3 space-y-1">
                    <a href="#charts-how" class="block rounded-field px-3 py-1 text-xs text-base-content/40 transition-colors hover:text-base-content">How Charts Work</a>
                    <a href="#charts-types" class="block rounded-field px-3 py-1 text-xs text-base-content/40 transition-colors hover:text-base-content">Chart Types</a>
                </div>
                <a href="#custom" class="block rounded-field px-3 py-1.5 text-base-content/60 transition-colors hover:bg-base-200 hover:text-base-content">🔧 Custom Components</a>
                <a href="#deployment" class="block rounded-field px-3 py-1.5 text-base-content/60 transition-colors hover:bg-base-200 hover:text-base-content">🚢 Deployment</a>
                <a href="#themes-demo" class="block rounded-field px-3 py-1.5 text-base-content/60 transition-colors hover:bg-base-200 hover:text-base-content">🎪 Live Demo</a>
                <div class="mt-4 pt-4 border-t border-base-200">
                    <a href="/layouts" class="block rounded-field px-3 py-1.5 text-primary font-medium hover:bg-primary/5">🎯 Layout Patterns →</a>
                    <a href="/guide" class="block rounded-field px-3 py-1.5 text-primary font-medium hover:bg-primary/5">📖 CSS Guide →</a>
                </div>
            </div>
        </nav>

        {{-- Main content --}}
        <div class="min-w-0">

            {{-- Hero --}}
            <div class="mb-10">
                <span class="inline-flex items-center gap-1.5 rounded-selector bg-primary/10 px-3 py-1 text-xs font-medium text-primary">v1.0 · Tailwind CSS v4</span>
                <h1 class="mt-3 text-3xl font-bold tracking-tight sm:text-4xl">Theme Design System</h1>
                <p class="mt-2 max-w-2xl text-base text-base-content/60 leading-relaxed">
                    A production-ready CSS architecture built with <strong class="text-base-content">Tailwind CSS v4</strong>,
                    featuring <strong class="text-base-content">200 themes</strong> (each with light + dark variants),
                    a layered design token system, and full OKLCH color management.
                </p>
            </div>

            {{-- ===== QUICK START ===== --}}
            <section id="quickstart" class="mb-14 scroll-mt-20">
                <h2 class="text-2xl font-bold">🚀 Quick Start</h2>
                <div class="mt-4 space-y-4 rounded-box border border-base-300 bg-base-100 p-6 shadow-card">
                    <p class="text-sm text-base-content/70">Two steps to use any theme in a Blade template:</p>

                    <div class="rounded-lg border border-base-200 bg-base-200/50 p-4">
                        <p class="text-xs font-medium text-base-content/50 mb-2">Step 1: Add a theme class to &lt;html&gt;</p>
                        <pre class="overflow-x-auto rounded-lg bg-base-100 p-3 text-xs leading-relaxed text-base-content/80"><code>&lt;html class=&quot;corporate-blue&quot;&gt;    ← Light mode
&lt;html class=&quot;corporate-blue dark&quot;&gt; ← Dark mode</code></pre>
                    </div>

                    <div class="rounded-lg border border-base-200 bg-base-200/50 p-4">
                        <p class="text-xs font-medium text-base-content/50 mb-2">Step 2: Use theme utility classes in your HTML</p>
                        <pre class="overflow-x-auto rounded-lg bg-base-100 p-3 text-xs leading-relaxed text-base-content/80"><code>&lt;button class="<span class="text-primary font-medium">rounded-field bg-primary text-primary-content</span>
        hover:bg-primary/80 px-5 py-2.5 text-sm font-medium"&gt;
    Submit
&lt;/button&gt;

&lt;div class="<span class="text-primary font-medium">rounded-box border border-base-300 bg-base-100 p-card shadow-card</span>"&gt;
    &lt;h2 class="<span class="text-primary font-medium">text-base-content font-semibold</span>"&gt;Card Title&lt;/h2&gt;
    &lt;p class="<span class="text-primary font-medium">text-sm text-base-content/70</span>"&gt;Content&lt;/p&gt;
&lt;/div&gt;</code></pre>
                    </div>

                    <div class="rounded-lg border border-accent/20 bg-accent/5 p-3">
                        <p class="text-xs text-accent">💡 <span class="font-medium">One pattern:</span> All theme utility classes — <code class="rounded bg-accent/10 px-1 py-0.5 text-[10px]">bg-primary</code>, <code class="rounded bg-accent/10 px-1 py-0.5 text-[10px]">text-base-content</code>, <code class="rounded bg-accent/10 px-1 py-0.5 text-[10px]">rounded-field</code>, <code class="rounded bg-accent/10 px-1 py-0.5 text-[10px]">shadow-card</code>, <code class="rounded bg-accent/10 px-1 py-0.5 text-[10px]">p-card</code> — work the same in every theme. Switch the class on <code class="rounded bg-accent/10 px-1 py-0.5 text-[10px]">&lt;html&gt;</code> and everything adapts.</p>
                    </div>
                </div>
            </section>

            {{-- ===== ARCHITECTURE ===== --}}
            <section id="architecture" class="mb-14 scroll-mt-20">
                <h2 class="text-2xl font-bold">🏗 Architecture</h2>
                <p class="mt-2 text-sm text-base-content/60">The system uses a <strong class="text-base-content">layered CSS architecture</strong> where each layer has a single responsibility:</p>

                <div class="mt-5 space-y-3">
                    <div class="rounded-box border border-base-300 bg-base-100 p-4 shadow-sm">
                        <div class="flex items-center gap-3">
                            <span class="flex h-8 w-8 items-center justify-center rounded-field bg-primary/30 text-xs font-bold text-brand-500">1</span>
                            <div>
                                <code class="rounded bg-base-200 px-1.5 py-0.5 text-xs font-medium">app.css</code>
                                <span class="ml-2 text-xs text-base-content/50">Entry point — imports everything in order</span>
                            </div>
                        </div>
                    </div>
                    <div class="rounded-box border border-base-300 bg-base-100 p-4 shadow-sm">
                        <div class="flex items-center gap-3">
                            <span class="flex h-8 w-8 items-center justify-center rounded-field bg-primary/30 text-xs font-bold text-brand-500">2</span>
                            <div>
                                <code class="rounded bg-base-200 px-1.5 py-0.5 text-xs font-medium">tokens/</code>
                                <span class="ml-2 text-xs text-base-content/50">Design tokens in <code class="rounded bg-base-200 px-1 py-0.5 text-[10px]">@theme { }</code> — generate all utility classes + define light defaults</span>
                            </div>
                        </div>
                    </div>
                    <div class="rounded-box border border-base-300 bg-base-100 p-4 shadow-sm">
                        <div class="flex items-center gap-3">
                            <span class="flex h-8 w-8 items-center justify-center rounded-field bg-primary/30 text-xs font-bold text-brand-500">3</span>
                            <div>
                                <code class="rounded bg-base-200 px-1.5 py-0.5 text-xs font-medium">themes/</code>
                                <span class="ml-2 text-xs text-base-content/50">Theme variants — override CSS variables for each theme + dark mode</span>
                            </div>
                        </div>
                    </div>
                    <div class="rounded-box border border-base-300 bg-base-100 p-4 shadow-sm">
                        <div class="flex items-center gap-3">
                            <span class="flex h-8 w-8 items-center justify-center rounded-field bg-primary/30 text-xs font-bold text-brand-500">4</span>
                            <div>
                                <code class="rounded bg-base-200 px-1.5 py-0.5 text-xs font-medium">@custom-variant</code>
                                <span class="ml-2 text-xs text-base-content/50">Each theme gets a variant so you can use theme-specific utilities</span>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="mt-6 rounded-lg border border-base-200 bg-base-200/50 p-4">
                    <p class="text-xs font-medium text-base-content/60 mb-3">Data flow — how a theme class changes everything:</p>
                    <pre class="overflow-x-auto rounded-lg bg-base-100 p-4 text-xs leading-relaxed text-base-content/80"><code>&lt;html class="healthcare-blue"&gt;
       │
       ▼
  .healthcare-blue {                    <span class="text-base-content/40">← themes/_pro.css</span>
      --color-primary: oklch(55% 0.18 210);
      --color-base-100: oklch(99% 0.004 220);
      ...
  }
       │
       ▼
  &lt;div class="bg-primary text-primary-content"&gt;  <span class="text-base-content/40">← Uses the tokens</span>
  &lt;div class="bg-base-100 text-base-content"&gt;</code></pre>
                </div>
            </section>

            {{-- ===== FILE STRUCTURE ===== --}}
            <section id="file-structure" class="mb-14 scroll-mt-20">
                <h2 class="text-2xl font-bold">📂 File Structure</h2>
                <div class="mt-5 rounded-box border border-base-300 bg-base-100 p-5 shadow-card">
                    <pre class="overflow-x-auto text-xs leading-relaxed text-base-content/80"><code>resources/
├── css/
│   ├── <span class="text-primary font-medium">app.css</span>              <span class="text-base-content/30">← Entry: imports tailwindcss → tokens → themes → variants</span>
│   ├── <span class="text-primary font-medium">font.css</span>             <span class="text-base-content/30">← @font-face for Poppins (self-hosted)</span>
│   │
│   ├── <span class="font-medium text-secondary">tokens/</span>                <span class="text-base-content/30">← ✦ Design tokens (@theme → utility classes)</span>
│   │   ├── <span class="text-primary font-medium">index.css</span>           <span class="text-base-content/30">← Barrel: imports all token files</span>
│   │   ├── <span class="text-primary font-medium">colors.css</span>           <span class="text-base-content/30">← 8 semantic colors + 4 base layers + 3 radii</span>
│   │   ├── <span class="text-primary font-medium">typography.css</span>       <span class="text-base-content/30">← Font family, type scale (xs→5xl), weights</span>
│   │   ├── <span class="text-primary font-medium">spacing.css</span>          <span class="text-base-content/30">← Section, card, sidebar spacing</span>
│   │   └── <span class="text-primary font-medium">shadows.css</span>          <span class="text-base-content/30">← Card, dropdown, modal depth</span>
│   │
│   └── <span class="font-medium text-accent">themes/</span>               <span class="text-base-content/30">← ✦ Theme variants (CSS variable overrides)</span>
│       ├── <span class="text-primary font-medium">index.css</span>           <span class="text-base-content/30">← Barrel: imports all theme files</span>
│       ├── <span class="text-primary font-medium">lis-dark.css</span>         <span class="text-base-content/30">← Generic dark mode (.dark)</span>
│       ├── <span class="text-primary font-medium">lis-*.css</span>            <span class="text-base-content/30">← Hand-crafted: sepia, hospital, midnight, tokyo</span>
│       ├── <span class="text-primary font-medium">_all.css</span>             <span class="text-base-content/30">← 100 generated spectrum themes</span>
│       └── <span class="text-primary font-medium">_pro.css</span>             <span class="text-base-content/30">← 94 curated pro themes (71 industry + 23 Webflow)</span>
│
└── views/
    ├── <span class="text-primary font-medium">welcome.blade.php</span>     <span class="text-base-content/30">← Live theme demo with 200 themes</span>
    └── <span class="text-primary font-medium">docs.blade.php</span>        <span class="text-base-content/30">← This documentation</span></code></pre>
                </div>
            </section>

            {{-- ===== DESIGN TOKENS ===== --}}
            <section id="tokens" class="mb-14 scroll-mt-20">
                <h2 class="text-2xl font-bold">🎯 Design Tokens</h2>
                <p class="mt-2 text-sm text-base-content/60">
                    Tokens are defined in <code class="rounded bg-base-200 px-1.5 py-0.5 text-xs">tokens/</code> using Tailwind v4's <code class="rounded bg-base-200 px-1.5 py-0.5 text-xs">@theme { }</code> directive.
                    Each <code class="rounded bg-base-200 px-1.5 py-0.5 text-xs">--type-name</code> variable generates a set of utility classes automatically.
                </p>

                {{-- Colors --}}
                <div id="tokens-colors" class="mt-6 scroll-mt-20">
                    <div class="flex items-center gap-2">
                        <span class="rounded-selector bg-primary px-2 py-0.5 text-[10px] font-medium text-primary-content">colors.css</span>
                        <h3 class="text-base font-semibold">🎨 Semantic Colors</h3>
                    </div>
                    <p class="mt-1 text-xs text-base-content/50">
                        <code class="rounded bg-base-200 px-1 py-0.5 text-[10px]">--color-*</code> generates →
                        <code class="rounded bg-base-200 px-1 py-0.5 text-[10px]">bg-*</code>
                        <code class="rounded bg-base-200 px-1 py-0.5 text-[10px]">text-*</code>
                        <code class="rounded bg-base-200 px-1 py-0.5 text-[10px]">border-*</code>
                        <code class="rounded bg-base-200 px-1 py-0.5 text-[10px]">ring-*</code>
                        <code class="rounded bg-base-200 px-1 py-0.5 text-[10px]">outline-*</code>
                        <code class="rounded bg-base-200 px-1 py-0.5 text-[10px]">shadow-*</code>
                        <code class="rounded bg-base-200 px-1 py-0.5 text-[10px]">accent-*</code>
                    </p>
                    <div class="mt-3 overflow-x-auto rounded-box border border-base-300">
                        <table class="w-full text-xs">
                            <thead>
                                <tr class="bg-base-200 text-left text-base-content/50">
                                    <th class="px-4 py-2.5 font-medium">Token</th>
                                    <th class="px-4 py-2.5 font-medium">Variable</th>
                                    <th class="px-4 py-2.5 font-medium">Classes</th>
                                    <th class="px-4 py-2.5 font-medium">Usage</th>
                                </tr>
                            </thead>
                            <tbody class="text-base-content/70">
                                <tr class="border-t border-base-200"><td class="px-4 py-2.5"><code class="rounded bg-primary/10 px-1.5 py-0.5 text-[10px] font-medium text-primary">primary</code></td><td class="px-4 py-2.5 text-[10px]">--color-primary</td><td class="px-4 py-2.5"><code class="rounded bg-base-200 px-1 py-0.5 text-[10px]">bg-primary text-primary-content</code></td><td class="px-4 py-2.5">Primary buttons, links, active states</td></tr>
                                <tr class="border-t border-base-200"><td class="px-4 py-2.5"><code class="rounded bg-secondary/10 px-1.5 py-0.5 text-[10px] font-medium text-secondary">secondary</code></td><td class="px-4 py-2.5 text-[10px]">--color-secondary</td><td class="px-4 py-2.5"><code class="rounded bg-base-200 px-1 py-0.5 text-[10px]">bg-secondary text-secondary-content</code></td><td class="px-4 py-2.5">Secondary buttons, badges</td></tr>
                                <tr class="border-t border-base-200"><td class="px-4 py-2.5"><code class="rounded bg-accent/10 px-1.5 py-0.5 text-[10px] font-medium text-accent">accent</code></td><td class="px-4 py-2.5 text-[10px]">--color-accent</td><td class="px-4 py-2.5"><code class="rounded bg-base-200 px-1 py-0.5 text-[10px]">bg-accent text-accent-content</code></td><td class="px-4 py-2.5">Highlight elements, featured cards</td></tr>
                                <tr class="border-t border-base-200"><td class="px-4 py-2.5"><code class="rounded bg-neutral/10 px-1.5 py-0.5 text-[10px] font-medium text-neutral">neutral</code></td><td class="px-4 py-2.5 text-[10px]">--color-neutral</td><td class="px-4 py-2.5"><code class="rounded bg-base-200 px-1 py-0.5 text-[10px]">bg-neutral text-neutral-content</code></td><td class="px-4 py-2.5">Neutral UI, toolbar, dividers</td></tr>
                                <tr class="border-t border-base-200"><td class="px-4 py-2.5"><code class="rounded bg-info/10 px-1.5 py-0.5 text-[10px] font-medium text-info">info</code></td><td class="px-4 py-2.5 text-[10px]">--color-info</td><td class="px-4 py-2.5"><code class="rounded bg-base-200 px-1 py-0.5 text-[10px]">bg-info text-info-content</code></td><td class="px-4 py-2.5">Info alerts, notices</td></tr>
                                <tr class="border-t border-base-200"><td class="px-4 py-2.5"><code class="rounded bg-success/10 px-1.5 py-0.5 text-[10px] font-medium text-success">success</code></td><td class="px-4 py-2.5 text-[10px]">--color-success</td><td class="px-4 py-2.5"><code class="rounded bg-base-200 px-1 py-0.5 text-[10px]">bg-success text-success-content</code></td><td class="px-4 py-2.5">Success alerts, confirmations</td></tr>
                                <tr class="border-t border-base-200"><td class="px-4 py-2.5"><code class="rounded bg-warning/10 px-1.5 py-0.5 text-[10px] font-medium text-warning">warning</code></td><td class="px-4 py-2.5 text-[10px]">--color-warning</td><td class="px-4 py-2.5"><code class="rounded bg-base-200 px-1 py-0.5 text-[10px]">bg-warning text-warning-content</code></td><td class="px-4 py-2.5">Warning alerts, expiring items</td></tr>
                                <tr class="border-t border-base-200"><td class="px-4 py-2.5"><code class="rounded bg-error/10 px-1.5 py-0.5 text-[10px] font-medium text-error">error</code></td><td class="px-4 py-2.5 text-[10px]">--color-error</td><td class="px-4 py-2.5"><code class="rounded bg-base-200 px-1 py-0.5 text-[10px]">bg-error text-error-content</code></td><td class="px-4 py-2.5">Error alerts, delete buttons</td></tr>
                            </tbody>
                        </table>
                    </div>

                    <div class="mt-3 grid gap-3 sm:grid-cols-4">
                        <div class="rounded-box border border-base-300 p-3 text-center bg-base-100">
                            <div class="mx-auto h-10 w-full rounded-md bg-primary"></div>
                            <p class="mt-1 text-[10px] font-medium">bg-primary</p>
                        </div>
                        <div class="rounded-box border border-base-300 p-3 text-center bg-base-100">
                            <div class="mx-auto h-10 w-full rounded-md bg-secondary"></div>
                            <p class="mt-1 text-[10px] font-medium">bg-secondary</p>
                        </div>
                        <div class="rounded-box border border-base-300 p-3 text-center bg-base-100">
                            <div class="mx-auto h-10 w-full rounded-md bg-accent"></div>
                            <p class="mt-1 text-[10px] font-medium">bg-accent</p>
                        </div>
                        <div class="rounded-box border border-base-300 p-3 text-center bg-base-100">
                            <div class="mx-auto h-10 w-full rounded-md bg-neutral"></div>
                            <p class="mt-1 text-[10px] font-medium">bg-neutral</p>
                        </div>
                    </div>

                    <div class="mt-4 rounded-box border border-base-300 p-4 bg-base-100">
                        <h4 class="text-xs font-semibold mb-2">📐 Base Layers</h4>
                        <table class="w-full text-xs">
                            <thead><tr class="text-left text-base-content/40"><th class="pb-1.5 pr-4 font-medium">Token</th><th class="pb-1.5 font-medium">Role</th></tr></thead>
                            <tbody class="text-base-content/70">
                                <tr class="border-t border-base-200"><td class="py-2 pr-4"><code class="rounded bg-base-200 px-1 py-0.5 text-[10px]">bg-base-100</code></td><td>Page background, cards, modals</td></tr>
                                <tr class="border-t border-base-200"><td class="py-2 pr-4"><code class="rounded bg-base-200 px-1 py-0.5 text-[10px]">bg-base-200</code></td><td>Alternate card bg, code blocks</td></tr>
                                <tr class="border-t border-base-200"><td class="py-2 pr-4"><code class="rounded bg-base-200 px-1 py-0.5 text-[10px]">bg-base-300</code></td><td>Borders, dividers, hover backgrounds</td></tr>
                                <tr class="border-t border-base-200"><td class="py-2 pr-4"><code class="rounded bg-base-200 px-1 py-0.5 text-[10px]">text-base-content</code></td><td>Default body text color</td></tr>
                            </tbody>
                        </table>
                    </div>
                </div>

                {{-- Radius --}}
                <div id="tokens-radius" class="mt-8 scroll-mt-20">
                    <div class="flex items-center gap-2">
                        <span class="rounded-selector bg-primary px-2 py-0.5 text-[10px] font-medium text-primary-content">colors.css</span>
                        <h3 class="text-base font-semibold">⭕ Radius Tokens</h3>
                    </div>
                    <p class="mt-1 text-xs text-base-content/50"><code class="rounded bg-base-200 px-1 py-0.5 text-[10px]">--radius-*</code> generates <code class="rounded bg-base-200 px-1 py-0.5 text-[10px]">rounded-*</code></p>
                    <div class="mt-3 overflow-x-auto rounded-box border border-base-300">
                        <table class="w-full text-xs">
                            <thead><tr class="bg-base-200 text-left text-base-content/50"><th class="px-4 py-2.5 font-medium">Class</th><th class="px-4 py-2.5 font-medium">CSS</th><th class="px-4 py-2.5 font-medium">Visual</th><th class="px-4 py-2.5 font-medium">Use On</th></tr></thead>
                            <tbody class="text-base-content/70">
                                <tr class="border-t border-base-200"><td class="px-4 py-2.5"><code class="rounded bg-base-200 px-1.5 py-0.5 text-[10px] font-medium">rounded-selector</code></td><td class="px-4 py-2.5 text-[10px]">--radius-selector: 0.5rem</td><td class="px-4 py-2.5"><div class="h-6 w-12 rounded-selector bg-primary/20 border border-primary/40"></div></td><td class="px-4 py-2.5">Pills, badges, tags, toggles</td></tr>
                                <tr class="border-t border-base-200"><td class="px-4 py-2.5"><code class="rounded bg-base-200 px-1.5 py-0.5 text-[10px] font-medium">rounded-field</code></td><td class="px-4 py-2.5 text-[10px]">--radius-field: 0.3125rem</td><td class="px-4 py-2.5"><div class="h-6 w-12 rounded-field bg-secondary/20 border border-secondary/40"></div></td><td class="px-4 py-2.5">Inputs, buttons, form fields</td></tr>
                                <tr class="border-t border-base-200"><td class="px-4 py-2.5"><code class="rounded bg-base-200 px-1.5 py-0.5 text-[10px] font-medium">rounded-box</code></td><td class="px-4 py-2.5 text-[10px]">--radius-box: 0.5rem</td><td class="px-4 py-2.5"><div class="h-6 w-12 rounded-box bg-accent/20 border border-accent/40"></div></td><td class="px-4 py-2.5">Cards, modals, containers</td></tr>
                            </tbody>
                        </table>
                    </div>
                    <p class="mt-2 text-xs text-base-content/50">💡 <span class="font-medium">Tip:</span> Smaller element → smaller radius. Selector < field < box.</p>
                </div>

                {{-- Spacing --}}
                <div id="tokens-spacing" class="mt-8 scroll-mt-20">
                    <div class="flex items-center gap-2">
                        <span class="rounded-selector bg-primary px-2 py-0.5 text-[10px] font-medium text-primary-content">spacing.css</span>
                        <h3 class="text-base font-semibold">📏 Spacing Tokens</h3>
                    </div>
                    <p class="mt-1 text-xs text-base-content/50"><code class="rounded bg-base-200 px-1 py-0.5 text-[10px]">--spacing-*</code> generates <code class="rounded bg-base-200 px-1 py-0.5 text-[10px]">p-*</code> <code class="rounded bg-base-200 px-1 py-0.5 text-[10px]">m-*</code> <code class="rounded bg-base-200 px-1 py-0.5 text-[10px]">gap-*</code> <code class="rounded bg-base-200 px-1 py-0.5 text-[10px]">w-*</code> <code class="rounded bg-base-200 px-1 py-0.5 text-[10px]">h-*</code></p>
                    <div class="mt-3 overflow-x-auto rounded-box border border-base-300">
                        <table class="w-full text-xs">
                            <thead><tr class="bg-base-200 text-left text-base-content/50"><th class="px-4 py-2.5 font-medium">Token</th><th class="px-4 py-2.5 font-medium">Value</th><th class="px-4 py-2.5 font-medium">Generates</th><th class="px-4 py-2.5 font-medium">Use</th></tr></thead>
                            <tbody class="text-base-content/70">
                                <tr class="border-t border-base-200"><td class="px-4 py-2.5"><code class="rounded bg-base-200 px-1.5 py-0.5 text-[10px]">section</code></td><td class="px-4 py-2.5 text-[10px]">5rem (80px)</td><td class="px-4 py-2.5"><code class="rounded bg-base-200 px-1 py-0.5 text-[10px]">p-section m-section gap-section</code></td><td class="px-4 py-2.5">Section padding, hero blocks</td></tr>
                                <tr class="border-t border-base-200"><td class="px-4 py-2.5"><code class="rounded bg-base-200 px-1.5 py-0.5 text-[10px]">card</code></td><td class="px-4 py-2.5 text-[10px]">1.5rem (24px)</td><td class="px-4 py-2.5"><code class="rounded bg-base-200 px-1 py-0.5 text-[10px]">p-card m-card gap-card</code></td><td class="px-4 py-2.5">Card inner padding, grid gaps</td></tr>
                                <tr class="border-t border-base-200"><td class="px-4 py-2.5"><code class="rounded bg-base-200 px-1.5 py-0.5 text-[10px]">sidebar</code></td><td class="px-4 py-2.5 text-[10px]">16rem (256px)</td><td class="px-4 py-2.5"><code class="rounded bg-base-200 px-1 py-0.5 text-[10px]">w-sidebar</code></td><td class="px-4 py-2.5">Sidebar panel width</td></tr>
                            </tbody>
                        </table>
                    </div>
                    <p class="mt-2 text-xs text-base-content/50">Examples: <code class="rounded bg-base-200 px-1 py-0.5 text-[10px]">class="p-card"</code> → padding: 1.5rem · <code class="rounded bg-base-200 px-1 py-0.5 text-[10px]">class="w-sidebar"</code> → width: 16rem</p>
                </div>

                {{-- Shadows --}}
                <div id="tokens-shadows" class="mt-8 scroll-mt-20">
                    <div class="flex items-center gap-2">
                        <span class="rounded-selector bg-primary px-2 py-0.5 text-[10px] font-medium text-primary-content">shadows.css</span>
                        <h3 class="text-base font-semibold">👤 Shadow Tokens</h3>
                    </div>
                    <p class="mt-1 text-xs text-base-content/50"><code class="rounded bg-base-200 px-1 py-0.5 text-[10px]">--shadow-*</code> generates <code class="rounded bg-base-200 px-1 py-0.5 text-[10px]">shadow-*</code> — three levels of elevation</p>
                    <div class="mt-3 grid gap-4 sm:grid-cols-3">
                        <div class="rounded-box border border-base-300 bg-base-100 p-4 text-center shadow-card"><code class="rounded bg-base-200 px-1.5 py-0.5 text-[10px] font-medium">shadow-card</code><p class="mt-1 text-[10px] text-base-content/40">Cards, panels, dropdowns</p></div>
                        <div class="rounded-box border border-base-300 bg-base-100 p-4 text-center shadow-dropdown"><code class="rounded bg-base-200 px-1.5 py-0.5 text-[10px] font-medium">shadow-dropdown</code><p class="mt-1 text-[10px] text-base-content/40">Dropdowns, popovers, menus</p></div>
                        <div class="rounded-box border border-base-300 bg-base-100 p-4 text-center shadow-modal"><code class="rounded bg-base-200 px-1.5 py-0.5 text-[10px] font-medium">shadow-modal</code><p class="mt-1 text-[10px] text-base-content/40">Modals, drawers, dialogs</p></div>
                    </div>
                </div>

                {{-- Typography --}}
                <div id="tokens-typography" class="mt-8 scroll-mt-20">
                    <div class="flex items-center gap-2">
                        <span class="rounded-selector bg-primary px-2 py-0.5 text-[10px] font-medium text-primary-content">typography.css</span>
                        <h3 class="text-base font-semibold">🔤 Typography Tokens</h3>
                    </div>
                    <p class="mt-1 text-xs text-base-content/50"><code class="rounded bg-base-200 px-1 py-0.5 text-[10px]">--font-*</code> <code class="rounded bg-base-200 px-1 py-0.5 text-[10px]">--text-*</code> <code class="rounded bg-base-200 px-1 py-0.5 text-[10px]">--font-weight-*</code></p>
                    <div class="mt-3 overflow-x-auto rounded-box border border-base-300">
                        <table class="w-full text-xs">
                            <thead><tr class="bg-base-200 text-left text-base-content/50"><th class="px-4 py-2.5 font-medium">Class</th><th class="px-4 py-2.5 font-medium">Value</th><th class="px-4 py-2.5 font-medium">Sample</th></tr></thead>
                            <tbody class="text-base-content/70">
                                <tr class="border-t border-base-200"><td class="px-4 py-2"><code class="rounded bg-base-200 px-1.5 py-0.5 text-[10px]">font-sans</code></td><td class="px-4 py-2 text-[10px]">'Poppins', system-ui, sans-serif</td><td class="px-4 py-2"><span class="text-sm">Poppins</span></td></tr>
                                <tr class="border-t border-base-200"><td class="px-4 py-2"><code class="rounded bg-base-200 px-1.5 py-0.5 text-[10px]">text-xs</code></td><td class="px-4 py-2 text-[10px]">0.75rem</td><td class="px-4 py-2"><span class="text-xs">The quick brown fox</span></td></tr>
                                <tr class="border-t border-base-200"><td class="px-4 py-2"><code class="rounded bg-base-200 px-1.5 py-0.5 text-[10px]">text-sm</code></td><td class="px-4 py-2 text-[10px]">0.875rem</td><td class="px-4 py-2"><span class="text-sm">The quick brown fox</span></td></tr>
                                <tr class="border-t border-base-200"><td class="px-4 py-2"><code class="rounded bg-base-200 px-1.5 py-0.5 text-[10px]">text-base</code></td><td class="px-4 py-2 text-[10px]">1rem</td><td class="px-4 py-2"><span class="text-sm">The quick brown fox</span></td></tr>
                                <tr class="border-t border-base-200"><td class="px-4 py-2"><code class="rounded bg-base-200 px-1.5 py-0.5 text-[10px]">text-lg</code></td><td class="px-4 py-2 text-[10px]">1.125rem</td><td class="px-4 py-2"><span class="text-sm">The quick brown fox</span></td></tr>
                                <tr class="border-t border-base-200"><td class="px-4 py-2"><code class="rounded bg-base-200 px-1.5 py-0.5 text-[10px]">text-2xl</code></td><td class="px-4 py-2 text-[10px]">1.5rem</td><td class="px-4 py-2"><span class="text-base">The quick brown fox</span></td></tr>
                                <tr class="border-t border-base-200"><td class="px-4 py-2"><code class="rounded bg-base-200 px-1.5 py-0.5 text-[10px]">font-medium</code></td><td class="px-4 py-2 text-[10px]">font-weight: 500</td><td class="px-4 py-2"><span class="font-medium text-sm">Medium weight</span></td></tr>
                                <tr class="border-t border-base-200"><td class="px-4 py-2"><code class="rounded bg-base-200 px-1.5 py-0.5 text-[10px]">font-semibold</code></td><td class="px-4 py-2 text-[10px]">font-weight: 600</td><td class="px-4 py-2"><span class="font-semibold text-sm">Semibold weight</span></td></tr>
                            </tbody>
                        </table>
                    </div>
                    <div class="mt-3 space-y-1 rounded-box border border-base-300 bg-base-100 p-4">
                        <p class="text-5xl font-bold tracking-tight">Heading 5xl</p>
                        <p class="text-3xl font-semibold">Heading 3xl</p>
                        <p class="text-xl font-medium">Heading xl</p>
                        <p class="text-base text-base-content/80">Body text. The quick brown fox jumps over the lazy dog.</p>
                        <p class="text-sm text-base-content/50">Small / muted caption text.</p>
                    </div>
                </div>
            </section>

            {{-- ===== THEME SYSTEM ===== --}}
            <section id="themes" class="mb-14 scroll-mt-20">
                <h2 class="text-2xl font-bold">🎨 Theme System</h2>

                <div id="themes-how" class="mt-6 scroll-mt-20">
                    <h3 class="text-base font-semibold">How Themes Work</h3>
                    <p class="mt-1 text-sm text-base-content/60">
                        A theme is just a CSS class that redefines the same CSS variables with different values.
                        When you add a class to <code class="rounded bg-base-200 px-1.5 py-0.5 text-xs">&lt;html&gt;</code>,
                        every utility referencing those variables automatically updates.
                    </p>
                    <div class="mt-4 rounded-box border border-base-300 bg-base-100 p-4 shadow-sm">
                        <pre class="overflow-x-auto text-xs leading-relaxed text-base-content/80"><code><span class="text-base-content/40">/* tokens/colors.css — defines defaults (light mode) */</span>
@theme {
    --color-primary: oklch(62% 0.20 48);    <span class="text-base-content/40">→ bg-primary, text-primary</span>
    --color-base-100: oklch(99% 0.004 258);  <span class="text-base-content/40">→ bg-base-100</span>
}

<span class="text-base-content/40">/* themes/lis-dark.css — overrides for dark mode */</span>
.dark {
    --color-primary: oklch(74% 0.20 50);    <span class="text-base-content/40">→ same classes, different color</span>
    --color-base-100: oklch(14% 0.018 255);  <span class="text-base-content/40">→ bg-base-100 is now dark</span>
}

<span class="text-base-content/40">/* themes/lis-hospital.css — hospital theme */</span>
.hospital {
    --color-primary: oklch(55% 0.18 255);   <span class="text-base-content/40">→ bg-primary is now medical blue</span>
    --color-base-100: oklch(99% 0.003 250);  <span class="text-base-content/40">→ bg-base-100 is cool-tinted white</span>
}</code></pre>
                    </div>
                </div>

                <div id="themes-dark" class="mt-8 scroll-mt-20">
                    <h3 class="text-base font-semibold">🌙 Dark Mode</h3>
                    <p class="mt-1 text-sm text-base-content/60">
                        Dark mode uses the <code class="rounded bg-base-200 px-1.5 py-0.5 text-xs">.dark</code> class. Every theme has a paired <code class="rounded bg-base-200 px-1.5 py-0.5 text-xs">.theme.dark { }</code> block
                        with brightened primary/secondary colors and dark base layers.
                    </p>
                    <div class="mt-4 rounded-box border border-base-300 bg-base-100 p-4 shadow-sm">
                        <div class="flex items-center gap-3">
                            <div class="flex h-12 w-24 items-center justify-center rounded-field bg-base-100 border border-base-300 text-[10px] font-medium">Light</div>
                            <span class="text-base-content/30">→</span>
                            <div class="flex h-12 w-24 items-center justify-center rounded-field bg-base-100 border border-base-300 text-[10px] font-medium dark:border-base-200 dark:bg-base-200">Dark</div>
                        </div>
                        <pre class="mt-3 overflow-x-auto rounded-lg bg-base-200/50 p-3 text-xs leading-relaxed text-base-content/70"><code>&lt;html class="hospital"&gt;          <span class="text-base-content/40">← Light hospital</span>
&lt;html class="hospital dark"&gt;   <span class="text-base-content/40">← Dark hospital</span></code></pre>
                    </div>
                    <div class="mt-3 rounded-lg border border-accent/20 bg-accent/5 p-3">
                        <p class="text-xs text-accent">⚡ <span class="font-medium">Flash prevention:</span> The <code class="rounded bg-accent/10 px-1 py-0.5 text-[10px]">&lt;head&gt;</code> includes an inline script that reads <code class="rounded bg-accent/10 px-1 py-0.5 text-[10px]">localStorage</code> before the page renders — no white flash when dark mode is active.</p>
                    </div>
                </div>

                <div id="themes-create" class="mt-8 scroll-mt-20">
                    <h3 class="text-base font-semibold">🆕 Creating a New Theme</h3>
                    <p class="mt-1 text-sm text-base-content/60">Three steps — create the CSS, register it, add a variant:</p>

                    <div class="mt-4 grid gap-4 sm:grid-cols-3">
                        <div class="rounded-box border border-base-300 bg-base-100 p-4 shadow-sm">
                            <span class="rounded-selector bg-primary/10 px-2 py-0.5 text-[10px] font-medium text-primary">Step 1</span>
                            <p class="mt-2 text-xs font-medium">Create theme file</p>
                            <p class="mt-1 text-[10px] text-base-content/50">Create <code class="rounded bg-base-200 px-1 py-0.5 text-[10px]">themes/lis-mycustom.css</code> with <code class="rounded bg-base-200 px-1 py-0.5 text-[10px]">.mycustom { }</code> and <code class="rounded bg-base-200 px-1 py-0.5 text-[10px]">.mycustom.dark { }</code> blocks containing all 20 color variables.</p>
                        </div>
                        <div class="rounded-box border border-base-300 bg-base-100 p-4 shadow-sm">
                            <span class="rounded-selector bg-primary/10 px-2 py-0.5 text-[10px] font-medium text-primary">Step 2</span>
                            <p class="mt-2 text-xs font-medium">Register in index.css</p>
                            <p class="mt-1 text-[10px] text-base-content/50">Add <code class="rounded bg-base-200 px-1 py-0.5 text-[10px]">@import './lis-mycustom.css';</code> to <code class="rounded bg-base-200 px-1 py-0.5 text-[10px]">themes/index.css</code></p>
                        </div>
                        <div class="rounded-box border border-base-300 bg-base-100 p-4 shadow-sm">
                            <span class="rounded-selector bg-primary/10 px-2 py-0.5 text-[10px] font-medium text-primary">Step 3</span>
                            <p class="mt-2 text-xs font-medium">Add variant in app.css</p>
                            <p class="mt-1 text-[10px] text-base-content/50">Add <code class="rounded bg-base-200 px-1 py-0.5 text-[10px]">@custom-variant mycustom (&:where(.mycustom, .mycustom *));</code> to <code class="rounded bg-base-200 px-1 py-0.5 text-[10px]">app.css</code></p>
                        </div>
                    </div>

                    <div class="mt-4 rounded-box border border-base-300 bg-base-100 p-4 shadow-sm">
                        <p class="text-xs font-medium mb-2">Example minimal theme file (20 variables):</p>
                        <pre class="overflow-x-auto rounded-lg bg-base-200/50 p-3 text-xs leading-relaxed text-base-content/70"><code>@layer base {
    .mycustom {
        --color-primary: oklch(55% 0.18 255);        <span class="text-base-content/40">/* Medical blue */</span>
        --color-primary-content: oklch(98% 0.005 255);
        --color-secondary: oklch(60% 0.12 200);
        --color-secondary-content: oklch(98% 0.005 200);
        --color-accent: oklch(68% 0.12 180);
        --color-accent-content: oklch(15% 0.01 180);
        --color-neutral: oklch(45% 0.02 250);
        --color-neutral-content: oklch(98% 0.005 250);
        --color-base-100: oklch(99% 0.003 250);
        --color-base-200: oklch(96% 0.005 250);
        --color-base-300: oklch(92% 0.008 250);
        --color-base-content: oklch(20% 0.02 250);
        --color-info: oklch(65% 0.15 240);
        --color-info-content: oklch(98% 0.005 240);
        --color-success: oklch(60% 0.15 150);
        --color-success-content: oklch(98% 0.005 150);
        --color-warning: oklch(70% 0.15 75);
        --color-warning-content: oklch(18% 0.02 75);
        --color-error: oklch(58% 0.20 25);
        --color-error-content: oklch(98% 0.005 25);
    }

    .mycustom.dark {
        <span class="text-base-content/40">/* Same 20 variables, brightened primary, dark base-100 */</span>
    }
}</code></pre>
                    </div>
                </div>

                <div id="themes-list" class="mt-8 scroll-mt-20">
                    <h3 class="text-base font-semibold">📋 Available Themes (200 total)</h3>
                    <p class="mt-1 text-sm text-base-content/60">Organized by category — each with light + dark variants.</p>

                    <div class="mt-4 overflow-x-auto rounded-box border border-base-300">
                        <table class="w-full text-xs">
                            <thead><tr class="bg-base-200 text-left text-base-content/50"><th class="px-4 py-2.5 font-medium">Category</th><th class="px-4 py-2.5 font-medium">Count</th><th class="px-4 py-2.5 font-medium">Source</th><th class="px-4 py-2.5 font-medium">Examples</th></tr></thead>
                            <tbody class="text-base-content/70">
                                <tr class="border-t border-base-200"><td class="px-4 py-2.5">✦ Hand-crafted</td><td class="px-4 py-2.5">5</td><td class="px-4 py-2.5 text-[10px]">lis-*.css</td><td class="px-4 py-2.5">sepia, hospital, midnight, tokyo</td></tr>
                                <tr class="border-t border-base-200"><td class="px-4 py-2.5">🏢 Corporate & Financial</td><td class="px-4 py-2.5">6</td><td class="px-4 py-2.5 text-[10px]">_pro.css</td><td class="px-4 py-2.5">corporate-blue, banking-gold, trust-navy</td></tr>
                                <tr class="border-t border-base-200"><td class="px-4 py-2.5">🏥 Healthcare & Wellness</td><td class="px-4 py-2.5">5</td><td class="px-4 py-2.5 text-[10px]">_pro.css</td><td class="px-4 py-2.5">healthcare-blue, calm-mint, healing-sage</td></tr>
                                <tr class="border-t border-base-200"><td class="px-4 py-2.5">💻 Technology & Startup</td><td class="px-4 py-2.5">5</td><td class="px-4 py-2.5 text-[10px]">_pro.css</td><td class="px-4 py-2.5">tech-indigo, cyber-blue, ai-magenta</td></tr>
                                <tr class="border-t border-base-200"><td class="px-4 py-2.5">🛍 E-commerce & Retail</td><td class="px-4 py-2.5">5</td><td class="px-4 py-2.5 text-[10px]">_pro.css</td><td class="px-4 py-2.5">retail-orange, shop-red, luxury-gold</td></tr>
                                <tr class="border-t border-base-200"><td class="px-4 py-2.5">🎨 Creative & Media</td><td class="px-4 py-2.5">5</td><td class="px-4 py-2.5 text-[10px]">_pro.css</td><td class="px-4 py-2.5">creative-purple, studio-amber, media-teal</td></tr>
                                <tr class="border-t border-base-200"><td class="px-4 py-2.5">🌿 Nature & Environment</td><td class="px-4 py-2.5">6</td><td class="px-4 py-2.5 text-[10px]">_pro.css</td><td class="px-4 py-2.5">forest-pine, ocean-deep, desert-sand</td></tr>
                                <tr class="border-t border-base-200"><td class="px-4 py-2.5">💎 Luxury & Premium</td><td class="px-4 py-2.5">6</td><td class="px-4 py-2.5 text-[10px]">_pro.css</td><td class="px-4 py-2.5">premium-gold, royal-plum, midnight-sapphire</td></tr>
                                <tr class="border-t border-base-200"><td class="px-4 py-2.5">🍽 Food & Hospitality</td><td class="px-4 py-2.5">5</td><td class="px-4 py-2.5 text-[10px]">_pro.css</td><td class="px-4 py-2.5">restaurant-red, cafe-brown, wine-burgundy</td></tr>
                                <tr class="border-t border-base-200"><td class="px-4 py-2.5">📚 Education & Learning</td><td class="px-4 py-2.5">5</td><td class="px-4 py-2.5 text-[10px]">_pro.css</td><td class="px-4 py-2.5">academic-blue, learning-green, study-blue</td></tr>
                                <tr class="border-t border-base-200"><td class="px-4 py-2.5">🏠 Real Estate & Property</td><td class="px-4 py-2.5">4</td><td class="px-4 py-2.5 text-[10px]">_pro.css</td><td class="px-4 py-2.5">estate-navy, property-gold, home-warmth</td></tr>
                                <tr class="border-t border-base-200"><td class="px-4 py-2.5">✈ Travel & Tourism</td><td class="px-4 py-2.5">5</td><td class="px-4 py-2.5 text-[10px]">_pro.css</td><td class="px-4 py-2.5">coastal-blue, sunset-warm, tropical-coral</td></tr>
                                <tr class="border-t border-base-200"><td class="px-4 py-2.5">💄 Fashion & Beauty</td><td class="px-4 py-2.5">4</td><td class="px-4 py-2.5 text-[10px]">_pro.css</td><td class="px-4 py-2.5">beauty-pink, haute-noir, velvet-rose</td></tr>
                                <tr class="border-t border-base-200"><td class="px-4 py-2.5">⚡ Fitness & Sports</td><td class="px-4 py-2.5">4</td><td class="px-4 py-2.5 text-[10px]">_pro.css</td><td class="px-4 py-2.5">sport-red, energy-orange, athletic-blue</td></tr>
                                <tr class="border-t border-base-200"><td class="px-4 py-2.5">✨ Specialty</td><td class="px-4 py-2.5">6</td><td class="px-4 py-2.5 text-[10px]">_pro.css</td><td class="px-4 py-2.5">zen-calm, retro-vintage, aurora-mist</td></tr>
                                <tr class="border-t border-base-200"><td class="px-4 py-2.5">🌐 Webflow Picks</td><td class="px-4 py-2.5">23</td><td class="px-4 py-2.5 text-[10px]">_pro.css</td><td class="px-4 py-2.5">pastel-blush, cherry-bridal, mossy-forest</td></tr>
                                <tr class="border-t border-base-200"><td class="px-4 py-2.5">🎨 Color Spectrum</td><td class="px-4 py-2.5">24</td><td class="px-4 py-2.5 text-[10px]">_all.css</td><td class="px-4 py-2.5">red, orange, green, blue, purple, pink</td></tr>
                                <tr class="border-t border-base-200"><td class="px-4 py-2.5">🌿 Nature (generated)</td><td class="px-4 py-2.5">12</td><td class="px-4 py-2.5 text-[10px]">_all.css</td><td class="px-4 py-2.5">sage, moss, pine, walnut, pearl, ivory</td></tr>
                                <tr class="border-t border-base-200"><td class="px-4 py-2.5">💼 Professional (generated)</td><td class="px-4 py-2.5">12</td><td class="px-4 py-2.5 text-[10px]">_all.css</td><td class="px-4 py-2.5">corporate, executive, legal, medical</td></tr>
                                <tr class="border-t border-base-200"><td class="px-4 py-2.5">🌤 Mood (generated)</td><td class="px-4 py-2.5">12</td><td class="px-4 py-2.5 text-[10px]">_all.css</td><td class="px-4 py-2.5">cozy, warm, fresh, breeze, mist, frost</td></tr>
                                <tr class="border-t border-base-200"><td class="px-4 py-2.5">🌍 Global (generated)</td><td class="px-4 py-2.5">12</td><td class="px-4 py-2.5 text-[10px]">_all.css</td><td class="px-4 py-2.5">nordic, tropical, desert, alpine, lunar</td></tr>
                                <tr class="border-t border-base-200"><td class="px-4 py-2.5">🎭 Aesthetic (generated)</td><td class="px-4 py-2.5">12</td><td class="px-4 py-2.5 text-[10px]">_all.css</td><td class="px-4 py-2.5">dracula, monokai, synthwave, cyberpunk</td></tr>
                                <tr class="border-t border-base-200"><td class="px-4 py-2.5">✨ Abstract (generated)</td><td class="px-4 py-2.5">16</td><td class="px-4 py-2.5 text-[10px]">_all.css</td><td class="px-4 py-2.5">calm, vibrant, bold, muted, deep, pale</td></tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </section>

            {{-- ===== USAGE ===== --}}
            <section id="usage" class="mb-14 scroll-mt-20">
                <h2 class="text-2xl font-bold">💻 Usage in Blade</h2>

                <div class="mt-6 space-y-6">
                    <div class="rounded-box border border-base-300 bg-base-100 p-5 shadow-card">
                        <h3 class="text-sm font-semibold">Layout Setup</h3>
                        <p class="mt-1 text-xs text-base-content/50">Add the theme class to <code class="rounded bg-base-200 px-1 py-0.5 text-[10px]">&lt;html&gt;</code> in your layout file:</p>
                        <pre class="mt-3 overflow-x-auto rounded-lg bg-base-200/50 p-3 text-xs leading-relaxed text-base-content/80"><code><span class="text-base-content/40">{{-- resources/views/layouts/app.blade.php --}}</span>
&lt;!DOCTYPE html&gt;
&lt;html lang=&quot;&#123;&#123; str_replace('_', '-', app()-&gt;getLocale()) &#125;&#125;&quot;
      class="<span class="text-primary font-medium">corporate-blue</span>"&gt;    <span class="text-base-content/40">← Set your default theme here</span>
&lt;head&gt;
    <span class="text-base-content/40">{{-- Flash prevention for dark mode --}}</span>
    &lt;script&gt;
        (function() {
            var stored = localStorage.getItem('dark-mode');
            if (stored === 'true' || (!stored &amp;&amp; window.matchMedia('(prefers-color-scheme: dark)').matches)) {
                document.documentElement.classList.add('dark');
            }
        })();
    &lt;/script&gt;
    @vite(['resources/css/app.css', 'resources/js/app.js'])
&lt;/head&gt;    &lt;body class=&quot;bg-base-100 text-base-content font-sans&quot;&gt;
    &#64;yield('content')
&lt;/body&gt;
&lt;/html&gt;</code></pre>
                    </div>

                    <div class="rounded-box border border-base-300 bg-base-100 p-5 shadow-card">
                        <h3 class="text-sm font-semibold">Common UI Patterns</h3>
                        <div class="mt-3 grid gap-4 sm:grid-cols-2">
                            <div class="rounded-lg border border-base-200 bg-base-200/50 p-4">
                                <p class="text-[10px] font-medium text-base-content/50 mb-2">🔘 Button</p>
                                <pre class="overflow-x-auto rounded bg-base-100 p-2 text-[10px] leading-relaxed text-base-content/70"><code>&lt;button class="rounded-field
       <span class="text-primary">bg-primary text-primary-content</span>
       hover:bg-primary/80
       px-5 py-2.5
       text-sm font-medium
       transition-all"&gt;
    Submit
&lt;/button&gt;</code></pre>
                            </div>
                            <div class="rounded-lg border border-base-200 bg-base-200/50 p-4">
                                <p class="text-[10px] font-medium text-base-content/50 mb-2">🧩 Card</p>
                                <pre class="overflow-x-auto rounded bg-base-100 p-2 text-[10px] leading-relaxed text-base-content/70"><code>&lt;div class="rounded-box
       border border-base-300
       <span class="text-primary">bg-base-100 p-card shadow-card</span>"&gt;
    &lt;h3 class="font-semibold"&gt;Title&lt;/h3&gt;
    &lt;p class="text-sm
          text-base-content/70"&gt;Content&lt;/p&gt;
&lt;/div&gt;</code></pre>
                            </div>
                            <div class="rounded-lg border border-base-200 bg-base-200/50 p-4">
                                <p class="text-[10px] font-medium text-base-content/50 mb-2">🏷 Badge</p>
                                <pre class="overflow-x-auto rounded bg-base-100 p-2 text-[10px] leading-relaxed text-base-content/70"><code>&lt;span class="rounded-selector
       <span class="text-primary">bg-primary/10</span>
       <span class="text-primary">text-primary</span>
       px-3 py-1
       text-xs font-medium"&gt;
    New
&lt;/span&gt;</code></pre>
                            </div>
                            <div class="rounded-lg border border-base-200 bg-base-200/50 p-4">
                                <p class="text-[10px] font-medium text-base-content/50 mb-2">💬 Alert</p>
                                <pre class="overflow-x-auto rounded bg-base-100 p-2 text-[10px] leading-relaxed text-base-content/70"><code>&lt;div class="rounded-box
       <span class="text-primary">border border-info/20</span>
       <span class="text-primary">bg-info/10</span>
       <span class="text-primary">text-info</span>
       p-4 text-sm"&gt;
    ℹ Info message here.
&lt;/div&gt;</code></pre>
                            </div>
                            <div class="rounded-lg border border-base-200 bg-base-200/50 p-4">
                                <p class="text-[10px] font-medium text-base-content/50 mb-2">📝 Form Input</p>
                                <pre class="overflow-x-auto rounded bg-base-100 p-2 text-[10px] leading-relaxed text-base-content/70"><code>&lt;input class="rounded-field
       border border-base-300
       <span class="text-primary">bg-base-100</span>
       px-4 py-2.5 text-sm
       placeholder-<span class="text-primary">base-content/40</span>
       focus:border-primary
       focus:ring-2
       focus:ring-primary/20
       transition-colors"
       placeholder="Enter text"&gt;</code></pre>
                            </div>
                            <div class="rounded-lg border border-base-200 bg-base-200/50 p-4">
                                <p class="text-[10px] font-medium text-base-content/50 mb-2">📊 Section</p>
                                <pre class="overflow-x-auto rounded bg-base-100 p-2 text-[10px] leading-relaxed text-base-content/70"><code>&lt;section class="<span class="text-primary">p-section</span>
         bg-base-100"&gt;
    &lt;div class="mx-auto
         max-w-6xl"&gt;
        &lt;h2 class="text-3xl
             font-bold"&gt;Title&lt;/h2&gt;
    &lt;/div&gt;
&lt;/section&gt;</code></pre>
                            </div>
                        </div>
                    </div>

                    <div class="rounded-box border border-base-300 bg-base-100 p-5 shadow-card">
                        <h3 class="text-sm font-semibold">💡 Theme Switcher (JavaScript)</h3>
                        <pre class="mt-3 overflow-x-auto rounded-lg bg-base-200/50 p-3 text-xs leading-relaxed text-base-content/80"><code><span class="text-base-content/40">// Toggle dark mode</span>
function toggleDark() {
    var html = document.documentElement;
    var isDark = html.classList.toggle('dark');
    localStorage.setItem('dark-mode', isDark);
}

<span class="text-base-content/40">// Switch theme</span>
function setTheme(theme) {
    var html = document.documentElement;
    <span class="text-base-content/40">// Remove all theme classes</span>
    var themes = ['corporate-blue', 'healthcare-blue', /* ... all theme names */];
    themes.forEach(function(t) { html.classList.remove(t); });
    <span class="text-base-content/40">// Add new theme</span>
    if (theme !== 'light') html.classList.add(theme);
    localStorage.setItem('theme', theme);
}</code></pre>
                    </div>
                </div>
            </section>

            {{-- ===== LIVE DEMO LINK ===== --}}
            <section id="themes-demo" class="mb-14 scroll-mt-20">
                <h2 class="text-2xl font-bold">🎪 Live Demo</h2>
                <p class="mt-2 text-sm text-base-content/60">See all 200 themes in action with live-preview sections.</p>
                <a href="/" class="mt-4 inline-flex items-center gap-2 rounded-field bg-primary px-5 py-2.5 text-sm font-medium text-primary-content transition-all hover:bg-primary/80">
                    Open Theme Demo →
                </a>
            </section>

            {{-- ===== COMPONENT USAGE IN BLADE ===== --}}
            <section id="usage" class="mb-14 scroll-mt-20">
                <h2 class="text-2xl font-bold">💻 Usage in Blade</h2>
                <p class="mt-2 text-sm text-base-content/60">Using a component is as simple as calling an <code class="rounded bg-base-200 px-1.5 py-0.5 text-xs font-mono">x-*</code> tag in any Blade view.</p>

                {{-- Component Examples --}}
                <div class="mt-5 rounded-box border border-base-300 bg-base-100 p-5 shadow-sm">
                    <h3 id="usage-components" class="text-sm font-semibold mb-3">Basic Component Examples</h3>
                    <div class="rounded-lg overflow-hidden border border-base-200">
                        <div class="flex items-center gap-1.5 bg-base-200 px-4 py-2 border-b border-base-200"><span class="h-2.5 w-2.5 rounded-full bg-red-500/80"></span><span class="h-2.5 w-2.5 rounded-full bg-yellow-500/80"></span><span class="h-2.5 w-2.5 rounded-full bg-green-500/80"></span></div>
                        <pre class="p-4 text-xs font-mono text-base-content/70 leading-relaxed bg-base-100"><code>{{ $code_component }}</code></pre>
                    </div>
                </div>

                <div class="mt-5 rounded-box border border-base-300 bg-base-100 p-5 shadow-sm">
                    <h3 class="text-sm font-semibold mb-3">Full Page Example</h3>
                    <p class="text-xs text-base-content/60 mb-3">A complete form page using multiple components together:</p>
                    <div class="rounded-lg overflow-hidden border border-base-200">
                        <div class="flex items-center gap-1.5 bg-base-200 px-4 py-2 border-b border-base-200"><span class="h-2.5 w-2.5 rounded-full bg-red-500/80"></span><span class="h-2.5 w-2.5 rounded-full bg-yellow-500/80"></span><span class="h-2.5 w-2.5 rounded-full bg-green-500/80"></span></div>
                        <pre class="p-4 text-xs font-mono text-base-content/70 leading-relaxed bg-base-100"><code>{{ $code_full_page }}</code></pre>
                    </div>
                    <div class="mt-3 rounded-lg border border-primary/20 bg-primary/5 p-3">
                        <p class="text-xs text-primary">📌 <span class="font-medium">Tip:</span> All components are theme-aware. Switch themes by changing the class on <code class="rounded bg-primary/10 px-1 py-0.5 text-[10px]">&lt;html&gt;</code> and every component adapts instantly.</p>
                    </div>
                </div>

                {{-- Complete Page Example --}}
                <div class="mt-5 rounded-box border border-base-300 bg-base-100 p-5 shadow-sm">
                    <h3 id="usage-table" class="text-sm font-semibold mb-3">Available Blade Components</h3>
                    <div class="overflow-x-auto rounded-lg border border-base-200">
                        <table class="w-full text-xs">
                            <thead><tr class="bg-base-200 text-left text-base-content/50"><th class="px-4 py-2.5 font-medium">Component</th><th class="px-4 py-2.5 font-medium">Tag</th><th class="px-4 py-2.5 font-medium hidden sm:table-cell">Key Props</th><th class="px-4 py-2.5 font-medium hidden sm:table-cell">Interactive?</th></tr></thead>
                            <tbody class="text-base-content/70">
                                <tr class="border-t border-base-200"><td class="px-4 py-2">Button</td><td class="px-4 py-2"><code class="rounded bg-base-200 px-1 py-0.5 text-[10px]">x-button</code></td><td class="px-4 py-2 hidden sm:table-cell">variant, size, loading, disabled</td><td class="px-4 py-2 hidden sm:table-cell">✅ Click</td></tr>
                                <tr class="border-t border-base-200"><td class="px-4 py-2">Card</td><td class="px-4 py-2"><code class="rounded bg-base-200 px-1 py-0.5 text-[10px]">x-card</code></td><td class="px-4 py-2 hidden sm:table-cell">title, image, badge, shadow</td><td class="px-4 py-2 hidden sm:table-cell">✅ Hover</td></tr>
                                <tr class="border-t border-base-200"><td class="px-4 py-2">Alert</td><td class="px-4 py-2"><code class="rounded bg-base-200 px-1 py-0.5 text-[10px]">x-alert</code></td><td class="px-4 py-2 hidden sm:table-cell">type, dismissible, title, icon</td><td class="px-4 py-2 hidden sm:table-cell">✅ Dismiss</td></tr>
                                <tr class="border-t border-base-200"><td class="px-4 py-2">Modal</td><td class="px-4 py-2"><code class="rounded bg-base-200 px-1 py-0.5 text-[10px]">x-modal</code></td><td class="px-4 py-2 hidden sm:table-cell">size, title, closeable, footer</td><td class="px-4 py-2 hidden sm:table-cell">✅ Open/Close</td></tr>
                                <tr class="border-t border-base-200"><td class="px-4 py-2">Tabs</td><td class="px-4 py-2"><code class="rounded bg-base-200 px-1 py-0.5 text-[10px]">x-tabs</code></td><td class="px-4 py-2 hidden sm:table-cell">tabs array, active, variant</td><td class="px-4 py-2 hidden sm:table-cell">✅ Switch</td></tr>
                                <tr class="border-t border-base-200"><td class="px-4 py-2">Accordion</td><td class="px-4 py-2"><code class="rounded bg-base-200 px-1 py-0.5 text-[10px]">x-accordion</code></td><td class="px-4 py-2 hidden sm:table-cell">items, multiple, bordered</td><td class="px-4 py-2 hidden sm:table-cell">✅ Toggle</td></tr>
                                <tr class="border-t border-base-200"><td class="px-4 py-2">Input</td><td class="px-4 py-2"><code class="rounded bg-base-200 px-1 py-0.5 text-[10px]">x-input</code></td><td class="px-4 py-2 hidden sm:table-cell">type, name, label, error, icon</td><td class="px-4 py-2 hidden sm:table-cell">✅ Typing</td></tr>
                                <tr class="border-t border-base-200"><td class="px-4 py-2">Select</td><td class="px-4 py-2"><code class="rounded bg-base-200 px-1 py-0.5 text-[10px]">x-select</code></td><td class="px-4 py-2 hidden sm:table-cell">name, label, options, placeholder</td><td class="px-4 py-2 hidden sm:table-cell">✅ Select</td></tr>
                                <tr class="border-t border-base-200"><td class="px-4 py-2">Badge</td><td class="px-4 py-2"><code class="rounded bg-base-200 px-1 py-0.5 text-[10px]">x-badge</code></td><td class="px-4 py-2 hidden sm:table-cell">color, variant, size, dot</td><td class="px-4 py-2 hidden sm:table-cell">❌ Static</td></tr>
                                <tr class="border-t border-base-200"><td class="px-4 py-2">Dropdown</td><td class="px-4 py-2"><code class="rounded bg-base-200 px-1 py-0.5 text-[10px]">x-dropdown</code></td><td class="px-4 py-2 hidden sm:table-cell">label, items, align</td><td class="px-4 py-2 hidden sm:table-cell">✅ Open/Close</td></tr>
                                <tr class="border-t border-base-200"><td class="px-4 py-2">Line Chart</td><td class="px-4 py-2"><code class="rounded bg-base-200 px-1 py-0.5 text-[10px]">x-line-chart</code></td><td class="px-4 py-2 hidden sm:table-cell">labels, datasets, smooth, fill</td><td class="px-4 py-2 hidden sm:table-cell">✅ Animated</td></tr>
                                <tr class="border-t border-base-200"><td class="px-4 py-2">Bar Chart</td><td class="px-4 py-2"><code class="rounded bg-base-200 px-1 py-0.5 text-[10px]">x-bar-chart</code></td><td class="px-4 py-2 hidden sm:table-cell">labels, datasets, horizontal, stacked</td><td class="px-4 py-2 hidden sm:table-cell">✅ Animated</td></tr>
                                <tr class="border-t border-base-200"><td class="px-4 py-2">Pie Chart</td><td class="px-4 py-2"><code class="rounded bg-base-200 px-1 py-0.5 text-[10px]">x-pie-chart</code></td><td class="px-4 py-2 hidden sm:table-cell">labels, data, colors, doughnut</td><td class="px-4 py-2 hidden sm:table-cell">✅ Animated</td></tr>
                                <tr class="border-t border-base-200"><td class="px-4 py-2">Radar Chart</td><td class="px-4 py-2"><code class="rounded bg-base-200 px-1 py-0.5 text-[10px]">x-radar-chart</code></td><td class="px-4 py-2 hidden sm:table-cell">labels, datasets, showLegend</td><td class="px-4 py-2 hidden sm:table-cell">✅ Animated</td></tr>
                            </tbody>
                        </table>
                    </div>
                    <div class="mt-3 rounded-lg border border-accent/20 bg-accent/5 p-3">
                        <p class="text-xs text-accent">📘 <span class="font-medium">Full interactive demo:</span> Visit the <a href="/components-demo" class="underline">Component Atlas</a> to see every component with live previews and copyable code.</p>
                    </div>
                </div>
            </section>

            {{-- ===== CHARTS & GRAPHS ===== --}}
            <section id="charts" class="mb-14 scroll-mt-20">
                <h2 class="text-2xl font-bold">📊 Charts & Graphs</h2>
                <p class="mt-2 text-sm text-base-content/60">Chart.js integration via Blade components — zero JavaScript needed on your part.</p>

                <div class="mt-5 rounded-box border border-base-300 bg-base-100 p-5 shadow-sm">
                    <h3 id="charts-how" class="text-sm font-semibold mb-3">How Chart Components Work</h3>
                    <p class="text-xs text-base-content/60 mb-3">Each chart component accepts data via props and renders a canvas element. Chart.js is initialized automatically via inline scripts.</p>
                    <div class="rounded-lg overflow-hidden border border-base-200">
                        <div class="flex items-center gap-1.5 bg-base-200 px-4 py-2 border-b border-base-200"><span class="h-2.5 w-2.5 rounded-full bg-red-500/80"></span><span class="h-2.5 w-2.5 rounded-full bg-yellow-500/80"></span><span class="h-2.5 w-2.5 rounded-full bg-green-500/80"></span></div>
                        <pre class="p-4 text-xs font-mono text-base-content/70 leading-relaxed bg-base-100"><code>{{ $code_chart }}</code></pre>
                    </div>
                    <div class="mt-3 rounded-lg border border-primary/20 bg-primary/5 p-3">
                        <p class="text-xs text-primary">💡 <span class="font-medium">Tip:</span> Pass labels and datasets as JSON strings via <code class="rounded bg-primary/10 px-1 py-0.5 text-[10px]">:labels</code> and <code class="rounded bg-primary/10 px-1 py-0.5 text-[10px]">:datasets</code> props. Each dataset needs a label, data array, and optional color.</p>
                    </div>
                </div>

                <div class="mt-5 rounded-box border border-base-300 bg-base-100 p-5 shadow-sm">
                    <h3 class="text-sm font-semibold mb-3">Chart.js Initialization</h3>
                    <p class="text-xs text-base-content/60 mb-3">Register Chart.js in your <code class="rounded bg-base-200 px-1 py-0.5 text-[10px]">app.js</code>:</p>
                    <div class="rounded-lg overflow-hidden border border-base-200">
                        <div class="flex items-center gap-1.5 bg-base-200 px-4 py-2 border-b border-base-200"><span class="h-2.5 w-2.5 rounded-full bg-red-500/80"></span><span class="h-2.5 w-2.5 rounded-full bg-yellow-500/80"></span><span class="h-2.5 w-2.5 rounded-full bg-green-500/80"></span></div>
                        <pre class="p-4 text-xs font-mono text-base-content/70 leading-relaxed bg-base-100"><code>{{ $code_chartjs }}</code></pre>
                    </div>
                </div>

                <div class="mt-5 rounded-box border border-base-300 bg-base-100 p-5 shadow-sm">
                    <h3 id="charts-types" class="text-sm font-semibold mb-3">Available Chart Types</h3>
                    <div class="grid gap-4 sm:grid-cols-2">
                        <div class="rounded-lg border border-base-200 p-4">
                            <span class="text-lg mb-2 block">📈</span>
                            <h4 class="text-xs font-semibold">Line Chart <code class="rounded bg-base-200 px-1 py-0.5 text-[10px]">x-line-chart</code></h4>
                            <p class="mt-1 text-[10px] text-base-content/50">Trend lines, multiple datasets, smooth curves, fill area. Props: <code class="rounded bg-base-200 px-1 py-0.5 text-[9px]">smooth</code>, <code class="rounded bg-base-200 px-1 py-0.5 text-[9px]">fill</code>.</p>
                        </div>
                        <div class="rounded-lg border border-base-200 p-4">
                            <span class="text-lg mb-2 block">📊</span>
                            <h4 class="text-xs font-semibold">Bar Chart <code class="rounded bg-base-200 px-1 py-0.5 text-[10px]">x-bar-chart</code></h4>
                            <p class="mt-1 text-[10px] text-base-content/50">Vertical/horizontal bars, stacked groups. Props: <code class="rounded bg-base-200 px-1 py-0.5 text-[9px]">horizontal</code>, <code class="rounded bg-base-200 px-1 py-0.5 text-[9px]">stacked</code>.</p>
                        </div>
                        <div class="rounded-lg border border-base-200 p-4">
                            <span class="text-lg mb-2 block">🥧</span>
                            <h4 class="text-xs font-semibold">Pie / Doughnut <code class="rounded bg-base-200 px-1 py-0.5 text-[10px]">x-pie-chart</code></h4>
                            <p class="mt-1 text-[10px] text-base-content/50">Proportional data with percentage labels. Props: <code class="rounded bg-base-200 px-1 py-0.5 text-[9px]">doughnut</code>.</p>
                        </div>
                        <div class="rounded-lg border border-base-200 p-4">
                            <span class="text-lg mb-2 block">🕸️</span>
                            <h4 class="text-xs font-semibold">Radar Chart <code class="rounded bg-base-200 px-1 py-0.5 text-[10px]">x-radar-chart</code></h4>
                            <p class="mt-1 text-[10px] text-base-content/50">Multi-axis comparison, ideal for satisfaction scores.</p>
                        </div>
                    </div>
                </div>

                <div class="mt-5 rounded-box border border-base-300 bg-base-100 p-5 shadow-sm">
                    <h3 class="text-sm font-semibold mb-3">Live Dashboard</h3>
                    <p class="text-xs text-base-content/60 mb-3">The admin dashboard at <code class="rounded bg-base-200 px-1 py-0.5 text-[10px]">/admin</code> showcases all chart types:</p>
                    <div class="grid gap-3 sm:grid-cols-4 text-xs text-center">
                        <a href="/admin" class="rounded-field bg-primary/10 p-3 text-primary hover:bg-primary/20 transition-colors">📈 Revenue</a>
                        <a href="/admin" class="rounded-field bg-info/10 p-3 text-info hover:bg-info/20 transition-colors">👥 Patients</a>
                        <a href="/admin" class="rounded-field bg-success/10 p-3 text-success hover:bg-success/20 transition-colors">🏥 Departments</a>
                        <a href="/admin" class="rounded-field bg-warning/10 p-3 text-warning hover:bg-warning/20 transition-colors">⭐ Satisfaction</a>
                    </div>
                </div>
            </section>

            {{-- ===== CUSTOM COMPONENTS ===== --}}
            <section id="custom" class="mb-14 scroll-mt-20">
                <h2 class="text-2xl font-bold">🔧 Custom Components</h2>
                <p class="mt-2 text-sm text-base-content/60">Create your own reusable Blade components using this template.</p>

                <div class="mt-5 rounded-box border border-base-300 bg-base-100 p-5 shadow-sm">
                    <h3 class="text-sm font-semibold mb-3">Component Template</h3>
                    <p class="text-xs text-base-content/60 mb-3">Create <code class="rounded bg-base-200 px-1 py-0.5 text-[10px]">resources/views/components/my-button.blade.php</code>:</p>
                    <div class="rounded-lg overflow-hidden border border-base-200">
                        <div class="flex items-center gap-1.5 bg-base-200 px-4 py-2 border-b border-base-200"><span class="h-2.5 w-2.5 rounded-full bg-red-500/80"></span><span class="h-2.5 w-2.5 rounded-full bg-yellow-500/80"></span><span class="h-2.5 w-2.5 rounded-full bg-green-500/80"></span></div>
                        <pre class="p-4 text-xs font-mono text-base-content/70 leading-relaxed bg-base-100"><code>{{ $code_custom }}</code></pre>
                    </div>
                    <div class="mt-3 rounded-lg border border-accent/20 bg-accent/5 p-3">
                        <p class="text-xs text-accent">💡 <span class="font-medium">Key principles:</span> Use <code class="rounded bg-accent/10 px-1 py-0.5 text-[10px]">@@props</code> for defaults, <code class="rounded bg-accent/10 px-1 py-0.5 text-[10px]">$attributes->merge()</code> for class merging, <code class="rounded bg-accent/10 px-1 py-0.5 text-[10px]">@{{ $slot }}</code> for content, and theme variables (<code class="rounded bg-accent/10 px-1 py-0.5 text-[10px]">var(--color-primary)</code>) for theming.</p>
                    </div>
                </div>
            </section>

            {{-- ===== DEPLOYMENT ===== --}}
            <section id="deployment" class="mb-14 scroll-mt-20">
                <h2 class="text-2xl font-bold">🚢 Deployment</h2>
                <p class="mt-2 text-sm text-base-content/60">Production-ready checklist for deploying your app.</p>

                <div class="mt-5 rounded-box border border-base-300 bg-base-100 p-5 shadow-sm">
                    <div class="space-y-4">
                        <div class="flex items-start gap-3"><span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-field bg-success/10 text-[10px] font-bold text-success">1</span><div><p class="text-xs font-medium">Build frontend assets</p><p class="text-[10px] text-base-content/50"><code class="rounded bg-base-200 px-1 py-0.5 text-[9px]">npm run build</code> — compiles CSS and JS with Vite</p></div></div>
                        <div class="flex items-start gap-3"><span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-field bg-success/10 text-[10px] font-bold text-success">2</span><div><p class="text-xs font-medium">Cache routes</p><p class="text-[10px] text-base-content/50"><code class="rounded bg-base-200 px-1 py-0.5 text-[9px]">php artisan route:cache</code></p></div></div>
                        <div class="flex items-start gap-3"><span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-field bg-success/10 text-[10px] font-bold text-success">3</span><div><p class="text-xs font-medium">Cache config & views</p><p class="text-[10px] text-base-content/50"><code class="rounded bg-base-200 px-1 py-0.5 text-[9px]">php artisan config:cache</code> and <code class="rounded bg-base-200 px-1 py-0.5 text-[9px]">php artisan view:cache</code></p></div></div>
                        <div class="flex items-start gap-3"><span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-field bg-success/10 text-[10px] font-bold text-success">4</span><div><p class="text-xs font-medium">Set environment</p><p class="text-[10px] text-base-content/50">Set <code class="rounded bg-base-200 px-1 py-0.5 text-[9px]">APP_ENV=production</code> and <code class="rounded bg-base-200 px-1 py-0.5 text-[9px]">APP_DEBUG=false</code> in .env</p></div></div>
                        <div class="flex items-start gap-3"><span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-field bg-success/10 text-[10px] font-bold text-success">5</span><div><p class="text-xs font-medium">Run deployment commands</p><p class="text-[10px] text-base-content/50"><code class="rounded bg-base-200 px-1 py-0.5 text-[9px]">php artisan test</code> — verify all routes return 200</p><pre class="mt-2 p-2 rounded-lg bg-base-200/50 text-[10px] font-mono">{{ $code_deploy }}</pre></div></div>
                    </div>
                </div>
            </section>

            {{-- Footer --}}
            <footer class="border-t border-base-300 pt-6 text-center text-xs text-base-content/40">
                <p>Built with Tailwind CSS v4 · 200 themes · Each with dedicated light + dark variants</p>
            </footer>

        </div>
    </div>

    {{-- Dark mode toggle JS --}}
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            var darkBtn = document.getElementById('dark-toggle');
            var html = document.documentElement;
            var dmLabel = document.getElementById('dm-label');
            var dmLabelOn = document.getElementById('dm-label-on');

            function updateLabels(isDark) {
                dmLabel.textContent = isDark ? 'Dark' : 'Light';
                dmLabelOn.textContent = isDark ? 'Light' : 'Dark';
            }

            updateLabels(html.classList.contains('dark'));

            darkBtn.addEventListener('click', function() {
                var isDark = html.classList.toggle('dark');
                localStorage.setItem('theme-class', isDark ? 'light dark' : 'light');
                updateLabels(isDark);
            });
        });
    </script>

    @include('partials.toast')
</body>
</html>
