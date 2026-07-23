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
    <title>Changelog — Lis Design System</title>
    @vite(['resources/css/app.css','resources/js/app.js'])
</head>
<body class="bg-base-100 text-base-content font-sans antialiased">
    <header class="sticky top-0 z-40 border-b border-base-200 bg-base-100/90 backdrop-blur">
        <div class="mx-auto flex max-w-4xl items-center justify-between px-4 py-3 sm:px-6">
            <div class="flex items-center gap-3">
                <a href="/" class="flex h-8 w-8 items-center justify-center rounded-field bg-primary text-xs font-bold text-primary-content">L</a>
                <span class="text-sm font-semibold">Changelog</span>
            </div>
            <div class="flex items-center gap-2">
                <a href="/blog" class="rounded-field px-3 py-1.5 text-xs text-base-content/50 transition-colors hover:bg-base-200 hover:text-base-content">Blog</a>
                <a href="/docs" class="rounded-field px-3 py-1.5 text-xs text-base-content/50 transition-colors hover:bg-base-200 hover:text-base-content">Docs</a>
                <button onclick="var d=document.documentElement;d.classList.toggle('dark');localStorage.setItem('theme-class',d.className);" class="rounded-field px-2 py-1 text-xs transition-colors hover:bg-base-200">🌙</button>
            </div>
        </div>
    </header>

    <main class="mx-auto max-w-4xl px-4 py-12 sm:px-6 sm:py-16">
        <div class="text-center">
            <span class="inline-flex items-center gap-1.5 rounded-selector bg-primary/10 px-3 py-1 text-xs font-medium text-primary">Changelog</span>
            <h1 class="mt-4 text-3xl font-bold tracking-tight sm:text-4xl">📋 Release <span class="text-primary">History</span></h1>
            <p class="mx-auto mt-3 max-w-lg text-sm text-base-content/60">Track all updates, improvements, and fixes for the Lis Design System.</p>
            <div class="mt-4 flex items-center justify-center gap-3 text-xs">
                <span class="rounded-selector bg-success/10 px-2 py-0.5 text-success">Latest: v2.4.0</span>
                <span class="text-base-content/30">|</span>
                <span class="text-base-content/50"><span class="font-medium">Total releases:</span> 24</span>
            </div>
        </div>

        <div class="mt-12">
            {{-- v2.4.0 --}}
            <div class="relative pl-8 pb-10 border-l-2 border-primary">
                <div class="absolute -left-[1.15rem] flex h-6 w-6 items-center justify-center rounded-full bg-primary text-[8px] font-bold text-primary-content">★</div>
                <span class="rounded-selector bg-primary/10 px-2.5 py-0.5 text-[10px] font-medium text-primary">Latest Release</span>
                <h2 class="mt-2 text-lg font-bold">v2.4.0 — Component Library</h2>
                <p class="text-xs text-base-content/50">December 12, 2025</p>
                <div class="mt-3 space-y-2 text-sm text-base-content/70">
                    <p class="flex items-center gap-2"><span class="text-success">✨</span> Added comprehensive <a href="/components" class="text-primary hover:underline">Component Library</a> page with 20+ components</p>
                    <p class="flex items-center gap-2"><span class="text-success">✨</span> New components: Modals, Tabs, Accordion, Tooltips, Progress Bars, Stat Cards, Timeline, Skeleton, Stepper, File Upload</p>
                    <p class="flex items-center gap-2"><span class="text-accent">🎨</span> Added <a href="/colors" class="text-primary hover:underline">Color Explorer</a> page with live swatches, contrast checking, and gradients</p>
                    <p class="flex items-center gap-2"><span class="text-info">📄</span> New pages: Pricing, FAQ, Blog, Profile, Changelog, Gallery, Admin Dashboard</p>
                    <p class="flex items-center gap-2"><span class="text-success">✨</span> Updated Data Tables with bulk actions, random theme selector, and responsive card view</p>
                </div>
            </div>

            {{-- v2.3.0 --}}
            <div class="relative pl-8 pb-10 border-l-2 border-base-300">
                <div class="absolute -left-[1.05rem] flex h-5 w-5 items-center justify-center rounded-full bg-secondary text-[7px] font-bold text-secondary-content">↑</div>
                <h2 class="text-lg font-bold">v2.3.0 — Data Tables</h2>
                <p class="text-xs text-base-content/50">December 8, 2025</p>
                <div class="mt-3 space-y-2 text-sm text-base-content/70">
                    <p class="flex items-center gap-2"><span class="text-success">✨</span> New Interactive Data Tables page with 48 sample rows</p>
                    <p class="flex items-center gap-2"><span class="text-success">✨</span> Sortable columns, search & filter, row action dropdowns, bulk selection</p>
                    <p class="flex items-center gap-2"><span class="text-success">✨</span> Responsive card view for mobile, pagination with per-page selector</p>
                    <p class="flex items-center gap-2"><span class="text-accent">🎨</span> Striped and bordered table variants</p>
                </div>
            </div>

            {{-- v2.2.0 --}}
            <div class="relative pl-8 pb-10 border-l-2 border-base-300">
                <div class="absolute -left-[1.05rem] flex h-5 w-5 items-center justify-center rounded-full bg-accent text-[7px] font-bold text-accent-content">↑</div>
                <h2 class="text-lg font-bold">v2.2.0 — Theme Playground</h2>
                <p class="text-xs text-base-content/50">December 5, 2025</p>
                <div class="mt-3 space-y-2 text-sm text-base-content/70">
                    <p class="flex items-center gap-2"><span class="text-success">✨</span> New <a href="/playground" class="text-primary hover:underline">Theme Playground</a> with 200+ theme browser</p>
                    <p class="flex items-center gap-2"><span class="text-success">✨</span> Live Variable Inspector showing real-time CSS custom property values</p>
                    <p class="flex items-center gap-2"><span class="text-success">✨</span> Component Search, responsive preview modes, and theme export</p>
                    <p class="flex items-center gap-2"><span class="text-accent">🎨</span> Added 94 curated pro themes and 23 Webflow-inspired picks</p>
                </div>
            </div>

            {{-- v2.1.0 --}}
            <div class="relative pl-8 pb-10 border-l-2 border-base-300">
                <div class="absolute -left-[1.05rem] flex h-5 w-5 items-center justify-center rounded-full bg-info text-[7px] font-bold text-info-content">↑</div>
                <h2 class="text-lg font-bold">v2.1.0 — Theme Builder</h2>
                <p class="text-xs text-base-content/50">December 1, 2025</p>
                <div class="mt-3 space-y-2 text-sm text-base-content/70">
                    <p class="flex items-center gap-2"><span class="text-success">✨</span> New <a href="/builder" class="text-primary hover:underline">Theme Builder</a> with OKLCH color sliders</p>
                    <p class="flex items-center gap-2"><span class="text-success">✨</span> Live preview on real UI components, CSS export, and copy-to-clipboard</p>
                    <p class="flex items-center gap-2"><span class="text-accent">🎨</span> 8 semantic color controls with Lightness, Chroma, and Hue sliders</p>
                </div>
            </div>

            {{-- v2.0.0 --}}
            <div class="relative pl-8 pb-10 border-l-2 border-base-300">
                <div class="absolute -left-[1.05rem] flex h-5 w-5 items-center justify-center rounded-full bg-warning text-[7px] font-bold text-warning-content">★</div>
                <h2 class="text-lg font-bold">v2.0.0 — Theme System Overhaul</h2>
                <p class="text-xs text-base-content/50">November 25, 2025</p>
                <div class="mt-3 space-y-2 text-sm text-base-content/70">
                    <p class="flex items-center gap-2"><span class="text-accent">🎨</span> Major redesign of theme system with OKLCH color space</p>
                    <p class="flex items-center gap-2"><span class="text-success">✨</span> 100 generated spectrum themes, 5 hand-crafted themes</p>
                    <p class="flex items-center gap-2"><span class="text-info">📄</span> Comprehensive documentation with architecture, tokens, and usage guides</p>
                    <p class="flex items-center gap-2"><span class="text-warning">⚠</span> Breaking change: migrated from HSL to OKLCH color model</p>
                </div>
            </div>

            {{-- v1.0.0 --}}
            <div class="relative pl-8">
                <div class="absolute -left-[1.05rem] flex h-5 w-5 items-center justify-center rounded-full bg-success text-[7px] font-bold text-success-content">✓</div>
                <h2 class="text-lg font-bold">v1.0.0 — Initial Release</h2>
                <p class="text-xs text-base-content/50">November 1, 2025</p>
                <div class="mt-3 space-y-2 text-sm text-base-content/70">
                    <p class="flex items-center gap-2"><span class="text-success">✨</span> Initial release of Lis Design System</p>
                    <p class="flex items-center gap-2"><span class="text-accent">🎨</span> Light and Dark themes with DaisyUI-style variables</p>
                    <p class="flex items-center gap-2"><span class="text-info">📄</span> Color palette demo, base layers, buttons, forms, and typography showcase</p>
                </div>
            </div>
        </div>
    </main>

    <footer class="border-t border-base-200 bg-base-100/80">
        <div class="mx-auto max-w-4xl px-4 py-6 text-center text-xs text-base-content/30 sm:px-6">
            <p>Changelog Page · Lis Design System · 6 major releases · Built with Tailwind CSS v4</p>
        </div>
    </footer>
    @include('partials.toast')
</body>
</html>
