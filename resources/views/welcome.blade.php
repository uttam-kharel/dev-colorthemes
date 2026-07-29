<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script>
        (function() {
            var s = localStorage.getItem('theme');
            if (s === 'dark' || (!s && window.matchMedia('(prefers-color-scheme: dark)').matches))
                document.documentElement.classList.add('dark');
        })();
    </script>
            <title>Lis Component System</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @include('partials.font-preload')
</head>

<body class="bg-base-100 text-base-content font-sans">

    {{-- NAV --}}
    <header class="sticky top-0 z-50 border-b border-base-200/80 bg-base-100/80 backdrop-blur-lg">
        <div class="mx-auto flex max-w-7xl items-center justify-between px-4 py-3 sm:px-6">
            <div class="flex items-center gap-3">
                <span class="flex h-8 w-8 items-center justify-center rounded-field bg-gradient-to-br from-primary to-secondary text-xs font-bold text-white shadow-sm">L</span>
                <span class="text-sm font-semibold hidden sm:inline">Lis System</span>
                <span class="hidden rounded-selector bg-primary/10 px-2 py-0.5 text-[9px] font-medium text-primary sm:inline-block">v3.0</span>
            </div>
            <div class="flex items-center gap-2 sm:gap-3">
                <a href="/docs" class="text-xs text-base-content/50 hover:text-base-content transition-colors">Docs</a>
                <a href="/components-demo" class="text-xs text-base-content/50 hover:text-base-content transition-colors">Components</a>
                <a href="/layouts" class="text-xs text-base-content/50 hover:text-base-content transition-colors">Layouts</a>
                <a href="/responsive-patterns" class="text-xs text-base-content/50 hover:text-base-content transition-colors">Responsive</a>
                <a href="/guide" class="text-xs text-base-content/50 hover:text-base-content transition-colors">Guide</a>
                <a href="/usage-guide" class="text-xs text-base-content/50 hover:text-base-content transition-colors">Usage</a>
                <a href="/admin" class="text-xs text-base-content/50 hover:text-base-content transition-colors">Dashboard</a>
                <a href="/playground" class="text-xs text-base-content/50 hover:text-base-content transition-colors">Playground</a>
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
    <section class="relative overflow-hidden">
        <div class="absolute inset-0 bg-gradient-to-b from-primary/[0.03] to-transparent pointer-events-none"></div>
        <div class="mx-auto max-w-6xl px-4 py-16 sm:px-6 sm:py-24 text-center">
            <span class="inline-flex items-center gap-1.5 rounded-selector bg-primary/10 px-3 py-1 text-xs font-medium text-primary border border-primary/10">Laravel + Tailwind v4 + Alpine.js + Chart.js</span>
            <h1 class="mt-6 text-4xl font-extrabold tracking-tight sm:text-6xl bg-gradient-to-r from-base-content via-primary to-secondary bg-clip-text text-transparent">
                Lis Component System
            </h1>
            <p class="mx-auto mt-4 max-w-2xl text-base sm:text-lg text-base-content/50 leading-relaxed">
                A production-ready UI component system with <strong class="text-base-content">34 reusable Blade components</strong>,
                <strong class="text-base-content">200+ themes</strong> with dark mode,
                <strong class="text-base-content">Chart.js</strong> integration,
                and <strong class="text-base-content">Alpine.js</strong> interactivity.
            </p>
            <div class="mt-8 flex flex-wrap justify-center gap-3">
                <a href="/docs" class="rounded-field bg-primary px-6 py-3 text-sm font-medium text-primary-content hover:bg-primary/80 transition-all hover:shadow-lg hover:shadow-primary/20">📖 Read the Docs</a>
                <a href="/components-demo" class="rounded-field border border-base-300 bg-base-100 px-6 py-3 text-sm font-medium text-base-content/70 hover:bg-base-200 transition-all">🧩 Explore Components</a>
                <a href="/admin" class="rounded-field border border-base-300 bg-base-100 px-6 py-3 text-sm font-medium text-base-content/70 hover:bg-base-200 transition-all">📊 Admin Dashboard</a>
            </div>
        </div>
    </section>

    {{-- STATS BANNER --}}
    <section class="border-y border-base-200/80 bg-base-100/50">
        <div class="mx-auto max-w-6xl px-4 py-8 sm:px-6">
            <div class="grid grid-cols-2 gap-6 sm:grid-cols-4 text-center">
                <div><span class="text-2xl font-bold text-primary">34</span><p class="text-xs text-base-content/50 mt-1">Blade Components</p></div>
                <div><span class="text-2xl font-bold text-secondary">200+</span><p class="text-xs text-base-content/50 mt-1">Themes</p></div>
                <div><span class="text-2xl font-bold text-accent">4</span><p class="text-xs text-base-content/50 mt-1">Chart Types</p></div>
                <div><span class="text-2xl font-bold text-primary">25+</span><p class="text-xs text-base-content/50 mt-1">Routes & Pages</p></div>
            </div>
        </div>
    </section>

    {{-- FEATURES --}}
    <section class="mx-auto max-w-6xl px-4 py-16 sm:px-6 sm:py-20">
        <div class="text-center mb-12">
            <h2 class="text-2xl font-bold sm:text-3xl">Everything You Need</h2>
            <p class="mt-2 text-sm text-base-content/50">A complete UI toolkit for building production Laravel applications</p>
        </div>
        <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
            <div class="rounded-box border border-base-200/80 bg-base-100 p-5 shadow-sm hover:shadow-md transition-all hover:-translate-y-0.5">
                <span class="flex h-10 w-10 items-center justify-center rounded-field bg-primary/10 text-lg">🧩</span>
                <h3 class="mt-3 text-sm font-semibold">34 Reusable Components</h3>
                <p class="mt-1 text-xs text-base-content/50">Buttons, Cards, Modals, Tabs, Accordions, Alerts, Inputs, Selects, Dropdowns, Badges, Avatars, Progress bars, Pagination, Breadcrumbs, Spinners, Tooltips, Timelines, Steps, and more.</p>
                <a href="/components-demo" class="mt-3 inline-flex text-xs text-primary hover:underline">View all components →</a>
            </div>
            <div class="rounded-box border border-base-200/80 bg-base-100 p-5 shadow-sm hover:shadow-md transition-all hover:-translate-y-0.5">
                <span class="flex h-10 w-10 items-center justify-center rounded-field bg-secondary/10 text-lg">🎨</span>
                <h3 class="mt-3 text-sm font-semibold">200+ Themes</h3>
                <p class="mt-1 text-xs text-base-content/50">Hospital, Midnight, Sepia, Tokyo, Corporate, Healthcare, Tech, Luxury, Nature, Education, and 190+ more. Every theme has light + dark variants with OKLCH color.</p>
                <a href="/docs#themes" class="mt-3 inline-flex text-xs text-secondary hover:underline">Explore themes →</a>
            </div>
            <div class="rounded-box border border-base-200/80 bg-base-100 p-5 shadow-sm hover:shadow-md transition-all hover:-translate-y-0.5">
                <span class="flex h-10 w-10 items-center justify-center rounded-field bg-accent/10 text-lg">📊</span>
                <h3 class="mt-3 text-sm font-semibold">Chart.js Integration</h3>
                <p class="mt-1 text-xs text-base-content/50">Line, Bar, Pie/Doughnut, and Radar charts via Blade components. Zero JavaScript needed — just pass data as props. Theme-aware colors adapt automatically.</p>
                <a href="/admin" class="mt-3 inline-flex text-xs text-accent hover:underline">View dashboard →</a>
            </div>
            <div class="rounded-box border border-base-200/80 bg-base-100 p-5 shadow-sm hover:shadow-md transition-all hover:-translate-y-0.5">
                <span class="flex h-10 w-10 items-center justify-center rounded-field bg-primary/10 text-lg">⚡</span>
                <h3 class="mt-3 text-sm font-semibold">Alpine.js Interactivity</h3>
                <p class="mt-1 text-xs text-base-content/50">Modals, dropdowns, accordions, tabs, drawers, toasts — all powered by Alpine.js with smooth transitions. Reactive state management included.</p>
                <a href="/playground" class="mt-3 inline-flex text-xs text-primary hover:underline">Try playground →</a>
            </div>
            <div class="rounded-box border border-base-200/80 bg-base-100 p-5 shadow-sm hover:shadow-md transition-all hover:-translate-y-0.5">
                <span class="flex h-10 w-10 items-center justify-center rounded-field bg-success/10 text-lg">🌙</span>
                <h3 class="mt-3 text-sm font-semibold">Dark Mode Ready</h3>
                <p class="mt-1 text-xs text-base-content/50">Every component and theme supports dark mode. Flash-prevention script in the head. Persists user preference in localStorage. No extra configuration needed.</p>
                <button onclick="var d=document.documentElement;d.classList.toggle('dark');localStorage.setItem('theme',d.classList.contains('dark')?'dark':'light')" class="mt-3 inline-flex text-xs text-success hover:underline bg-transparent border-0 cursor-pointer">Toggle dark mode →</button>
            </div>
            <div class="rounded-box border border-base-200/80 bg-base-100 p-5 shadow-sm hover:shadow-md transition-all hover:-translate-y-0.5">
                <span class="flex h-10 w-10 items-center justify-center rounded-field bg-warning/10 text-lg">🚀</span>
                <h3 class="mt-3 text-sm font-semibold">Production Ready</h3>
                <p class="mt-1 text-xs text-base-content/50">Route caching, view caching, config caching, optimized Vite builds, comprehensive test suite (25+ routes tested), accessible markup, and responsive design.</p>
                <a href="/docs#deployment" class="mt-3 inline-flex text-xs text-warning hover:underline">Deployment guide →</a>
            </div>
        </div>
    </section>

    {{-- LIVE COMPONENT PREVIEW --}}
    <section class="mx-auto max-w-6xl px-4 py-16 sm:px-6 sm:py-20">
        <div class="text-center mb-12">
            <h2 class="text-2xl font-bold sm:text-3xl">🧩 Component Showcase</h2>
            <p class="mt-2 text-sm text-base-content/50">A preview of what you can build — all components are theme-aware</p>
        </div>

        <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">

            {{-- Buttons --}}
            <div class="rounded-box border border-base-200/80 bg-base-100 p-5 shadow-sm">
                <h3 class="text-xs font-semibold mb-3">Buttons</h3>
                <div class="flex flex-wrap gap-2">
                    <button class="rounded-field bg-primary px-4 py-2 text-xs font-medium text-primary-content hover:bg-primary/80 transition-all">Primary</button>
                    <button class="rounded-field bg-secondary px-4 py-2 text-xs font-medium text-secondary-content hover:bg-secondary/80 transition-all">Secondary</button>
                    <button class="rounded-field bg-accent px-4 py-2 text-xs font-medium text-accent-content hover:bg-accent/80 transition-all">Accent</button>
                    <button class="rounded-field border border-base-300 px-4 py-2 text-xs font-medium text-base-content hover:bg-base-200 transition-all">Outline</button>
                    <button class="rounded-field bg-error px-4 py-2 text-xs font-medium text-error-content hover:bg-error/80 transition-all">Error</button>
                    <button disabled class="rounded-field bg-base-300 px-4 py-2 text-xs font-medium text-base-content/40 cursor-not-allowed">Disabled</button>
                </div>
            </div>

            {{-- Badges --}}
            <div class="rounded-box border border-base-200/80 bg-base-100 p-5 shadow-sm">
                <h3 class="text-xs font-semibold mb-3">Badges</h3>
                <div class="flex flex-wrap gap-2">
                    <span class="rounded-selector bg-primary/10 px-2.5 py-1 text-[10px] font-medium text-primary">Primary</span>
                    <span class="rounded-selector bg-secondary/10 px-2.5 py-1 text-[10px] font-medium text-secondary">Secondary</span>
                    <span class="rounded-selector bg-accent/10 px-2.5 py-1 text-[10px] font-medium text-accent">Accent</span>
                    <span class="rounded-selector bg-success/10 px-2.5 py-1 text-[10px] font-medium text-success">Active</span>
                    <span class="rounded-selector bg-warning/10 px-2.5 py-1 text-[10px] font-medium text-warning">Pending</span>
                    <span class="rounded-selector bg-error/10 px-2.5 py-1 text-[10px] font-medium text-error">Error</span>
                    <span class="rounded-selector bg-neutral/10 px-2.5 py-1 text-[10px] font-medium text-neutral">Draft</span>
                    <span class="rounded-selector bg-info/10 px-2.5 py-1 text-[10px] font-medium text-info">Info</span>
                </div>
            </div>

            {{-- Alerts --}}
            <div class="rounded-box border border-base-200/80 bg-base-100 p-5 shadow-sm">
                <h3 class="text-xs font-semibold mb-3">Alerts</h3>
                <div class="space-y-2">
                    <div class="rounded-box border border-info/20 bg-info/10 px-3 py-2 text-[10px] text-info"><span class="font-medium">ℹ</span> Your appointment is confirmed.</div>
                    <div class="rounded-box border border-success/20 bg-success/10 px-3 py-2 text-[10px] text-success"><span class="font-medium">✓</span> Payment received successfully.</div>
                    <div class="rounded-box border border-warning/20 bg-warning/10 px-3 py-2 text-[10px] text-warning"><span class="font-medium">⚠</span> Prescription expires in 7 days.</div>
                    <div class="rounded-box border border-error/20 bg-error/10 px-3 py-2 text-[10px] text-error"><span class="font-medium">✕</span> Unable to process request.</div>
                </div>
            </div>

            {{-- Cards --}}
            <div class="rounded-box border border-base-200/80 bg-base-100 p-5 shadow-sm">
                <h3 class="text-xs font-semibold mb-3">Cards</h3>
                <div class="rounded-box border border-base-200 bg-base-100 p-3 shadow-sm">
                    <div class="flex h-8 w-8 items-center justify-center rounded-field bg-primary text-primary-content text-[10px] font-bold">SI</div>
                    <h4 class="mt-2 text-xs font-semibold">Card Title</h4>
                    <p class="mt-1 text-[10px] text-base-content/50">Card content with description text.</p>
                    <div class="mt-2 flex gap-1.5">
                        <span class="rounded-selector bg-primary/10 px-2 py-0.5 text-[9px] text-primary">Tag</span>
                        <span class="rounded-selector bg-secondary/10 px-2 py-0.5 text-[9px] text-secondary">Another</span>
                    </div>
                </div>
            </div>

            {{-- Form Elements --}}
            <div class="rounded-box border border-base-200/80 bg-base-100 p-5 shadow-sm">
                <h3 class="text-xs font-semibold mb-3">Inputs</h3>
                <div class="space-y-3">
                    <div>
                        <label class="block text-[10px] font-medium text-base-content/70 mb-1">Text Input</label>
                        <input type="text" placeholder="Enter name" class="block w-full rounded-field border border-base-300 bg-base-100 px-3 py-2 text-xs text-base-content placeholder-base-content/40 focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/20 transition-all">
                    </div>
                    <div>
                        <label class="block text-[10px] font-medium text-base-content/70 mb-1">Select</label>
                        <select class="block w-full rounded-field border border-base-300 bg-base-100 px-3 py-2 text-xs text-base-content focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/20 transition-all">
                            <option>Option 1</option>
                            <option>Option 2</option>
                            <option>Option 3</option>
                        </select>
                    </div>
                    <div class="flex items-center gap-2">
                        <input type="checkbox" class="h-3.5 w-3.5 accent-primary">
                        <span class="text-[10px] text-base-content/60">Remember me</span>
                    </div>
                </div>
            </div>

            {{-- Progress + Toggle --}}
            <div class="rounded-box border border-base-200/80 bg-base-100 p-5 shadow-sm">
                <h3 class="text-xs font-semibold mb-3">Progress & Toggles</h3>
                <div class="space-y-3">
                    <div>
                        <div class="flex justify-between text-[10px] text-base-content/60 mb-1"><span>Progress</span><span>75%</span></div>
                        <div class="h-2 rounded-full bg-base-200 overflow-hidden">
                            <div class="h-full w-3/4 rounded-full bg-gradient-to-r from-primary to-secondary transition-all"></div>
                        </div>
                    </div>
                    <div class="flex items-center gap-3">
                        <label class="flex items-center gap-2 cursor-pointer">
                            <div class="relative">
                                <input type="checkbox" checked class="peer sr-only">
                                <div class="h-5 w-9 rounded-full bg-base-300 transition-colors peer-checked:bg-primary"></div>
                                <div class="absolute left-0.5 top-0.5 h-4 w-4 rounded-full bg-white shadow-sm transition-transform peer-checked:translate-x-4"></div>
                            </div>
                            <span class="text-[10px] text-base-content/60">Toggle me</span>
                        </label>
                    </div>
                </div>
            </div>

        </div>

        <div class="mt-8 text-center">
            <a href="/components-demo" class="inline-flex items-center gap-2 rounded-field bg-primary px-6 py-3 text-sm font-medium text-primary-content hover:bg-primary/80 transition-all">
                View Full Component Atlas →
            </a>
        </div>
    </section>

    {{-- CHARTS PREVIEW --}}
    <section class="bg-base-100/50 border-y border-base-200/80">
        <div class="mx-auto max-w-6xl px-4 py-16 sm:px-6 sm:py-20">
            <div class="text-center mb-12">
                <h2 class="text-2xl font-bold sm:text-3xl">📊 Analytics & Charts</h2>
                <p class="mt-2 text-sm text-base-content/50">Chart.js powered graphs — all theme-aware via Blade components</p>
            </div>

            <div class="grid gap-6 sm:grid-cols-2">
                {{-- Mini Line Chart Preview --}}
                <div class="rounded-box border border-base-200/80 bg-base-100 p-5 shadow-sm">
                    <div class="flex items-center justify-between mb-3">
                        <h3 class="text-xs font-semibold">Revenue Trend</h3>
                        <span class="rounded-selector bg-success/10 px-2 py-0.5 text-[9px] font-medium text-success">+12.5%</span>
                    </div>
                    <div class="h-32 flex items-end justify-between gap-1.5">
                        <div class="flex-1 bg-gradient-to-t from-primary/30 to-primary/10 rounded-t" style="height:40%"></div>
                        <div class="flex-1 bg-gradient-to-t from-primary/40 to-primary/20 rounded-t" style="height:55%"></div>
                        <div class="flex-1 bg-gradient-to-t from-primary/50 to-primary/30 rounded-t" style="height:45%"></div>
                        <div class="flex-1 bg-gradient-to-t from-primary/60 to-primary/40 rounded-t" style="height:70%"></div>
                        <div class="flex-1 bg-gradient-to-t from-primary/70 to-primary/50 rounded-t" style="height:85%"></div>
                        <div class="flex-1 bg-gradient-to-t from-primary/80 to-primary/60 rounded-t" style="height:65%"></div>
                        <div class="flex-1 bg-gradient-to-t from-primary/90 to-primary/70 rounded-t" style="height:90%"></div>
                        <div class="flex-1 bg-gradient-to-t from-primary to-primary/80 rounded-t" style="height:75%"></div>
                    </div>
                    <div class="flex justify-between mt-2 text-[9px] text-base-content/40">
                        <span>Jan</span><span>Feb</span><span>Mar</span><span>Apr</span><span>May</span><span>Jun</span><span>Jul</span><span>Aug</span>
                    </div>
                </div>

                {{-- Mini Bar Chart Preview --}}
                <div class="rounded-box border border-base-200/80 bg-base-100 p-5 shadow-sm">
                    <div class="flex items-center justify-between mb-3">
                        <h3 class="text-xs font-semibold">Department Stats</h3>
                        <span class="rounded-selector bg-info/10 px-2 py-0.5 text-[9px] font-medium text-info">Monthly</span>
                    </div>
                    <div class="h-32 flex items-end justify-between gap-2">
                        <div class="flex-1 flex flex-col items-center gap-1"><div class="w-full rounded-t bg-gradient-to-t from-secondary/80 to-secondary/40" style="height:60%"></div></div>
                        <div class="flex-1 flex flex-col items-center gap-1"><div class="w-full rounded-t bg-gradient-to-t from-secondary/80 to-secondary/40" style="height:85%"></div></div>
                        <div class="flex-1 flex flex-col items-center gap-1"><div class="w-full rounded-t bg-gradient-to-t from-secondary/80 to-secondary/40" style="height:45%"></div></div>
                        <div class="flex-1 flex flex-col items-center gap-1"><div class="w-full rounded-t bg-gradient-to-t from-secondary/80 to-secondary/40" style="height:70%"></div></div>
                        <div class="flex-1 flex flex-col items-center gap-1"><div class="w-full rounded-t bg-gradient-to-t from-secondary/80 to-secondary/40" style="height:55%"></div></div>
                    </div>
                    <div class="flex justify-between mt-2 text-[9px] text-base-content/40">
                        <span>Cardio</span><span>Neuro</span><span>Pedia</span><span>Ortho</span><span>Radio</span>
                    </div>
                </div>
            </div>

            <div class="mt-8 text-center">
                <a href="/admin" class="inline-flex items-center gap-2 rounded-field border border-base-300 bg-base-100 px-6 py-3 text-sm font-medium text-base-content/70 hover:bg-base-200 transition-all">
                    📊 View Full Dashboard →
                </a>
            </div>
        </div>
    </section>

    {{-- THEME SWITCHER --}}
    <section class="mx-auto max-w-6xl px-4 py-16 sm:px-6 sm:py-20">
        <div class="text-center mb-12">
            <h2 class="text-2xl font-bold sm:text-3xl">🎨 Theme Switcher</h2>
            <p class="mt-2 text-sm text-base-content/50">200+ themes with dark mode — click to preview</p>
        </div>

        <div class="flex flex-wrap justify-center gap-2">
            <button onclick="var d=document.documentElement;d.className=''+(d.classList.contains('dark')?' dark':'');localStorage.setItem('theme',d.classList.contains('dark')?'dark':'light')" class="rounded-field border border-base-300 bg-base-100 px-4 py-2 text-xs font-medium text-base-content hover:bg-base-200 transition-all">Default</button>
            <button onclick="var d=document.documentElement;d.className='hospital'+(d.classList.contains('dark')?' dark':'');localStorage.setItem('theme',d.classList.contains('dark')?'dark':'light')" class="rounded-field border border-base-300 bg-base-100 px-4 py-2 text-xs font-medium text-base-content hover:bg-base-200 transition-all">🏥 Hospital</button>
            <button onclick="var d=document.documentElement;d.className='midnight'+(d.classList.contains('dark')?' dark':'');localStorage.setItem('theme',d.classList.contains('dark')?'dark':'light')" class="rounded-field border border-base-300 bg-base-100 px-4 py-2 text-xs font-medium text-base-content hover:bg-base-200 transition-all">🌙 Midnight</button>
            <button onclick="var d=document.documentElement;d.className='sepia'+(d.classList.contains('dark')?' dark':'');localStorage.setItem('theme',d.classList.contains('dark')?'dark':'light')" class="rounded-field border border-base-300 bg-base-100 px-4 py-2 text-xs font-medium text-base-content hover:bg-base-200 transition-all">📜 Sepia</button>
            <button onclick="var d=document.documentElement;d.className='tokyo'+(d.classList.contains('dark')?' dark':'');localStorage.setItem('theme',d.classList.contains('dark')?'dark':'light')" class="rounded-field border border-base-300 bg-base-100 px-4 py-2 text-xs font-medium text-base-content hover:bg-base-200 transition-all">🗼 Tokyo</button>
            <button onclick="var d=document.documentElement;d.className='corporate-blue'+(d.classList.contains('dark')?' dark':'');localStorage.setItem('theme',d.classList.contains('dark')?'dark':'light')" class="rounded-field border border-base-300 bg-base-100 px-4 py-2 text-xs font-medium text-base-content hover:bg-base-200 transition-all">💼 Corporate</button>
            <button onclick="var d=document.documentElement;d.className='healthcare-blue'+(d.classList.contains('dark')?' dark':'');localStorage.setItem('theme',d.classList.contains('dark')?'dark':'light')" class="rounded-field border border-base-300 bg-base-100 px-4 py-2 text-xs font-medium text-base-content hover:bg-base-200 transition-all">🏥 Healthcare</button>
            <button onclick="var d=document.documentElement;d.className='tech-indigo'+(d.classList.contains('dark')?' dark':'');localStorage.setItem('theme',d.classList.contains('dark')?'dark':'light')" class="rounded-field border border-base-300 bg-base-100 px-4 py-2 text-xs font-medium text-base-content hover:bg-base-200 transition-all">💻 Tech</button>
            <button onclick="var d=document.documentElement;d.className='forest-pine'+(d.classList.contains('dark')?' dark':'');localStorage.setItem('theme',d.classList.contains('dark')?'dark':'light')" class="rounded-field border border-base-300 bg-base-100 px-4 py-2 text-xs font-medium text-base-content hover:bg-base-200 transition-all">🌲 Forest</button>
            <button onclick="var d=document.documentElement;d.className='luxury-gold'+(d.classList.contains('dark')?' dark':'');localStorage.setItem('theme',d.classList.contains('dark')?'dark':'light')" class="rounded-field border border-base-300 bg-base-100 px-4 py-2 text-xs font-medium text-base-content hover:bg-base-200 transition-all">💎 Luxury</button>
            <button onclick="var d=document.documentElement;d.className='creative-purple'+(d.classList.contains('dark')?' dark':'');localStorage.setItem('theme',d.classList.contains('dark')?'dark':'light')" class="rounded-field border border-base-300 bg-base-100 px-4 py-2 text-xs font-medium text-base-content hover:bg-base-200 transition-all">🎨 Creative</button>
            <button onclick="var d=document.documentElement;d.className='ocean-deep'+(d.classList.contains('dark')?' dark':'');localStorage.setItem('theme',d.classList.contains('dark')?'dark':'light')" class="rounded-field border border-base-300 bg-base-100 px-4 py-2 text-xs font-medium text-base-content hover:bg-base-200 transition-all">🌊 Ocean</button>
            <button onclick="var d=document.documentElement;d.className='education-blue'+(d.classList.contains('dark')?' dark':'');localStorage.setItem('theme',d.classList.contains('dark')?'dark':'light')" class="rounded-field border border-base-300 bg-base-100 px-4 py-2 text-xs font-medium text-base-content hover:bg-base-200 transition-all">📚 Education</button>
            <button onclick="var d=document.documentElement;d.className='sport-red'+(d.classList.contains('dark')?' dark':'');localStorage.setItem('theme',d.classList.contains('dark')?'dark':'light')" class="rounded-field border border-base-300 bg-base-100 px-4 py-2 text-xs font-medium text-base-content hover:bg-base-200 transition-all">⚡ Sports</button>
            <button onclick="var d=document.documentElement;d.className='zen-calm'+(d.classList.contains('dark')?' dark':'');localStorage.setItem('theme',d.classList.contains('dark')?'dark':'light')" class="rounded-field border border-base-300 bg-base-100 px-4 py-2 text-xs font-medium text-base-content hover:bg-base-200 transition-all">🧘 Zen</button>
            <button onclick="var d=document.documentElement;d.className='retail-orange'+(d.classList.contains('dark')?' dark':'');localStorage.setItem('theme',d.classList.contains('dark')?'dark':'light')" class="rounded-field border border-base-300 bg-base-100 px-4 py-2 text-xs font-medium text-base-content hover:bg-base-200 transition-all">🛍 Retail</button>
        </div>
        <p class="mt-4 text-center text-xs text-base-content/40">These buttons modify the <code class="rounded bg-base-200 px-1 py-0.5 text-[10px]">&lt;html&gt;</code> class. Every element on this page adapts instantly. <span class="hidden sm:inline">Try it with dark mode toggle in the header!</span></p>
    </section>

    {{-- QUICK START --}}
    <section class="bg-base-100/50 border-y border-base-200/80">
        <div class="mx-auto max-w-6xl px-4 py-16 sm:px-6 sm:py-20">
            <div class="text-center mb-12">
                <h2 class="text-2xl font-bold sm:text-3xl">🚀 Quick Start</h2>
                <p class="mt-2 text-sm text-base-content/50">Get started in minutes</p>
            </div>

            <div class="grid gap-6 sm:grid-cols-3">
                <div class="rounded-box border border-base-200/80 bg-base-100 p-6 shadow-sm text-center">
                    <span class="flex h-12 w-12 items-center justify-center rounded-full bg-primary/10 text-lg font-bold text-primary mx-auto">1</span>
                    <h3 class="mt-4 text-sm font-semibold">Install</h3>
                    <p class="mt-2 text-xs text-base-content/50">Clone the repo, run <code class="rounded bg-base-200 px-1 py-0.5 text-[10px]">composer install</code> and <code class="rounded bg-base-200 px-1 py-0.5 text-[10px]">npm install</code></p>
                </div>
                <div class="rounded-box border border-base-200/80 bg-base-100 p-6 shadow-sm text-center">
                    <span class="flex h-12 w-12 items-center justify-center rounded-full bg-secondary/10 text-lg font-bold text-secondary mx-auto">2</span>
                    <h3 class="mt-4 text-sm font-semibold">Build</h3>
                    <p class="mt-2 text-xs text-base-content/50">Run <code class="rounded bg-base-200 px-1 py-0.5 text-[10px]">npm run build</code> to compile Vite assets with Tailwind + Alpine + Chart.js</p>
                </div>
                <div class="rounded-box border border-base-200/80 bg-base-100 p-6 shadow-sm text-center">
                    <span class="flex h-12 w-12 items-center justify-center rounded-full bg-accent/10 text-lg font-bold text-accent mx-auto">3</span>
                    <h3 class="mt-4 text-sm font-semibold">Use</h3>
                    <p class="mt-2 text-xs text-base-content/50">Use any of the 34 Blade components in your views: <code class="rounded bg-base-200 px-1 py-0.5 text-[10px]">&lt;x-button&gt;</code></p>
                </div>
            </div>

            <div class="mt-8 flex justify-center gap-3">
                <a href="/docs" class="rounded-field bg-primary px-6 py-3 text-sm font-medium text-primary-content hover:bg-primary/80 transition-all">📖 Read Full Docs</a>
                <a href="/components-demo" class="rounded-field border border-base-300 bg-base-100 px-6 py-3 text-sm font-medium text-base-content/70 hover:bg-base-200 transition-all">🧩 Browse Components</a>
            </div>
        </div>
    </section>

    {{-- FOOTER --}}
    <footer class="border-t border-base-200 bg-base-100">
        <div class="mx-auto max-w-6xl px-4 py-10 sm:px-6">
            <div class="grid gap-8 sm:grid-cols-3">
                <div>
                    <span class="flex h-8 w-8 items-center justify-center rounded-field bg-gradient-to-br from-primary to-secondary text-xs font-bold text-white shadow-sm">L</span>
                    <p class="mt-3 text-xs text-base-content/50">Lis Component System v3.0 — Built with Laravel, Tailwind CSS v4, Alpine.js, and Chart.js.</p>
                </div>
                <div>
                    <h4 class="text-xs font-semibold mb-3">Pages</h4>
                    <div class="space-y-1.5">
                        <a href="/" class="block text-xs text-base-content/50 hover:text-base-content transition-colors">Home</a>
                        <a href="/docs" class="block text-xs text-base-content/50 hover:text-base-content transition-colors">Documentation</a>
                        <a href="/components-demo" class="block text-xs text-base-content/50 hover:text-base-content transition-colors">Component Atlas</a>
                        <a href="/admin" class="block text-xs text-base-content/50 hover:text-base-content transition-colors">Admin Dashboard</a>
                        <a href="/playground" class="block text-xs text-base-content/50 hover:text-base-content transition-colors">Playground</a>
                    </div>
                </div>
                <div>
                    <h4 class="text-xs font-semibold mb-3">Resources</h4>
                    <div class="space-y-1.5">
                        <a href="/tables" class="block text-xs text-base-content/50 hover:text-base-content transition-colors">Tables</a>
                        <a href="/routes-status" class="block text-xs text-base-content/50 hover:text-base-content transition-colors">Route Status</a>
                        <a href="/sitemap" class="block text-xs text-base-content/50 hover:text-base-content transition-colors">Sitemap</a>
                        <span class="block text-xs text-base-content/30">25+ routes · 24/25 tests passing</span>
                    </div>
                </div>
            </div>
            <div class="mt-8 pt-6 border-t border-base-200 text-center text-xs text-base-content/30">
                Built with ❤️ — 200 themes · 34 components · dark mode ready
            </div>
        </div>
    </footer>

    @include('partials.toast')


</body>
</html>
