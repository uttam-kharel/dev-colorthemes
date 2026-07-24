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
    <link rel="preconnect" href="https://fonts.googleapis.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <title>CSS Components — Design System</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        .preview-btn { transition: all 0.2s cubic-bezier(0.34, 1.56, 0.64, 1); }
        .preview-btn:hover { transform: scale(1.05); }
    </style>
</head>
<body class="bg-base-100 text-base-content font-sans">

    {{-- HEADER --}}
    <header class="sticky top-0 z-40 border-b border-base-200 bg-base-100/90 backdrop-blur">
        <div class="mx-auto flex max-w-6xl items-center justify-between px-4 py-3 sm:px-6">
            <div class="flex items-center gap-3">
                <a href="/" class="flex h-8 w-8 items-center justify-center rounded-field bg-primary text-xs font-bold text-primary-content">L</a>
                <span class="text-sm font-semibold">CSS Components</span>
            </div>
            <div class="flex items-center gap-3">
                <a href="/docs" class="text-xs text-base-content/50 hover:text-base-content">Docs</a>
                <span class="text-base-content/20">·</span>
                <button onclick="var d=document.documentElement;d.classList.toggle('dark');localStorage.setItem('theme',d.classList.contains('dark')?'dark':'light')"
                    class="flex h-8 w-8 items-center justify-center rounded-field bg-base-200 text-base-content hover:bg-base-300 transition-colors" aria-label="Toggle dark mode">
                    <svg class="block dark:hidden h-3.5 w-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"/></svg>
                    <svg class="hidden dark:block h-3.5 w-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                </button>
            </div>
        </div>
    </header>

    <div class="mx-auto max-w-6xl px-4 py-8 sm:px-6 sm:py-12">
        <div class="mb-10">
            <span class="inline-flex items-center gap-1.5 rounded-selector bg-primary/10 px-3 py-1 text-xs font-medium text-primary">CSS Classes — No Blade Required</span>
            <h1 class="mt-3 text-3xl font-bold tracking-tight sm:text-4xl">🏗 CSS Component Classes</h1>
            <p class="mt-2 max-w-2xl text-sm text-base-content/60">Build UI components using <strong>only CSS classes</strong> — no Blade components needed. Like DaisyUI, but with 200+ theme support. Each class is a CSS variable reference that adapts to the active theme.</p>
        </div>

        {{-- BUTTONS --}}
        <section class="mb-14 scroll-mt-20">
            <h2 class="text-2xl font-bold mb-1">Buttons</h2>
            <p class="text-sm text-base-content/60 mb-5">Build buttons with raw CSS — no <code class="rounded bg-base-200 px-1 py-0.5 text-[10px]">&lt;x-button&gt;</code> needed</p>

            <div class="rounded-box border border-base-200 bg-base-100 p-6 shadow-sm mb-6">
                <h3 class="text-xs font-semibold mb-4">Variants</h3>
                <div class="flex flex-wrap gap-3">
                    <button class="rounded-field bg-primary px-5 py-2.5 text-sm font-medium text-primary-content hover:bg-primary/80 transition-all preview-btn">Primary</button>
                    <button class="rounded-field bg-secondary px-5 py-2.5 text-sm font-medium text-secondary-content hover:bg-secondary/80 transition-all preview-btn">Secondary</button>
                    <button class="rounded-field bg-accent px-5 py-2.5 text-sm font-medium text-accent-content hover:bg-accent/80 transition-all preview-btn">Accent</button>
                    <button class="rounded-field bg-neutral px-5 py-2.5 text-sm font-medium text-neutral-content hover:bg-neutral/80 transition-all preview-btn">Neutral</button>
                    <button class="rounded-field bg-info px-5 py-2.5 text-sm font-medium text-info-content hover:bg-info/80 transition-all preview-btn">Info</button>
                    <button class="rounded-field bg-success px-5 py-2.5 text-sm font-medium text-success-content hover:bg-success/80 transition-all preview-btn">Success</button>
                    <button class="rounded-field bg-warning px-5 py-2.5 text-sm font-medium text-warning-content hover:bg-warning/80 transition-all preview-btn">Warning</button>
                    <button class="rounded-field bg-error px-5 py-2.5 text-sm font-medium text-error-content hover:bg-error/80 transition-all preview-btn">Error</button>
                    <button class="rounded-field border border-base-300 bg-base-100 px-5 py-2.5 text-sm font-medium text-base-content hover:bg-base-200 transition-all preview-btn">Outline</button>
                    <button class="rounded-field bg-primary/10 px-5 py-2.5 text-sm font-medium text-primary hover:bg-primary/20 transition-all preview-btn">Ghost</button>
                    <button disabled class="rounded-field bg-base-300 px-5 py-2.5 text-sm font-medium text-base-content/40 cursor-not-allowed">Disabled</button>
                </div>
                <pre class="mt-4 overflow-x-auto rounded-lg bg-base-200/50 p-3 text-[10px] leading-relaxed text-base-content/70">&lt;button class=&quot;rounded-field bg-primary px-5 py-2.5 text-sm font-medium text-primary-content hover:bg-primary/80&quot;&gt;Primary&lt;/button&gt;
&lt;button class=&quot;rounded-field border border-base-300 bg-base-100 px-5 py-2.5 text-sm font-medium text-base-content hover:bg-base-200&quot;&gt;Outline&lt;/button&gt;
&lt;button disabled class=&quot;rounded-field bg-base-300 px-5 py-2.5 text-sm font-medium text-base-content/40 cursor-not-allowed&quot;&gt;Disabled&lt;/button&gt;</pre>
            </div>

            <div class="rounded-box border border-base-200 bg-base-100 p-6 shadow-sm mb-6">
                <h3 class="text-xs font-semibold mb-4">Sizes</h3>
                <div class="flex flex-wrap items-end gap-3">
                    <button class="rounded-field bg-primary text-primary-content hover:bg-primary/80 transition-all px-2.5 py-1 text-[9px] font-medium">XS</button>
                    <button class="rounded-field bg-primary text-primary-content hover:bg-primary/80 transition-all px-3 py-1.5 text-[10px] font-medium">SM</button>
                    <button class="rounded-field bg-primary text-primary-content hover:bg-primary/80 transition-all px-5 py-2.5 text-sm font-medium">MD</button>
                    <button class="rounded-field bg-primary text-primary-content hover:bg-primary/80 transition-all px-6 py-3 text-base font-medium">LG</button>
                    <button class="rounded-field bg-primary text-primary-content hover:bg-primary/80 transition-all px-8 py-4 text-lg font-medium">XL</button>
                </div>
            </div>
        </section>

        {{-- CARDS --}}
        <section class="mb-14 scroll-mt-20">
            <h2 class="text-2xl font-bold mb-1">Cards</h2>
            <p class="text-sm text-base-content/60 mb-5">Build cards with CSS classes — the <code class="rounded bg-base-200 px-1 py-0.5 text-[10px]">shadow-card</code>, <code class="rounded bg-base-200 px-1 py-0.5 text-[10px]">p-card</code>, and <code class="rounded bg-base-200 px-1 py-0.5 text-[10px]">rounded-box</code> tokens</p>
            <div class="grid gap-6 sm:grid-cols-3 mb-6">
                <div class="rounded-box border border-base-200 bg-base-100 p-card shadow-card">
                    <div class="flex h-10 w-10 items-center justify-center rounded-field bg-primary/10 text-base">🎨</div>
                    <h3 class="mt-3 text-sm font-semibold text-base-content">Card Title</h3>
                    <p class="mt-1 text-xs text-base-content/60">Card description with token-based spacing.</p>
                    <div class="mt-3 flex gap-2">
                        <span class="rounded-selector bg-primary/10 px-2 py-0.5 text-[9px] text-primary">Tag</span>
                        <span class="rounded-selector bg-secondary/10 px-2 py-0.5 text-[9px] text-secondary">Another</span>
                    </div>
                </div>
                <div class="rounded-box border border-base-200 bg-base-100 p-card shadow-card">
                    <div class="h-28 rounded-field bg-gradient-to-br from-primary/20 to-secondary/20 flex items-center justify-center text-2xl">🖼️</div>
                    <h3 class="mt-3 text-sm font-semibold text-base-content">With Image</h3>
                    <p class="mt-1 text-xs text-base-content/60">Card with a hero image area using gradients.</p>
                    <div class="mt-3 flex gap-2">
                        <button class="rounded-field bg-primary px-3 py-1.5 text-[10px] font-medium text-primary-content hover:bg-primary/80 transition-all">Action</button>
                    </div>
                </div>
                <div class="rounded-box border border-base-200 bg-base-100 p-card shadow-card">
                    <div class="flex items-center gap-3">
                        <div class="flex h-10 w-10 items-center justify-center rounded-full bg-success/10 text-base">✓</div>
                        <div><h3 class="text-sm font-semibold text-base-content">Success Card</h3><p class="text-[10px] text-base-content/50">Compact card layout</p></div>
                    </div>
                    <p class="mt-3 text-xs text-base-content/60 border-t border-base-200 pt-3">Content with a different layout using the same classes.</p>
                </div>
            </div>
            <pre class="overflow-x-auto rounded-lg bg-base-200/50 p-3 text-[10px] leading-relaxed text-base-content/70">&lt;div class=&quot;rounded-box border border-base-200 bg-base-100 p-card shadow-card&quot;&gt;
    &lt;div class=&quot;flex h-10 w-10 items-center justify-center rounded-field bg-primary/10&quot;&gt;🎨&lt;/div&gt;
    &lt;h3 class=&quot;mt-3 text-sm font-semibold text-base-content&quot;&gt;Card Title&lt;/h3&gt;
    &lt;p class=&quot;mt-1 text-xs text-base-content/60&quot;&gt;Description...&lt;/p&gt;
    &lt;span class=&quot;rounded-selector bg-primary/10 px-2 py-0.5 text-[9px] text-primary&quot;&gt;Tag&lt;/span&gt;
&lt;/div&gt;</pre>
        </section>

        {{-- ALERTS --}}
        <section class="mb-14 scroll-mt-20">
            <h2 class="text-2xl font-bold mb-1">Alerts</h2>
            <p class="text-sm text-base-content/60 mb-5">Build alerts with CSS classes — use <code class="rounded bg-base-200 px-1 py-0.5 text-[10px]">bg-*/10</code> for background, <code class="rounded bg-base-200 px-1 py-0.5 text-[10px]">text-*</code> for color, <code class="rounded bg-base-200 px-1 py-0.5 text-[10px]">border-*/20</code> for border</p>
            <div class="space-y-3 mb-6">
                <div class="rounded-box border border-info/20 bg-info/10 px-4 py-3 text-xs text-info"><span class="font-semibold">ℹ</span> Your appointment is confirmed for tomorrow at 10:00 AM.</div>
                <div class="rounded-box border border-success/20 bg-success/10 px-4 py-3 text-xs text-success"><span class="font-semibold">✓</span> Payment received successfully. Thank you!</div>
                <div class="rounded-box border border-warning/20 bg-warning/10 px-4 py-3 text-xs text-warning"><span class="font-semibold">⚠</span> Your prescription will expire in 7 days.</div>
                <div class="rounded-box border border-error/20 bg-error/10 px-4 py-3 text-xs text-error"><span class="font-semibold">✕</span> Unable to process your request. Please try again.</div>
            </div>
            <pre class="overflow-x-auto rounded-lg bg-base-200/50 p-3 text-[10px] leading-relaxed text-base-content/70">&lt;div class=&quot;rounded-box border border-info/20 bg-info/10 px-4 py-3 text-xs text-info&quot;&gt;
    &lt;span class=&quot;font-semibold&quot;&gt;ℹ&lt;/span&gt; Info message here.
&lt;/div&gt;</pre>
        </section>

        {{-- BADGES --}}
        <section class="mb-14 scroll-mt-20">
            <h2 class="text-2xl font-bold mb-1">Badges / Pills</h2>
            <p class="text-sm text-base-content/60 mb-5">Build badges with <code class="rounded bg-base-200 px-1 py-0.5 text-[10px]">rounded-selector</code> + <code class="rounded bg-base-200 px-1 py-0.5 text-[10px]">bg-*/10</code> + <code class="rounded bg-base-200 px-1 py-0.5 text-[10px]">text-*</code></p>
            <div class="flex flex-wrap gap-2 mb-6">
                <span class="rounded-selector bg-primary/10 px-2.5 py-1 text-[10px] font-medium text-primary">Primary</span>
                <span class="rounded-selector bg-secondary/10 px-2.5 py-1 text-[10px] font-medium text-secondary">Secondary</span>
                <span class="rounded-selector bg-accent/10 px-2.5 py-1 text-[10px] font-medium text-accent">Accent</span>
                <span class="rounded-selector bg-neutral/10 px-2.5 py-1 text-[10px] font-medium text-neutral">Neutral</span>
                <span class="rounded-selector bg-info/10 px-2.5 py-1 text-[10px] font-medium text-info">Info</span>
                <span class="rounded-selector bg-success/10 px-2.5 py-1 text-[10px] font-medium text-success">Active</span>
                <span class="rounded-selector bg-warning/10 px-2.5 py-1 text-[10px] font-medium text-warning">Pending</span>
                <span class="rounded-selector bg-error/10 px-2.5 py-1 text-[10px] font-medium text-error">Error</span>
                <span class="rounded-selector bg-primary px-2.5 py-1 text-[10px] font-medium text-primary-content">Solid</span>
                <span class="rounded-selector border border-success text-success px-2.5 py-1 text-[10px] font-medium">Outline</span>
            </div>
        </section>

        {{-- INPUTS --}}
        <section class="mb-14 scroll-mt-20">
            <h2 class="text-2xl font-bold mb-1">Form Elements</h2>
            <p class="text-sm text-base-content/60 mb-5">Build form elements with CSS classes — <code class="rounded bg-base-200 px-1 py-0.5 text-[10px]">rounded-field</code> + <code class="rounded bg-base-200 px-1 py-0.5 text-[10px]">border-base-300</code> + <code class="rounded bg-base-200 px-1 py-0.5 text-[10px]">focus:ring-primary/20</code></p>
            <div class="grid gap-6 sm:grid-cols-2 mb-6">
                <div>
                    <label class="block text-[10px] font-medium text-base-content/70 mb-1.5">Text Input</label>
                    <input type="text" placeholder="Enter your name" class="block w-full rounded-field border border-base-300 bg-base-100 px-3 py-2.5 text-xs text-base-content placeholder-base-content/40 focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/20 transition-all">
                </div>
                <div>
                    <label class="block text-[10px] font-medium text-base-content/70 mb-1.5">Select</label>
                    <select class="block w-full rounded-field border border-base-300 bg-base-100 px-3 py-2.5 text-xs text-base-content focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/20 transition-all">
                        <option>Cardiology</option>
                        <option>Neurology</option>
                        <option>Pediatrics</option>
                    </select>
                </div>
                <div>
                    <label class="block text-[10px] font-medium text-base-content/70 mb-1.5">Textarea</label>
                    <textarea rows="3" placeholder="Your message..." class="block w-full rounded-field border border-base-300 bg-base-100 px-3 py-2.5 text-xs text-base-content placeholder-base-content/40 focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/20 transition-all"></textarea>
                </div>
                <div class="space-y-3">
                    <label class="flex items-center gap-2 cursor-pointer"><input type="checkbox" class="h-4 w-4 accent-primary"><span class="text-xs text-base-content/70">Remember me</span></label>
                    <label class="flex items-center gap-2 cursor-pointer"><input type="radio" name="r" class="h-4 w-4 accent-primary"><span class="text-xs text-base-content/70">Option A</span></label>
                    <label class="flex items-center gap-2 cursor-pointer"><input type="radio" name="r" class="h-4 w-4 accent-primary"><span class="text-xs text-base-content/70">Option B</span></label>
                </div>
            </div>
        </section>

        {{-- MENU --}}
        <section class="mb-14 scroll-mt-20">
            <h2 class="text-2xl font-bold mb-1">Menu / Navigation</h2>
            <p class="text-sm text-base-content/60 mb-5">Build menus with <code class="rounded bg-base-200 px-1 py-0.5 text-[10px]">rounded-field</code> + <code class="rounded bg-base-200 px-1 py-0.5 text-[10px]">hover:bg-base-200</code></p>
            <div class="grid gap-6 sm:grid-cols-2 mb-6">
                <div class="rounded-box border border-base-200 bg-base-100 p-2 shadow-sm">
                    <div class="space-y-0.5">
                        <a href="#" class="flex items-center gap-3 rounded-field px-3 py-2 text-xs text-base-content/60 hover:bg-base-200 hover:text-base-content transition-colors">📊 Dashboard</a>
                        <a href="#" class="flex items-center gap-3 rounded-field px-3 py-2 text-xs bg-primary/10 text-primary font-medium">📁 Projects</a>
                        <a href="#" class="flex items-center gap-3 rounded-field px-3 py-2 text-xs text-base-content/60 hover:bg-base-200 hover:text-base-content transition-colors">👥 Team</a>
                        <a href="#" class="flex items-center gap-3 rounded-field px-3 py-2 text-xs text-base-content/60 hover:bg-base-200 hover:text-base-content transition-colors">⚙️ Settings</a>
                    </div>
                </div>
                <div>
                    <pre class="overflow-x-auto rounded-lg bg-base-200/50 p-3 text-[10px] leading-relaxed text-base-content/70 h-full">&lt;a href=&quot;#&quot; class=&quot;flex items-center gap-3 rounded-field px-3 py-2 text-xs hover:bg-base-200 transition-colors&quot;&gt;📊 Dashboard&lt;/a&gt;
&lt;a href=&quot;#&quot; class=&quot;flex items-center gap-3 rounded-field px-3 py-2 text-xs bg-primary/10 text-primary font-medium&quot;&gt;📁 Projects&lt;/a&gt;
&lt;a href=&quot;#&quot; class=&quot;flex items-center gap-3 rounded-field px-3 py-2 text-xs text-base-content/60 hover:bg-base-200&quot;&gt;👥 Team&lt;/a&gt;</pre>
                </div>
            </div>
        </section>

        {{-- TOGGLE --}}
        <section class="mb-14 scroll-mt-20">
            <h2 class="text-2xl font-bold mb-1">Toggle Switch</h2>
            <p class="text-sm text-base-content/60 mb-5">Pure CSS toggle using Tailwind's <code class="rounded bg-base-200 px-1 py-0.5 text-[10px]">peer</code></p>
            <div class="flex flex-wrap gap-4 mb-6">
                <label class="flex items-center gap-3 cursor-pointer">
                    <div class="relative">
                        <input type="checkbox" class="peer sr-only" checked>
                        <div class="h-6 w-10 rounded-full bg-base-300 transition-colors peer-checked:bg-primary"></div>
                        <div class="absolute left-0.5 top-0.5 h-5 w-5 rounded-full bg-white shadow-sm transition-transform peer-checked:translate-x-4"></div>
                    </div>
                    <span class="text-xs text-base-content/70">Wi-Fi</span>
                </label>
                <label class="flex items-center gap-3 cursor-pointer">
                    <div class="relative">
                        <input type="checkbox" class="peer sr-only">
                        <div class="h-6 w-10 rounded-full bg-base-300 transition-colors peer-checked:bg-secondary"></div>
                        <div class="absolute left-0.5 top-0.5 h-5 w-5 rounded-full bg-white shadow-sm transition-transform peer-checked:translate-x-4"></div>
                    </div>
                    <span class="text-xs text-base-content/70">Bluetooth</span>
                </label>
            </div>
        </section>

        {{-- PROGRESS --}}
        <section class="mb-14 scroll-mt-20">
            <h2 class="text-2xl font-bold mb-1">Progress Bar</h2>
            <p class="text-sm text-base-content/60 mb-5">Pure CSS progress bar</p>
            <div class="space-y-3 mb-6">
                <div>
                    <div class="flex justify-between text-[10px] text-base-content/60 mb-1"><span>Progress</span><span>75%</span></div>
                    <div class="h-2.5 rounded-full bg-base-200 overflow-hidden">
                        <div class="h-full w-3/4 rounded-full bg-gradient-to-r from-primary to-secondary transition-all"></div>
                    </div>
                </div>
                <div>
                    <div class="flex justify-between text-[10px] text-base-content/60 mb-1"><span>Uploading</span><span>45%</span></div>
                    <div class="h-2 rounded-full bg-base-200 overflow-hidden">
                        <div class="h-full w-[45%] rounded-full bg-success transition-all"></div>
                    </div>
                </div>
                <div>
                    <div class="h-1.5 rounded-full bg-base-200 overflow-hidden">
                        <div class="h-full w-full rounded-full bg-info animate-pulse"></div>
                    </div>
                    <p class="text-[9px] text-base-content/40 mt-0.5">Indeterminate (no percentage)</p>
                </div>
            </div>
        </section>

        {{-- KEYBOARD --}}
        <section class="mb-14 scroll-mt-20">
            <h2 class="text-2xl font-bold mb-1">Keyboard Shortcuts</h2>
            <p class="text-sm text-base-content/60 mb-5">Build kbd elements with pure CSS</p>
            <div class="flex flex-wrap gap-2 mb-6">
                <kbd class="rounded-field bg-base-200 border border-base-300 px-1.5 py-0.5 text-[10px] font-mono font-medium text-base-content shadow-sm">Ctrl</kbd>
                <span class="text-xs text-base-content/30">+</span>
                <kbd class="rounded-field bg-base-200 border border-base-300 px-1.5 py-0.5 text-[10px] font-mono font-medium text-base-content shadow-sm">C</kbd>
                <span class="mx-2 text-xs text-base-content/30 text-base-content/30">or</span>
                <kbd class="rounded-field bg-base-200 border border-base-300 px-1.5 py-0.5 text-[10px] font-mono font-medium text-base-content shadow-sm">⌘</kbd>
                <span class="text-xs text-base-content/30">+</span>
                <kbd class="rounded-field bg-base-200 border border-base-300 px-1.5 py-0.5 text-[10px] font-mono font-medium text-base-content shadow-sm">K</kbd>
            </div>
        </section>

        {{-- DIVIDER --}}
        <section class="mb-14 scroll-mt-20">
            <h2 class="text-2xl font-bold mb-1">Dividers</h2>
            <div class="space-y-4 mb-6">
                <div class="flex items-center gap-3"><div class="flex-1 border-t border-base-200"></div><span class="text-xs text-base-content/30">OR</span><div class="flex-1 border-t border-base-200"></div></div>
                <div class="flex items-center gap-3"><div class="flex-1 border-t border-base-200"></div></div>
            </div>
        </section>

        {{-- TOAST / NOTIFICATION --}}
        <section class="mb-14 scroll-mt-20">
            <h2 class="text-2xl font-bold mb-1">Toast / Notification</h2>
            <p class="text-sm text-base-content/60 mb-5">Build toasts with <code class="rounded bg-base-200 px-1 py-0.5 text-[10px]">shadow-dropdown</code> and <code class="rounded bg-base-200 px-1 py-0.5 text-[10px]">rounded-box</code></p>
            <div class="space-y-2 mb-6 max-w-sm">
                <div class="rounded-box border border-base-200 bg-base-100 px-4 py-3 shadow-dropdown flex items-center gap-3">
                    <span class="flex h-8 w-8 items-center justify-center rounded-full bg-success/10 text-xs">✓</span>
                    <div class="flex-1"><p class="text-xs font-medium text-base-content">Saved successfully</p><p class="text-[10px] text-base-content/50">Your changes have been saved</p></div>
                    <button class="text-base-content/30 hover:text-base-content transition-colors text-xs">✕</button>
                </div>
                <div class="rounded-box border border-base-200 bg-base-100 px-4 py-3 shadow-dropdown flex items-center gap-3">
                    <span class="flex h-8 w-8 items-center justify-center rounded-full bg-error/10 text-xs">✕</span>
                    <div class="flex-1"><p class="text-xs font-medium text-base-content">Error</p><p class="text-[10px] text-base-content/50">Something went wrong</p></div>
                    <button class="text-base-content/30 hover:text-base-content transition-colors text-xs">✕</button>
                </div>
            </div>
        </section>

        {{-- AVATAR --}}
        <section class="mb-14 scroll-mt-20">
            <h2 class="text-2xl font-bold mb-1">Avatars</h2>
            <p class="text-sm text-base-content/60 mb-5">Build avatars with <code class="rounded bg-base-200 px-1 py-0.5 text-[10px]">rounded-full</code> + <code class="rounded bg-base-200 px-1 py-0.5 text-[10px]">bg-primary/20</code></p>
            <div class="flex flex-wrap items-center gap-3 mb-6">
                <div class="flex h-6 w-6 items-center justify-center rounded-full bg-primary/20 text-[8px] font-bold text-primary">JD</div>
                <div class="flex h-8 w-8 items-center justify-center rounded-full bg-secondary/20 text-[9px] font-bold text-secondary">AB</div>
                <div class="flex h-10 w-10 items-center justify-center rounded-full bg-accent/20 text-[10px] font-bold text-accent">CD</div>
                <div class="flex h-12 w-12 items-center justify-center rounded-full bg-primary/10 text-xs font-bold text-primary relative">
                    EF
                    <span class="absolute bottom-0 right-0 h-3 w-3 rounded-full bg-success border-2 border-base-100"></span>
                </div>
                <div class="flex h-14 w-14 items-center justify-center rounded-full bg-gradient-to-br from-primary to-secondary text-sm font-bold text-white shadow-md">LM</div>
            </div>
        </section>

        {{-- BREADCRUMB --}}
        <section class="mb-14 scroll-mt-20">
            <h2 class="text-2xl font-bold mb-1">Breadcrumbs</h2>
            <div class="flex items-center gap-1.5 text-xs text-base-content/50 mb-6">
                <a href="#" class="hover:text-base-content transition-colors">Home</a>
                <span class="text-base-content/20">/</span>
                <a href="#" class="hover:text-base-content transition-colors">Category</a>
                <span class="text-base-content/20">/</span>
                <span class="text-base-content">Current Page</span>
            </div>
        </section>

        {{-- TOOLTIP --}}
        <section class="mb-14 scroll-mt-20">
            <h2 class="text-2xl font-bold mb-1">Tooltips</h2>
            <p class="text-sm text-base-content/60 mb-5">Simple tooltip using <code class="rounded bg-base-200 px-1 py-0.5 text-[10px]">group</code> and <code class="rounded bg-base-200 px-1 py-0.5 text-[10px]">group-hover</code></p>
            <div class="flex flex-wrap gap-4 mb-6">
                <div class="group relative">
                    <button class="rounded-field bg-primary px-4 py-2 text-xs font-medium text-primary-content">Hover me</button>
                    <div class="absolute bottom-full left-1/2 -translate-x-1/2 mb-2 px-2 py-1 rounded-field bg-base-content text-base-100 text-[9px] whitespace-nowrap opacity-0 group-hover:opacity-100 transition-opacity pointer-events-none">Tooltip text</div>
                </div>
                <div class="group relative">
                    <button class="rounded-field bg-error px-4 py-2 text-xs font-medium text-error-content">Danger</button>
                    <div class="absolute bottom-full left-1/2 -translate-x-1/2 mb-2 px-2 py-1 rounded-field bg-error text-error-content text-[9px] whitespace-nowrap opacity-0 group-hover:opacity-100 transition-opacity pointer-events-none">Error tooltip</div>
                </div>
            </div>
        </section>

        {{-- STATS --}}
        <section class="mb-14 scroll-mt-20">
            <h2 class="text-2xl font-bold mb-1">Stats / Data Display</h2>
            <div class="grid gap-4 sm:grid-cols-4 mb-6">
                <div class="rounded-box border border-base-200 bg-base-100 p-4 text-center shadow-sm"><p class="text-2xl font-bold text-primary">2,847</p><p class="text-[10px] text-base-content/50">Total Patients</p></div>
                <div class="rounded-box border border-base-200 bg-base-100 p-4 text-center shadow-sm"><p class="text-2xl font-bold text-success">$48K</p><p class="text-[10px] text-base-content/50">Revenue</p><span class="text-[9px] text-success">↑ 12%</span></div>
                <div class="rounded-box border border-base-200 bg-base-100 p-4 text-center shadow-sm"><p class="text-2xl font-bold text-warning">156</p><p class="text-[10px] text-base-content/50">Appointments</p></div>
                <div class="rounded-box border border-base-200 bg-base-100 p-4 text-center shadow-sm"><p class="text-2xl font-bold text-error">23</p><p class="text-[10px] text-base-content/50">Cancellations</p><span class="text-[9px] text-error">↑ 3%</span></div>
            </div>
        </section>

        {{-- PAGINATION --}}
        <section class="mb-14 scroll-mt-20">
            <h2 class="text-2xl font-bold mb-1">Pagination</h2>
            <div class="flex items-center gap-1 mb-6">
                <button class="rounded-field border border-base-300 bg-base-100 px-2.5 py-1.5 text-xs text-base-content/50 hover:bg-base-200 transition-colors">«</button>
                <button class="rounded-field bg-primary px-2.5 py-1.5 text-xs font-medium text-primary-content">1</button>
                <button class="rounded-field border border-base-300 bg-base-100 px-2.5 py-1.5 text-xs text-base-content/70 hover:bg-base-200 transition-colors">2</button>
                <button class="rounded-field border border-base-300 bg-base-100 px-2.5 py-1.5 text-xs text-base-content/70 hover:bg-base-200 transition-colors">3</button>
                <span class="px-1 text-xs text-base-content/30">...</span>
                <button class="rounded-field border border-base-300 bg-base-100 px-2.5 py-1.5 text-xs text-base-content/70 hover:bg-base-200 transition-colors">20</button>
                <button class="rounded-field border border-base-300 bg-base-100 px-2.5 py-1.5 text-xs text-base-content/50 hover:bg-base-200 transition-colors">»</button>
            </div>
        </section>

        {{-- LOADING --}}
        <section class="mb-14 scroll-mt-20">
            <h2 class="text-2xl font-bold mb-1">Loading States</h2>
            <div class="flex flex-wrap items-center gap-4 mb-6">
                <svg class="animate-spin h-5 w-5 text-primary" viewBox="0 0 24 24" fill="none"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"/></svg>
                <span class="flex gap-1"><span class="h-2 w-2 rounded-full bg-primary animate-bounce" style="animation-delay:0s"></span><span class="h-2 w-2 rounded-full bg-primary animate-bounce" style="animation-delay:0.1s"></span><span class="h-2 w-2 rounded-full bg-primary animate-bounce" style="animation-delay:0.2s"></span></span>
                <span class="inline-flex"><span class="animate-ping h-4 w-4 rounded-full bg-primary opacity-75"></span></span>
                <span class="text-xs text-base-content/50">Loading with <code class="rounded bg-base-200 px-1 py-0.5 text-[9px]">animate-spin</code>, <code class="rounded bg-base-200 px-1 py-0.5 text-[9px]">animate-bounce</code>, <code class="rounded bg-base-200 px-1 py-0.5 text-[9px]">animate-ping</code></span>
            </div>
        </section>

        <div class="rounded-box border border-accent/20 bg-accent/5 p-5 text-xs text-accent mb-10">
            💡 <strong>Key insight:</strong> Every CSS class shown on this page is a theme token. Switch the <code class="rounded bg-accent/10 px-1 py-0.5 text-[10px]">&lt;html&gt;</code> class to <code class="rounded bg-accent/10 px-1 py-0.5 text-[10px]">hospital</code>, <code class="rounded bg-accent/10 px-1 py-0.5 text-[10px]">midnight</code>, <code class="rounded bg-accent/10 px-1 py-0.5 text-[10px]">corporate-blue</code> etc. and ALL colors adapt instantly. You don't need Blade components — just CSS classes and the theme system.
        </div>

        <footer class="border-t border-base-200 pt-8 text-center text-xs text-base-content/30">
            <p>CSS Component Classes · 200 themes · All utility classes from design tokens · <a href="/docs" class="text-primary hover:underline">Back to Docs →</a></p>
        </footer>
    </div>
</body>
</html>
