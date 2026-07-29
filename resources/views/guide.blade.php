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
    <title>CSS Architecture Guide — Learn CSS Organization & Layout</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @include('partials.font-preload')
</head>
<body class="bg-base-100 text-base-content font-sans">

    {{-- NAV --}}
    <header class="sticky top-0 z-50 border-b border-base-200/80 bg-base-100/80 backdrop-blur-lg">
        <div class="mx-auto flex max-w-7xl items-center justify-between px-4 py-3 sm:px-6">
            <div class="flex items-center gap-3">
                <a href="/" class="flex h-8 w-8 items-center justify-center rounded-field bg-gradient-to-br from-primary to-secondary text-xs font-bold text-white shadow-sm">L</a>
                <span class="text-sm font-semibold hidden sm:inline">CSS Guide</span>
                <span class="hidden rounded-selector bg-primary/10 px-2 py-0.5 text-[9px] font-medium text-primary sm:inline-block">v3.0</span>
            </div>
            <div class="flex items-center gap-2 sm:gap-3">
                <a href="/layouts" class="text-xs text-base-content/50 hover:text-base-content transition-colors">100 Layouts</a>
                <a href="/usage-guide" class="text-xs text-base-content/50 hover:text-base-content transition-colors">Usage</a>
                <a href="/responsive-patterns" class="text-xs text-base-content/50 hover:text-base-content transition-colors">Responsive</a>
                <a href="/docs" class="text-xs text-base-content/50 hover:text-base-content transition-colors">Docs</a>
                <a href="/components-demo" class="text-xs text-base-content/50 hover:text-base-content transition-colors">Components</a>
                <span class="text-base-content/20">|</span>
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
            <span class="inline-flex items-center gap-1.5 rounded-selector bg-primary/10 px-3 py-1 text-xs font-medium text-primary border border-primary/10">Comprehensive Reference · 30+ Sections · 100 Layouts</span>
            <h1 class="mt-6 text-4xl font-extrabold tracking-tight sm:text-5xl bg-gradient-to-r from-base-content via-primary to-secondary bg-clip-text text-transparent">
                CSS Architecture Guide
            </h1>
            <p class="mx-auto mt-4 max-w-3xl text-base sm:text-lg text-base-content/50 leading-relaxed">
                Everything you need to know about <strong class="text-base-content">creating, organizing, and scaling CSS</strong> —
                from folder structure and naming conventions to layout patterns, animations, and production best practices.
            </p>
            <div class="mt-6 flex flex-wrap justify-center gap-2 text-[9px]">
                <span class="rounded-selector bg-base-200 px-2 py-0.5 text-base-content/50">🧠 Architecture</span>
                <span class="rounded-selector bg-base-200 px-2 py-0.5 text-base-content/50">📂 Structure</span>
                <span class="rounded-selector bg-base-200 px-2 py-0.5 text-base-content/50">⚡ Tailwind v4</span>
                <span class="rounded-selector bg-base-200 px-2 py-0.5 text-base-content/50">🎨 @theme</span>
                <span class="rounded-selector bg-base-200 px-2 py-0.5 text-base-content/50">🔧 Utilities</span>
                <span class="rounded-selector bg-base-200 px-2 py-0.5 text-base-content/50">➡️ Flexbox</span>
                <span class="rounded-selector bg-base-200 px-2 py-0.5 text-base-content/50">🔲 Grid</span>
                <span class="rounded-selector bg-base-200 px-2 py-0.5 text-base-content/50">📱 Responsive</span>
                <span class="rounded-selector bg-base-200 px-2 py-0.5 text-base-content/50">🎬 Animations</span>
                <span class="rounded-selector bg-base-200 px-2 py-0.5 text-base-content/50">🎯 Specificity</span>
                <span class="rounded-selector bg-base-200 px-2 py-0.5 text-base-content/50">📐 Container Q.</span>
                <span class="rounded-selector bg-base-200 px-2 py-0.5 text-base-content/50">🎭 Variables</span>
                <span class="rounded-selector bg-base-200 px-2 py-0.5 text-base-content/50">🔬 Selectors</span>
                <span class="rounded-selector bg-base-200 px-2 py-0.5 text-base-content/50">🎨 OKLCH</span>
                <span class="rounded-selector bg-base-200 px-2 py-0.5 text-base-content/50">⚙ Functions</span>
                <span class="rounded-selector bg-base-200 px-2 py-0.5 text-base-content/50">🎠 Scroll Snap</span>
                <span class="rounded-selector bg-base-200 px-2 py-0.5 text-base-content/50">🎭 Subgrid</span>
                <span class="rounded-selector bg-base-200 px-2 py-0.5 text-base-content/50">📐 100 Layouts</span>
                <span class="rounded-selector bg-base-200 px-2 py-0.5 text-base-content/50">✅ Best Practices</span>
            </div>
        </div>
    </section>

    {{-- LAYOUT --}}
    <div class="mx-auto max-w-6xl px-4 py-8 sm:px-6 sm:py-12 lg:grid lg:grid-cols-[16rem_1fr] lg:gap-10">

        {{-- SIDEBAR --}}
        <nav class="hidden lg:block">
            <div class="sticky top-20 space-y-1 text-sm max-h-[calc(100vh-8rem)] overflow-y-auto scroll-sm">
                <div class="text-[9px] font-semibold uppercase tracking-widest text-base-content/30 mb-2 px-3">Getting Started</div>
                <a href="#intro" class="block rounded-field px-3 py-1.5 text-base-content/60 transition-colors hover:bg-base-200 hover:text-base-content">🧠 Introduction</a>
                <a href="#layered" class="block rounded-field px-3 py-1.5 text-base-content/60 transition-colors hover:bg-base-200 hover:text-base-content">🧅 Layered Architecture</a>
                <a href="#folder-structure" class="block rounded-field px-3 py-1.5 text-base-content/60 transition-colors hover:bg-base-200 hover:text-base-content">📂 Folder Structure</a>
                <div class="text-[9px] font-semibold uppercase tracking-widest text-base-content/30 mb-2 mt-4 px-3">Core Concepts</div>
                <a href="#tailwind-v4" class="block rounded-field px-3 py-1.5 text-base-content/60 transition-colors hover:bg-base-200 hover:text-base-content">⚡ Tailwind v4 CSS</a>
                <a href="#theme" class="block rounded-field px-3 py-1.5 text-base-content/60 transition-colors hover:bg-base-200 hover:text-base-content">🎨 @theme Directive</a>
                <a href="#utility" class="block rounded-field px-3 py-1.5 text-base-content/60 transition-colors hover:bg-base-200 hover:text-base-content">🔧 @utility Directive</a>
                <a href="#custom-variant" class="block rounded-field px-3 py-1.5 text-base-content/60 transition-colors hover:bg-base-200 hover:text-base-content">🎭 @custom-variant</a>
                <div class="text-[9px] font-semibold uppercase tracking-widest text-base-content/30 mb-2 mt-4 px-3">Layout</div>
                <a href="#flexbox" class="block rounded-field px-3 py-1.5 text-base-content/60 transition-colors hover:bg-base-200 hover:text-base-content">➡️ Flexbox</a>
                <a href="#grid" class="block rounded-field px-3 py-1.5 text-base-content/60 transition-colors hover:bg-base-200 hover:text-base-content">🔲 CSS Grid</a>
                <a href="#responsive" class="block rounded-field px-3 py-1.5 text-base-content/60 transition-colors hover:bg-base-200 hover:text-base-content">📱 Responsive Design</a>
                <a href="#css-variables" class="block rounded-field px-3 py-1.5 text-base-content/60 transition-colors hover:bg-base-200 hover:text-base-content">🎭 CSS Variables</a>
                <div class="text-[9px] font-semibold uppercase tracking-widest text-base-content/30 mb-2 mt-4 px-3">Advanced</div>
                <a href="#animations" class="block rounded-field px-3 py-1.5 text-base-content/60 transition-colors hover:bg-base-200 hover:text-base-content">🎬 Animations</a>
                <a href="#transitions" class="block rounded-field px-3 py-1.5 text-base-content/60 transition-colors hover:bg-base-200 hover:text-base-content">✨ Transitions</a>
                <a href="#selectors" class="block rounded-field px-3 py-1.5 text-base-content/60 transition-colors hover:bg-base-200 hover:text-base-content">🔬 CSS Selectors</a>
                <a href="#specificity" class="block rounded-field px-3 py-1.5 text-base-content/60 transition-colors hover:bg-base-200 hover:text-base-content">🎯 Specificity</a>
                <a href="#container-queries" class="block rounded-field px-3 py-1.5 text-base-content/60 transition-colors hover:bg-base-200 hover:text-base-content">📐 Container Queries</a>
                <a href="#oklch" class="block rounded-field px-3 py-1.5 text-base-content/60 transition-colors hover:bg-base-200 hover:text-base-content">🎨 OKLCH Colors</a>
                <a href="#css-functions" class="block rounded-field px-3 py-1.5 text-base-content/60 transition-colors hover:bg-base-200 hover:text-base-content">⚙ CSS Functions</a>
                <a href="#scroll-snap" class="block rounded-field px-3 py-1.5 text-base-content/60 transition-colors hover:bg-base-200 hover:text-base-content">🎠 Scroll Snap</a>
                <a href="#subgrid" class="block rounded-field px-3 py-1.5 text-base-content/60 transition-colors hover:bg-base-200 hover:text-base-content">🎭 Subgrid</a>
                <a href="#cascade-layers" class="block rounded-field px-3 py-1.5 text-base-content/60 transition-colors hover:bg-base-200 hover:text-base-content">🧅 Cascade Layers</a>
                <a href="#nesting" class="block rounded-field px-3 py-1.5 text-base-content/60 transition-colors hover:bg-base-200 hover:text-base-content">🪺 CSS Nesting</a>
                <a href="#filters" class="block rounded-field px-3 py-1.5 text-base-content/60 transition-colors hover:bg-base-200 hover:text-base-content">🌸 Filters & Effects</a>
                <a href="#layout-patterns" class="block rounded-field px-3 py-1.5 text-base-content/60 transition-colors hover:bg-base-200 hover:text-base-content">📐 100 Layout Patterns</a>
                <a href="#best-practices" class="block rounded-field px-3 py-1.5 text-base-content/60 transition-colors hover:bg-base-200 hover:text-base-content">✅ Best Practices</a>
                <div class="mt-4 pt-4 border-t border-base-200 space-y-1">
                    <a href="/layouts" class="block rounded-field px-3 py-1.5 text-primary font-medium hover:bg-primary/5">🎯 Browse 100 Layouts →</a>
                    <a href="/usage-guide" class="block rounded-field px-3 py-1.5 text-primary/70 font-medium hover:bg-primary/5">📖 Usage Guide →</a>
                </div>
            </div>
        </nav>

        {{-- MAIN CONTENT --}}
        <div class="min-w-0">

            {{-- INTRODUCTION --}}
            <section id="intro" class="mb-14 scroll-mt-20">
                <h2 class="text-2xl font-bold">🧠 Introduction to CSS Architecture</h2>
                <p class="mt-2 text-sm text-base-content/60 leading-relaxed">
                    CSS architecture is the way you <strong class="text-base-content">structure, organize, and scale</strong> your stylesheets.
                    Good CSS architecture means your styles are <strong class="text-base-content">predictable, maintainable, and performant</strong> —
                    whether you're building a tiny landing page or a massive SaaS application.
                </p>
                <div class="mt-6 grid gap-4 sm:grid-cols-3">
                    <div class="rounded-box border border-base-200 bg-base-100 p-4">
                        <span class="text-xl">🎯</span>
                        <h4 class="text-xs font-semibold mt-2">Predictable</h4>
                        <p class="text-[11px] text-base-content/50 mt-1">Adding new CSS doesn't break existing styles. No cascade surprises.</p>
                    </div>
                    <div class="rounded-box border border-base-200 bg-base-100 p-4">
                        <span class="text-xl">🔧</span>
                        <h4 class="text-xs font-semibold mt-2">Maintainable</h4>
                        <p class="text-[11px] text-base-content/50 mt-1">Anyone on the team can find and update styles without fear.</p>
                    </div>
                    <div class="rounded-box border border-base-200 bg-base-100 p-4">
                        <span class="text-xl">⚡</span>
                        <h4 class="text-xs font-semibold mt-2">Performant</h4>
                        <p class="text-[11px] text-base-content/50 mt-1">Selectors are efficient, specificity stays low, bundle is small.</p>
                    </div>
                </div>
                <div class="mt-4 rounded-lg border border-accent/20 bg-accent/5 p-4">
                    <p class="text-xs text-accent">💡 <strong>Key Principle:</strong> "A good CSS architecture is one that you can leave for 6 months, come back to, and immediately understand how to add a new feature."</p>
                </div>
            </section>

            {{-- LAYERED ARCHITECTURE --}}
            <section id="layered" class="mb-14 scroll-mt-20">
                <h2 class="text-2xl font-bold">🧅 Layered CSS Architecture</h2>
                <p class="mt-2 text-sm text-base-content/60">
                    This project uses a <strong class="text-base-content">4-layer architecture</strong>. Each layer has a single responsibility and imports in order.
                </p>
                <div class="mt-6 space-y-4">
                    <div class="rounded-box border border-base-200 bg-base-100 p-4">
                        <div class="flex items-start gap-3">
                            <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-field bg-primary/20 text-xs font-bold text-primary">1</span>
                            <div>
                                <code class="rounded bg-base-200 px-1.5 py-0.5 text-xs font-medium">@layer tokens</code>
                                <p class="mt-1 text-xs text-base-content/60"><strong>Design Tokens</strong> — Colors, typography, spacing, shadows. Everything is a CSS variable in <code class="rounded bg-base-200 px-1 py-0.5 text-[10px]">@theme { }</code>.</p>
                            </div>
                        </div>
                    </div>
                    <div class="rounded-box border border-base-200 bg-base-100 p-4">
                        <div class="flex items-start gap-3">
                            <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-field bg-secondary/20 text-xs font-bold text-secondary">2</span>
                            <div>
                                <code class="rounded bg-base-200 px-1.5 py-0.5 text-xs font-medium">@layer base</code>
                                <p class="mt-1 text-xs text-base-content/60"><strong>Base Layer</strong> — Font loading, print styles, depth utilities.</p>
                            </div>
                        </div>
                    </div>
                    <div class="rounded-box border border-base-200 bg-base-100 p-4">
                        <div class="flex items-start gap-3">
                            <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-field bg-accent/20 text-xs font-bold text-accent">3</span>
                            <div>
                                <code class="rounded bg-base-200 px-1.5 py-0.5 text-xs font-medium">@layer components</code>
                                <p class="mt-1 text-xs text-base-content/60"><strong>Component Layer</strong> — Reusable UI classes like buttons, cards, badges, alerts, modals.</p>
                            </div>
                        </div>
                    </div>
                    <div class="rounded-box border border-base-200 bg-base-100 p-4">
                        <div class="flex items-start gap-3">
                            <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-field bg-neutral/20 text-xs font-bold text-neutral-content">4</span>
                            <div>
                                <code class="rounded bg-base-200 px-1.5 py-0.5 text-xs font-medium">@utility + variants</code>
                                <p class="mt-1 text-xs text-base-content/60"><strong>Utilities</strong> — Custom utility shortcuts and theme variants.</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="mt-6 rounded-lg bg-base-200/50 p-4">
                    <p class="text-xs font-medium text-base-content/60 mb-2">📦 Import flow — how layers build on each other:</p>
                    <pre class="overflow-x-auto rounded-lg bg-base-100 p-3 text-xs leading-relaxed text-base-content/70"><code>app.css
├── @import "tailwindcss"            ← Tailwind framework
├── @import "./base/font.css"        ← Base: fonts, print
├── @import "./tokens/index.css"      ← Tokens: @theme variables
├── @import "./themes/index.css"      ← Themes: CSS variable overrides
├── @import "./components/index.css"  ← Components: .btn, .card, etc.
├── @import "./base/depth.css"       ← Utilities: @utility shortcuts
├── @custom-variant dark (...)       ← Variants: dark mode, themes
↑ Each layer builds on the previous one</code></pre>
                </div>
            </section>

            {{-- FOLDER STRUCTURE --}}
            <section id="folder-structure" class="mb-14 scroll-mt-20">
                <h2 class="text-2xl font-bold">📂 Folder Structure</h2>
                <p class="mt-2 text-sm text-base-content/60">The barrel file pattern — each directory has an <code class="rounded bg-base-200 px-1.5 py-0.5 text-xs">index.css</code> that imports all its sibling files.</p>
                <div class="mt-6 rounded-box border border-base-300 bg-base-100 p-5 shadow-sm">
                    <pre class="overflow-x-auto text-xs leading-relaxed text-base-content/80"><code><span class="text-base-content/40">resources/css/</span>
├── <span class="text-primary font-medium">app.css</span>                     ← Entry point
├── <span class="font-medium text-secondary">base/</span>
│   ├── <span class="text-primary">font.css</span>                   ← @font-face
│   ├── <span class="text-primary">print.css</span>                  ← Print stylesheet
│   └── <span class="text-primary">depth.css</span>                  ← @utility shortcuts
├── <span class="font-medium text-secondary">tokens/</span>
│   ├── <span class="text-primary">index.css</span>                  ← Barrel file
│   ├── <span class="text-primary">colors.css</span>                  ← --color-
│   ├── <span class="text-primary">typography.css</span>              ← --font-, --text-
│   ├── <span class="text-primary">spacing.css</span>                 ← --spacing-
│   ├── <span class="text-primary">shadows.css</span>                 ← --shadow-
│   └── <span class="text-primary">border.css</span>                  ← Border tokens
├── <span class="font-medium text-secondary">themes/</span>
│   ├── <span class="text-primary">index.css</span>                  ← Barrel file
│   ├── <span class="text-primary">lis-dark.css</span>                ← Dark mode
│   ├── <span class="text-primary">lis-{name}.css</span>              ← Hand-crafted themes
│   ├── <span class="text-primary">_all.css</span>                   ← 100 generated themes
│   ├── <span class="text-primary">_pro.css</span>                   ← 94 curated themes
│   └── <span class="text-primary">_extra.css</span>                  ← 500+ generated themes
└── <span class="font-medium text-secondary">components/</span>
    └── <span class="text-primary">index.css</span>                  ← All component classes</code></pre>
                </div>
            </section>

            {{-- TAILWIND v4 --}}
            <section id="tailwind-v4" class="mb-14 scroll-mt-20">
                <h2 class="text-2xl font-bold">⚡ Tailwind CSS v4: CSS-First Config</h2>
                <p class="mt-2 text-sm text-base-content/60">No more <code class="rounded bg-base-200 px-1.5 py-0.5 text-xs">tailwind.config.js</code>. Everything is now configured in CSS using native directives.</p>
                <div class="mt-6 grid gap-4 sm:grid-cols-3">
                    <div class="rounded-box border border-base-200 bg-base-100 p-4">
                        <span class="text-xl">❌</span>
                        <h4 class="text-xs font-semibold mt-2">Tailwind v3 (Old)</h4>
                        <pre class="mt-2 text-[10px] leading-relaxed text-base-content/50">// tailwind.config.js
module.exports = {
  theme: { extend: { colors: {
    primary: '#6366f1'
  }}}
}</pre>
                    </div>
                    <div class="rounded-box border border-base-200 bg-base-100 p-4 border-primary/20">
                        <span class="text-xl">✅</span>
                        <h4 class="text-xs font-semibold mt-2">Tailwind v4 (New)</h4>
                        <pre class="mt-2 text-[10px] leading-relaxed text-base-content/70">/* app.css */
@import "tailwindcss";
@theme {
  --color-primary: #6366f1;
}</pre>
                    </div>
                    <div class="rounded-box border border-base-200 bg-base-100 p-4 border-success/20">
                        <span class="text-xl">⚡</span>
                        <h4 class="text-xs font-semibold mt-2">Key Benefits</h4>
                        <ul class="mt-2 text-[11px] text-base-content/50 space-y-1">
                            <li>✓ No JS config file</li>
                            <li>✓ Faster builds</li>
                            <li>✓ Native CSS variables</li>
                            <li>✓ Portable between projects</li>
                            <li>✓ Works with any build tool</li>
                        </ul>
                    </div>
                </div>
                <div class="mt-4 rounded-lg border border-primary/20 bg-primary/[0.03] p-4">
                    <p class="text-xs font-medium text-primary mb-2">⚡ 3 Key Directives:</p>
                    <div class="grid gap-3 sm:grid-cols-3">
                        <div><code class="rounded bg-base-200 px-1.5 py-0.5 text-[10px] font-medium">@theme { }</code><p class="text-[10px] text-base-content/40 mt-1">Define design tokens → utility classes</p></div>
                        <div><code class="rounded bg-base-200 px-1.5 py-0.5 text-[10px] font-medium">@utility</code><p class="text-[10px] text-base-content/40 mt-1">Create custom utility classes</p></div>
                        <div><code class="rounded bg-base-200 px-1.5 py-0.5 text-[10px] font-medium">@custom-variant</code><p class="text-[10px] text-base-content/40 mt-1">Define theme/state variants</p></div>
                    </div>
                </div>
            </section>

            {{-- @THEME --}}
            <section id="theme" class="mb-14 scroll-mt-20">
                <h2 class="text-2xl font-bold">🎨 The <code class="rounded bg-base-200 px-2 py-0.5">@theme</code> Directive</h2>
                <p class="mt-2 text-sm text-base-content/60">Any CSS variable inside <code class="rounded bg-base-200 px-1.5 py-0.5 text-xs">@theme { }</code> automatically generates utility classes.</p>
                <div class="mt-6 grid gap-6 sm:grid-cols-2">
                    <div class="rounded-box border border-base-300 bg-base-100 p-4 shadow-sm">
                        <span class="rounded-selector bg-primary/10 px-2 py-0.5 text-[10px] font-medium text-primary">--color-*</span>
                        <pre class="mt-2 overflow-x-auto text-[10px] leading-relaxed text-base-content/70"><code>@theme {
  --color-primary: oklch(62% 0.20 48);
  --color-base-100: oklch(99% 0.004 258);
}
/* → bg-primary, text-primary, border-primary */</code></pre>
                    </div>
                    <div class="rounded-box border border-base-300 bg-base-100 p-4 shadow-sm">
                        <span class="rounded-selector bg-primary/10 px-2 py-0.5 text-[10px] font-medium text-primary">--font-* --text-*</span>
                        <pre class="mt-2 overflow-x-auto text-[10px] leading-relaxed text-base-content/70"><code>@theme {
  --font-sans: 'Poppins', system-ui, sans-serif;
  --text-xs: 0.75rem;
  --font-weight-semibold: 600;
}
/* → font-sans, text-xs, font-semibold */</code></pre>
                    </div>
                    <div class="rounded-box border border-base-300 bg-base-100 p-4 shadow-sm">
                        <span class="rounded-selector bg-primary/10 px-2 py-0.5 text-[10px] font-medium text-primary">--spacing-*</span>
                        <pre class="mt-2 overflow-x-auto text-[10px] leading-relaxed text-base-content/70"><code>@theme {
  --spacing-section: 5rem;
  --spacing-card: 1.5rem;
}
/* → p-section, m-card, gap-section */</code></pre>
                    </div>
                    <div class="rounded-box border border-base-300 bg-base-100 p-4 shadow-sm">
                        <span class="rounded-selector bg-primary/10 px-2 py-0.5 text-[10px] font-medium text-primary">--shadow-*</span>
                        <pre class="mt-2 overflow-x-auto text-[10px] leading-relaxed text-base-content/70"><code>@theme {
  --shadow-card: 0 1px 3px rgb(0 0 0 / 8%);
  --shadow-modal: 0 20px 60px rgb(0 0 0 / 15%);
}
/* → shadow-card, shadow-modal */</code></pre>
                    </div>
                </div>
                <div class="mt-4 rounded-lg border border-accent/20 bg-accent/5 p-4">
                    <p class="text-xs text-accent">💡 Naming convention: <code class="rounded bg-accent/10 px-1 py-0.5 text-[10px]">--{type}-{name}</code> — the type determines which utilities are generated.</p>
                </div>
            </section>

            {{-- @UTILITY --}}
            <section id="utility" class="mb-14 scroll-mt-20">
                <h2 class="text-2xl font-bold">🔧 <code class="rounded bg-base-200 px-2 py-0.5">@utility</code> Directive</h2>
                <p class="mt-2 text-sm text-base-content/60">Create custom utility classes that work alongside Tailwind's built-in utilities.</p>
                <div class="mt-6 rounded-box border border-base-300 bg-base-100 p-5 shadow-sm">
                    <pre class="overflow-x-auto text-xs leading-relaxed text-base-content/80"><code>@utility border-default {
    border-width: var(--border, 1px);
    border-style: solid;
    border-color: var(--color-base-300);
}

@utility border-depth {
    border-bottom-width: calc(var(--border, 1px) + 2px);
}

@utility depth-shadow {
    box-shadow: 0 1px 2px rgb(0 0 0 / calc(0.05 + 0.03 * var(--depth, 0))),
                0 2px 4px rgb(0 0 0 / calc(0.04 + 0.02 * var(--depth, 0)));
    transition: box-shadow 0.2s ease, transform 0.2s ease;
}</code></pre>
                </div>
            </section>

            {{-- @CUSTOM-VARIANT --}}
            <section id="custom-variant" class="mb-14 scroll-mt-20">
                <h2 class="text-2xl font-bold">🎭 <code class="rounded bg-base-200 px-2 py-0.5">@custom-variant</code></h2>
                <p class="mt-2 text-sm text-base-content/60">Create variants like <code class="rounded bg-base-200 px-1.5 py-0.5 text-xs">dark:</code> or <code class="rounded bg-base-200 px-1.5 py-0.5 text-xs">hover:</code>, but for your own themes.</p>
                <div class="mt-6 grid gap-4 sm:grid-cols-2">
                    <div class="rounded-box border border-base-300 bg-base-100 p-4 shadow-sm">
                        <pre class="mt-2 overflow-x-auto text-[10px] leading-relaxed text-base-content/70"><code>@custom-variant dark (&:where(.dark, .dark *));

&lt;div class="bg-base-100 dark:bg-base-900"&gt;
    Adapts in dark mode
&lt;/div&gt;</code></pre>
                    </div>
                    <div class="rounded-box border border-base-300 bg-base-100 p-4 shadow-sm">
                        <pre class="mt-2 overflow-x-auto text-[10px] leading-relaxed text-base-content/70"><code>@custom-variant hospital (&:where(.hospital, .hospital *));

&lt;div class="hospital:bg-primary"&gt;
    Hospital-only styles
&lt;/div&gt;</code></pre>
                    </div>
                </div>
                <div class="mt-4 rounded-lg border border-accent/20 bg-accent/5 p-4">
                    <p class="text-xs text-accent">💡 Variants compose: <code class="rounded bg-accent/10 px-1 py-0.5 text-[10px]">hospital:dark:bg-primary</code> only applies when BOTH hospital theme AND dark mode are active.</p>
                </div>
            </section>

            {{-- FLEXBOX --}}
            <section id="flexbox" class="mb-14 scroll-mt-20">
                <h2 class="text-2xl font-bold">➡️ Flexbox Layout Guide</h2>
                <p class="mt-2 text-sm text-base-content/60">1-dimensional layouts — rows OR columns. Best for navbars, centering, card rows, and component alignment.</p>
                <div class="mt-6 space-y-4">
                    <div class="rounded-box border border-base-200 bg-base-100 p-4">
                        <h4 class="text-xs font-semibold">1. Centering (Most Common)</h4>
                        <div class="mt-2 flex items-center justify-center h-12 rounded-lg bg-primary/[0.05] border border-primary/10"><span class="text-[10px] text-primary font-medium">Perfectly Centered</span></div>
                        <pre class="mt-2 overflow-x-auto text-[10px] leading-relaxed text-base-content/50">class="flex items-center justify-center"</pre>
                    </div>
                    <div class="rounded-box border border-base-200 bg-base-100 p-4">
                        <h4 class="text-xs font-semibold">2. Space Between (Navbar)</h4>
                        <div class="mt-2 flex items-center justify-between h-9 px-4 rounded-lg bg-secondary/[0.05] border border-secondary/10">
                            <span class="text-[10px] font-medium">Logo</span>
                            <div class="flex gap-3"><span class="text-[10px] text-base-content/50">Nav 1</span><span class="text-[10px] text-base-content/50">Nav 2</span></div>
                            <span class="text-[10px]">👤</span>
                        </div>
                        <pre class="mt-2 overflow-x-auto text-[10px] leading-relaxed text-base-content/50">class="flex items-center justify-between"</pre>
                    </div>
                    <div class="rounded-box border border-base-200 bg-base-100 p-4">
                        <h4 class="text-xs font-semibold">3. Wrapping Cards</h4>
                        <div class="mt-2 flex flex-wrap gap-2">
                            <span class="rounded-field bg-base-200 px-3 py-1.5 text-[10px]">Card 1</span>
                            <span class="rounded-field bg-base-200 px-3 py-1.5 text-[10px]">Card 2</span>
                            <span class="rounded-field bg-base-200 px-3 py-1.5 text-[10px]">Card 3</span>
                            <span class="rounded-field bg-base-200 px-3 py-1.5 text-[10px]">Card 4</span>
                        </div>
                        <pre class="mt-2 overflow-x-auto text-[10px] leading-relaxed text-base-content/50">class="flex flex-wrap gap-4"</pre>
                    </div>
                    <div class="rounded-box border border-base-200 bg-base-100 p-4">
                        <h4 class="text-xs font-semibold">4. Sticky Footer</h4>
                        <pre class="mt-2 overflow-x-auto text-[10px] leading-relaxed text-base-content/50">body { display: flex; flex-direction: column; min-height: 100dvh; }
main { flex: 1; }  /* pushes footer down */</pre>
                    </div>
                    <div class="rounded-box border border-base-200 bg-base-100 p-4">
                        <h4 class="text-xs font-semibold">5. Equal Height Columns (Card Row)</h4>
                        <div class="mt-2 flex gap-2">
                            <div class="flex-1 rounded bg-primary/10 p-2 text-[9px] text-center">All</div>
                            <div class="flex-1 rounded bg-secondary/10 p-2 text-[9px] text-center">Equal</div>
                            <div class="flex-1 rounded bg-accent/10 p-2 text-[9px] text-center">Height</div>
                        </div>
                        <pre class="mt-2 overflow-x-auto text-[10px] leading-relaxed text-base-content/50">class="flex gap-4"  →  children: class="flex-1"</pre>
                    </div>
                </div>
                <div class="mt-6 rounded-lg bg-base-200/50 p-4">
                    <p class="text-[10px] text-base-content/40">🔑 <strong>When Flexbox:</strong> Navigation bars, centering content, aligning items in a row/column, distributing space, wrapping collections, media objects, sticky footers.</p>
                </div>
            </section>

            {{-- CSS GRID --}}
            <section id="grid" class="mb-14 scroll-mt-20">
                <h2 class="text-2xl font-bold">🔲 CSS Grid Layout Guide</h2>
                <p class="mt-2 text-sm text-base-content/60">2-dimensional layouts — rows AND columns. Best for page structure, card grids, dashboards, and magazine layouts.</p>
                <div class="mt-6 space-y-4">
                    <div class="rounded-box border border-base-200 bg-base-100 p-4">
                        <h4 class="text-xs font-semibold">1. Equal Columns</h4>
                        <div class="mt-2 grid grid-cols-3 gap-2"><div class="rounded bg-primary/10 p-2 text-center text-[10px] text-primary">1</div><div class="rounded bg-primary/10 p-2 text-center text-[10px] text-primary">2</div><div class="rounded bg-primary/10 p-2 text-center text-[10px] text-primary">3</div></div>
                        <pre class="mt-2 overflow-x-auto text-[10px] leading-relaxed text-base-content/50">class="grid grid-cols-3 gap-4"</pre>
                    </div>
                    <div class="rounded-box border border-base-200 bg-base-100 p-4">
                        <h4 class="text-xs font-semibold">2. Auto-Fit (No Media Queries!)</h4>
                        <div class="mt-2 grid gap-2" style="grid-template-columns: repeat(auto-fit, minmax(6rem, 1fr));">
                            <div class="rounded bg-secondary/10 p-2 text-center text-[10px] text-secondary">Auto</div>
                            <div class="rounded bg-secondary/10 p-2 text-center text-[10px] text-secondary">Auto</div>
                            <div class="rounded bg-secondary/10 p-2 text-center text-[10px] text-secondary">Auto</div>
                            <div class="rounded bg-secondary/10 p-2 text-center text-[10px] text-secondary">Auto</div>
                        </div>
                        <pre class="mt-2 overflow-x-auto text-[10px] leading-relaxed text-base-content/50">grid-template-columns: repeat(auto-fit, minmax(16rem, 1fr))</pre>
                    </div>
                    <div class="rounded-box border border-base-200 bg-base-100 p-4">
                        <h4 class="text-xs font-semibold">3. Sidebar + Main</h4>
                        <div class="mt-2 grid grid-cols-[8rem_1fr] gap-2 min-h-[4rem]">
                            <div class="rounded bg-accent/10 p-2 text-[10px] text-accent flex items-center justify-center">Sidebar</div>
                            <div class="rounded bg-base-200 p-2 text-[10px] text-base-content/60 flex items-center justify-center">Main Content</div>
                        </div>
                        <pre class="mt-2 overflow-x-auto text-[10px] leading-relaxed text-base-content/50">class="grid grid-cols-[16rem_1fr]"</pre>
                    </div>
                    <div class="rounded-box border border-base-200 bg-base-100 p-4">
                        <h4 class="text-xs font-semibold">4. Holy Grail</h4>
                        <pre class="mt-2 overflow-x-auto text-[10px] leading-relaxed text-base-content/50">.page { display: grid; grid-template-rows: auto 1fr auto; min-height: 100dvh; }
.page-body { display: grid; grid-template-columns: 16rem 1fr; }</pre>
                    </div>
                    <div class="rounded-box border border-base-200 bg-base-100 p-4">
                        <h4 class="text-xs font-semibold">5. Named Grid Areas</h4>
                        <pre class="mt-2 overflow-x-auto text-[10px] leading-relaxed text-base-content/70"><code>/* Define areas */  
.layout {
    display: grid;
    grid-template-areas:
        "header  header"
        "sidebar main"
        "footer  footer";
    grid-template-columns: 16rem 1fr;
    grid-template-rows: auto 1fr auto;
    min-height: 100dvh;
}
.header  { grid-area: header; }
.sidebar { grid-area: sidebar; }
.main    { grid-area: main; }
.footer  { grid-area: footer; }</code></pre>
                    </div>
                </div>
                <div class="mt-6 rounded-lg bg-base-200/50 p-4">
                    <p class="text-[10px] text-base-content/40">🔑 <strong>When Grid:</strong> Full page layouts, card grids, dashboards, magazine layouts, anywhere you need both rows AND columns. Grid = layout; Flexbox = alignment.</p>
                </div>
            </section>

            {{-- RESPONSIVE --}}
            <section id="responsive" class="mb-14 scroll-mt-20">
                <h2 class="text-2xl font-bold">📱 Responsive Design Patterns</h2>
                <p class="mt-2 text-sm text-base-content/60">Mobile-first. Base styles target mobile, then <code class="rounded bg-base-200 px-1.5 py-0.5 text-xs">min-width</code> queries add complexity for larger screens.</p>
                <div class="mt-6 space-y-4">
                    <div class="rounded-box border border-base-200 bg-base-100 p-4">
                        <h4 class="text-xs font-semibold">Mobile-First Grid</h4>
                        <pre class="mt-2 overflow-x-auto text-[10px] leading-relaxed text-base-content/70"><code>/* Mobile: single column (default) */
/* Tablet: 2 columns */
@media (width >= 640px) { .grid { grid-template-columns: repeat(2, 1fr); } }
/* Desktop: 3 columns */
@media (width >= 1024px) { .grid { grid-template-columns: repeat(3, 1fr); } }</code></pre>
                    </div>
                    <div class="rounded-box border border-base-200 bg-base-100 p-4">
                        <h4 class="text-xs font-semibold">Breakpoints Used in This Project</h4>
                        <table class="mt-2 w-full text-[10px]">
                            <thead><tr class="text-left text-base-content/40"><th class="pb-1 pr-4 font-medium">Name</th><th class="pb-1 pr-4 font-medium">Min</th><th class="pb-1 font-medium">Target</th></tr></thead>
                            <tbody class="text-base-content/60">
                                <tr><td class="py-0.5 pr-4"><code class="rounded bg-base-200 px-1 py-0.5">sm</code></td><td class="pr-4">640px</td><td>Tablets</td></tr>
                                <tr><td class="py-0.5 pr-4"><code class="rounded bg-base-200 px-1 py-0.5">md</code></td><td class="pr-4">768px</td><td>Small laptops</td></tr>
                                <tr><td class="py-0.5 pr-4"><code class="rounded bg-base-200 px-1 py-0.5">lg</code></td><td class="pr-4">1024px</td><td>Desktops</td></tr>
                                <tr><td class="py-0.5 pr-4"><code class="rounded bg-base-200 px-1 py-0.5">xl</code></td><td class="pr-4">1280px</td><td>Large desktops</td></tr>
                            </tbody>
                        </table>
                    </div>
                    <div class="grid gap-3 sm:grid-cols-2">
                        <div class="rounded-box border border-base-200 bg-base-100 p-3">
                            <span class="text-[10px] font-medium">Stack → Row:</span>
                            <code class="block mt-1 text-[9px] text-base-content/50">class="flex flex-col sm:flex-row"</code>
                        </div>
                        <div class="rounded-box border border-base-200 bg-base-100 p-3">
                            <span class="text-[10px] font-medium">Hide on mobile:</span>
                            <code class="block mt-1 text-[9px] text-base-content/50">class="hidden lg:block"</code>
                        </div>
                        <div class="rounded-box border border-base-200 bg-base-100 p-3">
                            <span class="text-[10px] font-medium">Show on mobile:</span>
                            <code class="block mt-1 text-[9px] text-base-content/50">class="lg:hidden"</code>
                        </div>
                        <div class="rounded-box border border-base-200 bg-base-100 p-3">
                            <span class="text-[10px] font-medium">Responsive padding:</span>
                            <code class="block mt-1 text-[9px] text-base-content/50">class="px-4 sm:px-6 lg:px-8"</code>
                        </div>
                    </div>
                </div>
            </section>

            {{-- CSS VARIABLES --}}
            <section id="css-variables" class="mb-14 scroll-mt-20">
                <h2 class="text-2xl font-bold">🎭 CSS Custom Properties (Variables) Deep Dive</h2>
                <p class="mt-2 text-sm text-base-content/60">CSS variables are the foundation of this theme system. They cascade, they override, and they make theming trivial.</p>
                <div class="mt-6 grid gap-4 sm:grid-cols-2">
                    <div class="rounded-box border border-base-200 bg-base-100 p-4">
                        <h4 class="text-xs font-semibold">🔤 Declaration & Usage</h4>
                        <pre class="mt-2 overflow-x-auto text-[10px] leading-relaxed text-base-content/70"><code>/* Declare on any element */
:root {
    --color-primary: indigo;
}

/* Use with var() */
.button {
    background: var(--color-primary);
}

/* With fallback */
.special {
    color: var(--color-undefined, rebeccapurple);
}</code></pre>
                    </div>
                    <div class="rounded-box border border-base-200 bg-base-100 p-4">
                        <h4 class="text-xs font-semibold">🎯 Theming with Variables</h4>
                        <pre class="mt-2 overflow-x-auto text-[10px] leading-relaxed text-base-content/70"><code>/* Light theme (default) */
:root {
    --color-primary: oklch(55% 0.18 250);
    --color-base-100: oklch(99% 0.004 258);
}

/* Dark theme — just override */
.dark {
    --color-primary: oklch(70% 0.18 250);
    --color-base-100: oklch(18% 0.018 258);
}

/* Hospital theme — only what changes */
.hospital {
    --color-primary: oklch(60% 0.15 200);
}</code></pre>
                    </div>
                    <div class="rounded-box border border-base-200 bg-base-100 p-4">
                        <h4 class="text-xs font-semibold">🧮 Calculations with calc()</h4>
                        <pre class="mt-2 overflow-x-auto text-[10px] leading-relaxed text-base-content/70"><code>.card {
    padding: calc(var(--spacing-card) * 0.5);
    font-size: calc(var(--text-base) - 0.125rem);
}

/* Dynamic hover effect */
.button {
    --depth: 0;
    box-shadow: 0 calc(2px + var(--depth) * 4px) ...;
    transition: --depth 0.2s;
}
.button:hover { --depth: 1; }</code></pre>
                    </div>
                    <div class="rounded-box border border-base-200 bg-base-100 p-4">
                        <h4 class="text-xs font-semibold">🎨 color-mix() with Variables</h4>
                        <pre class="mt-2 overflow-x-auto text-[10px] leading-relaxed text-base-content/70"><code>/* Create tints and shades automatically */
.bg-primary-ghost {
    background: color-mix(
        in oklab,
        var(--color-primary) 10%,
        transparent
    );
}
/* Works with ANY theme variable! */</code></pre>
                    </div>
                </div>
                <div class="mt-4 rounded-lg border border-accent/20 bg-accent/5 p-4">
                    <p class="text-xs text-accent">💡 <strong>Key insight:</strong> CSS variables cascade. Define them once on <code class="rounded bg-accent/10 px-1 py-0.5 text-[10px]">:root</code>, then override only what changes per theme. This is how 200+ themes work with minimal code.</p>
                </div>
            </section>

            {{-- ANIMATIONS --}}
            <section id="animations" class="mb-14 scroll-mt-20">
                <h2 class="text-2xl font-bold">🎬 CSS Animations</h2>
                <p class="mt-2 text-sm text-base-content/60">CSS <code class="rounded bg-base-200 px-1.5 py-0.5 text-xs">@keyframes</code> and <code class="rounded bg-base-200 px-1.5 py-0.5 text-xs">animation</code> properties bring interfaces to life.</p>
                <div class="mt-6 space-y-4">
                    <div class="rounded-box border border-base-200 bg-base-100 p-4">
                        <h4 class="text-xs font-semibold">1. Fade In</h4>
                        <div class="mt-2 h-10 rounded-lg bg-primary/10 flex items-center justify-center text-[10px] text-primary animate-pulse">⚠️ fadeIn</div>
                        <pre class="mt-2 overflow-x-auto text-[10px] leading-relaxed text-base-content/70"><code>@keyframes fadeIn {
    from { opacity: 0; transform: translateY(0.5rem); }
    to   { opacity: 1; transform: translateY(0); }
}
.fade-in { animation: fadeIn 0.3s ease forwards; }</code></pre>
                    </div>
                    <div class="rounded-box border border-base-200 bg-base-100 p-4">
                        <h4 class="text-xs font-semibold">2. Slide In from Left</h4>
                        <pre class="mt-2 overflow-x-auto text-[10px] leading-relaxed text-base-content/70"><code>@keyframes slideInLeft {
    from { opacity: 0; transform: translateX(-100%); }
    to   { opacity: 1; transform: translateX(0); }
}
.sidebar-open { animation: slideInLeft 0.3s cubic-bezier(0.4, 0, 0.2, 1); }</code></pre>
                    </div>
                    <div class="rounded-box border border-base-200 bg-base-100 p-4">
                        <h4 class="text-xs font-semibold">3. Scale In (Modal)</h4>
                        <pre class="mt-2 overflow-x-auto text-[10px] leading-relaxed text-base-content/70"><code>@keyframes scaleIn {
    from { opacity: 0; transform: scale(0.95); }
    to   { opacity: 1; transform: scale(1); }
}
.modal-enter { animation: scaleIn 0.2s ease-out; }</code></pre>
                    </div>
                    <div class="rounded-box border border-base-200 bg-base-100 p-4">
                        <h4 class="text-xs font-semibold">4. Spinner / Rotate</h4>
                        <pre class="mt-2 overflow-x-auto text-[10px] leading-relaxed text-base-content/70"><code>@keyframes spin {
    to { transform: rotate(360deg); }
}
.spinner { animation: spin 1s linear infinite; }

/* Tailwind has animate-spin built in */</code></pre>
                    </div>
                    <div class="rounded-box border border-base-200 bg-base-100 p-4">
                        <h4 class="text-xs font-semibold">5. Skeleton Pulse</h4>
                        <pre class="mt-2 overflow-x-auto text-[10px] leading-relaxed text-base-content/70"><code>@keyframes pulse {
    0%, 100% { opacity: 1; }
    50% { opacity: 0.4; }
}
.skeleton { animation: pulse 2s ease-in-out infinite; }

/* Tailwind: class="animate-pulse bg-base-300 rounded" */</code></pre>
                    </div>
                    <div class="rounded-box border border-base-200 bg-base-100 p-4">
                        <h4 class="text-xs font-semibold">6. Shimmer (Skeleton Loading)</h4>
                        <pre class="mt-2 overflow-x-auto text-[10px] leading-relaxed text-base-content/70"><code>@keyframes shimmer {
    0% { background-position: 200% 0; }
    100% { background-position: -200% 0; }
}
.skeleton-shimmer {
    background: linear-gradient(90deg,
        var(--color-base-300) 25%,
        var(--color-base-200) 50%,
        var(--color-base-300) 75%);
    background-size: 200% 100%;
    animation: shimmer 1.5s infinite;
}</code></pre>
                    </div>
                </div>
                <div class="mt-4 rounded-lg border border-accent/20 bg-accent/5 p-4">
                    <p class="text-xs text-accent">💡 <strong>Performance tip:</strong> Prefer <code class="rounded bg-accent/10 px-1 py-0.5 text-[10px]">transform</code> and <code class="rounded bg-accent/10 px-1 py-0.5 text-[10px]">opacity</code> animations — they run on the compositor thread without triggering layout or paint. Never animate <code class="rounded bg-accent/10 px-1 py-0.5 text-[10px]">width</code>, <code class="rounded bg-accent/10 px-1 py-0.5 text-[10px]">height</code>, or <code class="rounded bg-accent/10 px-1 py-0.5 text-[10px]">top</code>/<code class="rounded bg-accent/10 px-1 py-0.5 text-[10px]">left</code>.</p>
                </div>
            </section>

            {{-- TRANSITIONS --}}
            <section id="transitions" class="mb-14 scroll-mt-20">
                <h2 class="text-2xl font-bold">✨ CSS Transitions</h2>
                <p class="mt-2 text-sm text-base-content/60">Smooth state changes — hover, focus, active, and class toggles.</p>
                <div class="mt-6 grid gap-4 sm:grid-cols-2">
                    <div class="rounded-box border border-base-200 bg-base-100 p-4">
                        <h4 class="text-xs font-semibold">Basic Hover Transition</h4>
                        <pre class="mt-2 overflow-x-auto text-[10px] leading-relaxed text-base-content/70"><code>.button {
    background: var(--color-primary);
    transition: background 0.2s ease;
}
.button:hover {
    background: color-mix(
        in oklab, var(--color-primary) 85%, #000
    );
}</code></pre>
                    </div>
                    <div class="rounded-box border border-base-200 bg-base-100 p-4">
                        <h4 class="text-xs font-semibold">Multiple Properties</h4>
                        <pre class="mt-2 overflow-x-auto text-[10px] leading-relaxed text-base-content/70"><code>.card {
    transition:
        transform 0.2s cubic-bezier(0.34, 1.56, 0.64, 1),
        box-shadow 0.2s ease,
        opacity 0.2s ease;
}
.card:hover {
    transform: translateY(-4px) scale(1.02);
    box-shadow: 0 12px 24px ...;
}</code></pre>
                    </div>
                    <div class="rounded-box border border-base-200 bg-base-100 p-4">
                        <h4 class="text-xs font-semibold">Spring Effect</h4>
                        <pre class="mt-2 overflow-x-auto text-[10px] leading-relaxed text-base-content/70"><code>.spring-btn {
    transition: transform 0.3s cubic-bezier(0.34, 1.56, 0.64, 1);
}
.spring-btn:active {
    transform: scale(0.97);
}
/* The cubic-bezier creates an overshoot effect */</code></pre>
                    </div>
                    <div class="rounded-box border border-base-200 bg-base-100 p-4">
                        <h4 class="text-xs font-semibold">Delayed Reveal</h4>
                        <pre class="mt-2 overflow-x-auto text-[10px] leading-relaxed text-base-content/70"><code>.stagger-item:nth-child(1) { transition-delay: 0ms; }
.stagger-item:nth-child(2) { transition-delay: 50ms; }
.stagger-item:nth-child(3) { transition-delay: 100ms; }
.stagger-item:nth-child(4) { transition-delay: 150ms; }
/* Creates a cascading reveal effect */</code></pre>
                    </div>
                </div>
            </section>

            {{-- SELECTORS --}}
            <section id="selectors" class="mb-14 scroll-mt-20">
                <h2 class="text-2xl font-bold">🔬 CSS Selectors Reference</h2>
                <p class="mt-2 text-sm text-base-content/60">A practical reference for the most useful CSS selectors.</p>
                <div class="mt-6 overflow-x-auto rounded-box border border-base-200">
                    <table class="w-full text-[10px]">
                        <thead><tr class="bg-base-200/70 text-left"><th class="px-4 py-2.5 font-medium">Selector</th><th class="px-4 py-2.5 font-medium">Example</th><th class="px-4 py-2.5 font-medium">What it Selects</th></tr></thead>
                        <tbody>
                            <tr class="border-t border-base-200"><td class="px-4 py-2 font-mono">*</td><td class="px-4 py-2"><code class="rounded bg-base-200 px-1 py-0.5">* { box-sizing: border-box; }</code></td><td class="px-4 py-2 text-base-content/50">All elements</td></tr>
                            <tr class="border-t border-base-200"><td class="px-4 py-2 font-mono">.class</td><td class="px-4 py-2"><code class="rounded bg-base-200 px-1 py-0.5">.btn { }</code></td><td class="px-4 py-2 text-base-content/50">Elements with class</td></tr>
                            <tr class="border-t border-base-200"><td class="px-4 py-2 font-mono">#id</td><td class="px-4 py-2"><code class="rounded bg-base-200 px-1 py-0.5">#header { }</code></td><td class="px-4 py-2 text-base-content/50">Element with ID (high specificity)</td></tr>
                            <tr class="border-t border-base-200"><td class="px-4 py-2 font-mono">[attr]</td><td class="px-4 py-2"><code class="rounded bg-base-200 px-1 py-0.5">[disabled] { }</code></td><td class="px-4 py-2 text-base-content/50">Elements with attribute</td></tr>
                            <tr class="border-t border-base-200"><td class="px-4 py-2 font-mono">:nth-child()</td><td class="px-4 py-2"><code class="rounded bg-base-200 px-1 py-0.5">tr:nth-child(even) { }</code></td><td class="px-4 py-2 text-base-content/50">Alternating rows</td></tr>
                            <tr class="border-t border-base-200"><td class="px-4 py-2 font-mono">:not()</td><td class="px-4 py-2"><code class="rounded bg-base-200 px-1 py-0.5">.btn:not(:disabled) { }</code></td><td class="px-4 py-2 text-base-content/50">Negation</td></tr>
                            <tr class="border-t border-base-200"><td class="px-4 py-2 font-mono">:has()</td><td class="px-4 py-2"><code class="rounded bg-base-200 px-1 py-0.5">.card:has(img) { }</code></td><td class="px-4 py-2 text-base-content/50">Parent containing a child (modern!)</td></tr>
                            <tr class="border-t border-base-200"><td class="px-4 py-2 font-mono">:is()</td><td class="px-4 py-2"><code class="rounded bg-base-200 px-1 py-0.5">:is(h1, h2, h3) { }</code></td><td class="px-4 py-2 text-base-content/50">Group multiple selectors</td></tr>
                            <tr class="border-t border-base-200"><td class="px-4 py-2 font-mono">:where()</td><td class="px-4 py-2"><code class="rounded bg-base-200 px-1 py-0.5">:where(.btn, .card) { }</code></td><td class="px-4 py-2 text-base-content/50">Like :is() but zero specificity</td></tr>
                            <tr class="border-t border-base-200"><td class="px-4 py-2 font-mono">> *</td><td class="px-4 py-2"><code class="rounded bg-base-200 px-1 py-0.5">.flex > * { flex: 1; }</code></td><td class="px-4 py-2 text-base-content/50">All direct children</td></tr>
                            <tr class="border-t border-base-200"><td class="px-4 py-2 font-mono">+</td><td class="px-4 py-2"><code class="rounded bg-base-200 px-1 py-0.5">h2 + p { }</code></td><td class="px-4 py-2 text-base-content/50">Adjacent sibling</td></tr>
                            <tr class="border-t border-base-200"><td class="px-4 py-2 font-mono">~</td><td class="px-4 py-2"><code class="rounded bg-base-200 px-1 py-0.5">h2 ~ p { }</code></td><td class="px-4 py-2 text-base-content/50">General sibling</td></tr>
                        </tbody>
                    </table>
                </div>
                <div class="mt-4 rounded-lg border border-accent/20 bg-accent/5 p-4">
                    <p class="text-xs text-accent">💡 <strong>Modern tip:</strong> Use <code class="rounded bg-accent/10 px-1 py-0.5 text-[10px]">:has()</code> as a \"parent selector\" — e.g., <code class="rounded bg-accent/10 px-1 py-0.5 text-[10px]">.card:has(.badge)</code> to style cards that contain a badge. Supported in all modern browsers (2024+).</p>
                </div>
            </section>

            {{-- SPECIFICITY --}}
            <section id="specificity" class="mb-14 scroll-mt-20">
                <h2 class="text-2xl font-bold">🎯 CSS Specificity</h2>
                <p class="mt-2 text-sm text-base-content/60">Understanding specificity is the key to writing CSS that doesn't fight itself.</p>
                <div class="mt-6 grid gap-4 sm:grid-cols-2">
                    <div class="rounded-box border border-base-200 bg-base-100 p-4">
                        <h4 class="text-xs font-semibold">Specificity Calculator</h4>
                        <pre class="mt-2 overflow-x-auto text-[10px] leading-relaxed text-base-content/70"><code>/* (0, 0, 0)  → 0 */
* { }               /* universal selector */

/* (0, 0, 1)  → 1 */
p { }               /* element */
::before { }        /* pseudo-element */

/* (0, 1, 0)  → 10 */
.btn { }            /* class, attribute, pseudo-class */
[hidden] { }
:hover { }

/* (1, 0, 0)  → 100 */
#header { }         /* ID */

/* (1, 1, 1)  → 111 */
#nav .item a { }

/* Inline style → 1000 (avoid!) */</code></pre>
                    </div>
                    <div class="rounded-box border border-base-200 bg-base-100 p-4">
                        <h4 class="text-xs font-semibold">Winning Specificity Battles</h4>
                        <pre class="mt-2 overflow-x-auto text-[10px] leading-relaxed text-base-content/70"><code>/* ❌ Too specific — hard to override */
#sidebar .widget-list .item .link { }

/* ✅ Better — just enough specificity */
.widget-link { }

/* ❌ Don't use !important as a crutch */
.special { color: red !important; }

/* ✅ Better — increase specificity properly */
.widget-link.special { color: red; }

/* 🎯 Best: use @layer for control */
@layer base { a { color: blue; } }
@layer components { .link { color: green; } }
/* Layer order determines winner */</code></pre>
                    </div>
                </div>
                <div class="mt-4 rounded-lg border border-accent/20 bg-accent/5 p-4">
                    <p class="text-xs text-accent">💡 <strong>Rule of thumb:</strong> Keep specificity as low as possible. Prefer classes over IDs. Use <code class="rounded bg-accent/10 px-1 py-0.5 text-[10px]">@layer</code> to control precedence without fighting specificity.</p>
                </div>
            </section>

            {{-- CONTAINER QUERIES --}}
            <section id="container-queries" class="mb-14 scroll-mt-20">
                <h2 class="text-2xl font-bold">📐 Container Queries</h2>
                <p class="mt-2 text-sm text-base-content/60">The most powerful CSS feature since Grid. Container queries let components respond to their <strong class="text-base-content">own container's size</strong>, not the viewport.</p>
                <div class="mt-6 grid gap-4 sm:grid-cols-2">
                    <div class="rounded-box border border-base-200 bg-base-100 p-4">
                        <h4 class="text-xs font-semibold">Basic Container Query</h4>
                        <pre class="mt-2 overflow-x-auto text-[10px] leading-relaxed text-base-content/70"><code>/* Define the container */
.card-container {
    container-type: inline-size;
    container-name: card;
}

/* Query the container */
@container card (min-width: 400px) {
    .card {
        display: grid;
        grid-template-columns: 1fr 1fr;
    }
}

/* Small container: stack vertically */
@container card (max-width: 399px) {
    .card {
        display: flex;
        flex-direction: column;
    }
}</code></pre>
                    </div>
                    <div class="rounded-box border border-base-200 bg-base-100 p-4">
                        <h4 class="text-xs font-semibold">Container Query Units</h4>
                        <pre class="mt-2 overflow-x-auto text-[10px] leading-relaxed text-base-content/70"><code>/* New units relative to container */
.cqw — 1% of container width
.cqh — 1% of container height
.cqi — 1% of container inline size
.cqb — 1% of container block size
.cqmin — smaller of cqi/cqb
.cqmax — larger of cqi/cqb

/* Example */
.card-title {
    font-size: clamp(1rem, 4cqi, 2rem);
    /* Font scales with container! */
}</code></pre>
                    </div>
                </div>
                <div class="mt-4 rounded-lg border border-accent/20 bg-accent/5 p-4">
                    <p class="text-xs text-accent">💡 <strong>Container Queries vs Media Queries:</strong> Media queries respond to the <strong class="text-accent">viewport</strong>. Container queries respond to the <strong class="text-accent">parent element</strong>. A card component can look great whether it's in a narrow sidebar or a wide main area — without knowing where it's placed.</p>
                </div>
            </section>

            {{-- OKLCH --}}
            <section id="oklch" class="mb-14 scroll-mt-20">
                <h2 class="text-2xl font-bold">🎨 OKLCH Color Space</h2>
                <p class="mt-2 text-sm text-base-content/60">OKLCH is a <strong class="text-base-content">perceptually uniform</strong> color space — unlike hex or RGB, lightening/darkening produces natural results.</p>
                <div class="mt-6 grid gap-4 sm:grid-cols-2">
                    <div class="rounded-box border border-base-200 bg-base-100 p-4">
                        <h4 class="text-xs font-semibold">OKLCH Syntax</h4>
                        <pre class="mt-2 overflow-x-auto text-[10px] leading-relaxed text-base-content/70"><code>/* oklch(Lightness Chroma Hue) */
oklch(62% 0.20 48)
/*   ↑       ↑      ↑
 *   Lightness (0-100%)
 *   Chroma/Saturation (0-0.4)
 *   Hue angle (0-360)
 */

/* Examples */
--color-primary: oklch(55% 0.18 250);    /* Blue */
--color-primary: oklch(62% 0.20 48);     /* Orange/Red */
--color-primary: oklch(50% 0.15 160);    /* Green */</code></pre>
                    </div>
                    <div class="rounded-box border border-base-200 bg-base-100 p-4">
                        <h4 class="text-xs font-semibold">Why OKLCH is Better</h4>
                        <div class="mt-2 space-y-2 text-[10px] text-base-content/60">
                            <p><strong>Perceptually uniform:</strong> A 10% lightness change looks like a 10% change across all hues. With HSL, yellow and blue behave differently.</p>
                            <p><strong>Easy theming:</strong> Just tweak lightness and hue to create theme variants. Keep chroma constant for cohesive palettes.</p>
                            <p><strong>Accessible:</strong> OKLCH lightness directly maps to perceived contrast — making WCAG compliance easier to reason about.</p>
                        </div>
                    </div>
                </div>
                <div class="mt-4 rounded-lg border border-accent/20 bg-accent/5 p-4">
                    <p class="text-xs text-accent">💡 <strong>color-mix() in OKLCH:</strong> <code class="rounded bg-accent/10 px-1 py-0.5 text-[10px]">color-mix(in oklab, var(--color-primary) 85%, black)</code> creates a darkened version that looks natural — impossible to do reliably with hex or RGB.</p>
                </div>
            </section>

            {{-- CSS FUNCTIONS --}}
            <section id="css-functions" class="mb-14 scroll-mt-20">
                <h2 class="text-2xl font-bold">⚙ CSS Functions Reference</h2>
                <p class="mt-2 text-sm text-base-content/60">Modern CSS functions that make layouts fluid and responsive without JavaScript.</p>
                <div class="mt-6 grid gap-4 sm:grid-cols-2">
                    <div class="rounded-box border border-base-200 bg-base-100 p-4">
                        <h4 class="text-xs font-semibold">clamp() — Fluid Sizing</h4>
                        <pre class="mt-2 overflow-x-auto text-[10px] leading-relaxed text-base-content/70"><code>/* Font scales between 1rem and 2rem, 3% of viewport */
font-size: clamp(1rem, 3vw + 0.5rem, 2rem);

/* Card width: min 16rem, max 1fr, ideally 25% of viewport */
width: clamp(16rem, 25vw, 1fr);

/* Padding: fluid but bounded */
padding: clamp(1rem, 2vw, 2rem);</code></pre>
                    </div>
                    <div class="rounded-box border border-base-200 bg-base-100 p-4">
                        <h4 class="text-xs font-semibold">min() / max()</h4>
                        <pre class="mt-2 overflow-x-auto text-[10px] leading-relaxed text-base-content/70"><code>/* Container: at most 72rem, or full width minus padding */
max-width: min(72rem, 100% - 2rem);

/* Font: at least 1rem */
font-size: max(1rem, 2vw);

/* Grid: no wider than container, min 16rem per column */
grid-template-columns: repeat(
    auto-fill,
    minmax(min(16rem, 100%), 1fr)
);</code></pre>
                    </div>
                    <div class="rounded-box border border-base-200 bg-base-100 p-4">
                        <h4 class="text-xs font-semibold">calc() — Calculations</h4>
                        <pre class="mt-2 overflow-x-auto text-[10px] leading-relaxed text-base-content/70"><code>/* Mix units */
width: calc(100% - 2rem);
height: calc(100dvh - 4rem);

/* With CSS variables */
padding: calc(var(--spacing) * 2);

/* Complex calc */
--card-height: calc(
    (var(--content-height) + var(--padding) * 2) * var(--count)
);</code></pre>
                    </div>
                    <div class="rounded-box border border-base-200 bg-base-100 p-4">
                        <h4 class="text-xs font-semibold">Using in @theme</h4>
                        <pre class="mt-2 overflow-x-auto text-[10px] leading-relaxed text-base-content/70"><code>@theme {
    --text-fluid-sm: clamp(0.8rem, 2vw, 1rem);
    --text-fluid-lg: clamp(1.5rem, 4vw, 3rem);
    --spacing-fluid: clamp(1rem, 3vw, 3rem);
}
/* → text-fluid-sm, text-fluid-lg, p-fluid, m-fluid */</code></pre>
                    </div>
                </div>
            </section>

            {{-- SCROLL SNAP --}}
            <section id="scroll-snap" class="mb-14 scroll-mt-20">
                <h2 class="text-2xl font-bold">🎠 CSS Scroll Snap</h2>
                <p class="mt-2 text-sm text-base-content/60">Create performant, native-feeling carousels and scroll experiences — zero JavaScript needed.</p>
                <div class="mt-6 rounded-box border border-base-200 bg-base-100 p-4">
                    <pre class="overflow-x-auto text-xs leading-relaxed text-base-content/70"><code>/* Container: enable scroll snap */
.carousel {
    display: flex;
    gap: 1rem;
    overflow-x: auto;
    scroll-snap-type: x mandatory;    /* ← snap to items */
    -webkit-overflow-scrolling: touch; /* ← smooth iOS scroll */
}

/* Items: snap alignment */
.carousel-item {
    flex-shrink: 0;
    width: 80%;
    scroll-snap-align: center;         /* ← snap to center */
}

/* Vertical snap (full page sections) */
.page-sections {
    height: 100dvh;
    overflow-y: scroll;
    scroll-snap-type: y mandatory;
}
.section {
    height: 100dvh;
    scroll-snap-align: start;
}

/* Scroll padding for offset */
.snap-container {
    scroll-padding: 2rem;
    scroll-margin: 2rem;
}</code></pre>
                </div>
                <div class="mt-4 rounded-lg border border-accent/20 bg-accent/5 p-4">
                    <p class="text-xs text-accent">💡 <strong>No libraries needed!</strong> CSS scroll snap works in all modern browsers. Use <code class="rounded bg-accent/10 px-1 py-0.5 text-[10px]">scrollbar-width: thin</code> for subtle scrollbars that don't break the design.</p>
                </div>
            </section>

            {{-- SUBGRID --}}
            <section id="subgrid" class="mb-14 scroll-mt-20">
                <h2 class="text-2xl font-bold">🎭 CSS Subgrid</h2>
                <p class="mt-2 text-sm text-base-content/60">Subgrid lets nested elements align to their <strong class="text-base-content">parent grid's</strong> tracks — perfect for cards in a grid that need aligned children.</p>
                <div class="mt-6 rounded-box border border-base-200 bg-base-100 p-4">
                    <pre class="overflow-x-auto text-xs leading-relaxed text-base-content/70"><code>/* Parent grid */
.card-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    grid-template-rows: auto 1fr auto;  /* header, content, footer */
    gap: 1rem;
}

/* Each card is a subgrid — children align to parent tracks */
.card {
    display: grid;
    grid-row: span 3;                   /* spans header+content+footer */
    grid-template-rows: subgrid;        /* ← inherits parent rows! */
    border: 1px solid var(--color-base-200);
    border-radius: var(--radius-box);
}

/* Now ALL card headers are aligned, ALL footers are aligned */
.card-header { grid-row: 1; }
.card-body   { grid-row: 2; }
.card-footer { grid-row: 3; }

/* Before subgrid: cards had independent heights */
/* After subgrid: everything aligns perfectly */</code></pre>
                </div>
                <div class="mt-4 rounded-lg border border-accent/20 bg-accent/5 p-4">
                    <p class="text-xs text-accent">💡 <strong>Perfect for:</strong> Card grids where buttons should be aligned at the bottom, pricing tables where feature lists should align, dashboard cards with consistent header/footer layout. Supported in all modern browsers (Safari 16+, Chrome 117+, Firefox 71+).</p>
                </div>
            </section>

            {{-- CASCADE LAYERS --}}
            <section id="cascade-layers" class="mb-14 scroll-mt-20">
                <h2 class="text-2xl font-bold">🧅 @layer — Cascade Layers</h2>
                <p class="mt-2 text-sm text-base-content/60">CSS Cascade Layers (<code class="rounded bg-base-200 px-1.5 py-0.5 text-xs">@layer</code>) give you explicit control over which styles win — regardless of specificity.</p>
                <div class="mt-6 rounded-box border border-base-200 bg-base-100 p-4">
                    <pre class="overflow-x-auto text-xs leading-relaxed text-base-content/70"><code>/* 1. Define layer order (first declared = lowest priority) */
@layer reset, base, tokens, components, utilities;

/* 2. Put styles in layers */
@layer reset {
    * { margin: 0; padding: 0; }
}

@layer base {
    body { font-family: sans-serif; }
    a { color: blue; }           /* ← wins over reset */
}

@layer components {
    .btn { background: blue; }   /* ← wins over base */
}

@layer utilities {
    .bg-red { background: red; } /* ← wins over components */
}

/* 3. Later layers always win, regardless of specificity */
/* .btn { background: blue !important } loses to */
/* .bg-red { background: red } because utilities comes last */</code></pre>
                </div>
                <div class="mt-4 rounded-lg border border-accent/20 bg-accent/5 p-4">
                    <p class="text-xs text-accent">💡 <strong>Key insight:</strong> This project doesn't use explicit <code class="rounded bg-accent/10 px-1 py-0.5 text-[10px]">@layer</code> because Tailwind v4 handles layering automatically through import order. But for vanilla CSS projects, layers are a game-changer.</p>
                </div>
            </section>

            {{-- CSS NESTING --}}
            <section id="nesting" class="mb-14 scroll-mt-20">
                <h2 class="text-2xl font-bold">🪺 CSS Nesting (Native)</h2>
                <p class="mt-2 text-sm text-base-content/60">CSS now supports <strong class="text-base-content">native nesting</strong> — no Sass/SCSS needed! Supported in all modern browsers since 2024.</p>
                <div class="mt-6 grid gap-4 sm:grid-cols-2">
                    <div class="rounded-box border border-base-200 bg-base-100 p-4">
                        <h4 class="text-xs font-semibold">Before (Flat)</h4>
                        <pre class="mt-2 overflow-x-auto text-[10px] leading-relaxed text-base-content/70"><code>.card { border: 1px solid gray; }
.card-header { font-weight: bold; }
.card-body { padding: 1rem; }
.card-footer { border-top: 1px solid gray; }
.card-footer .btn { background: blue; }</code></pre>
                    </div>
                    <div class="rounded-box border border-base-200 bg-base-100 p-4">
                        <h4 class="text-xs font-semibold">After (Nested)</h4>
                        <pre class="mt-2 overflow-x-auto text-[10px] leading-relaxed text-base-content/70"><code>.card {
    border: 1px solid gray;

    & .header { font-weight: bold; }

    & .body { padding: 1rem; }

    & .footer {
        border-top: 1px solid gray;

        & .btn { background: blue; }
    }
}

/* & refers to the parent selector */</code></pre>
                    </div>
                </div>
                <div class="mt-4 rounded-lg border border-accent/20 bg-accent/5 p-4">
                    <p class="text-xs text-accent">💡 <strong>Warning:</strong> Keep nesting to 3 levels max. Deep nesting creates specificity problems and makes overrides difficult. Nesting is a convenience, not an architecture strategy.</p>
                </div>
            </section>

            {{-- FILTERS & EFFECTS --}}
            <section id="filters" class="mb-14 scroll-mt-20">
                <h2 class="text-2xl font-bold">🌸 CSS Filters, Backdrop Filters & Blend Modes</h2>
                <p class="mt-2 text-sm text-base-content/60">Visual effects that add depth and polish — glassmorphism, blurs, and overlays.</p>
                <div class="mt-6 grid gap-4 sm:grid-cols-2">
                    <div class="rounded-box border border-base-200 bg-base-100 p-4">
                        <h4 class="text-xs font-semibold">Backdrop Blur (Glassmorphism)</h4>
                        <pre class="mt-2 overflow-x-auto text-[10px] leading-relaxed text-base-content/70"><code>.glass {
    background: var(--color-base-100/60%);
    backdrop-filter: blur(12px);
    -webkit-backdrop-filter: blur(12px);
    border: 1px solid var(--color-base-200/80%);
}

/* Used in this project's sticky header! */
header {
    background: var(--color-base-100/80%);
    backdrop-filter: blur(12px);
    border-bottom: 1px solid var(--color-base-200/80%);
}</code></pre>
                    </div>
                    <div class="rounded-box border border-base-200 bg-base-100 p-4">
                        <h4 class="text-xs font-semibold">Image Filters</h4>
                        <pre class="mt-2 overflow-x-auto text-[10px] leading-relaxed text-base-content/70"><code>.hero-image {
    filter: brightness(0.6) saturate(1.2);
    /* Darkens image, increases saturation */
}

.grayscale-hover {
    filter: grayscale(1);
    transition: filter 0.3s;
}
.grayscale-hover:hover {
    filter: grayscale(0);
}</code></pre>
                    </div>
                    <div class="rounded-box border border-base-200 bg-base-100 p-4">
                        <h4 class="text-xs font-semibold">Mix Blend Mode</h4>
                        <pre class="mt-2 overflow-x-auto text-[10px] leading-relaxed text-base-content/70"><code>.hero-title {
    mix-blend-mode: difference;
    /* Inverts colors underneath — great for dynamic backgrounds */
}

.multiply-overlay {
    mix-blend-mode: multiply;
    /* Darkens everything underneath */
}</code></pre>
                    </div>
                    <div class="rounded-box border border-base-200 bg-base-100 p-4">
                        <h4 class="text-xs font-semibold">Aspect Ratio & Object Fit</h4>
                        <pre class="mt-2 overflow-x-auto text-[10px] leading-relaxed text-base-content/70"><code>.gallery-image {
    aspect-ratio: 16 / 9;         /* ← forces ratio */
    object-fit: cover;            /* ← crops to fit */
    width: 100%;
    height: 100%;
}

/* Common ratios */
aspect-ratio: 1;                 /* square */
aspect-ratio: 4 / 3;             /* classic photo */
aspect-ratio: 16 / 9;            /* widescreen */
aspect-ratio: 3 / 2;             /* portrait photo */
aspect-ratio: 9 / 16;            /* phone portrait */</code></pre>
                    </div>
                </div>
            </section>

            {{-- 100 LAYOUT PATTERNS --}}
            <section id="layout-patterns" class="mb-14 scroll-mt-20">
                <h2 class="text-2xl font-bold">📐 100 Layout Patterns Library</h2>
                <p class="mt-2 text-sm text-base-content/60">This project now includes a library of <strong class="text-base-content">100 layout patterns</strong> organized across <strong class="text-base-content">10 categories</strong> with difficulty ratings.</p>

                <div class="mt-6 grid gap-4 sm:grid-cols-3">
                    <div class="rounded-box border border-base-200 bg-base-100 p-4">
                        <span class="flex h-10 w-10 items-center justify-center rounded-field bg-primary/10 text-lg">🎯</span>
                        <h4 class="text-xs font-semibold mt-2">100 Patterns</h4>
                        <p class="text-[11px] text-base-content/50 mt-1">From essential hero layouts to advanced multi-tenant dashboards — every pattern has a live demo.</p>
                    </div>
                    <div class="rounded-box border border-base-200 bg-base-100 p-4">
                        <span class="flex h-10 w-10 items-center justify-center rounded-field bg-secondary/10 text-lg">⭐</span>
                        <h4 class="text-xs font-semibold mt-2">Difficulty Ratings</h4>
                        <p class="text-[11px] text-base-content/50 mt-1">Each pattern rated: <span class="text-success">⭐ Beginner</span> · <span class="text-warning">⭐⭐ Intermediate</span> · <span class="text-error">⭐⭐⭐ Advanced</span></p>
                    </div>
                    <div class="rounded-box border border-base-200 bg-base-100 p-4">
                        <span class="flex h-10 w-10 items-center justify-center rounded-field bg-accent/10 text-lg">📂</span>
                        <h4 class="text-xs font-semibold mt-2">10 Categories</h4>
                        <p class="text-[11px] text-base-content/50 mt-1">Essential, Business, E-commerce, Social, Media, Data, Auth, Admin, Special, Creative.</p>
                    </div>
                </div>

                <div class="mt-6 rounded-box border border-base-300 bg-base-100 p-5 shadow-sm">
                    <h4 class="text-sm font-semibold mb-3">📊 Category Breakdown</h4>
                    <div class="grid gap-3 sm:grid-cols-2 lg:grid-cols-5">
                        <div class="rounded-lg border border-base-200 p-3">
                            <div class="flex items-center justify-between"><span class="text-xs font-semibold">🎯 Essential</span><span class="text-[10px] text-base-content/40">#1–11</span></div>
                            <p class="text-[9px] text-base-content/50 mt-1">Hero, Holy Grail, Sidebar, Dashboard, Card Grid, Split, Magazine, Asymmetric, Fullscreen, Masonry, Z-Pattern</p>
                        </div>
                        <div class="rounded-lg border border-base-200 p-3">
                            <div class="flex items-center justify-between"><span class="text-xs font-semibold">🏢 Business</span><span class="text-[10px] text-base-content/40">#12–30</span></div>
                            <p class="text-[9px] text-base-content/50 mt-1">Pricing, Chat, Settings, Auth, Kanban, Team, Form, Article, Search, Contact, Analytics, Gallery, Table, Media, Sticky, Carousel, Wizard, 404, Skeleton</p>
                        </div>
                        <div class="rounded-lg border border-base-200 p-3">
                            <div class="flex items-center justify-between"><span class="text-xs font-semibold">🛒 E-commerce</span><span class="text-[10px] text-base-content/40">#31–40</span></div>
                            <p class="text-[9px] text-base-content/50 mt-1">Product Grid, Product Detail, Cart, Checkout, Order Confirmation, Category Filter, Wishlist, Quick View, Size Guide, Order History</p>
                        </div>
                        <div class="rounded-lg border border-base-200 p-3">
                            <div class="flex items-center justify-between"><span class="text-xs font-semibold">👥 Social</span><span class="text-[10px] text-base-content/40">#41–50</span></div>
                            <p class="text-[9px] text-base-content/50 mt-1">Social Feed, User Profile, Messaging Inbox, Comments, Notifications, Community, Events, Polls, Forum, Leaderboard</p>
                        </div>
                        <div class="rounded-lg border border-base-200 p-3">
                            <div class="flex items-center justify-between"><span class="text-xs font-semibold">🎬 Media</span><span class="text-[10px] text-base-content/40">#51–60</span></div>
                            <p class="text-[9px] text-base-content/50 mt-1">Video Player, Podcast, Music Player, Lightbox, Slideshow, Code Editor, Terminal, Reading Mode, Episode List, Photo Album</p>
                        </div>
                        <div class="rounded-lg border border-base-200 p-3">
                            <div class="flex items-center justify-between"><span class="text-xs font-semibold">📊 Data</span><span class="text-[10px] text-base-content/40">#61–70</span></div>
                            <p class="text-[9px] text-base-content/50 mt-1">Advanced Table, Real-time Dashboard, Report Viewer, Import/Export, KPI Dashboard, Audit Log, Drill-down, Heatmap, Comparison, Gantt</p>
                        </div>
                        <div class="rounded-lg border border-base-200 p-3">
                            <div class="flex items-center justify-between"><span class="text-xs font-semibold">🔐 Auth</span><span class="text-[10px] text-base-content/40">#71–78</span></div>
                            <p class="text-[9px] text-base-content/50 mt-1">Login, Registration, Password Reset, MFA, Onboarding, Account Switcher, SSO Picker, Permissions Editor</p>
                        </div>
                        <div class="rounded-lg border border-base-200 p-3">
                            <div class="flex items-center justify-between"><span class="text-xs font-semibold">⚙️ Admin</span><span class="text-[10px] text-base-content/40">#79–86</span></div>
                            <p class="text-[9px] text-base-content/50 mt-1">API Keys, Billing, Team Manager, Feature Flags, Webhooks, Email Templates, Activity Log, Maintenance Mode</p>
                        </div>
                        <div class="rounded-lg border border-base-200 p-3">
                            <div class="flex items-center justify-between"><span class="text-xs font-semibold">🎨 Special</span><span class="text-[10px] text-base-content/40">#87–95</span></div>
                            <p class="text-[9px] text-base-content/50 mt-1">Calendar, Booking, File Manager, Invoice, POS, Weather, Recipe, Quiz, Flashcards</p>
                        </div>
                        <div class="rounded-lg border border-base-200 p-3">
                            <div class="flex items-center justify-between"><span class="text-xs font-semibold">✨ Creative</span><span class="text-[10px] text-base-content/40">#96–100</span></div>
                            <p class="text-[9px] text-base-content/50 mt-1">Splash Screen, Coming Soon, Cookie Consent, Color Palette, Multi-tenant Dashboard</p>
                        </div>
                    </div>
                </div>

                <div class="mt-6 flex flex-wrap gap-3">
                    <a href="/layouts" class="inline-flex rounded-field bg-primary px-5 py-2.5 text-xs font-medium text-primary-content hover:bg-primary/80 transition-all">Browse All 100 Layouts →</a>
                    <a href="/usage-guide" class="inline-flex rounded-field border border-base-300 px-5 py-2.5 text-xs font-medium text-base-content/70 hover:bg-base-200 transition-all">📖 How to Use Patterns</a>
                </div>
                <div class="mt-4 rounded-lg border border-accent/20 bg-accent/5 p-4">
                    <p class="text-xs text-accent">💡 <strong>Tip:</strong> Each pattern includes difficulty ratings (<span class="text-success">⭐ Beginner</span>, <span class="text-warning">⭐⭐ Intermediate</span>, <span class="text-error">⭐⭐⭐ Advanced</span>) and category tags. Use the difficulty matrix at the bottom of the layouts page to plan your learning path.</p>
                </div>
            </section>

            {{-- BEST PRACTICES --}}
            <section id="best-practices" class="mb-14 scroll-mt-20">
                <h2 class="text-2xl font-bold">✅ CSS Best Practices</h2>
                <p class="mt-2 text-sm text-base-content/60">Guidelines followed in this project for maintainable, scalable CSS.</p>
                <div class="mt-6 space-y-3">
                    <div class="rounded-box border border-base-200 bg-base-100 p-4 flex items-start gap-3">
                        <span class="flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-primary/10 text-[11px] font-bold text-primary">1</span>
                        <div><span class="text-xs font-semibold">Use CSS Custom Properties</span><p class="text-[11px] text-base-content/50 mt-0.5">Everything is a variable — makes theming trivial. Just override <code class="rounded bg-base-200 px-1 py-0.5 text-[10px]">--color-primary</code> for a new theme.</p></div>
                    </div>
                    <div class="rounded-box border border-base-200 bg-base-100 p-4 flex items-start gap-3">
                        <span class="flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-secondary/10 text-[11px] font-bold text-secondary">2</span>
                        <div><span class="text-xs font-semibold">Avoid Nesting Beyond 3 Levels</span><p class="text-[11px] text-base-content/50 mt-0.5">Deep nesting creates high specificity. Keep selectors shallow — prefer composing classes.</p></div>
                    </div>
                    <div class="rounded-box border border-base-200 bg-base-100 p-4 flex items-start gap-3">
                        <span class="flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-accent/10 text-[11px] font-bold text-accent">3</span>
                        <div><span class="text-xs font-semibold">One File = One Responsibility</span><p class="text-[11px] text-base-content/50 mt-0.5">Colors in <code class="rounded bg-base-200 px-1 py-0.5 text-[10px]">colors.css</code>, shadows in <code class="rounded bg-base-200 px-1 py-0.5 text-[10px]">shadows.css</code>. Never mix concerns.</p></div>
                    </div>
                    <div class="rounded-box border border-base-200 bg-base-100 p-4 flex items-start gap-3">
                        <span class="flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-success/10 text-[11px] font-bold text-success">4</span>
                        <div><span class="text-xs font-semibold">Use OKLCH for Colors</span><p class="text-[11px] text-base-content/50 mt-0.5">Perceptually uniform — lightening/darkening produces natural results. Unlike hex or RGB.</p></div>
                    </div>
                    <div class="rounded-box border border-base-200 bg-base-100 p-4 flex items-start gap-3">
                        <span class="flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-warning/10 text-[11px] font-bold text-warning">5</span>
                        <div><span class="text-xs font-semibold">Mobile-First Media Queries</span><p class="text-[11px] text-base-content/50 mt-0.5">Use <code class="rounded bg-base-200 px-1 py-0.5 text-[10px]">min-width</code>, not <code class="rounded bg-base-200 px-1 py-0.5 text-[10px]">max-width</code>. Base = mobile. Add complexity with <code class="rounded bg-base-200 px-1 py-0.5 text-[10px]">@media (width >= 768px)</code>.</p></div>
                    </div>
                    <div class="rounded-box border border-base-200 bg-base-100 p-4 flex items-start gap-3">
                        <span class="flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-info/10 text-[11px] font-bold text-info">6</span>
                        <div><span class="text-xs font-semibold">Use <code class="rounded bg-base-200 px-1 py-0.5 text-[10px]">color-mix()</code> for Hover States</span><p class="text-[11px] text-base-content/50 mt-0.5">Instead of hardcoding hover colors, use <code class="rounded bg-base-200 px-1 py-0.5 text-[10px]">color-mix(in oklab, var(--color-primary) 85%, #000)</code> — works with ANY theme.</p></div>
                    </div>
                    <div class="rounded-box border border-base-200 bg-base-100 p-4 flex items-start gap-3">
                        <span class="flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-neutral/10 text-[11px] font-bold text-neutral">7</span>
                        <div><span class="text-xs font-semibold">Animate Only transform & opacity</span><p class="text-[11px] text-base-content/50 mt-0.5">These properties run on the compositor thread — no layout recalculations. Animating <code class="rounded bg-base-200 px-1 py-0.5 text-[10px]">width</code> or <code class="rounded bg-base-200 px-1 py-0.5 text-[10px]">top</code> triggers expensive re-layouts.</p></div>
                    </div>
                    <div class="rounded-box border border-base-200 bg-base-100 p-4 flex items-start gap-3">
                        <span class="flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-error/10 text-[11px] font-bold text-error">8</span>
                        <div><span class="text-xs font-semibold">Never Use !important</span><p class="text-[11px] text-base-content/50 mt-0.5">It creates a specificity arms race. Instead, fix the source of the conflict — use layers, increase specificity properly, or refactor.</p></div>
                    </div>
                </div>

                <div class="mt-6 rounded-lg border border-primary/20 bg-primary/[0.03] p-5">
                    <p class="text-xs font-medium text-primary mb-3">📚 Recommended Learning Path</p>
                    <div class="grid gap-2 sm:grid-cols-2 text-[11px] text-base-content/60">
                        <div><span class="text-primary font-semibold">1.</span> Start here — read this CSS Guide</div>
                        <div><span class="text-primary font-semibold">2.</span> Read the <a href="/usage-guide" class="text-primary hover:underline">Practical Usage Guide</a> (skeletons + composition)</div>
                        <div><span class="text-primary font-semibold">3.</span> Browse <a href="/layouts" class="text-primary hover:underline">100 Layout Patterns</a> by difficulty</div>
                        <div><span class="text-primary font-semibold">4.</span> Explore the <a href="/responsive-patterns" class="text-primary hover:underline">Responsive Patterns</a> library</div>
                        <div><span class="text-primary font-semibold">5.</span> Try components in the <a href="/components-demo" class="text-primary hover:underline">Component Atlas</a></div>
                        <div><span class="text-primary font-semibold">6.</span> Test themes in the <a href="/builder" class="text-primary hover:underline">Theme Builder</a></div>
                    </div>
                </div>
            </section>

            {{-- QUICK REFERENCE CARD --}}
            <section class="mb-14">
                <div class="rounded-box border border-primary/20 bg-primary/[0.02] p-6">
                    <span class="text-2xl">📋</span>
                    <h3 class="mt-2 text-lg font-bold">CSS Quick Reference Card</h3>
                    <p class="text-sm text-base-content/50 mt-1">The most commonly used patterns in this project — bookmark this section!</p>
                    <div class="mt-4 grid gap-3 sm:grid-cols-2 lg:grid-cols-3 text-[10px]">
                        <div class="rounded bg-base-100 p-2.5 border border-base-200">
                            <span class="font-semibold text-primary">Container</span>
                            <code class="block mt-0.5 text-base-content/50">mx-auto max-w-6xl px-4</code>
                        </div>
                        <div class="rounded bg-base-100 p-2.5 border border-base-200">
                            <span class="font-semibold text-primary">Center content</span>
                            <code class="block mt-0.5 text-base-content/50">flex items-center justify-center</code>
                        </div>
                        <div class="rounded bg-base-100 p-2.5 border border-base-200">
                            <span class="font-semibold text-primary">Space between</span>
                            <code class="block mt-0.5 text-base-content/50">flex items-center justify-between</code>
                        </div>
                        <div class="rounded bg-base-100 p-2.5 border border-base-200">
                            <span class="font-semibold text-primary">Auto-fit grid</span>
                            <code class="block mt-0.5 text-base-content/50">grid-cols-[repeat(auto-fill,minmax(16rem,1fr))]</code>
                        </div>
                        <div class="rounded bg-base-100 p-2.5 border border-base-200">
                            <span class="font-semibold text-primary">Sticky footer</span>
                            <code class="block mt-0.5 text-base-content/50">grid-rows-[auto_1fr_auto] min-h-dvh</code>
                        </div>
                        <div class="rounded bg-base-100 p-2.5 border border-base-200">
                            <span class="font-semibold text-primary">Sidebar layout</span>
                            <code class="block mt-0.5 text-base-content/50">grid grid-cols-[16rem_1fr]</code>
                        </div>
                        <div class="rounded bg-base-100 p-2.5 border border-base-200">
                            <span class="font-semibold text-primary">Mobile stack</span>
                            <code class="block mt-0.5 text-base-content/50">flex flex-col sm:flex-row</code>
                        </div>
                        <div class="rounded bg-base-100 p-2.5 border border-base-200">
                            <span class="font-semibold text-primary">Fluid font</span>
                            <code class="block mt-0.5 text-base-content/50">text-[clamp(1rem,3vw,2rem)]</code>
                        </div>
                        <div class="rounded bg-base-100 p-2.5 border border-base-200">
                            <span class="font-semibold text-primary">Glass effect</span>
                            <code class="block mt-0.5 text-base-content/50">bg-base-100/80 backdrop-blur-lg</code>
                        </div>
                    </div>
                </div>
            </section>

        </div>
    </div>

    {{-- FOOTER --}}
    <footer class="border-t border-base-200 bg-base-100">
        <div class="mx-auto max-w-6xl px-4 py-8 sm:px-6 text-center text-xs text-base-content/30">
            CSS Architecture Guide — <strong>28+ sections</strong> · Learn by exploring · <a href="/layouts" class="text-primary/60 hover:text-primary">Browse Layouts →</a>
        </div>
    </footer>

</body>
</html>
