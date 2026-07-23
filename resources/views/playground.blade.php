<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script>
        (function(){var s=localStorage.getItem('theme');var d=document.documentElement;if(s==='dark'||(!s&&window.matchMedia('(prefers-color-scheme:dark)').matches))d.classList.add('dark');})();
    </script>
    <title>Theme Playground — Lis Design System</title>
    <link rel="preconnect" href="https://fonts.googleapis.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        .theme-search:focus + .theme-dropdown,
        .theme-dropdown:hover { display: block; }
        .theme-dropdown { max-height: 320px; }
        .code-panel { display: none; }
        .code-panel.is-open { display: block; }
        .preview-sm .preview-container { max-width: 24rem; }
        .preview-md .preview-container { max-width: 48rem; }
        .preview-lg .preview-container { max-width: 100%; }
        .var-inspector td:first-child { font-family: 'SF Mono', 'Fira Code', monospace; }
        .toast { animation: toast-in 0.3s ease, toast-out 0.3s ease 1.7s forwards; }
        @keyframes toast-in { from { opacity: 0; transform: translateY(8px); } to { opacity: 1; transform: translateY(0); } }
        @keyframes toast-out { from { opacity: 1; } to { opacity: 0; } }
        @keyframes pulse-dot { 0%,100% { opacity: 0.4; } 50% { opacity: 1; } }
        .skeleton-pulse { animation: pulse-dot 1.5s ease-in-out infinite; }
        @keyframes progress-fill { from { width: 0%; } }
        .progress-animate::after { animation: progress-fill 2s ease-out forwards; }
    </style>
</head>
<body class="bg-base-100 text-base-content font-sans">

{{-- =========================================================================
   HEADER
   ========================================================================= --}}
<header class="sticky top-0 z-50 border-b border-base-200/80 bg-base-100/80 backdrop-blur-lg">
    <div class="mx-auto flex max-w-7xl items-center justify-between gap-4 px-4 py-3 sm:px-6">
        {{-- Brand --}}
        <a href="/" class="flex items-center gap-2 text-sm font-semibold no-underline hover:text-primary">
            <span class="flex h-8 w-8 items-center justify-center rounded-field bg-primary text-xs font-bold text-primary-content">L</span>
            <span class="hidden sm:inline">Lis Theme Playground</span>
        </a>

        {{-- Right actions --}}
        <div class="flex items-center gap-3">
            {{-- Theme search --}}
            <div class="relative hidden sm:block">
                <input type="text" id="theme-search" placeholder="Search 200 themes..."
                    class="w-56 rounded-field border border-base-300 bg-base-100 px-3 py-2 text-xs text-base-content placeholder-base-content/40 transition-colors focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/20">
                <div id="theme-dropdown" class="theme-dropdown absolute right-0 z-50 mt-1 hidden w-72 overflow-y-auto rounded-box border border-base-200 bg-base-100 shadow-dropdown">
                    <div id="theme-list" class="divide-y divide-base-200 text-xs"></div>
                    <div id="theme-no-results" class="hidden p-4 text-center text-base-content/40">No themes found</div>
                </div>
            </div>

            {{-- Responsive preview toggles --}}
            <div class="hidden items-center gap-1 rounded-field bg-base-200 p-0.5 sm:flex">
                <button data-preview="lg" class="preview-btn rounded-field px-2 py-1.5 text-xs font-medium text-base-content/60 transition-colors hover:text-base-content" title="Desktop">🖥</button>
                <button data-preview="md" class="preview-btn rounded-field px-2 py-1.5 text-xs font-medium text-base-content/60 transition-colors hover:text-base-content" title="Tablet">📱</button>
                <button data-preview="sm" class="preview-btn rounded-field px-2 py-1.5 text-xs font-medium text-base-content/60 transition-colors hover:text-base-content" title="Mobile">📲</button>
            </div>

            {{-- Dark mode toggle --}}
            <button id="dark-toggle" class="flex h-8 w-8 items-center justify-center rounded-field bg-base-200 text-base-content transition-colors hover:bg-base-300" aria-label="Toggle dark mode">
                <svg class="hidden dark:block h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z"/>
                </svg>
                <svg class="block dark:hidden h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"/>
                </svg>
            </button>

            {{-- Quick actions --}}
            <button id="random-theme" class="hidden rounded-field px-2 py-1.5 text-xs font-medium text-base-content/60 transition-colors hover:text-base-content sm:inline" title="Pick a random theme">🎲 Random</button>
            <button id="export-theme-css" class="hidden rounded-field px-2 py-1.5 text-xs font-medium text-base-content/60 transition-colors hover:text-base-content sm:inline" title="Export current theme as CSS">📋 Export</button>
            <a href="/builder" class="hidden text-xs text-base-content/50 underline-offset-2 hover:text-base-content hover:underline lg:inline">Builder</a>
            <a href="/docs" class="hidden text-xs text-base-content/50 underline-offset-2 hover:text-base-content hover:underline lg:inline">Docs</a>
        </div>
    </div>

    {{-- Mobile theme selector --}}
    <div class="border-t border-base-200 px-4 py-2 sm:hidden">
        <select id="mobile-theme-select" class="w-full rounded-field border border-base-300 bg-base-100 px-3 py-2 text-xs text-base-content"></select>
    </div>
</header>

<main class="preview-lg">
    <div class="preview-container mx-auto max-w-7xl px-4 py-8 sm:px-6 sm:py-12">

        {{-- =========================================================================
           HERO
           ========================================================================= --}}
        <section class="text-center">
            <span id="current-theme-badge" class="inline-flex items-center gap-2 rounded-selector bg-primary/10 px-4 py-1.5 text-xs font-medium text-primary">Light (default)</span>
            <h1 class="mt-4 text-3xl font-bold tracking-tight sm:text-4xl">🎨 Theme <span class="text-primary">Playground</span></h1>
            <p class="mx-auto mt-3 max-w-2xl text-sm text-base-content/60">Browse 200 themes, inspect CSS variables, copy components with one click, and check contrast ratios.</p>
        </section>

        {{-- Component Search --}}
        <div class="mt-8">
            <input type="text" id="component-search" placeholder="🔍  Search components (alerts, buttons, cards, navigation, forms...)"
                class="w-full rounded-field border border-base-300 bg-base-100 px-4 py-3 text-sm text-base-content placeholder-base-content/40 transition-all focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/20">
        </div>

        {{-- =========================================================================
           LIVE VARIABLE INSPECTOR
           ========================================================================= --}}
        <section class="mt-12">
            <div class="flex items-center justify-between">
                <div>
                    <h2 class="font-semibold">📊 Live Variable Inspector</h2>
                    <p class="text-xs text-base-content/50">Real-time <code class="rounded bg-base-200 px-1 py-0.5">--color-*</code> values from the current theme</p>
                </div>
                <span class="rounded-selector bg-base-200 px-2.5 py-1 text-[10px] font-medium text-base-content/60">auto-updates</span>
            </div>
            <div class="mt-4 overflow-x-auto rounded-box border border-base-200">
                <table class="var-inspector w-full min-w-[500px] text-xs">
                    <thead>
                        <tr class="border-b border-base-200 bg-base-200/50">
                            <th class="px-4 py-2.5 text-left font-medium text-base-content/70">Variable</th>
                            <th class="px-4 py-2.5 text-left font-medium text-base-content/70">Value (oklch)</th>
                            <th class="px-4 py-2.5 text-left font-medium text-base-content/70">Swatch</th>
                            <th class="px-4 py-2.5 text-left font-medium text-base-content/70">Utility Classes</th>
                            <th class="px-4 py-2.5 text-left font-medium text-base-content/70">Contrast</th>
                        </tr>
                    </thead>
                    <tbody id="var-rows" class="divide-y divide-base-200"></tbody>
                </table>
            </div>
        </section>

        {{-- =========================================================================
           COMPONENT GALLERY — Alerts
           ========================================================================= --}}
        <section class="mt-16" id="alerts">
            <div class="flex items-center justify-between">
                <div>
                    <h2 class="font-semibold">📢 Alerts</h2>
                    <p class="text-xs text-base-content/50">Using <code class="rounded bg-base-200 px-1 py-0.5">--color-{info,success,warning,error}</code></p>
                </div>
                <button class="toggle-code rounded-field px-2.5 py-1 text-[10px] font-medium text-base-content/50 transition-colors hover:bg-base-200">Show Code</button>
            </div>
            <div class="mt-4 space-y-3">
                <div class="rounded-box border border-info/20 bg-info/10 p-4 text-sm text-info">
                    <span class="font-medium">ℹ Info:</span> Your appointment is confirmed for tomorrow at 10:00 AM.
                </div>
                <div class="rounded-box border border-success/20 bg-success/10 p-4 text-sm text-success">
                    <span class="font-medium">✓ Success:</span> Payment received. Transaction #12345 completed.
                </div>
                <div class="rounded-box border border-warning/20 bg-warning/10 p-4 text-sm text-warning">
                    <span class="font-medium">⚠ Warning:</span> Your prescription expires in 7 days. Please renew soon.
                </div>
                <div class="rounded-box border border-error/20 bg-error/10 p-4 text-sm text-error">
                    <span class="font-medium">✕ Error:</span> Unable to process your request. Please try again.
                </div>
            </div>
            <div class="code-panel mt-3">
                <pre class="overflow-x-auto rounded-box border border-base-200 bg-base-200/50 p-4 text-xs"><code>&lt;div class="rounded-box border border-info/20 bg-info/10 p-4 text-sm text-info"&gt;
  &lt;span class="font-medium"&gt;ℹ Info:&lt;/span&gt; Message goes here.
&lt;/div&gt;

&lt;div class="rounded-box border border-success/20 bg-success/10 p-4 text-sm text-success"&gt;
  &lt;span class="font-medium"&gt;✓ Success:&lt;/span&gt; Message goes here.
&lt;/div&gt;

&lt;div class="rounded-box border border-warning/20 bg-warning/10 p-4 text-sm text-warning"&gt;
  &lt;span class="font-medium"&gt;⚠ Warning:&lt;/span&gt; Message goes here.
&lt;/div&gt;

&lt;div class="rounded-box border border-error/20 bg-error/10 p-4 text-sm text-error"&gt;
  &lt;span class="font-medium"&gt;✕ Error:&lt;/span&gt; Message goes here.
&lt;/div&gt;</code></pre>
            </div>
        </section>

        {{-- =========================================================================
           COMPONENT GALLERY — Buttons
           ========================================================================= --}}
        <section class="mt-12" id="buttons">
            <div class="flex items-center justify-between">
                <div>
                    <h2 class="font-semibold">🔘 Buttons</h2>
                    <p class="text-xs text-base-content/50">Using <code class="rounded bg-base-200 px-1 py-0.5">rounded-field</code> + semantic colors</p>
                </div>
                <button class="toggle-code rounded-field px-2.5 py-1 text-[10px] font-medium text-base-content/50 transition-colors hover:bg-base-200">Show Code</button>
            </div>
            <div class="mt-4 flex flex-wrap gap-3">
                <button class="rounded-field bg-primary px-5 py-2.5 text-sm font-medium text-primary-content transition-all hover:bg-primary/80">Primary</button>
                <button class="rounded-field bg-secondary px-5 py-2.5 text-sm font-medium text-secondary-content transition-all hover:bg-secondary/80">Secondary</button>
                <button class="rounded-field bg-accent px-5 py-2.5 text-sm font-medium text-accent-content transition-all hover:bg-accent/80">Accent</button>
                <button class="rounded-field bg-neutral px-5 py-2.5 text-sm font-medium text-neutral-content transition-all hover:bg-neutral/80">Neutral</button>
                <button class="rounded-field border border-base-300 bg-base-100 px-5 py-2.5 text-sm font-medium text-base-content transition-all hover:bg-base-200">Outline</button>
                <button class="rounded-field bg-info px-5 py-2.5 text-sm font-medium text-info-content transition-all hover:bg-info/80">Info</button>
                <button class="rounded-field bg-success px-5 py-2.5 text-sm font-medium text-success-content transition-all hover:bg-success/80">Success</button>
                <button class="rounded-field bg-warning px-5 py-2.5 text-sm font-medium text-warning-content transition-all hover:bg-warning/80">Warning</button>
                <button class="rounded-field bg-error px-5 py-2.5 text-sm font-medium text-error-content transition-all hover:bg-error/80">Error</button>
                <button disabled class="rounded-field bg-base-300 px-5 py-2.5 text-sm font-medium text-base-content/40">Disabled</button>
                <button class="rounded-field bg-primary px-5 py-2.5 text-sm font-medium text-primary-content transition-all hover:bg-primary/80 sm:px-8 sm:py-3">Large</button>
                <button class="rounded-field bg-primary px-3 py-1.5 text-xs font-medium text-primary-content transition-all hover:bg-primary/80">Small</button>
            </div>
            <div class="code-panel mt-3">
                <pre class="overflow-x-auto rounded-box border border-base-200 bg-base-200/50 p-4 text-xs"><code>&lt;button class="rounded-field bg-primary px-5 py-2.5 text-sm font-medium text-primary-content transition-all hover:bg-primary/80"&gt;
  Primary
&lt;/button&gt;</code></pre>
            </div>
        </section>

        {{-- =========================================================================
           COMPONENT GALLERY — Badges
           ========================================================================= --}}
        <section class="mt-12" id="badges">
            <div class="flex items-center justify-between">
                <div>
                    <h2 class="font-semibold">🏷 Badges</h2>
                    <p class="text-xs text-base-content/50">Using <code class="rounded bg-base-200 px-1 py-0.5">rounded-selector</code> + 10% opacity backgrounds</p>
                </div>
                <button class="toggle-code rounded-field px-2.5 py-1 text-[10px] font-medium text-base-content/50 transition-colors hover:bg-base-200">Show Code</button>
            </div>
            <div class="mt-4 flex flex-wrap gap-2">
                <span class="rounded-selector bg-primary/10 px-3 py-1 text-xs font-medium text-primary">Primary</span>
                <span class="rounded-selector bg-secondary/10 px-3 py-1 text-xs font-medium text-secondary">Secondary</span>
                <span class="rounded-selector bg-accent/10 px-3 py-1 text-xs font-medium text-accent">Accent</span>
                <span class="rounded-selector bg-neutral/10 px-3 py-1 text-xs font-medium text-neutral">Neutral</span>
                <span class="rounded-selector bg-info/10 px-3 py-1 text-xs font-medium text-info">Info</span>
                <span class="rounded-selector bg-success/10 px-3 py-1 text-xs font-medium text-success">Success</span>
                <span class="rounded-selector bg-warning/10 px-3 py-1 text-xs font-medium text-warning">Warning</span>
                <span class="rounded-selector bg-error/10 px-3 py-1 text-xs font-medium text-error">Error</span>
                <span class="rounded-selector bg-base-300 px-3 py-1 text-xs font-medium text-base-content">Base</span>
            </div>
            <div class="code-panel mt-3">
                <pre class="overflow-x-auto rounded-box border border-base-200 bg-base-200/50 p-4 text-xs"><code>&lt;span class="rounded-selector bg-primary/10 px-3 py-1 text-xs font-medium text-primary"&gt;
  Primary
&lt;/span&gt;</code></pre>
            </div>
        </section>

        {{-- =========================================================================
           COMPONENT GALLERY — Cards
           ========================================================================= --}}
        <section class="mt-12" id="cards">
            <div class="flex items-center justify-between">
                <div>
                    <h2 class="font-semibold">🧩 Cards</h2>
                    <p class="text-xs text-base-content/50">Using <code class="rounded bg-base-200 px-1 py-0.5">rounded-box</code> + <code class="rounded bg-base-200 px-1 py-0.5">shadow-card</code></p>
                </div>
                <button class="toggle-code rounded-field px-2.5 py-1 text-[10px] font-medium text-base-content/50 transition-colors hover:bg-base-200">Show Code</button>
            </div>
            <div class="mt-4 grid gap-6 sm:grid-cols-3">
                <div class="rounded-box border border-base-200 bg-base-100 p-6 shadow-card">
                    <div class="flex h-12 w-12 items-center justify-center rounded-field bg-primary text-lg font-bold text-primary-content">SI</div>
                    <h3 class="mt-4 font-semibold">Hospital Card</h3>
                    <p class="mt-2 text-xs leading-relaxed text-base-content/70">Dedicated to world-class healthcare with compassion and excellence.</p>
                    <div class="mt-4 flex gap-2">
                        <span class="rounded-selector bg-primary/10 px-2.5 py-0.5 text-[10px] font-medium text-primary">Cardiology</span>
                        <span class="rounded-selector bg-secondary/10 px-2.5 py-0.5 text-[10px] font-medium text-secondary">Neurology</span>
                    </div>
                </div>
                <div class="rounded-box border border-base-200 bg-base-100 p-6 shadow-card">
                    <div class="flex h-12 w-12 items-center justify-center rounded-field bg-secondary text-lg font-bold text-secondary-content">★</div>
                    <h3 class="mt-4 font-semibold">Feature Card</h3>
                    <p class="mt-2 text-xs leading-relaxed text-base-content/70">Showcase features, products, or services with this clean card pattern.</p>
                    <button class="mt-4 w-full rounded-field bg-primary py-2 text-xs font-medium text-primary-content transition-all hover:bg-primary/80">Learn More</button>
                </div>
                <div class="rounded-box border border-base-200 bg-base-200 p-6 shadow-sm">
                    <div class="flex h-12 w-12 items-center justify-center rounded-field bg-accent text-lg font-bold text-accent-content">⚡</div>
                    <h3 class="mt-4 font-semibold">Muted Card</h3>
                    <p class="mt-2 text-xs leading-relaxed text-base-content/70">Using <code class="rounded bg-base-300 px-1 py-0.5 text-[10px]">base-200</code> for a subtle background variant.</p>
                </div>
            </div>
            <div class="code-panel mt-3">
                <pre class="overflow-x-auto rounded-box border border-base-200 bg-base-200/50 p-4 text-xs"><code>&lt;div class="rounded-box border border-base-200 bg-base-100 p-6 shadow-card"&gt;
  &lt;div class="flex h-12 w-12 items-center justify-center rounded-field bg-primary text-lg font-bold text-primary-content"&gt;SI&lt;/div&gt;
  &lt;h3 class="mt-4 font-semibold"&gt;Title&lt;/h3&gt;
  &lt;p class="mt-2 text-xs leading-relaxed text-base-content/70"&gt;Description&lt;/p&gt;
&lt;/div&gt;</code></pre>
            </div>
        </section>

        {{-- =========================================================================
           COMPONENT GALLERY — Navigation: Navbar, Tabs, Breadcrumbs, Pagination
           ========================================================================= --}}
        <section class="mt-12" id="navigation">
            <div class="flex items-center justify-between">
                <div>
                    <h2 class="font-semibold">🧭 Navigation</h2>
                    <p class="text-xs text-base-content/50">Navbar, Tabs, Breadcrumbs & Pagination</p>
                </div>
                <button class="toggle-code rounded-field px-2.5 py-1 text-[10px] font-medium text-base-content/50 transition-colors hover:bg-base-200">Show Code</button>
            </div>

            {{-- Navbar --}}
            <div class="mt-4 rounded-box border border-base-200 bg-base-100 shadow-card">
                <div class="flex items-center justify-between border-b border-base-200 px-4 py-3">
                    <div class="flex items-center gap-3">
                        <span class="flex h-8 w-8 items-center justify-center rounded-field bg-primary text-xs font-bold text-primary-content">L</span>
                        <span class="text-sm font-semibold">Brand</span>
                    </div>
                    <div class="hidden items-center gap-6 sm:flex">
                        <a href="#" class="text-xs font-medium text-primary">Home</a>
                        <a href="#" class="text-xs text-base-content/60 transition-colors hover:text-base-content">Features</a>
                        <a href="#" class="text-xs text-base-content/60 transition-colors hover:text-base-content">Pricing</a>
                        <a href="#" class="text-xs text-base-content/60 transition-colors hover:text-base-content">About</a>
                    </div>
                    <button class="rounded-field bg-primary px-4 py-1.5 text-xs font-medium text-primary-content transition-all hover:bg-primary/80">Get Started</button>
                </div>
            </div>

            {{-- Tabs --}}
            <div class="mt-4">
                <div class="flex gap-1 rounded-box border border-base-200 bg-base-100 p-1 shadow-sm">
                    <button class="flex-1 rounded-field bg-primary px-4 py-2 text-xs font-medium text-primary-content transition-all">Profile</button>
                    <button class="flex-1 rounded-field px-4 py-2 text-xs font-medium text-base-content/60 transition-colors hover:text-base-content">Settings</button>
                    <button class="flex-1 rounded-field px-4 py-2 text-xs font-medium text-base-content/60 transition-colors hover:text-base-content">Billing</button>
                </div>
            </div>

            {{-- Breadcrumbs --}}
            <div class="mt-4 flex items-center gap-2 text-xs text-base-content/60">
                <a href="#" class="hover:text-base-content">Home</a>
                <svg class="h-3 w-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                </svg>
                <a href="#" class="hover:text-base-content">Components</a>
                <svg class="h-3 w-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                </svg>
                <span class="text-primary">Navigation</span>
            </div>

            {{-- Pagination --}}
            <div class="mt-4 flex items-center justify-center gap-1">
                <button class="flex h-8 w-8 items-center justify-center rounded-field text-xs text-base-content/50 transition-colors hover:bg-base-200">&laquo;</button>
                <button class="flex h-8 w-8 items-center justify-center rounded-field bg-primary text-xs font-medium text-primary-content">1</button>
                <button class="flex h-8 w-8 items-center justify-center rounded-field text-xs text-base-content/60 transition-colors hover:bg-base-200">2</button>
                <button class="flex h-8 w-8 items-center justify-center rounded-field text-xs text-base-content/60 transition-colors hover:bg-base-200">3</button>
                <span class="px-2 text-xs text-base-content/40">...</span>
                <button class="flex h-8 w-8 items-center justify-center rounded-field text-xs text-base-content/60 transition-colors hover:bg-base-200">8</button>
                <button class="flex h-8 w-8 items-center justify-center rounded-field text-xs text-base-content/50 transition-colors hover:bg-base-200">&raquo;</button>
            </div>

            <div class="code-panel mt-3">
                <pre class="overflow-x-auto rounded-box border border-base-200 bg-base-200/50 p-4 text-xs"><code>{{-- Navbar --}}
&lt;div class="flex items-center justify-between rounded-box border border-base-200 bg-base-100 px-4 py-3 shadow-card"&gt;
  &lt;span class="flex h-8 w-8 items-center justify-center rounded-field bg-primary text-xs font-bold text-primary-content"&gt;L&lt;/span&gt;
  &lt;span class="text-sm font-semibold"&gt;Brand&lt;/span&gt;
  &lt;button class="rounded-field bg-primary px-4 py-1.5 text-xs font-medium text-primary-content"&gt;Get Started&lt;/button&gt;
&lt;/div&gt;

{{-- Tabs --}}
&lt;div class="flex gap-1 rounded-box border border-base-200 bg-base-100 p-1 shadow-sm"&gt;
  &lt;button class="flex-1 rounded-field bg-primary px-4 py-2 text-xs font-medium text-primary-content"&gt;Active&lt;/button&gt;
  &lt;button class="flex-1 rounded-field px-4 py-2 text-xs font-medium text-base-content/60"&gt;Inactive&lt;/button&gt;
&lt;/div&gt;

{{-- Breadcrumbs --}}
&lt;div class="flex items-center gap-2 text-xs text-base-content/60"&gt;
  &lt;a href="#" class="hover:text-base-content"&gt;Home&lt;/a&gt;
  &lt;svg&gt;...&lt;/svg&gt;
  &lt;span class="text-primary"&gt;Current Page&lt;/span&gt;
&lt;/div&gt;

{{-- Pagination --}}
&lt;div class="flex items-center justify-center gap-1"&gt;
  &lt;button class="flex h-8 w-8 items-center justify-center rounded-field bg-primary text-xs font-medium text-primary-content"&gt;1&lt;/button&gt;
  &lt;button class="flex h-8 w-8 items-center justify-center rounded-field text-xs text-base-content/60 hover:bg-base-200"&gt;2&lt;/button&gt;
&lt;/div&gt;</code></pre>
            </div>
        </section>

        {{-- =========================================================================
           COMPONENT GALLERY — Data Display: Table, Stats, Avatars, Tags
           ========================================================================= --}}
        <section class="mt-12" id="data-display">
            <div class="flex items-center justify-between">
                <div>
                    <h2 class="font-semibold">📊 Data Display</h2>
                    <p class="text-xs text-base-content/50">Tables, Stats Cards, Avatars & Tags</p>
                </div>
                <button class="toggle-code rounded-field px-2.5 py-1 text-[10px] font-medium text-base-content/50 transition-colors hover:bg-base-200">Show Code</button>
            </div>

            {{-- Stats cards --}}
            <div class="mt-4 grid gap-4 sm:grid-cols-4">
                <div class="rounded-box border border-base-200 bg-base-100 p-4 shadow-sm">
                    <p class="text-xs text-base-content/50">Total Patients</p>
                    <p class="mt-1 text-2xl font-bold">1,284</p>
                    <p class="mt-1 text-xs text-success">+12% this month</p>
                </div>
                <div class="rounded-box border border-base-200 bg-base-100 p-4 shadow-sm">
                    <p class="text-xs text-base-content/50">Appointments</p>
                    <p class="mt-1 text-2xl font-bold">48</p>
                    <p class="mt-1 text-xs text-info">Today's schedule</p>
                </div>
                <div class="rounded-box border border-base-200 bg-base-100 p-4 shadow-sm">
                    <p class="text-xs text-base-content/50">Revenue</p>
                    <p class="mt-1 text-2xl font-bold">$12.4k</p>
                    <p class="mt-1 text-xs text-success">+8% vs last week</p>
                </div>
                <div class="rounded-box border border-base-200 bg-base-100 p-4 shadow-sm">
                    <p class="text-xs text-base-content/50">Bed Occupancy</p>
                    <p class="mt-1 text-2xl font-bold">76%</p>
                    <p class="mt-1 text-xs text-warning">Near capacity</p>
                </div>
            </div>

            {{-- Table --}}
            <div class="mt-6 overflow-x-auto rounded-box border border-base-200 shadow-sm">
                <table class="w-full text-xs">
                    <thead>
                        <tr class="border-b border-base-200 bg-base-200/50">
                            <th class="px-4 py-3 text-left font-medium text-base-content/70">Patient</th>
                            <th class="px-4 py-3 text-left font-medium text-base-content/70">Department</th>
                            <th class="px-4 py-3 text-left font-medium text-base-content/70">Status</th>
                            <th class="px-4 py-3 text-right font-medium text-base-content/70">Amount</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-base-200">
                        <tr class="transition-colors hover:bg-base-200/30">
                            <td class="px-4 py-3 font-medium">Emily Chen</td>
                            <td class="px-4 py-3 text-base-content/70">Cardiology</td>
                            <td class="px-4 py-3"><span class="rounded-selector bg-success/10 px-2 py-0.5 text-[10px] text-success">Completed</span></td>
                            <td class="px-4 py-3 text-right">$320</td>
                        </tr>
                        <tr class="transition-colors hover:bg-base-200/30">
                            <td class="px-4 py-3 font-medium">James Wilson</td>
                            <td class="px-4 py-3 text-base-content/70">Neurology</td>
                            <td class="px-4 py-3"><span class="rounded-selector bg-warning/10 px-2 py-0.5 text-[10px] text-warning">Pending</span></td>
                            <td class="px-4 py-3 text-right">$580</td>
                        </tr>
                        <tr class="transition-colors hover:bg-base-200/30">
                            <td class="px-4 py-3 font-medium">Sophia Patel</td>
                            <td class="px-4 py-3 text-base-content/70">Pediatrics</td>
                            <td class="px-4 py-3"><span class="rounded-selector bg-error/10 px-2 py-0.5 text-[10px] text-error">Cancelled</span></td>
                            <td class="px-4 py-3 text-right">$0</td>
                        </tr>
                        <tr class="transition-colors hover:bg-base-200/30">
                            <td class="px-4 py-3 font-medium">Marcus Rivera</td>
                            <td class="px-4 py-3 text-base-content/70">Orthopedics</td>
                            <td class="px-4 py-3"><span class="rounded-selector bg-info/10 px-2 py-0.5 text-[10px] text-info">Scheduled</span></td>
                            <td class="px-4 py-3 text-right">$450</td>
                        </tr>
                    </tbody>
                </table>
            </div>

            {{-- Avatars --}}
            <div class="mt-6 flex items-center gap-4">
                <div class="flex h-10 w-10 items-center justify-center rounded-full bg-primary text-xs font-bold text-primary-content">EC</div>
                <div class="flex h-10 w-10 items-center justify-center rounded-full bg-secondary text-xs font-bold text-secondary-content">JW</div>
                <div class="flex h-10 w-10 items-center justify-center rounded-full bg-accent text-xs font-bold text-accent-content">SP</div>
                <div class="flex h-10 w-10 items-center justify-center rounded-full bg-neutral text-xs font-bold text-neutral-content">MR</div>
                <div class="relative">
                    <div class="flex h-10 w-10 items-center justify-center rounded-full bg-primary/20 text-xs font-bold text-primary">+3</div>
                    <span class="absolute -right-0.5 -top-0.5 h-3 w-3 rounded-full border-2 border-base-100 bg-success"></span>
                </div>
                <div class="flex -space-x-2">
                    <div class="flex h-8 w-8 items-center justify-center rounded-full border-2 border-base-100 bg-primary text-[10px] font-bold text-primary-content">EC</div>
                    <div class="flex h-8 w-8 items-center justify-center rounded-full border-2 border-base-100 bg-secondary text-[10px] font-bold text-secondary-content">JW</div>
                    <div class="flex h-8 w-8 items-center justify-center rounded-full border-2 border-base-100 bg-accent text-[10px] font-bold text-accent-content">SP</div>
                </div>
            </div>

            {{-- Tags --}}
            <div class="mt-4 flex flex-wrap gap-2">
                <div class="flex items-center gap-1.5 rounded-selector bg-primary/10 px-3 py-1.5 text-xs text-primary">
                    <span>React</span>
                    <button class="hover:text-primary/60">&times;</button>
                </div>
                <div class="flex items-center gap-1.5 rounded-selector bg-secondary/10 px-3 py-1.5 text-xs text-secondary">
                    <span>Tailwind</span>
                    <button class="hover:text-secondary/60">&times;</button>
                </div>
                <div class="flex items-center gap-1.5 rounded-selector bg-accent/10 px-3 py-1.5 text-xs text-accent">
                    <span>Laravel</span>
                    <button class="hover:text-accent/60">&times;</button>
                </div>
                <div class="flex items-center gap-1.5 rounded-selector bg-info/10 px-3 py-1.5 text-xs text-info">
                    <span>TypeScript</span>
                    <button class="hover:text-info/60">&times;</button>
                </div>
            </div>

            <div class="code-panel mt-3">
                <pre class="overflow-x-auto rounded-box border border-base-200 bg-base-200/50 p-4 text-xs"><code>{{-- Stat Card --}}
&lt;div class="rounded-box border border-base-200 bg-base-100 p-4 shadow-sm"&gt;
  &lt;p class="text-xs text-base-content/50"&gt;Label&lt;/p&gt;
  &lt;p class="mt-1 text-2xl font-bold"&gt;1,284&lt;/p&gt;
&lt;/div&gt;

{{-- Table --}}
&lt;table class="w-full text-xs"&gt;
  &lt;thead&gt;
    &lt;tr class="border-b border-base-200 bg-base-200/50"&gt;
      &lt;th class="px-4 py-3 text-left font-medium text-base-content/70"&gt;Column&lt;/th&gt;
    &lt;/tr&gt;
  &lt;/thead&gt;
  &lt;tbody class="divide-y divide-base-200"&gt;
    &lt;tr class="transition-colors hover:bg-base-200/30"&gt;
      &lt;td class="px-4 py-3"&gt;Data&lt;/td&gt;
    &lt;/tr&gt;
  &lt;/tbody&gt;
&lt;/table&gt;

{{-- Avatar --}}
&lt;div class="flex h-10 w-10 items-center justify-center rounded-full bg-primary text-xs font-bold text-primary-content"&gt;EC&lt;/div&gt;

{{-- Tag --}}
&lt;div class="flex items-center gap-1.5 rounded-selector bg-primary/10 px-3 py-1.5 text-xs text-primary"&gt;
  &lt;span&gt;React&lt;/span&gt;
  &lt;button&gt;&amp;times;&lt;/button&gt;
&lt;/div&gt;</code></pre>
            </div>
        </section>

        {{-- =========================================================================
           COMPONENT GALLERY — Progress & Skeleton
           ========================================================================= --}}
        <section class="mt-12" id="progress">
            <div class="flex items-center justify-between">
                <div>
                    <h2 class="font-semibold">⏳ Progress & Loading</h2>
                    <p class="text-xs text-base-content/50">Progress bars & skeleton loaders</p>
                </div>
                <button class="toggle-code rounded-field px-2.5 py-1 text-[10px] font-medium text-base-content/50 transition-colors hover:bg-base-200">Show Code</button>
            </div>
            <div class="mt-4 grid gap-6 sm:grid-cols-2">
                <div class="rounded-box border border-base-200 bg-base-100 p-5 shadow-sm">
                    <p class="text-xs font-medium">Upload Progress</p>
                    <div class="mt-3">
                        <div class="flex justify-between text-xs text-base-content/50"><span>Processing...</span><span>75%</span></div>
                        <div class="mt-1.5 h-2 w-full overflow-hidden rounded-full bg-base-200">
                            <div class="h-full w-3/4 rounded-full bg-primary transition-all duration-500" style="width: 75%"></div>
                        </div>
                    </div>
                    <div class="mt-4">
                        <div class="flex justify-between text-xs text-base-content/50"><span>Downloading</span><span>45%</span></div>
                        <div class="mt-1.5 h-2 w-full overflow-hidden rounded-full bg-base-200">
                            <div class="h-full w-[45%] rounded-full bg-success transition-all duration-500"></div>
                        </div>
                    </div>
                    <div class="mt-4">
                        <div class="flex justify-between text-xs text-base-content/50"><span>Syncing</span><span>90%</span></div>
                        <div class="mt-1.5 h-2 w-full overflow-hidden rounded-full bg-base-200">
                            <div class="h-full w-[90%] rounded-full bg-warning transition-all duration-500"></div>
                        </div>
                    </div>
                    <div class="mt-4">
                        <div class="flex justify-between text-xs text-base-content/50"><span>Indeterminate</span></div>
                        <div class="mt-1.5 h-2 w-full overflow-hidden rounded-full bg-base-200">
                            <div class="h-full w-1/2 animate-pulse rounded-full bg-info" style="animation: pulse 1.5s ease-in-out infinite; margin-left: -25%;"></div>
                        </div>
                    </div>
                </div>
                <div class="rounded-box border border-base-200 bg-base-100 p-5 shadow-sm">
                    <p class="text-xs font-medium">Skeleton Loaders</p>
                    <div class="mt-3 space-y-4">
                        <div class="flex items-center gap-3">
                            <div class="h-10 w-10 animate-pulse rounded-full bg-base-200"></div>
                            <div class="flex-1 space-y-2">
                                <div class="h-3 w-3/4 animate-pulse rounded bg-base-200"></div>
                                <div class="h-2 w-1/2 animate-pulse rounded bg-base-200"></div>
                            </div>
                        </div>
                        <div class="space-y-2">
                            <div class="h-3 w-full animate-pulse rounded bg-base-200"></div>
                            <div class="h-3 w-5/6 animate-pulse rounded bg-base-200"></div>
                            <div class="h-3 w-2/3 animate-pulse rounded bg-base-200"></div>
                        </div>
                        <div class="rounded-lg bg-base-200 p-4">
                            <div class="h-32 w-full animate-pulse rounded bg-base-300"></div>
                            <div class="mt-3 space-y-2">
                                <div class="h-3 w-1/2 animate-pulse rounded bg-base-300"></div>
                                <div class="h-2 w-3/4 animate-pulse rounded bg-base-300"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="code-panel mt-3">
                <pre class="overflow-x-auto rounded-box border border-base-200 bg-base-200/50 p-4 text-xs"><code>{{-- Progress Bar --}}
&lt;div class="h-2 w-full overflow-hidden rounded-full bg-base-200"&gt;
  &lt;div class="h-full w-3/4 rounded-full bg-primary"&gt;&lt;/div&gt;
&lt;/div&gt;

{{-- Skeleton --}}
&lt;div class="h-10 w-10 animate-pulse rounded-full bg-base-200"&gt;&lt;/div&gt;
&lt;div class="h-3 w-3/4 animate-pulse rounded bg-base-200"&gt;&lt;/div&gt;</code></pre>
            </div>
        </section>

        {{-- =========================================================================
           COMPONENT GALLERY — Accordion & Tooltips
           ========================================================================= --}}
        <section class="mt-12" id="surfaces">
            <div class="flex items-center justify-between">
                <div>
                    <h2 class="font-semibold">📂 Surfaces & Interactions</h2>
                    <p class="text-xs text-base-content/50">Accordion, tooltips & dropdown</p>
                </div>
                <button class="toggle-code rounded-field px-2.5 py-1 text-[10px] font-medium text-base-content/50 transition-colors hover:bg-base-200">Show Code</button>
            </div>
            <div class="mt-4 grid gap-6 sm:grid-cols-2">
                {{-- Accordion --}}
                <div class="rounded-box border border-base-200 bg-base-100 shadow-sm">
                    <details class="group border-b border-base-200">
                        <summary class="flex cursor-pointer items-center justify-between px-5 py-3.5 text-sm font-medium transition-colors hover:bg-base-200/30">
                            What is this theme system?
                            <svg class="h-4 w-4 text-base-content/40 transition-transform group-open:rotate-180" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                            </svg>
                        </summary>
                        <div class="px-5 pb-4 text-xs leading-relaxed text-base-content/70">
                            A Tailwind v4 design system with 200 themes using DaisyUI-style CSS variables. Each theme defines 20 color tokens in oklch for light and dark modes.
                        </div>
                    </details>
                    <details class="group border-b border-base-200">
                        <summary class="flex cursor-pointer items-center justify-between px-5 py-3.5 text-sm font-medium transition-colors hover:bg-base-200/30">
                            How do I use it?
                            <svg class="h-4 w-4 text-base-content/40 transition-transform group-open:rotate-180" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                            </svg>
                        </summary>
                        <div class="px-5 pb-4 text-xs leading-relaxed text-base-content/70">
                            Add a theme class to &lt;html&gt; (e.g. class="corporate-blue"), use bg-primary, text-base-content etc. in your components. Add .dark for dark mode.
                        </div>
                    </details>
                    <details class="group">
                        <summary class="flex cursor-pointer items-center justify-between px-5 py-3.5 text-sm font-medium transition-colors hover:bg-base-200/30">
                            Can I create my own theme?
                            <svg class="h-4 w-4 text-base-content/40 transition-transform group-open:rotate-180" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                            </svg>
                        </summary>
                        <div class="px-5 pb-4 text-xs leading-relaxed text-base-content/70">
                            Yes! Duplicate a theme file, change the 20 --color-* oklch values, add a @custom-variant in app.css, and add the class to your HTML.
                        </div>
                    </details>
                </div>

                {{-- Tooltips & Dropdown --}}
                <div class="space-y-4">
                    <div class="rounded-box border border-base-200 bg-base-100 p-5 shadow-sm">
                        <p class="text-xs font-medium">CSS-Only Tooltips</p>
                        <div class="mt-4 flex flex-wrap gap-4">
                            <div class="group relative">
                                <button class="rounded-field bg-primary px-3 py-1.5 text-xs font-medium text-primary-content">Hover me</button>
                                <div class="pointer-events-none absolute -top-10 left-1/2 -translate-x-1/2 whitespace-nowrap rounded-field bg-neutral px-3 py-1.5 text-xs text-neutral-content opacity-0 shadow-dropdown transition-all group-hover:opacity-100">
                                    Hello! I'm a tooltip
                                    <div class="absolute -bottom-1 left-1/2 -translate-x-1/2 border-4 border-transparent border-t-neutral"></div>
                                </div>
                            </div>
                            <div class="group relative">
                                <button class="rounded-field bg-secondary px-3 py-1.5 text-xs font-medium text-secondary-content">Hover</button>
                                <div class="pointer-events-none absolute -top-10 left-1/2 -translate-x-1/2 whitespace-nowrap rounded-field bg-neutral px-3 py-1.5 text-xs text-neutral-content opacity-0 shadow-dropdown transition-all group-hover:opacity-100">
                                    Using --color-neutral bg
                                    <div class="absolute -bottom-1 left-1/2 -translate-x-1/2 border-4 border-transparent border-t-neutral"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="rounded-box border border-base-200 bg-base-100 p-5 shadow-sm">
                        <p class="text-xs font-medium">CSS-Only Dropdown</p>
                        <div class="relative mt-4 inline-block">
                            <div class="group inline-block">
                                <button class="rounded-field border border-base-300 bg-base-100 px-4 py-2 text-xs font-medium text-base-content transition-colors hover:bg-base-200">
                                    Options ▾
                                </button>
                                <div class="pointer-events-none absolute right-0 z-50 mt-1 w-44 rounded-box border border-base-200 bg-base-100 py-1 shadow-dropdown opacity-0 transition-all group-hover:pointer-events-auto group-hover:opacity-100">
                                    <a href="#" class="block px-4 py-2 text-xs text-base-content/80 transition-colors hover:bg-base-200 hover:text-base-content">Edit Profile</a>
                                    <a href="#" class="block px-4 py-2 text-xs text-base-content/80 transition-colors hover:bg-base-200 hover:text-base-content">Account Settings</a>
                                    <a href="#" class="block px-4 py-2 text-xs text-base-content/80 transition-colors hover:bg-base-200 hover:text-base-content">Billing</a>
                                    <hr class="my-1 border-base-200">
                                    <a href="#" class="block px-4 py-2 text-xs text-error transition-colors hover:bg-error/10">Sign Out</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="code-panel mt-3">
                <pre class="overflow-x-auto rounded-box border border-base-200 bg-base-200/50 p-4 text-xs"><code>{{-- Accordion --}}
&lt;details class="group border-b border-base-200"&gt;
  &lt;summary class="flex cursor-pointer items-center justify-between px-5 py-3.5 text-sm font-medium hover:bg-base-200/30"&gt;
    Title
    &lt;svg class="h-4 w-4 transition-transform group-open:rotate-180"&gt;...&lt;/svg&gt;
  &lt;/summary&gt;
  &lt;div class="px-5 pb-4 text-xs text-base-content/70"&gt;Content&lt;/div&gt;
&lt;/details&gt;

{{-- Tooltip --}}
&lt;div class="group relative"&gt;
  &lt;button class="rounded-field bg-primary px-3 py-1.5 text-xs"&gt;Hover&lt;/button&gt;
  &lt;div class="pointer-events-none absolute -top-10 left-1/2 -translate-x-1/2 whitespace-nowrap rounded-field bg-neutral px-3 py-1.5 text-xs text-neutral-content opacity-0 shadow-dropdown transition-all group-hover:opacity-100"&gt;
    Tooltip text
  &lt;/div&gt;
&lt;/div&gt;

{{-- Dropdown --}}
&lt;div class="group inline-block"&gt;
  &lt;button class="rounded-field border border-base-300 px-4 py-2 text-xs"&gt;Options ▾&lt;/button&gt;
  &lt;div class="pointer-events-none absolute right-0 mt-1 w-44 rounded-box border border-base-200 bg-base-100 py-1 shadow-dropdown opacity-0 transition-all group-hover:pointer-events-auto group-hover:opacity-100"&gt;
    &lt;a href="#" class="block px-4 py-2 text-xs hover:bg-base-200"&gt;Item&lt;/a&gt;
  &lt;/div&gt;
&lt;/div&gt;</code></pre>
            </div>
        </section>

        {{-- =========================================================================
           COMPONENT GALLERY — Border & Depth
           ========================================================================= --}}
        <section class="mt-12" id="border-depth">
            <div class="flex items-center justify-between">
                <div>
                    <h2 class="font-semibold">📏 Border, Depth & Noise</h2>
                    <p class="text-xs text-base-content/50">New tokens from <code class="rounded bg-base-200 px-1 py-0.5">tokens/border.css</code>: <code class="rounded bg-base-200 px-1 py-0.5">--border</code>, <code class="rounded bg-base-200 px-1 py-0.5">--depth</code>, <code class="rounded bg-base-200 px-1 py-0.5">--noise</code></p>
                </div>
                <button class="toggle-code rounded-field px-2.5 py-1 text-[10px] font-medium text-base-content/50 transition-colors hover:bg-base-200">Show Code</button>
            </div>
            <div class="mt-4 grid gap-6 sm:grid-cols-2">
                {{-- Border width --}}
                <div class="rounded-box border border-base-200 bg-base-100 p-5 shadow-sm">
                    <p class="text-xs font-medium">Border Width — <code class="rounded bg-base-200 px-1 py-0.5">--border</code></p>
                    <p class="mt-1 text-[10px] text-base-content/40">Default: <strong>1px</strong> &middot; Switch to &quot;tokyo&quot; theme &rarr; <strong>2px</strong></p>
                    <div class="mt-4 space-y-3">
                        <div class="rounded-field border border-base-300 bg-base-100 px-4 py-3 text-xs">
                            <span class="font-medium">border-default:</span> <code class="rounded bg-base-200/50 px-1 py-0.5 text-[10px]">var(--border, 1px)</code>
                        </div>
                        <div class="rounded-field border-2 border-primary/30 bg-base-100 px-4 py-3 text-xs text-primary">
                            <span class="font-medium">border-2:</span> <code class="rounded bg-base-200/50 px-1 py-0.5 text-[10px]">border-primary/30</code>
                        </div>
                    </div>
                </div>

                {{-- Depth effect --}}
                <div class="rounded-box border border-base-200 bg-base-100 p-5 shadow-sm">
                    <p class="text-xs font-medium">Depth Effect — <code class="rounded bg-base-200 px-1 py-0.5">--depth</code></p>
                    <p class="mt-1 text-[10px] text-base-content/40">DaisyUI-style 3D button bottom border when depth=1</p>
                    <div class="mt-4 flex flex-wrap gap-3">
                        <button class="depth-shadow border-depth rounded-field border-primary/40 bg-primary px-5 py-2.5 text-sm font-medium text-primary-content hover:brightness-110">
                            Depth
                        </button>
                        <button class="depth-shadow border-depth rounded-field border-secondary/40 bg-secondary px-5 py-2.5 text-sm font-medium text-secondary-content hover:brightness-110">
                            Depth 2nd
                        </button>
                        <button class="depth-shadow border-default rounded-field bg-base-100 px-5 py-2.5 text-sm font-medium text-base-content">
                            Flat
                        </button>
                    </div>
                </div>

                {{-- Noise texture preview --}}
                <div class="rounded-box border border-base-200 bg-base-100 p-5 shadow-sm">
                    <p class="text-xs font-medium">Noise Texture — <code class="rounded bg-base-200 px-1 py-0.5">--noise</code></p>
                    <p class="mt-1 text-[10px] text-base-content/40">Subtle grain overlay on backgrounds</p>
                    <div class="mt-4 flex gap-3">
                        <div class="flex h-16 w-16 items-center justify-center rounded-field bg-primary text-xs font-bold text-primary-content">Pri</div>
                        <div class="flex h-16 w-16 items-center justify-center rounded-field bg-secondary text-xs font-bold text-secondary-content">Sec</div>
                        <div class="flex h-16 w-16 items-center justify-center rounded-field bg-accent text-xs font-bold text-accent-content">Acc</div>
                    </div>
                    <p class="mt-3 text-[10px] text-base-content/40">Set in theme file: <code class="rounded bg-base-200 px-1 py-0.5">--noise: 0.05</code> for subtle grain.</p>
                </div>

                {{-- Combined --}}
                <div class="rounded-box border border-base-200 bg-base-100 p-5 shadow-sm">
                    <p class="text-xs font-medium">Combined — Border + Depth + Shadow</p>
                    <p class="mt-1 text-[10px] text-base-content/40">All tokens working together</p>
                    <div class="mt-4 rounded-field border border-base-300 bg-base-100 p-4 shadow-card">
                        <p class="text-xs font-semibold">shadow-card</p>
                        <p class="mt-1 text-[10px] text-base-content/50">Uses <code class="rounded bg-base-200/50 px-1 py-0.5">--shadow-card</code> from <code class="rounded bg-base-200/50 px-1 py-0.5">tokens/shadows.css</code></p>
                    </div>
                    <div class="mt-3 rounded-field bg-primary/10 p-3 text-xs text-primary">
                        <span class="font-medium">Tip:</span> Switch to &quot;tokyo&quot; theme &rarr; <code class="rounded bg-base-200/50 px-1 py-0.5">--border: 2px</code>
                    </div>
                </div>
            </div>
            <div class="code-panel mt-3">
                <pre class="overflow-x-auto rounded-box border border-base-200 bg-base-200/50 p-4 text-xs"><code>/* tokens/border.css */
@theme {
  --border: 1px;  /* Global border width */
  --depth: 0;     /* 3D button depth (0=flat, 1=lifted) */
  --noise: 0;     /* Background grain opacity */
}

/* Override per theme */
.hospital { --border: 1px; --depth: 1; }
.tokyo    { --border: 2px; --depth: 1; }

/* Usage */
&lt;button class=&quot;rounded-field bg-primary px-5 py-2.5
       border-b-[3px] border-primary/40&quot;&gt;
  Depth Button
&lt;/button&gt;</code></pre>
            </div>
        </section>

        {{-- =========================================================================
           FORMS (existing from welcome)
           ========================================================================= --}}
        <section class="mt-12" id="forms">
            <div class="flex items-center justify-between">
                <div>
                    <h2 class="font-semibold">📝 Forms</h2>
                    <p class="text-xs text-base-content/50">All using <code class="rounded bg-base-200 px-1 py-0.5">rounded-field</code> + <code class="rounded bg-base-200 px-1 py-0.5">focus:border-primary</code> + <code class="rounded bg-base-200 px-1 py-0.5">focus:ring-primary/20</code></p>
                </div>
                <button class="toggle-code rounded-field px-2.5 py-1 text-[10px] font-medium text-base-content/50 transition-colors hover:bg-base-200">Show Code</button>
            </div>
            <div class="mt-4 grid gap-6 sm:grid-cols-2">
                <div class="rounded-box border border-base-200 bg-base-100 p-5 shadow-sm">
                    <label class="block text-xs font-medium text-base-content/70">Full Name</label>
                    <input type="text" placeholder="John Doe" class="mt-1.5 block w-full rounded-field border border-base-300 bg-base-100 px-4 py-2.5 text-sm text-base-content placeholder-base-content/40 transition-colors focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/20">
                </div>
                <div class="rounded-box border border-base-200 bg-base-100 p-5 shadow-sm">
                    <label class="block text-xs font-medium text-base-content/70">Email</label>
                    <input type="email" placeholder="john@example.com" class="mt-1.5 block w-full rounded-field border border-base-300 bg-base-100 px-4 py-2.5 text-sm text-base-content placeholder-base-content/40 transition-colors focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/20">
                </div>
                <div class="rounded-box border border-base-200 bg-base-100 p-5 shadow-sm">
                    <label class="block text-xs font-medium text-base-content/70">Department</label>
                    <select class="mt-1.5 block w-full rounded-field border border-base-300 bg-base-100 px-4 py-2.5 text-sm text-base-content transition-colors focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/20">
                        <option>Select...</option>
                        <option>Cardiology</option>
                        <option>Neurology</option>
                        <option>Pediatrics</option>
                    </select>
                </div>
                <div class="rounded-box border border-base-200 bg-base-100 p-5 shadow-sm">
                    <label class="block text-xs font-medium text-base-content/70">Message</label>
                    <textarea rows="3" placeholder="Your message..." class="mt-1.5 block w-full rounded-field border border-base-300 bg-base-100 px-4 py-2.5 text-sm text-base-content placeholder-base-content/40 transition-colors focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/20"></textarea>
                </div>
                <div class="rounded-box border border-base-200 bg-base-100 p-5 shadow-sm">
                    <label class="block text-xs font-medium text-base-content/70">Checkboxes</label>
                    <div class="mt-3 space-y-2.5">
                        <label class="flex items-center gap-3 cursor-pointer group"><input type="checkbox" checked class="h-4 w-4 rounded border-base-300 accent-primary"><span class="text-sm text-base-content/80 group-hover:text-base-content">Subscribe to newsletter</span></label>
                        <label class="flex items-center gap-3 cursor-pointer group"><input type="checkbox" class="h-4 w-4 rounded border-base-300 accent-primary"><span class="text-sm text-base-content/80 group-hover:text-base-content">Receive SMS alerts</span></label>
                    </div>
                </div>
                <div class="rounded-box border border-base-200 bg-base-100 p-5 shadow-sm">
                    <label class="block text-xs font-medium text-base-content/70">Toggles</label>
                    <div class="mt-3 space-y-3">
                        <label class="flex items-center gap-3 cursor-pointer">
                            <div class="relative">
                                <input type="checkbox" class="peer sr-only">
                                <div class="h-6 w-11 rounded-full bg-base-300 transition-colors peer-checked:bg-primary"></div>
                                <div class="absolute left-0.5 top-0.5 h-5 w-5 rounded-full bg-white shadow-sm transition-transform peer-checked:translate-x-5"></div>
                            </div>
                            <span class="text-sm text-base-content/80">Dark Mode</span>
                        </label>
                        <label class="flex items-center gap-3 cursor-pointer">
                            <div class="relative">
                                <input type="checkbox" checked class="peer sr-only">
                                <div class="h-6 w-11 rounded-full bg-base-300 transition-colors peer-checked:bg-primary"></div>
                                <div class="absolute left-0.5 top-0.5 h-5 w-5 rounded-full bg-white shadow-sm transition-transform peer-checked:translate-x-5"></div>
                            </div>
                            <span class="text-sm text-base-content/80">Notifications</span>
                        </label>
                    </div>
                </div>
            </div>
        </section>

        {{-- =========================================================================
           TYPOGRAPHY
           ========================================================================= --}}
        <section class="mt-12" id="typography">
            <div class="flex items-center justify-between">
                <div>
                    <h2 class="font-semibold">🔤 Typography</h2>
                    <p class="text-xs text-base-content/50">Poppins via <code class="rounded bg-base-200 px-1 py-0.5">font-sans</code> from <code class="rounded bg-base-200 px-1 py-0.5">tokens/typography.css</code></p>
                </div>
                <button class="toggle-code rounded-field px-2.5 py-1 text-[10px] font-medium text-base-content/50 transition-colors hover:bg-base-200">Show Code</button>
            </div>
            <div class="mt-4 space-y-2 rounded-box border border-base-200 bg-base-100 p-6 shadow-sm">
                <p class="text-5xl font-bold tracking-tight">5xl — Display</p>
                <p class="text-4xl font-bold">4xl — Heading 1</p>
                <p class="text-3xl font-semibold">3xl — Heading 2</p>
                <p class="text-2xl font-semibold">2xl — Heading 3</p>
                <p class="text-xl font-medium">xl — Heading 4</p>
                <p class="text-lg font-medium">lg — Heading 5</p>
                <p class="text-base font-medium">base — Subtitle</p>
                <p class="text-base text-base-content/70">Body text. The quick brown fox jumps over the lazy dog. This is how paragraph text reads in your theme.</p>
                <p class="text-sm text-base-content/50">Small text for captions, metadata, and secondary information.</p>
                <p class="text-xs text-base-content/40">Extra small for labels, timestamps, and legal text.</p>
            </div>
        </section>

        {{-- =========================================================================
           SPACING & RADIUS VISUALIZER
           ========================================================================= --}}
        <section class="mt-12" id="spacing-radius">
            <div class="flex items-center justify-between">
                <div>
                    <h2 class="font-semibold">📏 Spacing & Radius</h2>
                    <p class="text-xs text-base-content/50">From <code class="rounded bg-base-200 px-1 py-0.5">tokens/spacing.css</code> & <code class="rounded bg-base-200 px-1 py-0.5">tokens/colors.css</code></p>
                </div>
                <button class="toggle-code rounded-field px-2.5 py-1 text-[10px] font-medium text-base-content/50 transition-colors hover:bg-base-200">Show Code</button>
            </div>
            <div class="mt-4 grid gap-6 sm:grid-cols-2">
                {{-- Spacing --}}
                <div class="rounded-box border border-base-200 bg-base-100 p-5 shadow-sm">
                    <p class="text-xs font-medium">Spacing Tokens</p>
                    <div class="mt-4 space-y-3">
                        <div>
                            <p class="text-[10px] text-base-content/50"><code class="rounded bg-base-200 px-1 py-0.5">--spacing-section</code> (5rem / 80px)</p>
                            <div class="mt-1 h-4 rounded bg-primary/30" style="width: 80px"></div>
                        </div>
                        <div>
                            <p class="text-[10px] text-base-content/50"><code class="rounded bg-base-200 px-1 py-0.5">--spacing-card</code> (1.5rem / 24px)</p>
                            <div class="mt-1 h-4 rounded bg-secondary/30" style="width: 24px"></div>
                        </div>
                        <div>
                            <p class="text-[10px] text-base-content/50"><code class="rounded bg-base-200 px-1 py-0.5">--spacing-sidebar</code> (16rem / 256px)</p>
                            <div class="mt-1 h-4 rounded bg-accent/30" style="width: 120px"></div>
                            <span class="text-[10px] text-base-content/30">(scaled to fit)</span>
                        </div>
                    </div>
                </div>
                {{-- Radius --}}
                <div class="rounded-box border border-base-200 bg-base-100 p-5 shadow-sm">
                    <p class="text-xs font-medium">Radius Tokens</p>
                    <div class="mt-4 space-y-4">
                        <div class="flex items-center gap-3">
                            <div class="h-12 w-12 border-2 border-primary/40 bg-primary/10" style="border-radius: var(--radius-selector, 0.5rem)"></div>
                            <div>
                                <p class="text-xs font-medium">selector</p>
                                <p class="text-[10px] text-base-content/50"><code class="rounded bg-base-200 px-1 py-0.5">var(--radius-selector)</code> &mdash; pills, badges, tags</p>
                            </div>
                        </div>
                        <div class="flex items-center gap-3">
                            <div class="h-12 w-12 border-2 border-secondary/40 bg-secondary/10" style="border-radius: var(--radius-field, 0.3125rem)"></div>
                            <div>
                                <p class="text-xs font-medium">field</p>
                                <p class="text-[10px] text-base-content/50"><code class="rounded bg-base-200 px-1 py-0.5">var(--radius-field)</code> &mdash; inputs, buttons</p>
                            </div>
                        </div>
                        <div class="flex items-center gap-3">
                            <div class="h-12 w-12 border-2 border-accent/40 bg-accent/10" style="border-radius: var(--radius-box, 0.5rem)"></div>
                            <div>
                                <p class="text-xs font-medium">box</p>
                                <p class="text-[10px] text-base-content/50"><code class="rounded bg-base-200 px-1 py-0.5">var(--radius-box)</code> &mdash; cards, modals, sections</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="code-panel mt-3">
                <pre class="overflow-x-auto rounded-box border border-base-200 bg-base-200/50 p-4 text-xs"><code>/* tokens/spacing.css */
@theme {
  --spacing-section: 5rem;
  --spacing-card: 1.5rem;
  --spacing-sidebar: 16rem;
}

/* tokens/colors.css (radius section) */
@theme {
  --radius-selector: 0.5rem;
  --radius-field: 0.3125rem;
  --radius-box: 0.5rem;
}</code></pre>
            </div>
        </section>

        {{-- =========================================================================
           FULL PAGE LAYOUT PREVIEW
           ========================================================================= --}}
        <section class="mt-12" id="layout-preview">
            <div class="flex items-center justify-between">
                <div>
                    <h2 class="font-semibold">🏗 Full Page Layout Preview</h2>
                    <p class="text-xs text-base-content/50">A themed hero + features + CTA using your current theme tokens</p>
                </div>
                <button class="toggle-code rounded-field px-2.5 py-1 text-[10px] font-medium text-base-content/50 transition-colors hover:bg-base-200">Show Code</button>
            </div>
            <div class="mt-4 overflow-hidden rounded-box border border-base-200 shadow-sm">
                {{-- Fake Hero --}}
                <div class="bg-base-100 px-6 py-12 text-center sm:px-12 sm:py-16">
                    <span class="inline-flex items-center gap-2 rounded-selector bg-primary/10 px-4 py-1.5 text-xs font-medium text-primary">Featured</span>
                    <h2 class="mt-4 text-2xl font-bold tracking-tight sm:text-3xl">Built with Your <span class="text-primary">Theme Tokens</span></h2>
                    <p class="mx-auto mt-3 max-w-md text-sm text-base-content/60">This entire layout adapts to whichever theme you have selected. Every color, radius, and shadow comes from a CSS variable.</p>
                    <div class="mt-6 flex items-center justify-center gap-3">
                        <button class="rounded-field bg-primary px-6 py-2.5 text-sm font-medium text-primary-content transition-all hover:bg-primary/80">Get Started</button>
                        <button class="rounded-field border border-base-300 bg-base-100 px-6 py-2.5 text-sm font-medium text-base-content transition-all hover:bg-base-200">Learn More</button>
                    </div>
                </div>

                {{-- Fake Features --}}
                <div class="border-t border-base-200 bg-base-200/50 px-6 py-10 sm:px-12">
                    <div class="grid gap-6 sm:grid-cols-3">
                        <div class="rounded-box border border-base-200 bg-base-100 p-5 shadow-sm text-center">
                            <div class="mx-auto flex h-12 w-12 items-center justify-center rounded-field bg-primary text-lg text-primary-content">⚡</div>
                            <h3 class="mt-3 text-sm font-semibold">Fast</h3>
                            <p class="mt-1 text-xs text-base-content/60">Built on Tailwind v4 with zero runtime.</p>
                        </div>
                        <div class="rounded-box border border-base-200 bg-base-100 p-5 shadow-sm text-center">
                            <div class="mx-auto flex h-12 w-12 items-center justify-center rounded-field bg-secondary text-lg text-secondary-content">🎨</div>
                            <h3 class="mt-3 text-sm font-semibold">Themable</h3>
                            <p class="mt-1 text-xs text-base-content/60">200 themes with 20 CSS variables each.</p>
                        </div>
                        <div class="rounded-box border border-base-200 bg-base-100 p-5 shadow-sm text-center">
                            <div class="mx-auto flex h-12 w-12 items-center justify-center rounded-field bg-accent text-lg text-accent-content">🔒</div>
                            <h3 class="mt-3 text-sm font-semibold">Accessible</h3>
                            <p class="mt-1 text-xs text-base-content/60">Designed with WCAG contrast in mind.</p>
                        </div>
                    </div>
                </div>

                {{-- Fake CTA --}}
                <div class="bg-primary px-6 py-10 text-center sm:px-12 sm:py-14">
                    <h3 class="text-xl font-bold text-primary-content">Ready to Start Building?</h3>
                    <p class="mt-2 text-sm text-primary-content/80">Use the Theme Builder to create your own or pick one of 200 themes above.</p>
                    <div class="mt-5 flex items-center justify-center gap-3">
                        <button class="rounded-field bg-primary-content/20 px-5 py-2.5 text-sm font-medium text-primary-content backdrop-blur-sm transition-all hover:bg-primary-content/30">Explore Themes</button>
                        <a href="/builder" class="rounded-field bg-primary-content px-5 py-2.5 text-sm font-medium text-primary transition-all hover:bg-primary-content/90">Theme Builder &rarr;</a>
                    </div>
                </div>
            </div>
            <div class="code-panel mt-3">
                <pre class="overflow-x-auto rounded-box border border-base-200 bg-base-200/50 p-4 text-xs"><code>{{-- Hero --}}
&lt;div class=&quot;bg-base-100 px-6 py-12 text-center&quot;&gt;
  &lt;h2 class=&quot;text-2xl font-bold&quot;&gt;Built with &lt;span class=&quot;text-primary&quot;&gt;Your Theme&lt;/span&gt;&lt;/h2&gt;
  &lt;p class=&quot;text-sm text-base-content/60&quot;&gt;Description&lt;/p&gt;
  &lt;button class=&quot;rounded-field bg-primary px-6 py-2.5 text-sm font-medium text-primary-content&quot;&gt;Get Started&lt;/button&gt;
&lt;/div&gt;

{{-- Features --}}
&lt;div class=&quot;grid gap-6 sm:grid-cols-3&quot;&gt;
  &lt;div class=&quot;rounded-box border border-base-200 bg-base-100 p-5 shadow-sm text-center&quot;&gt;
    &lt;div class=&quot;mx-auto flex h-12 w-12 items-center justify-center rounded-field bg-primary text-lg text-primary-content&quot;&gt;⚡&lt;/div&gt;
    &lt;h3 class=&quot;mt-3 text-sm font-semibold&quot;&gt;Feature&lt;/h3&gt;
    &lt;p class=&quot;mt-1 text-xs text-base-content/60&quot;&gt;Description&lt;/p&gt;
  &lt;/div&gt;
&lt;/div&gt;

{{-- CTA --}}
&lt;div class=&quot;bg-primary px-6 py-10 text-center&quot;&gt;
  &lt;h3 class=&quot;text-xl font-bold text-primary-content&quot;&gt;CTA Title&lt;/h3&gt;
  &lt;button class=&quot;rounded-field bg-primary-content px-5 py-2.5 text-sm font-medium text-primary&quot;&gt;Button&lt;/button&gt;
&lt;/div&gt;</code></pre>
            </div>
        </section>

        {{-- =========================================================================
           FOOTER
           ========================================================================= --}}
        <footer class="mt-20 rounded-box border border-base-200 bg-base-100 p-8 text-center shadow-sm">
            <span class="inline-flex items-center gap-2 rounded-selector bg-primary/10 px-4 py-1.5 text-xs font-medium text-primary">200 Themes · 20 Variables · 100% Tailwind v4</span>
            <p class="mt-4 text-sm text-base-content/50">Built with ❤️ using Lis Design System</p>
            <div class="mt-4 flex items-center justify-center gap-4 text-xs text-base-content/40">
                <a href="/" class="hover:text-base-content">Home</a>
                <a href="/docs" class="hover:text-base-content">Docs</a>
                <a href="https://tailwindcss.com" target="_blank" rel="noopener" class="hover:text-base-content">Tailwind v4</a>
            </div>
        </footer>

    </div>
</main>

{{-- =========================================================================
   TOAST for copy feedback
   ========================================================================= --}}
<div id="toast" class="toast fixed bottom-6 left-1/2 z-50 -translate-x-1/2 rounded-selector bg-neutral px-5 py-2.5 text-xs font-medium text-neutral-content shadow-dropdown opacity-0" style="display:none">Copied to clipboard!</div>

{{-- =========================================================================
   JAVASCRIPT — Theme switching, variable inspector, code toggles, responsive preview
   ========================================================================= --}}
<script>
// ─── All 200+ themes organized by category ──────────────────────────────
const THEMES = {
    'Hand-crafted':  ['dark','sepia','hospital','midnight','tokyo'],
    'Color Spectrum': [
        'rosy','red','orange','amber','gold','yellow','lime','leaf','green','emerald',
        'teal','cyan','sky','ocean','blue','royal','indigo','violet','purple','magenta',
        'pink','rose','coral','peach','sage','moss','pine','cedar','walnut','sand',
        'clay','slate','stone','pearl','ivory','terra'
    ],
    'Mood & Style': [
        'corporate','executive','startup','agency','consult','legal','medical','academic',
        'editorial','minimal','modern','classic','cozy','warm','fresh','breeze','mist',
        'frost','shadow','nebula','aurora','blossom','harvest','meadow','nordic',
        'mediterranean','tropical','desert','alpine','prairie','coastal','valley',
        'lunar','solar','eclipse','zenith'
    ],
    'Code & Retro': [
        'dracula','monokai','nord','solarized','synthwave','retro','vaporwave','cyberpunk',
        'pastel','candy','bubblegum','neon','calm','vibrant','soft','bold','bright',
        'muted','deep','pale','rich','dusty','vivid','sheer','matte','gloss','steel','copper'
    ],
    'Professional (Corporate)': [
        'corporate-blue','trust-navy','executive-slate','banking-gold','professional-blue','consult-teal'
    ],
    'Professional (Healthcare)': [
        'healthcare-blue','wellness-green','calm-mint','clinical-white','healing-sage'
    ],
    'Professional (Tech)': [
        'tech-indigo','startup-violet','cyber-blue','ai-magenta','saas-blue'
    ],
    'Professional (Retail)': [
        'retail-orange','shop-red','luxury-gold','fashion-pink','market-green'
    ],
    'Professional (Creative)': [
        'creative-purple','studio-amber','editorial-red','design-magenta','media-teal'
    ],
    'Professional (Nature)': [
        'forest-pine','ocean-deep','desert-sand','mountain-slate','garden-lime','earth-tone'
    ],
    'Professional (Luxury)': [
        'premium-gold','royal-plum','elegant-rose','champagne-warm','midnight-sapphire','timeless-gold'
    ],
    'Professional (Food)': [
        'restaurant-red','cafe-brown','wine-burgundy','citrus-yellow','berry-fuchsia'
    ],
    'Professional (Education)': [
        'academic-blue','learning-green','knowledge-warm','e-learning','study-blue'
    ],
    'Professional (Real Estate)': [
        'estate-navy','property-gold','home-warmth','urban-slate'
    ],
    'Professional (Travel)': [
        'resort-teal','adventure-amber','coastal-blue','tropical-coral','sunset-warm'
    ],
    'Professional (Fashion)': [
        'beauty-pink','cosmetic-peach','haute-noir','velvet-rose'
    ],
    'Professional (Fitness)': [
        'sport-red','fitness-lime','energy-orange','athletic-blue'
    ],
    'Professional (Specialty)': [
        'zen-calm','retro-vintage','fusion-coral','minimal-pearl','cloud-soft','aurora-mist'
    ],
    'Webflow Picks': [
        'pastel-blush','candy-bright','cherry-bridal','nautical-blue','bubble-sky','cherry-pop',
        'mossy-forest','royal-midnight','terra-teal','olive-salmon','lilac-mist','peach-blush',
        'seafoam-breeze','teal-spring','forest-elegance','cosmetic-glow','bold-tricolor',
        'vintage-rose','rustic-brown','teal-frost','classic-navy','chestnut-warm','urban-rust'
    ],
    'Hue Families 🎨': [
        'scarlet','crimson','blush','cherry','ruby','flame','ember','roseate',
        'tangerine','marigold','pumpkin','apricot','persimmon','papaya','mango','tumeric',
        'saffron','honey','buttercup','cornfield','sunbeam','goldfinch','mimosa','ray',
        'chartreuse','zest','springbud','limeade','citron','kiwi','peridot','wasabi',
        'forest','pinetree','spruce','sequoia','juniper','cypress','bamboo','hemlock',
        'seafoam','jade','mint','sage','basil','eucalyptus','kelp','olivine',
        'lagoon','marine','azure','cobalt-blue','sapphire-light','lapis','cerulean','indigo',
        'twilight','denim','slate-gray','steel-blue','cobalt-night','sapphire-dark','navy','ultramarine',
        'lavender','iris','violet','orchid','amethyst','heliotrope','wisteria','lilac',
        'mauve','plum','boysenberry','concord','eggplant','grape','mulberry','fig',
        'fuchsia','magenta','rose','hibiscus','bougainvillea','peony','camellia','azalea',
        'rouge','carmine','garnet','brick','terra','sienna','umber','clay'
    ],
    'Seasonal ✨': [
        'spring-petal','spring-blossom','spring-rain','spring-garden',
        'summer-sky','summer-sun','summer-ocean','summer-tropic',
        'autumn-leaf','autumn-harvest','autumn-sunset','autumn-spice',
        'winter-frost','winter-snow','winter-night','winter-aurora',
        'monsoon-mist','monsoon-cloud','monsoon-rain','monsoon-earth'
    ],
    'Cultural 🌍': [
        'japanese-indigo','kyoto-cherry','sakura-blush','chinese-jade','shanghai-night',
        'indian-saffron','rajasthan-sand','midnight-rajah','moroccan-teal','marrakech-rose',
        'mexican-fiesta','aztec-gold','andean-llama','scandinavian-blue','nordic-frost',
        'mediterranean-sky','greek-sun','african-sunset','sahara-dune','andean-peak',
        'korean-ginseng','bali-tropic','caribbean-sea','hawaiian-sun','icelandic-night'
    ],
    'Nature 🏔': [
        'ocean-wave','coral-reef','deep-sea','mountain-peak','alpine-sky',
        'forest-canopy','rainforest','desert-sunset','desert-mirage','cactus-flower',
        'sunflower-field','lavender-field','wildflower','autumn-forest','winter-berry',
        'spring-meadow','tropical-lagoon','coral-sand','volcanic-rock','lava-flow',
        'ice-glacier','aurora-borealis','mossy-stone','cherry-blossom','palm-shade',
        'thunderstorm','rainbow-hope','harvest-moon','marshland','wild-berry'
    ],
    'Mood 🎭': [
        'serene-calm','peaceful-mind','tranquil-pond','zen-garden',
        'happy-sunshine','joyful-spark','energy-burst','dynamic-force',
        'melancholy-mist','rainy-day','dreamy-cloud','moonlit-night',
        'romantic-blush','passion-red','love-story','mystery-deep',
        'enigma-purple','nostalgia-warm','vintage-charm','retro-wave'
    ],
    'Abstract 🎨': [
        'minimal-gray','pure-black','crystal-clear','opaque','shadow-play','light-dance',
        'chroma-spectrum','analog-harmony','triadic-balance','split-complement',
        'monochrome-blue','monochrome-green','monochrome-red','monochrome-purple',
        'pastel-dream','neon-glow','vapor-wave','synth-city','glitch-effect','cyber-neon',
        'glass-morph','hologram','prism','gradient-sunset','aurora-shift','matte-finish',
        'gloss-shine','brushed-metal','copper-tone','bronze-age','silver-fox','gold-rush',
        'rose-gold','platinum','carbon-fiber','titanium','steel-blue','ceramic-white',
        'porcelain','terrazzo','mosaic-tile','stained-glass','kaleidoscope',
        'watercolor','oil-paint','ink-wash','sketch-line','pastel-chalk','crayon-box',
        'marker-bright','pencil-shade','charcoal-draw','oil-pastel','watercolor-wash',
        'gouache','tempera','acrylic-bright','spray-paint','airbrush','digital-art',
        'pixel-perfect','vector-flat','ui-zen','app-modern','dashboard-dark','saas-light',
        'landing-bold','marketing-pop','brand-trust','conversion-red','cta-orange','pricing-teal'
    ]
};

// ─── CSS variable definitions for the inspector ─────────────────────────
const VAR_DEFS = [
    { var: '--color-primary', cls: 'bg-primary / text-primary', cat: 'Semantic' },
    { var: '--color-primary-content', cls: 'text-primary-content', cat: 'Semantic' },
    { var: '--color-secondary', cls: 'bg-secondary / text-secondary', cat: 'Semantic' },
    { var: '--color-secondary-content', cls: 'text-secondary-content', cat: 'Semantic' },
    { var: '--color-accent', cls: 'bg-accent / text-accent', cat: 'Semantic' },
    { var: '--color-accent-content', cls: 'text-accent-content', cat: 'Semantic' },
    { var: '--color-neutral', cls: 'bg-neutral / text-neutral', cat: 'Neutral' },
    { var: '--color-neutral-content', cls: 'text-neutral-content', cat: 'Neutral' },
    { var: '--color-base-100', cls: 'bg-base-100', cat: 'Base' },
    { var: '--color-base-200', cls: 'bg-base-200', cat: 'Base' },
    { var: '--color-base-300', cls: 'bg-base-300', cat: 'Base' },
    { var: '--color-base-content', cls: 'text-base-content', cat: 'Base' },
    { var: '--color-info', cls: 'bg-info / text-info', cat: 'Semantic' },
    { var: '--color-info-content', cls: 'text-info-content', cat: 'Semantic' },
    { var: '--color-success', cls: 'bg-success / text-success', cat: 'Semantic' },
    { var: '--color-success-content', cls: 'text-success-content', cat: 'Semantic' },
    { var: '--color-warning', cls: 'bg-warning / text-warning', cat: 'Semantic' },
    { var: '--color-warning-content', cls: 'text-warning-content', cat: 'Semantic' },
    { var: '--color-error', cls: 'bg-error / text-error', cat: 'Semantic' },
    { var: '--color-error-content', cls: 'text-error-content', cat: 'Semantic' }
];

// ─── State ──────────────────────────────────────────────────────────────
let currentTheme = '';

// ─── Build theme dropdown ───────────────────────────────────────────────
function buildThemeDropdown() {
    const list = document.getElementById('theme-list');
    const mobile = document.getElementById('mobile-theme-select');
    list.innerHTML = '';
    mobile.innerHTML = '<option value="">Default (light)</option>';

    const allThemes = [];
    for (const [cat, themes] of Object.entries(THEMES)) {
        const group = document.createElement('div');
        group.className = 'px-3 py-1.5 text-[10px] font-semibold text-base-content/40 uppercase tracking-wider';
        group.textContent = cat;
        list.appendChild(group);

        // Also add category optgroup to mobile
        const optgroup = document.createElement('optgroup');
        optgroup.label = cat;
        mobile.appendChild(optgroup);

        themes.forEach(t => {
            const item = document.createElement('button');
            item.className = 'theme-option block w-full px-3 py-1.5 text-left text-xs text-base-content/80 transition-colors hover:bg-base-200 hover:text-base-content';
            item.textContent = t;
            item.dataset.theme = t;
            item.addEventListener('click', function(e) {
                e.stopPropagation();
                applyTheme(t);
                document.getElementById('theme-dropdown').classList.add('hidden');
                document.getElementById('theme-search').value = t;
            });
            list.appendChild(item);

            const opt = document.createElement('option');
            opt.value = t;
            opt.textContent = t;
            optgroup.appendChild(opt);

            allThemes.push(t);
        });
    }
    // Add default option
    const item = document.createElement('button');
    item.className = 'theme-option block w-full px-3 py-1.5 text-left text-xs text-base-content/80 transition-colors hover:bg-base-200 hover:text-base-content';
    item.textContent = '(none — default light)';
    item.dataset.theme = '';
    item.addEventListener('click', function(e) {
        e.stopPropagation();
        applyTheme('');
        document.getElementById('theme-dropdown').classList.add('hidden');
        document.getElementById('theme-search').value = '';
    });
    list.prepend(item);

    return allThemes;
}

// ─── Theme search filter ────────────────────────────────────────────────
function setupSearch() {
    const search = document.getElementById('theme-search');
    const dropdown = document.getElementById('theme-dropdown');
    const noResults = document.getElementById('theme-no-results');

    search.addEventListener('focus', function() {
        dropdown.classList.remove('hidden');
    });

    search.addEventListener('input', function() {
        const q = this.value.toLowerCase();
        const options = dropdown.querySelectorAll('.theme-option');
        let visible = 0;
        options.forEach(opt => {
            const match = opt.textContent.toLowerCase().includes(q);
            opt.style.display = match ? 'block' : 'none';
            if (match) visible++;
        });
        noResults.classList.toggle('hidden', visible > 0);
    });

    // Close on outside click
    document.addEventListener('click', function(e) {
        if (!e.target.closest('.relative')) {
            dropdown.classList.add('hidden');
        }
    });

    // Close on Escape
    search.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            dropdown.classList.add('hidden');
            search.blur();
        }
    });
}

// ─── Apply theme ────────────────────────────────────────────────────────
function applyTheme(themeName) {
    const html = document.documentElement;
    // Remove all theme classes
    const allThemes = [];
    for (const [, themes] of Object.entries(THEMES)) allThemes.push(...themes);
    allThemes.forEach(t => html.classList.remove(t));

    if (themeName) {
        html.classList.add(themeName);
    }

    currentTheme = themeName || 'default';
    document.getElementById('current-theme-badge').textContent =
        themeName ? themeName : 'Light (default)';

    // Update mobile select
    document.getElementById('mobile-theme-select').value = themeName || '';

    // Update inspector
    updateVariableInspector();
}

// ─── Mobile theme select ────────────────────────────────────────────────
function setupMobileSelect() {
    document.getElementById('mobile-theme-select').addEventListener('change', function() {
        applyTheme(this.value);
    });
}

// ─── Live Variable Inspector ────────────────────────────────────────────
function buildInspector() {
    const tbody = document.getElementById('var-rows');
    tbody.innerHTML = '';
    VAR_DEFS.forEach(def => {
        const tr = document.createElement('tr');
        tr.className = 'transition-colors hover:bg-base-200/20';
        tr.innerHTML = `
            <td class="px-4 py-2.5 text-xs font-medium text-base-content">${def.var}</td>
            <td class="var-value px-4 py-2.5 text-xs text-base-content/60"></td>
            <td class="px-4 py-2.5"><span class="var-swatch inline-block h-5 w-10 rounded border border-base-200"></span></td>
            <td class="px-4 py-2.5 text-[10px] text-base-content/40">${def.cls}</td>
            <td class="contrast-cell px-4 py-2.5 text-[10px]"></td>
        `;
        tbody.appendChild(tr);
    });
}

function updateVariableInspector() {
    const style = getComputedStyle(document.documentElement);
    const rows = document.getElementById('var-rows').children;
    for (let i = 0; i < rows.length; i++) {
        const varName = VAR_DEFS[i].var;
        const value = style.getPropertyValue(varName).trim();
        rows[i].querySelector('.var-value').textContent = value || '—';
        rows[i].querySelector('.var-swatch').style.backgroundColor = value || 'transparent';

        // Contrast estimate: compare this color's L against base-content
        const cell = rows[i].querySelector('.contrast-cell');
        if (cell && value) {
            const lMatch = value.match(/oklch\(([\d.]+)%/);
            if (lMatch) {
                const lVal = parseFloat(lMatch[1]) / 100;
                const baseL = style.getPropertyValue('--color-base-content').trim();
                const baseMatch = baseL.match(/oklch\(([\d.]+)%/);
                const baseLVal = baseMatch ? parseFloat(baseMatch[1]) / 100 : 0.18;
                const ratio = contrastRatio(lVal, baseLVal);
                if (ratio >= 7) cell.textContent = '✅ AAA';
                else if (ratio >= 4.5) cell.textContent = '✅ AA';
                else if (ratio >= 3) cell.textContent = '⚠️ AA- Large';
                else cell.textContent = '❌ Fail';
            }
        }
    }
}

// ─── Code snippet toggle ────────────────────────────────────────────────
function setupCodeToggles() {
    document.querySelectorAll('.toggle-code').forEach(btn => {
        btn.addEventListener('click', function() {
            const section = this.closest('section') || this.closest('div');
            const panel = section.querySelector('.code-panel');
            if (panel) {
                panel.classList.toggle('is-open');
                this.textContent = panel.classList.contains('is-open') ? 'Hide Code' : 'Show Code';
            }
        });
    });

    // Copy-to-clipboard: click any code snippet
    document.querySelectorAll('.code-panel code').forEach(code => {
        code.style.cursor = 'pointer';
        code.title = 'Click to copy';
        code.addEventListener('click', function() {
            const text = this.textContent;
            navigator.clipboard.writeText(text).then(() => {
                const toast = document.getElementById('toast');
                toast.textContent = '✓ Copied!';
                toast.style.display = 'block';
                toast.className = 'toast fixed bottom-6 left-1/2 z-50 -translate-x-1/2 rounded-selector bg-neutral px-5 py-2.5 text-xs font-medium text-neutral-content shadow-dropdown';
                setTimeout(() => { toast.style.display = 'none'; }, 1500);
            });
        });
    });
}

// ─── Component Search ──────────────────────────────────────────────────
function setupComponentSearch() {
    const search = document.getElementById('component-search');
    if (!search) return;
    const sections = document.querySelectorAll('section[id]');
    search.addEventListener('input', function() {
        const q = this.value.toLowerCase().trim();
        sections.forEach(section => {
            const text = section.textContent.toLowerCase();
            const shouldShow = !q || text.includes(q);
            section.style.display = shouldShow ? '' : 'none';
        });
    });
}

// ─── Contrast rating helper ─────────────────────────────────────────────
function luminanceFromOklch(oklchStr) {
    // Parse oklch(L% C H) - simplified relative luminance estimate
    const match = oklchStr.match(/oklch\(([\d.]+)%/);
    if (!match) return 0.5;
    // L in oklch is roughly perceptual lightness; use as luminance estimate
    return parseFloat(match[1]) / 100;
}

function contrastRatio(l1, l2) {
    const lighter = Math.max(l1, l2);
    const darker = Math.min(l1, l2);
    return (lighter + 0.05) / (darker + 0.05);
}

// ─── Responsive preview ─────────────────────────────────────────────────
function setupPreviewToggles() {
    document.querySelectorAll('[data-preview]').forEach(btn => {
        btn.addEventListener('click', function() {
            const size = this.dataset.preview;
            document.querySelector('main').className = 'preview-' + size;
            document.querySelectorAll('.preview-btn').forEach(b => {
                b.classList.remove('bg-base-300', 'text-base-content');
                b.classList.add('text-base-content/60');
            });
            this.classList.remove('text-base-content/60');
            this.classList.add('bg-base-300', 'text-base-content');
        });
    });
    // Set default active
    const lgBtn = document.querySelector('[data-preview="lg"]');
    if (lgBtn) {
        lgBtn.classList.remove('text-base-content/60');
        lgBtn.classList.add('bg-base-300', 'text-base-content');
    }
}

// ─── Dark mode toggle ───────────────────────────────────────────────────
function setupDarkToggle() {
    document.getElementById('dark-toggle').addEventListener('click', function() {
        const html = document.documentElement;
        const isDark = html.classList.toggle('dark');
        localStorage.setItem('theme', isDark ? 'dark' : 'light');
        updateVariableInspector();
    });
}

// ─── Keyboard shortcuts ─────────────────────────────────────────────────
document.addEventListener('keydown', function(e) {
    if ((e.metaKey || e.ctrlKey) && e.key === 'k') {
        e.preventDefault();
        document.getElementById('theme-search').focus();
    }
});

// ─── Init ────────────────────────────────────────────────────────────────
document.addEventListener('DOMContentLoaded', function() {
    buildThemeDropdown();
    setupSearch();
    setupMobileSelect();
    buildInspector();
    updateVariableInspector();
    setupCodeToggles();
    setupComponentSearch();
    setupPreviewToggles();
    setupDarkToggle();

    // ─── Theme Randomizer ────────────────────────────────────────────────
    document.getElementById('random-theme')?.addEventListener('click', function() {
        const allThemes = [];
        for (const [, themes] of Object.entries(THEMES)) allThemes.push(...themes);
        const pick = allThemes[Math.floor(Math.random() * allThemes.length)];
        applyTheme(pick);
        document.getElementById('theme-search').value = pick;
        const toast = document.getElementById('toast');
        toast.textContent = '🎲 Random theme: ' + pick;
        toast.style.display = 'block';
        toast.className = 'toast fixed bottom-6 left-1/2 z-50 -translate-x-1/2 rounded-selector bg-neutral px-5 py-2.5 text-xs font-medium text-neutral-content shadow-dropdown';
        setTimeout(() => { toast.style.display = 'none'; }, 2000);
    });

    // ─── Quick Export CSS ────────────────────────────────────────────────
    document.getElementById('export-theme-css')?.addEventListener('click', function() {
        const style = getComputedStyle(document.documentElement);
        const vars = ['primary','primary-content','secondary','secondary-content','accent','accent-content','neutral','neutral-content','base-100','base-200','base-300','base-content','info','info-content','success','success-content','warning','warning-content','error','error-content'];
        const themeName = currentTheme || 'default-theme';
        let css = `/* ✨ ${currentTheme || 'default'} theme — exported from Lis Playground */\n`;
        css += `/* 📌 Usage: Add class to <html> or import into your project */\n`;
        css += `/* ⚡ Register variant in app.css: @custom-variant ${themeName} (&:where(.${themeName}, .${themeName} *)); */\n\n`;
        css += `@layer base {\n`;
        css += `    .${themeName} {\n`;
        vars.forEach(v => {
            const val = style.getPropertyValue('--color-' + v).trim();
            if (val) css += `        --color-${v}: ${val};\n`;
        });
        css += `    }\n`;
        css += `}\n`;
        css += `\n/* Then use: <html class="${themeName}"> or <div class="${themeName}"> */\n`;
        navigator.clipboard.writeText(css).then(() => {
            const t = document.getElementById('toast');
            t.textContent = '📋 CSS copied! Paste into your project.';
            t.style.display = 'block';
            t.className = 'toast fixed bottom-6 left-1/2 z-50 -translate-x-1/2 rounded-selector bg-neutral px-5 py-2.5 text-xs font-medium text-neutral-content shadow-dropdown';
            setTimeout(() => { t.style.display = 'none'; }, 2500);
        });
    });
});
</script>
    @include('partials.toast')
</body>
</html>
