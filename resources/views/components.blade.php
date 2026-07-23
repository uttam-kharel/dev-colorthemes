<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script>
        (function(){var s=localStorage.getItem('theme-class');if(s&&s!=='light'){s.split(' ').forEach(function(c){document.documentElement.classList.add(c);});}else if(window.matchMedia('(prefers-color-scheme:dark)').matches){document.documentElement.classList.add('dark');}})();
    </script>
    <link rel="preconnect" href="https://fonts.googleapis.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <title>Components — Lis Design System</title>
    @vite(['resources/css/app.css','resources/js/app.js'])
    <style>
        .code-panel { display: none; }
        .code-panel.is-open { display: block; }
        .toast { animation: t-in 0.3s ease, t-out 0.3s ease 1.7s forwards; }
        @keyframes t-in { from { opacity: 0; transform: translateY(8px); } to { opacity: 1; transform: translateY(0); } }
        @keyframes t-out { from { opacity: 1; } to { opacity: 0; } }
        .comp-nav a.active { background: var(--color-base-200); color: var(--color-base-content); }
        [data-tab] { display: none; }
        [data-tab].active { display: block; }
        .accordion-content { max-height: 0; overflow: hidden; transition: max-height 0.3s ease; }
        .accordion-content.open { max-height: 300px; }
        .modal-overlay { display: none; }
        .modal-overlay.open { display: flex; }
        @keyframes skeleton-pulse { 0%,100% { opacity: 0.4; } 50% { opacity: 1; } }
        .skeleton { animation: skeleton-pulse 1.5s ease-in-out infinite; }
        .tooltip-trigger .tooltip-box { opacity: 0; pointer-events: none; transition: opacity 0.15s; }
        .tooltip-trigger:hover .tooltip-box { opacity: 1; }
    </style>
</head>
<body class="bg-base-100 text-base-content font-sans antialiased">
    <div id="toast" class="toast fixed bottom-6 left-1/2 z-[999] -translate-x-1/2 rounded-selector bg-neutral px-5 py-2.5 text-xs font-medium text-neutral-content shadow-dropdown" style="display:none"></div>

    {{-- HEADER --}}
    <header class="sticky top-0 z-40 border-b border-base-200 bg-base-100/90 backdrop-blur">
        <div class="mx-auto flex max-w-7xl items-center justify-between px-4 py-3 sm:px-6">
            <div class="flex items-center gap-3">
                <a href="/" class="flex h-8 w-8 items-center justify-center rounded-field bg-primary text-xs font-bold text-primary-content">L</a>
                <span class="text-sm font-semibold">Components</span>
                <span class="hidden text-xs text-base-content/40 sm:inline">· Library · 20+ components</span>
            </div>
            <div class="flex items-center gap-2">
                <a href="/tables" class="rounded-field px-3 py-1.5 text-xs text-base-content/50 transition-colors hover:bg-base-200 hover:text-base-content">Tables</a>
                <a href="/playground" class="rounded-field px-3 py-1.5 text-xs text-base-content/50 transition-colors hover:bg-base-200 hover:text-base-content">Playground</a>
                <a href="/docs" class="rounded-field px-3 py-1.5 text-xs text-base-content/50 transition-colors hover:bg-base-200 hover:text-base-content">Docs</a>
                <span class="text-base-content/20">|</span>
                <button onclick="var d=document.documentElement;d.classList.toggle('dark');localStorage.setItem('theme-class',d.className);" class="rounded-field px-2 py-1 text-xs transition-colors hover:bg-base-200" aria-label="Toggle dark mode">🌙</button>
            </div>
        </div>
    </header>

    <main class="mx-auto max-w-7xl px-4 py-8 sm:px-6 sm:py-12">
        <div class="mb-8">
            <span class="inline-flex items-center gap-1.5 rounded-selector bg-primary/10 px-3 py-1 text-xs font-medium text-primary">Component Library</span>
            <h1 class="mt-3 text-3xl font-bold tracking-tight sm:text-4xl">🧩 Component Library</h1>
            <p class="mt-2 max-w-3xl text-sm text-base-content/60">
                A comprehensive showcase of reusable UI components built with Tailwind CSS v4 and the Lis design token system.
                Each component uses semantic theme variables — <code class="rounded bg-base-200 px-1 py-0.5 text-[10px]">--color-primary</code>, <code class="rounded bg-base-200 px-1 py-0.5 text-[10px]">rounded-box</code>, <code class="rounded bg-base-200 px-1 py-0.5 text-[10px]">shadow-card</code>, etc.
            </p>
        </div>

        {{-- Component Navigation --}}
        <nav class="comp-nav mb-10 flex flex-wrap gap-1.5 border-b border-base-200 pb-4 text-xs">
            <a href="#alerts" class="active rounded-field px-3 py-1.5 text-base-content/60 transition-colors hover:bg-base-200 hover:text-base-content" onclick="scrollToComp(this)">📢 Alerts</a>
            <a href="#buttons" class="rounded-field px-3 py-1.5 text-base-content/60 transition-colors hover:bg-base-200 hover:text-base-content" onclick="scrollToComp(this)">🔘 Buttons</a>
            <a href="#badges" class="rounded-field px-3 py-1.5 text-base-content/60 transition-colors hover:bg-base-200 hover:text-base-content" onclick="scrollToComp(this)">🏷 Badges</a>
            <a href="#cards" class="rounded-field px-3 py-1.5 text-base-content/60 transition-colors hover:bg-base-200 hover:text-base-content" onclick="scrollToComp(this)">🧩 Cards</a>
            <a href="#modals" class="rounded-field px-3 py-1.5 text-base-content/60 transition-colors hover:bg-base-200 hover:text-base-content" onclick="scrollToComp(this)">💬 Modals</a>
            <a href="#tabs" class="rounded-field px-3 py-1.5 text-base-content/60 transition-colors hover:bg-base-200 hover:text-base-content" onclick="scrollToComp(this)">📑 Tabs</a>
            <a href="#accordion" class="rounded-field px-3 py-1.5 text-base-content/60 transition-colors hover:bg-base-200 hover:text-base-content" onclick="scrollToComp(this)">🔽 Accordion</a>
            <a href="#tooltips" class="rounded-field px-3 py-1.5 text-base-content/60 transition-colors hover:bg-base-200 hover:text-base-content" onclick="scrollToComp(this)">💡 Tooltips</a>
            <a href="#forms" class="rounded-field px-3 py-1.5 text-base-content/60 transition-colors hover:bg-base-200 hover:text-base-content" onclick="scrollToComp(this)">📝 Forms</a>
            <a href="#avatars" class="rounded-field px-3 py-1.5 text-base-content/60 transition-colors hover:bg-base-200 hover:text-base-content" onclick="scrollToComp(this)">👤 Avatars</a>
            <a href="#progress" class="rounded-field px-3 py-1.5 text-base-content/60 transition-colors hover:bg-base-200 hover:text-base-content" onclick="scrollToComp(this)">📊 Progress</a>
            <a href="#stats" class="rounded-field px-3 py-1.5 text-base-content/60 transition-colors hover:bg-base-200 hover:text-base-content" onclick="scrollToComp(this)">📈 Stats</a>
            <a href="#timeline" class="rounded-field px-3 py-1.5 text-base-content/60 transition-colors hover:bg-base-200 hover:text-base-content" onclick="scrollToComp(this)">⏱ Timeline</a>
            <a href="#skeleton" class="rounded-field px-3 py-1.5 text-base-content/60 transition-colors hover:bg-base-200 hover:text-base-content" onclick="scrollToComp(this)">🦴 Skeleton</a>
            <a href="#stepper" class="rounded-field px-3 py-1.5 text-base-content/60 transition-colors hover:bg-base-200 hover:text-base-content" onclick="scrollToComp(this)">🚶 Stepper</a>
            <a href="#upload" class="rounded-field px-3 py-1.5 text-base-content/60 transition-colors hover:bg-base-200 hover:text-base-content" onclick="scrollToComp(this)">📁 Upload</a>
        </nav>

        {{-- ──────────────── ALERTS ──────────────── --}}
        <section id="alerts" class="mb-14 scroll-mt-20">
            <div class="flex items-center justify-between">
                <div>
                    <h2 class="text-lg font-semibold">📢 Alerts & Notifications</h2>
                    <p class="text-xs text-base-content/50">Semantic alert variants using <code class="rounded bg-base-200 px-1 py-0.5 text-[10px]">--color-{info,success,warning,error}</code></p>
                </div>
                <button class="toggle-code rounded-field px-2.5 py-1 text-[10px] font-medium text-base-content/50 transition-colors hover:bg-base-200" data-target="code-alerts">Show Code</button>
            </div>
            <div class="mt-4 space-y-3">
                <div class="flex items-center gap-3 rounded-box border border-info/20 bg-info/10 p-4 text-sm text-info">
                    <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-info/20 text-xs font-bold">ℹ</span>
                    <div class="flex-1"><span class="font-medium">Info:</span> Your appointment is confirmed for tomorrow at 10:00 AM.</div>
                    <button class="text-info/40 hover:text-info">&times;</button>
                </div>
                <div class="flex items-center gap-3 rounded-box border border-success/20 bg-success/10 p-4 text-sm text-success">
                    <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-success/20 text-xs font-bold">✓</span>
                    <div class="flex-1"><span class="font-medium">Success:</span> Payment received. Transaction #12345 completed.</div>
                    <button class="text-success/40 hover:text-success">&times;</button>
                </div>
                <div class="flex items-center gap-3 rounded-box border border-warning/20 bg-warning/10 p-4 text-sm text-warning">
                    <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-warning/20 text-xs font-bold">⚠</span>
                    <div class="flex-1"><span class="font-medium">Warning:</span> Your subscription expires in 7 days.</div>
                    <button class="text-warning/40 hover:text-warning">&times;</button>
                </div>
                <div class="flex items-center gap-3 rounded-box border border-error/20 bg-error/10 p-4 text-sm text-error">
                    <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-error/20 text-xs font-bold">✕</span>
                    <div class="flex-1"><span class="font-medium">Error:</span> Unable to process your request. Please try again.</div>
                    <button class="text-error/40 hover:text-error">&times;</button>
                </div>
            </div>
            <div id="code-alerts" class="code-panel mt-3">
                <pre class="overflow-x-auto rounded-box border border-base-200 bg-base-200/50 p-4 text-xs"><code>&lt;div class="flex items-center gap-3 rounded-box border border-info/20 bg-info/10 p-4 text-sm text-info"&gt;
  &lt;span class="flex h-8 w-8 items-center justify-center rounded-full bg-info/20 text-xs font-bold"&gt;ℹ&lt;/span&gt;
  &lt;div class="flex-1"&gt;&lt;span class="font-medium"&gt;Info:&lt;/span&gt; Message here.&lt;/div&gt;
  &lt;button class="text-info/40 hover:text-info"&gt;&amp;times;&lt;/button&gt;
&lt;/div&gt;</code></pre>
            </div>
        </section>

        {{-- ──────────────── BUTTONS ──────────────── --}}
        <section id="buttons" class="mb-14 scroll-mt-20">
            <div class="flex items-center justify-between">
                <div>
                    <h2 class="text-lg font-semibold">🔘 Buttons</h2>
                    <p class="text-xs text-base-content/50">Semantic colors, sizes, states, and icon buttons</p>
                </div>
                <button class="toggle-code rounded-field px-2.5 py-1 text-[10px] font-medium text-base-content/50 transition-colors hover:bg-base-200" data-target="code-buttons">Show Code</button>
            </div>
            <div class="mt-4 space-y-6">
                {{-- Colors --}}
                <div>
                    <span class="rounded-selector bg-base-200 px-2 py-0.5 text-[10px] font-medium text-base-content/50">Colors</span>
                    <div class="mt-2 flex flex-wrap gap-2">
                        <button class="rounded-field bg-primary px-5 py-2.5 text-sm font-medium text-primary-content transition-all hover:bg-primary/80">Primary</button>
                        <button class="rounded-field bg-secondary px-5 py-2.5 text-sm font-medium text-secondary-content transition-all hover:bg-secondary/80">Secondary</button>
                        <button class="rounded-field bg-accent px-5 py-2.5 text-sm font-medium text-accent-content transition-all hover:bg-accent/80">Accent</button>
                        <button class="rounded-field bg-neutral px-5 py-2.5 text-sm font-medium text-neutral-content transition-all hover:bg-neutral/80">Neutral</button>
                        <button class="rounded-field border border-base-300 bg-base-100 px-5 py-2.5 text-sm font-medium text-base-content transition-all hover:bg-base-200">Outline</button>
                        <button class="rounded-field bg-info px-5 py-2.5 text-sm font-medium text-info-content transition-all hover:bg-info/80">Info</button>
                        <button class="rounded-field bg-success px-5 py-2.5 text-sm font-medium text-success-content transition-all hover:bg-success/80">Success</button>
                        <button class="rounded-field bg-warning px-5 py-2.5 text-sm font-medium text-warning-content transition-all hover:bg-warning/80">Warning</button>
                        <button class="rounded-field bg-error px-5 py-2.5 text-sm font-medium text-error-content transition-all hover:bg-error/80">Error</button>
                    </div>
                </div>
                {{-- Sizes --}}
                <div>
                    <span class="rounded-selector bg-base-200 px-2 py-0.5 text-[10px] font-medium text-base-content/50">Sizes</span>
                    <div class="mt-2 flex flex-wrap items-center gap-2">
                        <button class="rounded-field bg-primary px-2.5 py-1 text-[10px] font-medium text-primary-content hover:bg-primary/80">XS</button>
                        <button class="rounded-field bg-primary px-3 py-1.5 text-xs font-medium text-primary-content hover:bg-primary/80">Small</button>
                        <button class="rounded-field bg-primary px-5 py-2.5 text-sm font-medium text-primary-content hover:bg-primary/80">Medium</button>
                        <button class="rounded-field bg-primary px-7 py-3 text-sm font-medium text-primary-content hover:bg-primary/80">Large</button>
                        <button class="rounded-field bg-primary px-9 py-4 text-base font-medium text-primary-content hover:bg-primary/80">XL</button>
                    </div>
                </div>
                {{-- States --}}
                <div>
                    <span class="rounded-selector bg-base-200 px-2 py-0.5 text-[10px] font-medium text-base-content/50">States</span>
                    <div class="mt-2 flex flex-wrap gap-2">
                        <button class="rounded-field bg-primary px-5 py-2.5 text-sm font-medium text-primary-content transition-all hover:bg-primary/80 active:scale-95">Press me</button>
                        <button disabled class="rounded-field bg-base-300 px-5 py-2.5 text-sm font-medium text-base-content/40">Disabled</button>
                        <button class="relative rounded-field bg-primary px-5 py-2.5 text-sm font-medium text-primary-content opacity-80 cursor-wait">Loading<span class="ml-2 inline-block h-3 w-3 animate-spin rounded-full border-2 border-primary-content border-t-transparent"></span></button>
                        <button class="rounded-field bg-primary/80 px-5 py-2.5 text-sm font-medium text-primary-content shadow-sm hover:shadow-md transition-shadow">With Shadow</button>
                    </div>
                </div>
                {{-- Icon buttons --}}
                <div>
                    <span class="rounded-selector bg-base-200 px-2 py-0.5 text-[10px] font-medium text-base-content/50">Icon Buttons</span>
                    <div class="mt-2 flex flex-wrap gap-2">
                        <button class="flex h-10 w-10 items-center justify-center rounded-field bg-primary text-primary-content transition-all hover:bg-primary/80" title="Settings">⚙</button>
                        <button class="flex h-10 w-10 items-center justify-center rounded-field bg-secondary text-secondary-content transition-all hover:bg-secondary/80" title="Heart">♥</button>
                        <button class="flex h-10 w-10 items-center justify-center rounded-field border border-base-300 bg-base-100 text-base-content transition-all hover:bg-base-200" title="Search">🔍</button>
                        <button class="flex h-10 w-10 items-center justify-center rounded-full bg-primary text-primary-content transition-all hover:bg-primary/80" title="Add">+</button>
                        <button class="flex h-10 w-10 items-center justify-center rounded-full border border-base-300 bg-base-100 text-base-content transition-all hover:bg-base-200 shadow-sm" title="Info">i</button>
                    </div>
                </div>
                {{-- Button groups --}}
                <div>
                    <span class="rounded-selector bg-base-200 px-2 py-0.5 text-[10px] font-medium text-base-content/50">Group</span>
                    <div class="mt-2 inline-flex overflow-hidden rounded-field border border-base-300 bg-base-100">
                        <button class="px-4 py-2 text-xs font-medium text-base-content/70 transition-colors hover:bg-base-200 hover:text-base-content">Day</button>
                        <button class="border-x border-base-300 bg-primary/10 px-4 py-2 text-xs font-medium text-primary">Week</button>
                        <button class="px-4 py-2 text-xs font-medium text-base-content/70 transition-colors hover:bg-base-200 hover:text-base-content">Month</button>
                        <button class="border-l border-base-300 px-4 py-2 text-xs font-medium text-base-content/70 transition-colors hover:bg-base-200 hover:text-base-content">Year</button>
                    </div>
                </div>
            </div>
            <div id="code-buttons" class="code-panel mt-3">
                <pre class="overflow-x-auto rounded-box border border-base-200 bg-base-200/50 p-4 text-xs"><code>&lt;button class="rounded-field bg-primary px-5 py-2.5 text-sm font-medium text-primary-content hover:bg-primary/80"&gt;
  Primary
&lt;/button&gt;</code></pre>
            </div>
        </section>

        {{-- ──────────────── BADGES ──────────────── --}}
        <section id="badges" class="mb-14 scroll-mt-20">
            <div class="flex items-center justify-between">
                <div>
                    <h2 class="text-lg font-semibold">🏷 Badges & Tags</h2>
                    <p class="text-xs text-base-content/50">Semantic badges, counter badges, and dot indicators</p>
                </div>
                <button class="toggle-code rounded-field px-2.5 py-1 text-[10px] font-medium text-base-content/50 transition-colors hover:bg-base-200" data-target="code-badges">Show Code</button>
            </div>
            <div class="mt-4 space-y-4">
                <div class="flex flex-wrap gap-2">
                    <span class="rounded-selector bg-primary/10 px-3 py-1 text-xs font-medium text-primary">Primary</span>
                    <span class="rounded-selector bg-secondary/10 px-3 py-1 text-xs font-medium text-secondary">Secondary</span>
                    <span class="rounded-selector bg-accent/10 px-3 py-1 text-xs font-medium text-accent">Accent</span>
                    <span class="rounded-selector bg-neutral/10 px-3 py-1 text-xs font-medium text-neutral">Neutral</span>
                    <span class="rounded-selector bg-info/10 px-3 py-1 text-xs font-medium text-info">Info</span>
                    <span class="rounded-selector bg-success/10 px-3 py-1 text-xs font-medium text-success">Success</span>
                    <span class="rounded-selector bg-warning/10 px-3 py-1 text-xs font-medium text-warning">Warning</span>
                    <span class="rounded-selector bg-error/10 px-3 py-1 text-xs font-medium text-error">Error</span>
                </div>
                <div class="flex flex-wrap gap-3">
                    <span class="inline-flex items-center gap-1 rounded-selector bg-primary px-2.5 py-1 text-xs font-medium text-primary-content">New <span class="rounded-full bg-primary-content/20 px-1.5 text-[10px]">3</span></span>
                    <span class="inline-flex items-center gap-1 rounded-selector bg-secondary px-2.5 py-1 text-xs font-medium text-secondary-content">Updates <span class="rounded-full bg-secondary-content/20 px-1.5 text-[10px]">12</span></span>
                    <span class="inline-flex items-center gap-1.5 rounded-selector border border-base-300 bg-base-100 px-3 py-1 text-xs font-medium text-base-content"><span class="h-1.5 w-1.5 rounded-full bg-success"></span>Online</span>
                    <span class="inline-flex items-center gap-1.5 rounded-selector border border-base-300 bg-base-100 px-3 py-1 text-xs font-medium text-base-content"><span class="h-1.5 w-1.5 rounded-full bg-warning"></span>Away</span>
                    <span class="inline-flex items-center gap-1.5 rounded-selector border border-base-300 bg-base-100 px-3 py-1 text-xs font-medium text-base-content"><span class="h-1.5 w-1.5 rounded-full bg-error"></span>Offline</span>
                    <span class="inline-flex h-5 w-5 items-center justify-center rounded-full bg-error text-[10px] font-bold text-error-content">3</span>
                    <span class="inline-flex h-5 w-5 items-center justify-center rounded-full bg-primary text-[10px] font-bold text-primary-content">!</span>
                </div>
            </div>
            <div id="code-badges" class="code-panel mt-3">
                <pre class="overflow-x-auto rounded-box border border-base-200 bg-base-200/50 p-4 text-xs"><code>&lt;span class="rounded-selector bg-primary/10 px-3 py-1 text-xs font-medium text-primary"&gt;Primary&lt;/span&gt;</code></pre>
            </div>
        </section>

        {{-- ──────────────── CARDS ──────────────── --}}
        <section id="cards" class="mb-14 scroll-mt-20">
            <div class="flex items-center justify-between">
                <div>
                    <h2 class="text-lg font-semibold">🧩 Cards</h2>
                    <p class="text-xs text-base-content/50">Content cards, actions cards, image cards, and horizontal cards</p>
                </div>
                <button class="toggle-code rounded-field px-2.5 py-1 text-[10px] font-medium text-base-content/50 transition-colors hover:bg-base-200" data-target="code-cards">Show Code</button>
            </div>
            <div class="mt-4 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                <div class="rounded-box border border-base-200 bg-base-100 p-5 shadow-card">
                    <div class="flex h-12 w-12 items-center justify-center rounded-field bg-primary text-lg font-bold text-primary-content">SI</div>
                    <h3 class="mt-4 font-semibold">Standard Card</h3>
                    <p class="mt-2 text-xs leading-relaxed text-base-content/70">Clean card with an icon, title, description, and tags.</p>
                    <div class="mt-4 flex gap-2">
                        <span class="rounded-selector bg-primary/10 px-2 py-0.5 text-[10px] text-primary">Tag 1</span>
                        <span class="rounded-selector bg-secondary/10 px-2 py-0.5 text-[10px] text-secondary">Tag 2</span>
                    </div>
                </div>
                <div class="rounded-box border border-base-200 bg-base-100 p-0 shadow-card">
                    <div class="h-32 rounded-t-box bg-gradient-to-br from-primary/20 to-secondary/20"></div>
                    <div class="p-5">
                        <h3 class="font-semibold">Image Card</h3>
                        <p class="mt-1 text-xs text-base-content/70">With a cover image area and action button.</p>
                        <button class="mt-4 w-full rounded-field bg-primary py-2 text-xs font-medium text-primary-content hover:bg-primary/80">Learn More</button>
                    </div>
                </div>
                <div class="rounded-box border border-base-200 bg-base-100 p-5 shadow-card">
                    <div class="flex items-center gap-3">
                        <div class="flex h-10 w-10 items-center justify-center rounded-full bg-accent text-sm font-bold text-accent-content">JD</div>
                        <div>
                            <p class="text-sm font-medium">Jane Doe</p>
                            <p class="text-xs text-base-content/50">Software Engineer</p>
                        </div>
                    </div>
                    <p class="mt-3 text-xs leading-relaxed text-base-content/70">"This theme system is incredibly flexible. The OKLCH color model makes it easy to create accessible designs."</p>
                    <div class="mt-3 flex items-center gap-1 text-[10px] text-warning">★★★★★</div>
                </div>
                <div class="rounded-box border border-base-200 bg-base-100 p-5 shadow-card">
                    <div class="flex items-center gap-4">
                        <div class="flex h-14 w-14 shrink-0 items-center justify-center rounded-field bg-primary/10 text-2xl">📊</div>
                        <div>
                            <h3 class="font-semibold">Horizontal Card</h3>
                            <p class="text-xs text-base-content/60">Compact layout with icon beside content.</p>
                            <span class="mt-1 inline-flex rounded-selector bg-success/10 px-2 py-0.5 text-[10px] text-success">Available</span>
                        </div>
                    </div>
                </div>
                <div class="rounded-box border border-base-200 bg-base-200 p-5 shadow-sm">
                    <div class="flex items-center justify-between">
                        <span class="text-xs font-medium text-base-content/50">Muted Variant</span>
                        <span class="rounded-selector bg-base-300 px-2 py-0.5 text-[10px]">base-200</span>
                    </div>
                    <p class="mt-3 text-xs text-base-content/60">Using <code class="rounded bg-base-300 px-1 py-0.5 text-[10px]">bg-base-200</code> for a subtle alternative card background.</p>
                </div>
                <div class="rounded-box border border-2 border-dashed border-base-300 bg-base-100 p-5">
                    <div class="flex items-center justify-center">
                        <span class="text-2xl">🖼</span>
                    </div>
                    <h3 class="mt-3 text-center font-semibold">Dashed Border</h3>
                    <p class="mt-1 text-center text-xs text-base-content/60">For placeholders or drag-and-drop zones.</p>
                </div>
            </div>
            <div id="code-cards" class="code-panel mt-3">
                <pre class="overflow-x-auto rounded-box border border-base-200 bg-base-200/50 p-4 text-xs"><code>&lt;div class="rounded-box border border-base-200 bg-base-100 p-5 shadow-card"&gt;
  &lt;div class="flex h-12 w-12 items-center justify-center rounded-field bg-primary... "&gt;
  &lt;h3 class="mt-4 font-semibold"&gt;Standard Card&lt;/h3&gt;
  &lt;p class="mt-2 text-xs text-base-content/70"&gt;Description&lt;/p&gt;
&lt;/div&gt;</code></pre>
            </div>
        </section>

        {{-- ──────────────── MODALS ──────────────── --}}
        <section id="modals" class="mb-14 scroll-mt-20">
            <div class="flex items-center justify-between">
                <div>
                    <h2 class="text-lg font-semibold">💬 Modals & Dialogs</h2>
                    <p class="text-xs text-base-content/50">Overlay dialogs with backdrop blur and transitions</p>
                </div>
                <button class="toggle-code rounded-field px-2.5 py-1 text-[10px] font-medium text-base-content/50 transition-colors hover:bg-base-200" data-target="code-modals">Show Code</button>
            </div>
            <div class="mt-4 flex flex-wrap gap-3">
                <button onclick="openModal('modal-simple')" class="rounded-field bg-primary px-5 py-2.5 text-sm font-medium text-primary-content hover:bg-primary/80">Simple Modal</button>
                <button onclick="openModal('modal-confirm')" class="rounded-field border border-base-300 bg-base-100 px-5 py-2.5 text-sm font-medium text-base-content hover:bg-base-200">Confirm Dialog</button>
                <button onclick="openModal('modal-form')" class="rounded-field bg-secondary px-5 py-2.5 text-sm font-medium text-secondary-content hover:bg-secondary/80">Form Modal</button>
            </div>

            {{-- Simple Modal --}}
            <div id="modal-simple" class="modal-overlay fixed inset-0 z-50 items-center justify-center bg-base-300/60 backdrop-blur-sm">
                <div class="mx-4 w-full max-w-md rounded-box border border-base-200 bg-base-100 p-6 shadow-modal">
                    <div class="flex items-center justify-between">
                        <h3 class="font-semibold">Modal Title</h3>
                        <button onclick="closeModal('modal-simple')" class="flex h-8 w-8 items-center justify-center rounded-field text-base-content/40 hover:bg-base-200 hover:text-base-content">&times;</button>
                    </div>
                    <p class="mt-3 text-sm text-base-content/70">This is a simple modal dialog. Click the backdrop or the close button to dismiss. Perfect for alerts, confirmations, and quick actions.</p>
                    <div class="mt-6 flex justify-end gap-2">
                        <button onclick="closeModal('modal-simple')" class="rounded-field border border-base-300 bg-base-100 px-4 py-2 text-xs font-medium text-base-content hover:bg-base-200">Cancel</button>
                        <button onclick="closeModal('modal-simple')" class="rounded-field bg-primary px-4 py-2 text-xs font-medium text-primary-content hover:bg-primary/80">Confirm</button>
                    </div>
                </div>
            </div>

            {{-- Confirm Dialog --}}
            <div id="modal-confirm" class="modal-overlay fixed inset-0 z-50 items-center justify-center bg-base-300/60 backdrop-blur-sm">
                <div class="mx-4 w-full max-w-sm rounded-box border border-base-200 bg-base-100 p-6 shadow-modal text-center">
                    <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-full bg-warning/20 text-2xl">⚠</div>
                    <h3 class="mt-4 font-semibold">Are you sure?</h3>
                    <p class="mt-2 text-sm text-base-content/60">This action cannot be undone. All data will be permanently deleted.</p>
                    <div class="mt-6 flex gap-2">
                        <button onclick="closeModal('modal-confirm')" class="flex-1 rounded-field border border-base-300 bg-base-100 px-4 py-2 text-xs font-medium text-base-content hover:bg-base-200">Cancel</button>
                        <button onclick="closeModal('modal-confirm')" class="flex-1 rounded-field bg-error px-4 py-2 text-xs font-medium text-error-content hover:bg-error/80">Delete</button>
                    </div>
                </div>
            </div>

            {{-- Form Modal --}}
            <div id="modal-form" class="modal-overlay fixed inset-0 z-50 items-center justify-center bg-base-300/60 backdrop-blur-sm">
                <div class="mx-4 w-full max-w-lg rounded-box border border-base-200 bg-base-100 p-6 shadow-modal">
                    <div class="flex items-center justify-between">
                        <h3 class="font-semibold">Edit Profile</h3>
                        <button onclick="closeModal('modal-form')" class="flex h-8 w-8 items-center justify-center rounded-field text-base-content/40 hover:bg-base-200 hover:text-base-content">&times;</button>
                    </div>
                    <div class="mt-4 space-y-4">
                        <div><label class="text-xs font-medium text-base-content/70">Name</label><input type="text" value="Jane Doe" class="mt-1 w-full rounded-field border border-base-300 bg-base-100 px-4 py-2.5 text-sm text-base-content outline-none focus:border-primary focus:ring-2 focus:ring-primary/20"></div>
                        <div class="flex gap-3">
                            <div class="flex-1"><label class="text-xs font-medium text-base-content/70">Email</label><input type="email" value="jane@example.com" class="mt-1 w-full rounded-field border border-base-300 bg-base-100 px-4 py-2.5 text-sm text-base-content outline-none focus:border-primary focus:ring-2 focus:ring-primary/20"></div>
                            <div class="flex-1"><label class="text-xs font-medium text-base-content/70">Role</label><select class="mt-1 w-full rounded-field border border-base-300 bg-base-100 px-4 py-2.5 text-sm text-base-content outline-none focus:border-primary focus:ring-2 focus:ring-primary/20"><option>Admin</option><option selected>Editor</option><option>Viewer</option></select></div>
                        </div>
                    </div>
                    <div class="mt-6 flex justify-end gap-2">
                        <button onclick="closeModal('modal-form')" class="rounded-field border border-base-300 bg-base-100 px-4 py-2 text-xs font-medium text-base-content hover:bg-base-200">Cancel</button>
                        <button onclick="closeModal('modal-form');toast('Profile saved!')" class="rounded-field bg-primary px-4 py-2 text-xs font-medium text-primary-content hover:bg-primary/80">Save Changes</button>
                    </div>
                </div>
            </div>

            <div id="code-modals" class="code-panel mt-3">
                <pre class="overflow-x-auto rounded-box border border-base-200 bg-base-200/50 p-4 text-xs"><code>&lt;!-- Modal overlay + dialog --&gt;
&lt;div id="my-modal" class="fixed inset-0 z-50 flex items-center justify-center bg-base-300/60 backdrop-blur-sm"&gt;
  &lt;div class="mx-4 w-full max-w-md rounded-box border border-base-200 bg-base-100 p-6 shadow-modal"&gt;
    &lt;div class="flex items-center justify-between"&gt;
      &lt;h3 class="font-semibold"&gt;Title&lt;/h3&gt;
      &lt;button onclick="close()"&gt;&amp;times;&lt;/button&gt;
    &lt;/div&gt;
    &lt;p class="mt-3 text-sm text-base-content/70"&gt;Content here...&lt;/p&gt;
  &lt;/div&gt;
&lt;/div&gt;</code></pre>
            </div>
        </section>

        {{-- ──────────────── TABS ──────────────── --}}
        <section id="tabs" class="mb-14 scroll-mt-20">
            <div class="flex items-center justify-between">
                <div>
                    <h2 class="text-lg font-semibold">📑 Tabs</h2>
                    <p class="text-xs text-base-content/50">Underline tabs, pill tabs, and vertical tabs</p>
                </div>
                <button class="toggle-code rounded-field px-2.5 py-1 text-[10px] font-medium text-base-content/50 transition-colors hover:bg-base-200" data-target="code-tabs">Show Code</button>
            </div>
            <div class="mt-4 space-y-6">
                {{-- Underline tabs --}}
                <div>
                    <span class="rounded-selector bg-base-200 px-2 py-0.5 text-[10px] font-medium text-base-content/50">Underline</span>
                    <div class="tabs-demo mt-2">
                        <div class="flex border-b border-base-300">
                            <button class="tab-btn active border-b-2 border-primary px-4 py-2.5 text-xs font-medium text-primary" data-tab="tab-1">Tab One</button>
                            <button class="tab-btn border-b-2 border-transparent px-4 py-2.5 text-xs font-medium text-base-content/50 transition-colors hover:text-base-content" data-tab="tab-2">Tab Two</button>
                            <button class="tab-btn border-b-2 border-transparent px-4 py-2.5 text-xs font-medium text-base-content/50 transition-colors hover:text-base-content" data-tab="tab-3">Tab Three</button>
                            <button class="tab-btn border-b-2 border-transparent px-4 py-2.5 text-xs font-medium text-base-content/30 cursor-not-allowed" disabled>Disabled</button>
                        </div>
                        <div class="mt-4">
                            <div data-tab="tab-1" class="active text-sm text-base-content/70">Content for Tab One — This panel shows the active tab's content. Click other tabs to switch.</div>
                            <div data-tab="tab-2" class="text-sm text-base-content/70">Content for Tab Two — Here is different content for the second tab panel.</div>
                            <div data-tab="tab-3" class="text-sm text-base-content/70">Content for Tab Three — With yet more content demonstrating the tab switching behavior.</div>
                        </div>
                    </div>
                </div>
                {{-- Pill tabs --}}
                <div>
                    <span class="rounded-selector bg-base-200 px-2 py-0.5 text-[10px] font-medium text-base-content/50">Pills</span>
                    <div class="mt-2 inline-flex rounded-field bg-base-200 p-1">
                        <button class="rounded-field bg-base-100 px-4 py-1.5 text-xs font-medium text-base-content shadow-sm">Pill 1</button>
                        <button class="rounded-field px-4 py-1.5 text-xs font-medium text-base-content/60 transition-colors hover:text-base-content">Pill 2</button>
                        <button class="rounded-field px-4 py-1.5 text-xs font-medium text-base-content/60 transition-colors hover:text-base-content">Pill 3</button>
                    </div>
                </div>
            </div>
            <div id="code-tabs" class="code-panel mt-3">
                <pre class="overflow-x-auto rounded-box border border-base-200 bg-base-200/50 p-4 text-xs"><code>&lt;div class="flex border-b border-base-300"&gt;
  &lt;button class="border-b-2 border-primary px-4 py-2.5 text-xs font-medium text-primary"&gt;
    Active Tab
  &lt;/button&gt;
  &lt;button class="border-b-2 border-transparent px-4 py-2.5 text-xs font-medium text-base-content/50 hover:text-base-content"&gt;
    Inactive Tab
  &lt;/button&gt;
&lt;/div&gt;</code></pre>
            </div>
        </section>

        {{-- ──────────────── ACCORDION ──────────────── --}}
        <section id="accordion" class="mb-14 scroll-mt-20">
            <div class="flex items-center justify-between">
                <div>
                    <h2 class="text-lg font-semibold">🔽 Accordion</h2>
                    <p class="text-xs text-base-content/50">Collapsible content panels with smooth animation</p>
                </div>
                <button class="toggle-code rounded-field px-2.5 py-1 text-[10px] font-medium text-base-content/50 transition-colors hover:bg-base-200" data-target="code-accordion">Show Code</button>
            </div>
            <div class="mt-4 divide-y divide-base-200 rounded-box border border-base-200 bg-base-100">
                <div class="accordion-item">
                    <button onclick="toggleAccordion(this)" class="flex w-full items-center justify-between px-5 py-4 text-left text-sm font-medium transition-colors hover:bg-base-200/50">
                        <span>What is this theme system?</span>
                        <span class="accordion-icon text-base-content/30 text-xs transition-transform">▼</span>
                    </button>
                    <div class="accordion-content">
                        <div class="px-5 pb-4 text-xs text-base-content/70 leading-relaxed">
                            This is a Tailwind CSS v4 theme system using OKLCH color space. It features 200+ themes, design tokens via <code class="rounded bg-base-200 px-1 py-0.5">@theme</code>, CSS custom properties, and automatic dark mode variants.
                        </div>
                    </div>
                </div>
                <div class="accordion-item">
                    <button onclick="toggleAccordion(this)" class="flex w-full items-center justify-between px-5 py-4 text-left text-sm font-medium transition-colors hover:bg-base-200/50">
                        <span>How do I create a custom theme?</span>
                        <span class="accordion-icon text-base-content/30 text-xs transition-transform">▼</span>
                    </button>
                    <div class="accordion-content">
                        <div class="px-5 pb-4 text-xs text-base-content/70 leading-relaxed">
                            Use the <a href="/builder" class="text-primary hover:underline">Theme Builder</a> page. Adjust the OKLCH sliders for each semantic color, preview the changes in real-time, and export the generated CSS. Drop the CSS into your project and add the class name to your HTML element.
                        </div>
                    </div>
                </div>
                <div class="accordion-item">
                    <button onclick="toggleAccordion(this)" class="flex w-full items-center justify-between px-5 py-4 text-left text-sm font-medium transition-colors hover:bg-base-200/50">
                        <span>Can I use these components in production?</span>
                        <span class="accordion-icon text-base-content/30 text-xs transition-transform">▼</span>
                    </button>
                    <div class="accordion-content">
                        <div class="px-5 pb-4 text-xs text-base-content/70 leading-relaxed">
                            Absolutely. The design system is production-ready with accessible color contrast, responsive layouts, and clean semantics. All components use the same design tokens, so they always look cohesive.
                        </div>
                    </div>
                </div>
            </div>
            <div id="code-accordion" class="code-panel mt-3">
                <pre class="overflow-x-auto rounded-box border border-base-200 bg-base-200/50 p-4 text-xs"><code>&lt;div class="divide-y divide-base-200 rounded-box border border-base-200 bg-base-100"&gt;
  &lt;div&gt;
    &lt;button onclick="toggleAccordion(this)" class="flex w-full items-center justify-between px-5 py-4 text-sm font-medium"&gt;
      &lt;span&gt;Question title&lt;/span&gt;
      &lt;span&gt;▼&lt;/span&gt;
    &lt;/button&gt;
    &lt;div class="accordion-content"&gt;...&lt;/div&gt;
  &lt;/div&gt;
&lt;/div&gt;</code></pre>
            </div>
        </section>

        {{-- ──────────────── TOOLTIPS ──────────────── --}}
        <section id="tooltips" class="mb-14 scroll-mt-20">
            <div class="flex items-center justify-between">
                <div>
                    <h2 class="text-lg font-semibold">💡 Tooltips</h2>
                    <p class="text-xs text-base-content/50">Hover-triggered tooltips in all four directions</p>
                </div>
                <button class="toggle-code rounded-field px-2.5 py-1 text-[10px] font-medium text-base-content/50 transition-colors hover:bg-base-200" data-target="code-tooltips">Show Code</button>
            </div>
            <div class="mt-4 flex flex-wrap items-center gap-8">
                <div class="tooltip-trigger relative">
                    <button class="rounded-field bg-primary px-4 py-2 text-xs font-medium text-primary-content">Top</button>
                    <div class="tooltip-box absolute -top-10 left-1/2 -translate-x-1/2 whitespace-nowrap rounded-selector bg-neutral px-3 py-1.5 text-xs text-neutral-content shadow-dropdown">Tooltip on top</div>
                </div>
                <div class="tooltip-trigger relative">
                    <button class="rounded-field bg-primary px-4 py-2 text-xs font-medium text-primary-content">Bottom</button>
                    <div class="tooltip-box absolute -bottom-10 left-1/2 -translate-x-1/2 whitespace-nowrap rounded-selector bg-neutral px-3 py-1.5 text-xs text-neutral-content shadow-dropdown">Tooltip on bottom</div>
                </div>
                <div class="tooltip-trigger relative">
                    <button class="rounded-field bg-primary px-4 py-2 text-xs font-medium text-primary-content">Left</button>
                    <div class="tooltip-box absolute right-full top-1/2 mr-2 -translate-y-1/2 whitespace-nowrap rounded-selector bg-neutral px-3 py-1.5 text-xs text-neutral-content shadow-dropdown">Tooltip on left</div>
                </div>
                <div class="tooltip-trigger relative">
                    <button class="rounded-field bg-primary px-4 py-2 text-xs font-medium text-primary-content">Right</button>
                    <div class="tooltip-box absolute left-full top-1/2 ml-2 -translate-y-1/2 whitespace-nowrap rounded-selector bg-neutral px-3 py-1.5 text-xs text-neutral-content shadow-dropdown">Tooltip on right</div>
                </div>
            </div>
            <div id="code-tooltips" class="code-panel mt-3">
                <pre class="overflow-x-auto rounded-box border border-base-200 bg-base-200/50 p-4 text-xs"><code>&lt;div class="tooltip-trigger relative"&gt;
  &lt;button class="rounded-field bg-primary px-4 py-2"&gt;Hover me&lt;/button&gt;
  &lt;div class="tooltip-box absolute -top-10 left-1/2 -translate-x-1/2 whitespace-nowrap rounded-selector bg-neutral px-3 py-1.5 text-xs text-neutral-content shadow-dropdown"&gt;
    Tooltip text
  &lt;/div&gt;
&lt;/div&gt;</code></pre>
            </div>
        </section>

        {{-- ──────────────── FORMS ──────────────── --}}
        <section id="forms" class="mb-14 scroll-mt-20">
            <div class="flex items-center justify-between">
                <div>
                    <h2 class="text-lg font-semibold">📝 Forms</h2>
                    <p class="text-xs text-base-content/50">Input fields, selects, textareas, checkboxes, radios, toggles</p>
                </div>
                <button class="toggle-code rounded-field px-2.5 py-1 text-[10px] font-medium text-base-content/50 transition-colors hover:bg-base-200" data-target="code-forms">Show Code</button>
            </div>
            <div class="mt-4 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                <div class="rounded-box border border-base-200 bg-base-100 p-4 shadow-sm">
                    <label class="text-xs font-medium text-base-content/70">Full Name</label>
                    <input type="text" placeholder="Enter your name" class="mt-1 w-full rounded-field border border-base-300 bg-base-100 px-4 py-2.5 text-sm text-base-content outline-none transition-colors placeholder:text-base-content/30 focus:border-primary focus:ring-2 focus:ring-primary/20">
                </div>
                <div class="rounded-box border border-base-200 bg-base-100 p-4 shadow-sm">
                    <label class="text-xs font-medium text-base-content/70">Email</label>
                    <input type="email" placeholder="email@example.com" class="mt-1 w-full rounded-field border border-base-300 bg-base-100 px-4 py-2.5 text-sm text-base-content outline-none transition-colors placeholder:text-base-content/30 focus:border-primary focus:ring-2 focus:ring-primary/20">
                </div>
                <div class="rounded-box border border-base-200 bg-base-100 p-4 shadow-sm">
                    <label class="text-xs font-medium text-base-content/70">Country</label>
                    <select class="mt-1 w-full rounded-field border border-base-300 bg-base-100 px-4 py-2.5 text-sm text-base-content outline-none transition-colors focus:border-primary focus:ring-2 focus:ring-primary/20">
                        <option>United States</option>
                        <option>Canada</option>
                        <option>United Kingdom</option>
                        <option>Australia</option>
                    </select>
                </div>
                <div class="rounded-box border border-base-200 bg-base-100 p-4 shadow-sm">
                    <label class="text-xs font-medium text-base-content/70">Message</label>
                    <textarea rows="3" placeholder="Write your message..." class="mt-1 w-full rounded-field border border-base-300 bg-base-100 px-4 py-2.5 text-sm text-base-content outline-none transition-colors placeholder:text-base-content/30 focus:border-primary focus:ring-2 focus:ring-primary/20"></textarea>
                </div>
                <div class="rounded-box border border-base-200 bg-base-100 p-4 shadow-sm">
                    <label class="text-xs font-medium text-base-content/70">Checkboxes</label>
                    <div class="mt-2 space-y-2">
                        <label class="flex items-center gap-2 cursor-pointer"><input type="checkbox" checked class="h-4 w-4 rounded border-base-300 text-primary"><span class="text-xs text-base-content/80">Option A</span></label>
                        <label class="flex items-center gap-2 cursor-pointer"><input type="checkbox" class="h-4 w-4 rounded border-base-300 text-primary"><span class="text-xs text-base-content/80">Option B</span></label>
                        <label class="flex items-center gap-2 cursor-pointer"><input type="checkbox" class="h-4 w-4 rounded border-base-300 text-primary"><span class="text-xs text-base-content/80">Option C</span></label>
                    </div>
                </div>
                <div class="rounded-box border border-base-200 bg-base-100 p-4 shadow-sm">
                    <label class="text-xs font-medium text-base-content/70">Toggles</label>
                    <div class="mt-2 space-y-3">
                        <label class="flex items-center gap-3 cursor-pointer"><div class="relative"><input type="checkbox" checked class="peer sr-only"><div class="h-6 w-11 rounded-full bg-base-300 transition-colors peer-checked:bg-primary"></div><div class="absolute left-0.5 top-0.5 h-5 w-5 rounded-full bg-white shadow-sm transition-transform peer-checked:translate-x-5"></div></div><span class="text-xs text-base-content/80">Notifications</span></label>
                        <label class="flex items-center gap-3 cursor-pointer"><div class="relative"><input type="checkbox" class="peer sr-only"><div class="h-6 w-11 rounded-full bg-base-300 transition-colors peer-checked:bg-primary"></div><div class="absolute left-0.5 top-0.5 h-5 w-5 rounded-full bg-white shadow-sm transition-transform peer-checked:translate-x-5"></div></div><span class="text-xs text-base-content/80">Sounds</span></label>
                    </div>
                </div>
                <div class="rounded-box border border-base-200 bg-base-100 p-4 shadow-sm">
                    <label class="text-xs font-medium text-base-content/70">Input with icon</label>
                    <div class="relative mt-1">
                        <span class="absolute left-3 top-1/2 -translate-y-1/2 text-xs text-base-content/30">🔍</span>
                        <input type="text" placeholder="Search..." class="w-full rounded-field border border-base-300 bg-base-100 py-2.5 pl-9 pr-4 text-sm text-base-content outline-none transition-colors placeholder:text-base-content/30 focus:border-primary focus:ring-2 focus:ring-primary/20">
                    </div>
                </div>
                <div class="rounded-box border border-base-200 bg-base-100 p-4 shadow-sm">
                    <label class="text-xs font-medium text-base-content/70">Password</label>
                    <div class="relative mt-1">
                        <input type="password" value="supersecret" class="w-full rounded-field border border-base-300 bg-base-100 px-4 py-2.5 pr-10 text-sm text-base-content outline-none transition-colors focus:border-primary focus:ring-2 focus:ring-primary/20">
                        <button class="absolute right-2 top-1/2 -translate-y-1/2 text-xs text-base-content/30 hover:text-base-content">👁</button>
                    </div>
                </div>
                <div class="rounded-box border border-base-200 bg-base-100 p-4 shadow-sm">
                    <label class="text-xs font-medium text-base-content/70">Validation</label>
                    <input type="text" value="invalid input" class="mt-1 w-full rounded-field border border-error/50 bg-error/5 px-4 py-2.5 text-sm text-error outline-none transition-colors focus:border-error focus:ring-2 focus:ring-error/20">
                    <p class="mt-1 text-[10px] text-error">This field has an error</p>
                </div>
            </div>
            <div id="code-forms" class="code-panel mt-3">
                <pre class="overflow-x-auto rounded-box border border-base-200 bg-base-200/50 p-4 text-xs"><code>&lt;input type="text" placeholder="Enter name"
  class="w-full rounded-field border border-base-300 bg-base-100 px-4 py-2.5 text-sm text-base-content
         outline-none transition-colors placeholder:text-base-content/30
         focus:border-primary focus:ring-2 focus:ring-primary/20"&gt;</code></pre>
            </div>
        </section>

        {{-- ──────────────── AVATARS ──────────────── --}}
        <section id="avatars" class="mb-14 scroll-mt-20">
            <div class="flex items-center justify-between">
                <div>
                    <h2 class="text-lg font-semibold">👤 Avatars</h2>
                    <p class="text-xs text-base-content/50">Initials, status indicators, and avatar groups</p>
                </div>
                <button class="toggle-code rounded-field px-2.5 py-1 text-[10px] font-medium text-base-content/50 transition-colors hover:bg-base-200" data-target="code-avatars">Show Code</button>
            </div>
            <div class="mt-4 space-y-4">
                <div class="flex flex-wrap items-center gap-3">
                    <div class="relative">
                        <div class="flex h-10 w-10 items-center justify-center rounded-full bg-primary text-sm font-bold text-primary-content">JD</div>
                        <span class="absolute bottom-0 right-0 h-3 w-3 rounded-full border-2 border-base-100 bg-success"></span>
                    </div>
                    <div class="relative">
                        <div class="flex h-10 w-10 items-center justify-center rounded-full bg-secondary text-sm font-bold text-secondary-content">AK</div>
                        <span class="absolute bottom-0 right-0 h-3 w-3 rounded-full border-2 border-base-100 bg-warning"></span>
                    </div>
                    <div class="relative">
                        <div class="flex h-10 w-10 items-center justify-center rounded-full bg-accent text-sm font-bold text-accent-content">SM</div>
                        <span class="absolute bottom-0 right-0 h-3 w-3 rounded-full border-2 border-base-100 bg-error"></span>
                    </div>
                    <div class="relative">
                        <div class="flex h-10 w-10 items-center justify-center rounded-full bg-neutral text-sm font-bold text-neutral-content">PK</div>
                        <span class="absolute bottom-0 right-0 h-3 w-3 rounded-full border-2 border-base-100 bg-base-300"></span>
                    </div>
                </div>
                <div class="flex items-center">
                    <div class="flex h-8 w-8 items-center justify-center rounded-full bg-primary/20 text-xs font-bold text-primary -mr-2 border-2 border-base-100">JD</div>
                    <div class="flex h-8 w-8 items-center justify-center rounded-full bg-secondary/20 text-xs font-bold text-secondary -mr-2 border-2 border-base-100">AK</div>
                    <div class="flex h-8 w-8 items-center justify-center rounded-full bg-accent/20 text-xs font-bold text-accent -mr-2 border-2 border-base-100">SM</div>
                    <div class="flex h-8 w-8 items-center justify-center rounded-full bg-base-300 text-xs font-medium text-base-content -mr-2 border-2 border-base-100">+3</div>
                </div>
                <div class="flex flex-wrap items-center gap-3">
                    <div class="flex h-6 w-6 items-center justify-center rounded-full bg-primary/20 text-[8px] font-bold text-primary">JD</div>
                    <div class="flex h-8 w-8 items-center justify-center rounded-full bg-secondary/20 text-[10px] font-bold text-secondary">AK</div>
                    <div class="flex h-10 w-10 items-center justify-center rounded-full bg-accent/20 text-xs font-bold text-accent">SM</div>
                    <div class="flex h-12 w-12 items-center justify-center rounded-full bg-primary text-sm font-bold text-primary-content">PK</div>
                    <div class="flex h-14 w-14 items-center justify-center rounded-full bg-neutral text-base font-bold text-neutral-content">LM</div>
                </div>
            </div>
            <div id="code-avatars" class="code-panel mt-3">
                <pre class="overflow-x-auto rounded-box border border-base-200 bg-base-200/50 p-4 text-xs"><code>&lt;div class="relative"&gt;
  &lt;div class="flex h-10 w-10 items-center justify-center rounded-full bg-primary text-sm font-bold text-primary-content"&gt;JD&lt;/div&gt;
  &lt;span class="absolute bottom-0 right-0 h-3 w-3 rounded-full border-2 border-base-100 bg-success"&gt;&lt;/span&gt;
&lt;/div&gt;</code></pre>
            </div>
        </section>

        {{-- ──────────────── PROGRESS ──────────────── --}}
        <section id="progress" class="mb-14 scroll-mt-20">
            <div class="flex items-center justify-between">
                <div>
                    <h2 class="text-lg font-semibold">📊 Progress & Loading</h2>
                    <p class="text-xs text-base-content/50">Progress bars with semantic colors and indeterminate state</p>
                </div>
                <button class="toggle-code rounded-field px-2.5 py-1 text-[10px] font-medium text-base-content/50 transition-colors hover:bg-base-200" data-target="code-progress">Show Code</button>
            </div>
            <div class="mt-4 space-y-4">
                <div>
                    <div class="flex items-center justify-between text-xs text-base-content/60"><span>Primary</span><span>75%</span></div>
                    <div class="mt-1 h-2.5 w-full overflow-hidden rounded-full bg-base-200"><div class="h-full w-3/4 rounded-full bg-primary transition-all"></div></div>
                </div>
                <div>
                    <div class="flex items-center justify-between text-xs text-base-content/60"><span>Success</span><span>100%</span></div>
                    <div class="mt-1 h-2.5 w-full overflow-hidden rounded-full bg-base-200"><div class="h-full w-full rounded-full bg-success transition-all"></div></div>
                </div>
                <div>
                    <div class="flex items-center justify-between text-xs text-base-content/60"><span>Warning</span><span>45%</span></div>
                    <div class="mt-1 h-2.5 w-full overflow-hidden rounded-full bg-base-200"><div class="h-full w-[45%] rounded-full bg-warning transition-all"></div></div>
                </div>
                <div>
                    <div class="flex items-center justify-between text-xs text-base-content/60"><span>Error</span><span>25%</span></div>
                    <div class="mt-1 h-2.5 w-full overflow-hidden rounded-full bg-base-200"><div class="h-full w-1/4 rounded-full bg-error transition-all"></div></div>
                </div>
                <div>
                    <span class="text-xs text-base-content/60">Indeterminate (loading)</span>
                    <div class="mt-1 h-2 w-full overflow-hidden rounded-full bg-base-200"><div class="h-full w-1/2 animate-pulse rounded-full bg-primary"></div></div>
                </div>
                <div>
                    <span class="text-xs text-base-content/60">Small</span>
                    <div class="mt-1 h-1 w-full overflow-hidden rounded-full bg-base-200"><div class="h-full w-3/5 rounded-full bg-primary"></div></div>
                </div>
                <div>
                    <span class="text-xs text-base-content/60">Large</span>
                    <div class="mt-1 h-4 w-full overflow-hidden rounded-full bg-base-200"><div class="flex h-full w-4/5 items-center justify-end rounded-full bg-primary px-2"><span class="text-[9px] font-bold text-primary-content">80%</span></div></div>
                </div>
            </div>
            <div id="code-progress" class="code-panel mt-3">
                <pre class="overflow-x-auto rounded-box border border-base-200 bg-base-200/50 p-4 text-xs"><code>&lt;div class="h-2.5 w-full overflow-hidden rounded-full bg-base-200"&gt;
  &lt;div class="h-full w-3/4 rounded-full bg-primary"&gt;&lt;/div&gt;
&lt;/div&gt;</code></pre>
            </div>
        </section>

        {{-- ──────────────── STAT CARDS ──────────────── --}}
        <section id="stats" class="mb-14 scroll-mt-20">
            <div class="flex items-center justify-between">
                <div>
                    <h2 class="text-lg font-semibold">📈 Stat Cards & Metrics</h2>
                    <p class="text-xs text-base-content/50">Dashboard-ready metric cards with trends and icons</p>
                </div>
                <button class="toggle-code rounded-field px-2.5 py-1 text-[10px] font-medium text-base-content/50 transition-colors hover:bg-base-200" data-target="code-stats">Show Code</button>
            </div>
            <div class="mt-4 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
                <div class="rounded-box border border-base-200 bg-base-100 p-4 shadow-sm">
                    <div class="flex items-center justify-between">
                        <span class="text-xs text-base-content/50">Total Revenue</span>
                        <span class="flex h-8 w-8 items-center justify-center rounded-field bg-primary/10 text-sm">💰</span>
                    </div>
                    <p class="mt-2 text-2xl font-bold">$48,250</p>
                    <div class="mt-1 flex items-center gap-1 text-xs"><span class="text-success">↑ 12.5%</span><span class="text-base-content/40">from last month</span></div>
                </div>
                <div class="rounded-box border border-base-200 bg-base-100 p-4 shadow-sm">
                    <div class="flex items-center justify-between">
                        <span class="text-xs text-base-content/50">Active Users</span>
                        <span class="flex h-8 w-8 items-center justify-center rounded-field bg-success/10 text-sm">👥</span>
                    </div>
                    <p class="mt-2 text-2xl font-bold">2,847</p>
                    <div class="mt-1 flex items-center gap-1 text-xs"><span class="text-success">↑ 8.2%</span><span class="text-base-content/40">this week</span></div>
                </div>
                <div class="rounded-box border border-base-200 bg-base-100 p-4 shadow-sm">
                    <div class="flex items-center justify-between">
                        <span class="text-xs text-base-content/50">Orders</span>
                        <span class="flex h-8 w-8 items-center justify-center rounded-field bg-warning/10 text-sm">📦</span>
                    </div>
                    <p class="mt-2 text-2xl font-bold">1,423</p>
                    <div class="mt-1 flex items-center gap-1 text-xs"><span class="text-warning">↓ 3.1%</span><span class="text-base-content/40">from yesterday</span></div>
                </div>
                <div class="rounded-box border border-base-200 bg-base-100 p-4 shadow-sm">
                    <div class="flex items-center justify-between">
                        <span class="text-xs text-base-content/50">Conversion</span>
                        <span class="flex h-8 w-8 items-center justify-center rounded-field bg-accent/10 text-sm">📈</span>
                    </div>
                    <p class="mt-2 text-2xl font-bold">3.24%</p>
                    <div class="mt-1 flex items-center gap-1 text-xs"><span class="text-success">↑ 0.8%</span><span class="text-base-content/40">improvement</span></div>
                </div>
            </div>
            <div id="code-stats" class="code-panel mt-3">
                <pre class="overflow-x-auto rounded-box border border-base-200 bg-base-200/50 p-4 text-xs"><code>&lt;div class="rounded-box border border-base-200 bg-base-100 p-4 shadow-sm"&gt;
  &lt;div class="flex items-center justify-between"&gt;
    &lt;span class="text-xs text-base-content/50"&gt;Metric Name&lt;/span&gt;
    &lt;span class="flex h-8 w-8 items-center justify-center rounded-field bg-primary/10"&gt;💰&lt;/span&gt;
  &lt;/div&gt;
  &lt;p class="mt-2 text-2xl font-bold"&gt;$48,250&lt;/p&gt;
  &lt;div class="mt-1 flex items-center gap-1 text-xs"&gt;
    &lt;span class="text-success"&gt;↑ 12.5%&lt;/span&gt;
    &lt;span class="text-base-content/40"&gt;from last month&lt;/span&gt;
  &lt;/div&gt;
&lt;/div&gt;</code></pre>
            </div>
        </section>

        {{-- ──────────────── TIMELINE ──────────────── --}}
        <section id="timeline" class="mb-14 scroll-mt-20">
            <div class="flex items-center justify-between">
                <div>
                    <h2 class="text-lg font-semibold">⏱ Timeline</h2>
                    <p class="text-xs text-base-content/50">Vertical timeline for activity feeds and history</p>
                </div>
                <button class="toggle-code rounded-field px-2.5 py-1 text-[10px] font-medium text-base-content/50 transition-colors hover:bg-base-200" data-target="code-timeline">Show Code</button>
            </div>
            <div class="mt-4">
                <div class="relative ml-3 space-y-6 border-l-2 border-base-200 pl-6">
                    <div class="relative">
                        <div class="absolute -left-[2.15rem] flex h-4 w-4 items-center justify-center rounded-full bg-primary text-[8px] font-bold text-primary-content">✓</div>
                        <p class="text-sm font-medium">Project launched</p>
                        <p class="text-xs text-base-content/50">2 minutes ago</p>
                        <p class="mt-1 text-xs text-base-content/60">The new design system went live across all platforms.</p>
                    </div>
                    <div class="relative">
                        <div class="absolute -left-[2.15rem] flex h-4 w-4 items-center justify-center rounded-full bg-secondary text-[8px] font-bold text-secondary-content">★</div>
                        <p class="text-sm font-medium">Team milestone</p>
                        <p class="text-xs text-base-content/50">1 hour ago</p>
                        <p class="mt-1 text-xs text-base-content/60">Reached 1000 active users on the platform.</p>
                    </div>
                    <div class="relative">
                        <div class="absolute -left-[2.15rem] flex h-4 w-4 items-center justify-center rounded-full bg-warning text-[8px] font-bold text-warning-content">⚠</div>
                        <p class="text-sm font-medium">Server alert</p>
                        <p class="text-xs text-base-content/50">3 hours ago</p>
                        <p class="mt-1 text-xs text-base-content/60">CPU usage spiked to 85% during peak hours. Auto-scaled.</p>
                    </div>
                    <div class="relative">
                        <div class="absolute -left-[2.15rem] flex h-4 w-4 items-center justify-center rounded-full bg-success text-[8px] font-bold text-success-content">✓</div>
                        <p class="text-sm font-medium">Deployment complete</p>
                        <p class="text-xs text-base-content/50">Yesterday</p>
                        <p class="mt-1 text-xs text-base-content/60">Version 2.4.1 deployed to production successfully.</p>
                    </div>
                </div>
            </div>
            <div id="code-timeline" class="code-panel mt-3">
                <pre class="overflow-x-auto rounded-box border border-base-200 bg-base-200/50 p-4 text-xs"><code>&lt;div class="relative ml-3 border-l-2 border-base-200 pl-6"&gt;
  &lt;div class="relative"&gt;
    &lt;div class="absolute -left-[2.15rem] flex h-4 w-4 items-center justify-center rounded-full bg-primary text-[8px]"&gt;✓&lt;/div&gt;
    &lt;p class="text-sm font-medium"&gt;Event title&lt;/p&gt;
    &lt;p class="text-xs text-base-content/50"&gt;Timestamp&lt;/p&gt;
  &lt;/div&gt;
&lt;/div&gt;</code></pre>
            </div>
        </section>

        {{-- ──────────────── SKELETON ──────────────── --}}
        <section id="skeleton" class="mb-14 scroll-mt-20">
            <div class="flex items-center justify-between">
                <div>
                    <h2 class="text-lg font-semibold">🦴 Skeleton Loading</h2>
                    <p class="text-xs text-base-content/50">Loading placeholders with pulse animation</p>
                </div>
                <button class="toggle-code rounded-field px-2.5 py-1 text-[10px] font-medium text-base-content/50 transition-colors hover:bg-base-200" data-target="code-skeleton">Show Code</button>
            </div>
            <div class="mt-4 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                <div class="rounded-box border border-base-200 bg-base-100 p-4 shadow-sm">
                    <div class="skeleton h-8 w-8 rounded-full bg-base-200"></div>
                    <div class="skeleton mt-3 h-4 w-3/4 rounded bg-base-200"></div>
                    <div class="skeleton mt-2 h-3 w-full rounded bg-base-200"></div>
                    <div class="skeleton mt-2 h-3 w-2/3 rounded bg-base-200"></div>
                    <div class="skeleton mt-4 h-8 w-full rounded-field bg-base-200"></div>
                </div>
                <div class="rounded-box border border-base-200 bg-base-100 p-4 shadow-sm">
                    <div class="skeleton mb-3 h-24 w-full rounded-box bg-base-200"></div>
                    <div class="skeleton h-4 w-1/2 rounded bg-base-200"></div>
                    <div class="skeleton mt-2 h-3 w-3/4 rounded bg-base-200"></div>
                </div>
                <div class="rounded-box border border-base-200 bg-base-100 p-4 shadow-sm">
                    <div class="flex items-center gap-3">
                        <div class="skeleton h-10 w-10 shrink-0 rounded-full bg-base-200"></div>
                        <div class="flex-1">
                            <div class="skeleton h-4 w-1/3 rounded bg-base-200"></div>
                            <div class="skeleton mt-2 h-3 w-1/2 rounded bg-base-200"></div>
                        </div>
                    </div>
                    <div class="skeleton mt-4 h-3 w-full rounded bg-base-200"></div>
                    <div class="skeleton mt-2 h-3 w-5/6 rounded bg-base-200"></div>
                </div>
            </div>
            <div id="code-skeleton" class="code-panel mt-3">
                <pre class="overflow-x-auto rounded-box border border-base-200 bg-base-200/50 p-4 text-xs"><code>&lt;div class="skeleton h-4 w-3/4 rounded bg-base-200"&gt;&lt;/div&gt;
&lt;div class="skeleton mt-2 h-3 w-full rounded bg-base-200"&gt;&lt;/div&gt;</code></pre>
            </div>
        </section>

        {{-- ──────────────── STEPPER ──────────────── --}}
        <section id="stepper" class="mb-14 scroll-mt-20">
            <div class="flex items-center justify-between">
                <div>
                    <h2 class="text-lg font-semibold">🚶 Stepper / Wizard</h2>
                    <p class="text-xs text-base-content/50">Multi-step progress indicator for forms and onboarding</p>
                </div>
                <button class="toggle-code rounded-field px-2.5 py-1 text-[10px] font-medium text-base-content/50 transition-colors hover:bg-base-200" data-target="code-stepper">Show Code</button>
            </div>
            <div class="mt-4">
                <div class="flex items-center justify-center gap-0">
                    <div class="flex items-center">
                        <div class="flex h-8 w-8 items-center justify-center rounded-full bg-primary text-xs font-bold text-primary-content">1</div>
                        <span class="ml-2 text-xs font-medium text-primary">Cart</span>
                    </div>
                    <div class="mx-2 h-px w-16 bg-primary lg:w-24"></div>
                    <div class="flex items-center">
                        <div class="flex h-8 w-8 items-center justify-center rounded-full bg-primary text-xs font-bold text-primary-content">2</div>
                        <span class="ml-2 text-xs font-medium text-primary">Shipping</span>
                    </div>
                    <div class="mx-2 h-px w-16 bg-base-300 lg:w-24"></div>
                    <div class="flex items-center">
                        <div class="flex h-8 w-8 items-center justify-center rounded-full bg-base-200 text-xs font-bold text-base-content/40">3</div>
                        <span class="ml-2 text-xs font-medium text-base-content/40">Payment</span>
                    </div>
                    <div class="mx-2 h-px w-16 bg-base-300 lg:w-24"></div>
                    <div class="flex items-center">
                        <div class="flex h-8 w-8 items-center justify-center rounded-full bg-base-200 text-xs font-bold text-base-content/40">4</div>
                        <span class="ml-2 text-xs font-medium text-base-content/40">Confirm</span>
                    </div>
                </div>
                <div class="mt-6 rounded-box border border-base-200 bg-base-100 p-6 text-center">
                    <p class="text-sm font-medium text-base-content">Step 2: Shipping Address</p>
                    <p class="mt-1 text-xs text-base-content/60">Enter your shipping details to continue.</p>
                    <div class="mt-4 flex justify-center gap-2">
                        <button class="rounded-field border border-base-300 bg-base-100 px-4 py-2 text-xs font-medium text-base-content hover:bg-base-200">Back</button>
                        <button class="rounded-field bg-primary px-4 py-2 text-xs font-medium text-primary-content hover:bg-primary/80">Next Step</button>
                    </div>
                </div>
            </div>
            <div id="code-stepper" class="code-panel mt-3">
                <pre class="overflow-x-auto rounded-box border border-base-200 bg-base-200/50 p-4 text-xs"><code>&lt;div class="flex items-center"&gt;
  &lt;div class="flex h-8 w-8 items-center justify-center rounded-full bg-primary text-xs font-bold text-primary-content"&gt;1&lt;/div&gt;
  &lt;span class="ml-2 text-xs font-medium text-primary"&gt;Step Name&lt;/span&gt;
&lt;/div&gt;
&lt;div class="mx-2 h-px w-16 bg-primary"&gt;&lt;/div&gt;</code></pre>
            </div>
        </section>

        {{-- ──────────────── FILE UPLOAD ──────────────── --}}
        <section id="upload" class="mb-14 scroll-mt-20">
            <div class="flex items-center justify-between">
                <div>
                    <h2 class="text-lg font-semibold">📁 File Upload</h2>
                    <p class="text-xs text-base-content/50">Drag-and-drop zone with file listing</p>
                </div>
                <button class="toggle-code rounded-field px-2.5 py-1 text-[10px] font-medium text-base-content/50 transition-colors hover:bg-base-200" data-target="code-upload">Show Code</button>
            </div>
            <div class="mt-4">
                <div class="rounded-box border-2 border-dashed border-base-300 bg-base-100 p-8 text-center transition-colors hover:border-primary/50 hover:bg-primary/5">
                    <div class="text-3xl">📄</div>
                    <p class="mt-3 text-sm font-medium text-base-content">Drop files here or click to upload</p>
                    <p class="mt-1 text-xs text-base-content/40">PNG, JPG, PDF up to 10MB</p>
                    <button class="mt-4 rounded-field bg-primary px-5 py-2.5 text-sm font-medium text-primary-content hover:bg-primary/80">Choose Files</button>
                </div>
                <div class="mt-4 space-y-2">
                    <div class="flex items-center gap-3 rounded-field border border-base-200 bg-base-100 px-4 py-3">
                        <span class="text-lg">📸</span>
                        <div class="flex-1 min-w-0">
                            <p class="text-xs font-medium text-base-content truncate">screenshot-dashboard.png</p>
                            <p class="text-[10px] text-base-content/40">2.4 MB · 100%</p>
                            <div class="mt-1 h-1.5 w-full rounded-full bg-base-200"><div class="h-full w-full rounded-full bg-success"></div></div>
                        </div>
                        <button class="shrink-0 text-base-content/30 hover:text-error">✕</button>
                    </div>
                    <div class="flex items-center gap-3 rounded-field border border-base-200 bg-base-100 px-4 py-3">
                        <span class="text-lg">📁</span>
                        <div class="flex-1 min-w-0">
                            <p class="text-xs font-medium text-base-content truncate">project-report.pdf</p>
                            <p class="text-[10px] text-base-content/40">1.1 MB · 45%</p>
                            <div class="mt-1 h-1.5 w-full rounded-full bg-base-200"><div class="h-full w-[45%] rounded-full bg-primary"></div></div>
                        </div>
                        <button class="shrink-0 text-base-content/30 hover:text-error">✕</button>
                    </div>
                </div>
            </div>
            <div id="code-upload" class="code-panel mt-3">
                <pre class="overflow-x-auto rounded-box border border-base-200 bg-base-200/50 p-4 text-xs"><code>&lt;div class="rounded-box border-2 border-dashed border-base-300 bg-base-100 p-8 text-center hover:border-primary/50 hover:bg-primary/5"&gt;
  &lt;p class="text-sm font-medium"&gt;Drop files here&lt;/p&gt;
  &lt;button class="mt-4 rounded-field bg-primary px-5 py-2.5 text-sm font-medium text-primary-content"&gt;Choose Files&lt;/button&gt;
&lt;/div&gt;</code></pre>
            </div>
        </section>
    </main>

    <footer class="border-t border-base-200 bg-base-100/80">
        <div class="mx-auto max-w-7xl px-4 py-6 text-center text-xs text-base-content/30 sm:px-6">
            <p>Component Library · Lis Design System · 20+ components · Built with Tailwind CSS v4</p>
        </div>
    </footer>

    <script>
        // ─── Scroll to component ───
        function scrollToComp(el) {
            document.querySelectorAll('.comp-nav a').forEach(function(a){a.classList.remove('active');});
            el.classList.add('active');
        }

        // ─── Toggle Code ───
        document.querySelectorAll('.toggle-code').forEach(function(btn){
            btn.addEventListener('click',function(){
                var target = document.getElementById(this.dataset.target);
                if(target) target.classList.toggle('is-open');
            });
        });

        // ─── Modals ───
        function openModal(id) {
            document.getElementById(id).classList.add('open');
        }
        function closeModal(id) {
            document.getElementById(id).classList.remove('open');
        }
        document.querySelectorAll('.modal-overlay').forEach(function(overlay){
            overlay.addEventListener('click',function(e){
                if(e.target === this) this.classList.remove('open');
            });
        });

        // ─── Tabs ───
        document.querySelectorAll('.tab-btn').forEach(function(btn){
            btn.addEventListener('click',function(){
                var container = this.closest('.tabs-demo');
                container.querySelectorAll('.tab-btn').forEach(function(b){b.classList.remove('active');b.style.color='';b.style.borderColor='transparent';});
                container.querySelectorAll('[data-tab]').forEach(function(p){p.classList.remove('active');});
                this.classList.add('active');
                this.style.color = ''; this.style.borderColor = '';
                var tab = this.dataset.tab;
                container.querySelector('[data-tab="'+tab+'"]').classList.add('active');
            });
        });

        // ─── Accordion ───
        function toggleAccordion(btn) {
            var item = btn.closest('.accordion-item');
            var content = item.querySelector('.accordion-content');
            var icon = item.querySelector('.accordion-icon');
            var isOpen = content.classList.contains('open');
            document.querySelectorAll('.accordion-content.open').forEach(function(c){c.classList.remove('open');});
            document.querySelectorAll('.accordion-icon').forEach(function(i){i.style.transform='';});
            if(!isOpen) { content.classList.add('open'); icon.style.transform = 'rotate(180deg)'; }
        }

        // ─── Toast ───
        function toast(msg) {
            var t = document.getElementById('toast');
            t.textContent = msg;
            t.style.display = 'block';
            t.className = 'toast fixed bottom-6 left-1/2 z-[999] -translate-x-1/2 rounded-selector bg-neutral px-5 py-2.5 text-xs font-medium text-neutral-content shadow-dropdown';
            setTimeout(function(){t.style.display='none';},2000);
        }
    </script>
    @include('partials.toast')
</body>
</html>
