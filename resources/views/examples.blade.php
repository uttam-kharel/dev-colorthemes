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
    <title>Examples — Lis Design System</title>
    @vite(['resources/css/app.css','resources/js/app.js'])
    <style>
        .example-card { transition: transform 0.2s, box-shadow 0.2s; }
        .example-card:hover { transform: translateY(-3px); box-shadow: 0 12px 32px rgba(0,0,0,0.1); }
    </style>
</head>
<body class="bg-base-100 text-base-content font-sans antialiased">
    <header class="sticky top-0 z-40 border-b border-base-200 bg-base-100/90 backdrop-blur">
        <div class="mx-auto flex max-w-7xl items-center justify-between px-4 py-3 sm:px-6">
            <div class="flex items-center gap-3">
                <a href="/" class="flex h-8 w-8 items-center justify-center rounded-field bg-primary text-xs font-bold text-primary-content">L</a>
                <span class="text-sm font-semibold">Examples</span>
            </div>
            <div class="flex items-center gap-2">
                <a href="/components" class="rounded-field px-3 py-1.5 text-xs text-base-content/50 transition-colors hover:bg-base-200 hover:text-base-content">Components</a>
                <a href="/tables" class="rounded-field px-3 py-1.5 text-xs text-base-content/50 transition-colors hover:bg-base-200 hover:text-base-content">Tables</a>
                <a href="/playground" class="rounded-field px-3 py-1.5 text-xs text-base-content/50 transition-colors hover:bg-base-200 hover:text-base-content">Playground</a>
                <button onclick="var d=document.documentElement;d.classList.toggle('dark');localStorage.setItem('theme-class',d.className);" class="rounded-field px-2 py-1 text-xs transition-colors hover:bg-base-200">🌙</button>
            </div>
        </div>
    </header>

    <main class="mx-auto max-w-7xl px-4 py-8 sm:px-6 sm:py-12">
        <div class="mb-8">
            <span class="inline-flex items-center gap-1.5 rounded-selector bg-primary/10 px-3 py-1 text-xs font-medium text-primary">Example Pages</span>
            <h1 class="mt-3 text-3xl font-bold tracking-tight sm:text-4xl">📄 Example Page Layouts</h1>
            <p class="mt-2 max-w-2xl text-sm text-base-content/60">Pre-designed page layouts showcasing how the theme system comes together. Click any example to view the full page.</p>
        </div>

        <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
            {{-- Blog Post --}}
            <a href="/blog" class="example-card rounded-box border border-base-200 bg-base-100 p-0 shadow-sm no-underline">
                <div class="h-40 rounded-t-box bg-gradient-to-br from-primary/20 to-secondary/20 flex items-center justify-center text-3xl">📝</div>
                <div class="p-5">
                    <span class="rounded-selector bg-primary/10 px-2 py-0.5 text-[10px] font-medium text-primary">Blog</span>
                    <h3 class="mt-2 font-semibold text-base-content">Blog Article</h3>
                    <p class="mt-1 text-xs text-base-content/60">A full blog layout with hero image, content sections, and share buttons.</p>
                    <div class="mt-3 flex items-center gap-2 text-[10px] text-base-content/40">
                        <span>📅 Dec 12, 2025</span>
                        <span>•</span>
                        <span>📖 5 min read</span>
                    </div>
                </div>
            </a>

            {{-- Pricing --}}
            <a href="/pricing" class="example-card rounded-box border border-base-200 bg-base-100 p-0 shadow-sm no-underline">
                <div class="h-40 rounded-t-box bg-gradient-to-br from-accent/20 to-primary/20 flex items-center justify-center text-3xl">💳</div>
                <div class="p-5">
                    <span class="rounded-selector bg-secondary/10 px-2 py-0.5 text-[10px] font-medium text-secondary">Pricing</span>
                    <h3 class="mt-2 font-semibold text-base-content">Pricing Table</h3>
                    <p class="mt-1 text-xs text-base-content/60">Three-tier pricing with feature comparison, popular badge, and CTA buttons.</p>
                    <div class="mt-3 flex items-center gap-2 text-[10px] text-base-content/40">
                        <span>💰 3 plans</span>
                        <span>•</span>
                        <span>⭐ Popular highlighted</span>
                    </div>
                </div>
            </a>

            {{-- FAQ --}}
            <a href="/faq" class="example-card rounded-box border border-base-200 bg-base-100 p-0 shadow-sm no-underline">
                <div class="h-40 rounded-t-box bg-gradient-to-br from-info/20 to-primary/20 flex items-center justify-center text-3xl">❓</div>
                <div class="p-5">
                    <span class="rounded-selector bg-accent/10 px-2 py-0.5 text-[10px] font-medium text-accent">Support</span>
                    <h3 class="mt-2 font-semibold text-base-content">FAQ Page</h3>
                    <p class="mt-1 text-xs text-base-content/60">Accordion-based FAQ with categorized questions and search.</p>
                    <div class="mt-3 flex items-center gap-2 text-[10px] text-base-content/40">
                        <span>🔍 Searchable</span>
                        <span>•</span>
                        <span>📑 4 categories</span>
                    </div>
                </div>
            </a>

            {{-- User Profile --}}
            <a href="/profile" class="example-card rounded-box border border-base-200 bg-base-100 p-0 shadow-sm no-underline">
                <div class="h-40 rounded-t-box bg-gradient-to-br from-warning/20 to-accent/20 flex items-center justify-center text-3xl">👤</div>
                <div class="p-5">
                    <span class="rounded-selector bg-primary/10 px-2 py-0.5 text-[10px] font-medium text-primary">Profile</span>
                    <h3 class="mt-2 font-semibold text-base-content">User Profile</h3>
                    <p class="mt-1 text-xs text-base-content/60">Profile card with avatar, stats, activity feed, and settings tabs.</p>
                    <div class="mt-3 flex items-center gap-2 text-[10px] text-base-content/40">
                        <span>👤 Avatar</span>
                        <span>•</span>
                        <span>⚙ Settings</span>
                    </div>
                </div>
            </a>

            {{-- Gallery --}}
            <a href="/gallery" class="example-card rounded-box border border-base-200 bg-base-100 p-0 shadow-sm no-underline">
                <div class="h-40 rounded-t-box bg-gradient-to-br from-success/20 to-primary/20 flex items-center justify-center text-3xl">🖼</div>
                <div class="p-5">
                    <span class="rounded-selector bg-success/10 px-2 py-0.5 text-[10px] font-medium text-success">Gallery</span>
                    <h3 class="mt-2 font-semibold text-base-content">Photo Gallery</h3>
                    <p class="mt-1 text-xs text-base-content/60">Masonry grid layout with lightbox preview and category filters.</p>
                    <div class="mt-3 flex items-center gap-2 text-[10px] text-base-content/40">
                        <span>🖼 12 items</span>
                        <span>•</span>
                        <span>🔍 Lightbox</span>
                    </div>
                </div>
            </a>

            {{-- Changelog --}}
            <a href="/changelog" class="example-card rounded-box border border-base-200 bg-base-100 p-0 shadow-sm no-underline">
                <div class="h-40 rounded-t-box bg-gradient-to-br from-purple/20 to-primary/20 flex items-center justify-center text-3xl">📋</div>
                <div class="p-5">
                    <span class="rounded-selector bg-neutral/10 px-2 py-0.5 text-[10px] font-medium text-neutral">Changelog</span>
                    <h3 class="mt-2 font-semibold text-base-content">Changelog</h3>
                    <p class="mt-1 text-xs text-base-content/60">Version history with timeline, tags, and semantic version badges.</p>
                    <div class="mt-3 flex items-center gap-2 text-[10px] text-base-content/40">
                        <span>⏱ Timeline</span>
                        <span>•</span>
                        <span>🏷 Version tags</span>
                    </div>
                </div>
            </a>

            {{-- Admin Dashboard --}}
            <a href="/admin" class="example-card rounded-box border border-base-200 bg-base-100 p-0 shadow-sm no-underline">
                <div class="h-40 rounded-t-box bg-gradient-to-br from-royal/20 to-secondary/20 flex items-center justify-center text-3xl">📊</div>
                <div class="p-5">
                    <span class="rounded-selector bg-primary/10 px-2 py-0.5 text-[10px] font-medium text-primary">Admin</span>
                    <h3 class="mt-2 font-semibold text-base-content">Admin Dashboard</h3>
                    <p class="mt-1 text-xs text-base-content/60">Full admin dashboard with stat cards, charts, recent orders, and user list.</p>
                    <div class="mt-3 flex items-center gap-2 text-[10px] text-base-content/40">
                        <span>📈 Analytics</span>
                        <span>•</span>
                        <span>👥 User mgmt</span>
                    </div>
                </div>
            </a>

            {{-- Contact --}}
            <a href="/contact" class="example-card rounded-box border border-base-200 bg-base-100 p-0 shadow-sm no-underline">
                <div class="h-40 rounded-t-box bg-gradient-to-br from-emerald/20 to-accent/20 flex items-center justify-center text-3xl">📬</div>
                <div class="p-5">
                    <span class="rounded-selector bg-info/10 px-2 py-0.5 text-[10px] font-medium text-info">Contact</span>
                    <h3 class="mt-2 font-semibold text-base-content">Contact Page</h3>
                    <p class="mt-1 text-xs text-base-content/60">Contact form with validation, map placeholder, and company info.</p>
                    <div class="mt-3 flex items-center gap-2 text-[10px] text-base-content/40">
                        <span>📝 Form</span>
                        <span>•</span>
                        <span>📍 Map</span>
                    </div>
                </div>
            </a>

            {{-- Color Explorer --}}
            <a href="/colors" class="example-card rounded-box border border-base-200 bg-base-100 p-0 shadow-sm no-underline">
                <div class="h-40 rounded-t-box bg-gradient-to-br from-pink/20 to-warning/20 flex items-center justify-center text-3xl">🎨</div>
                <div class="p-5">
                    <span class="rounded-selector bg-accent/10 px-2 py-0.5 text-[10px] font-medium text-accent">Colors</span>
                    <h3 class="mt-2 font-semibold text-base-content">Color Explorer</h3>
                    <p class="mt-1 text-xs text-base-content/60">Interactive color visualization with contrast checking and scales.</p>
                    <div class="mt-3 flex items-center gap-2 text-[10px] text-base-content/40">
                        <span>🎯 Swatches</span>
                        <span>•</span>
                        <span>👁 Contrast</span>
                    </div>
                </div>
            </a>

            {{-- Services --}}
            <a href="/services" class="example-card rounded-box border border-base-200 bg-base-100 p-0 shadow-sm no-underline">
                <div class="h-40 rounded-t-box bg-gradient-to-br from-blue/20 to-info/20 flex items-center justify-center text-3xl">🏥</div>
                <div class="p-5">
                    <span class="rounded-selector bg-primary/10 px-2 py-0.5 text-[10px] font-medium text-primary">Services</span>
                    <h3 class="mt-2 font-semibold text-base-content">Services Page</h3>
                    <p class="mt-1 text-xs text-base-content/60">Service cards with icons, descriptions, and CTA for each offering.</p>
                    <div class="mt-3 flex items-center gap-2 text-[10px] text-base-content/40">
                        <span>🏥 Healthcare</span>
                        <span>•</span>
                        <span>🩺 6 services</span>
                    </div>
                </div>
            </a>

            {{-- Sitemap --}}
            <a href="/sitemap" class="example-card rounded-box border border-base-200 bg-base-100 p-0 shadow-sm no-underline">
                <div class="h-40 rounded-t-box bg-gradient-to-br from-amber/20 to-warning/20 flex items-center justify-center text-3xl">🗺</div>
                <div class="p-5">
                    <span class="rounded-selector bg-base-300 px-2 py-0.5 text-[10px] font-medium text-base-content">Sitemap</span>
                    <h3 class="mt-2 font-semibold text-base-content">Site Map</h3>
                    <p class="mt-1 text-xs text-base-content/60">Full site navigation with grouped links and descriptions.</p>
                    <div class="mt-3 flex items-center gap-2 text-[10px] text-base-content/40">
                        <span>🗺 Navigation</span>
                        <span>•</span>
                        <span>📑 All pages</span>
                    </div>
                </div>
            </a>

            {{-- Docs --}}
            <a href="/docs" class="example-card rounded-box border border-base-200 bg-base-100 p-0 shadow-sm no-underline">
                <div class="h-40 rounded-t-box bg-gradient-to-br from-slate/20 to-neutral/20 flex items-center justify-center text-3xl">📚</div>
                <div class="p-5">
                    <span class="rounded-selector bg-neutral/10 px-2 py-0.5 text-[10px] font-medium text-neutral">Documentation</span>
                    <h3 class="mt-2 font-semibold text-base-content">Documentation</h3>
                    <p class="mt-1 text-xs text-base-content/60">Full design system documentation with sidebar nav and code examples.</p>
                    <div class="mt-3 flex items-center gap-2 text-[10px] text-base-content/40">
                        <span>📖 10 sections</span>
                        <span>•</span>
                        <span>💻 Code samples</span>
                    </div>
                </div>
            </a>
        </div>
    </main>

    <footer class="border-t border-base-200 bg-base-100/80">
        <div class="mx-auto max-w-7xl px-4 py-6 text-center text-xs text-base-content/30 sm:px-6">
            <p>Example Pages · Lis Design System · 12 layout examples · Built with Tailwind CSS v4</p>
        </div>
    </footer>
    @include('partials.toast')
</body>
</html>
