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
    <title>Sitemap — Lis Design System</title>
    @vite(['resources/css/app.css','resources/js/app.js'])
</head>
<body class="bg-base-100 text-base-content font-sans antialiased">
    <header class="sticky top-0 z-40 border-b border-base-200 bg-base-100/90 backdrop-blur">
        <div class="mx-auto flex max-w-5xl items-center justify-between px-4 py-3 sm:px-6">
            <div class="flex items-center gap-3">
                <a href="/" class="flex h-8 w-8 items-center justify-center rounded-field bg-primary text-xs font-bold text-primary-content">L</a>
                <span class="text-sm font-semibold">Sitemap</span>
            </div>
            <div class="flex items-center gap-2">
                <a href="/examples" class="rounded-field px-3 py-1.5 text-xs text-base-content/50 transition-colors hover:bg-base-200 hover:text-base-content">Examples</a>
                <a href="/docs" class="rounded-field px-3 py-1.5 text-xs text-base-content/50 transition-colors hover:bg-base-200 hover:text-base-content">Docs</a>
                <button onclick="var d=document.documentElement;d.classList.toggle('dark');localStorage.setItem('theme-class',d.className);" class="rounded-field px-2 py-1 text-xs transition-colors hover:bg-base-200">🌙</button>
            </div>
        </div>
    </header>

    <main class="mx-auto max-w-5xl px-4 py-12 sm:px-6 sm:py-16">
        <div class="text-center">
            <span class="inline-flex items-center gap-1.5 rounded-selector bg-primary/10 px-3 py-1 text-xs font-medium text-primary">Sitemap</span>
            <h1 class="mt-4 text-3xl font-bold tracking-tight sm:text-4xl">🗺 Site Map</h1>
            <p class="mx-auto mt-3 max-w-lg text-sm text-base-content/60">Complete index of all pages in the Lis Design System. <span class="font-medium">20+ pages</span> across 5 categories.</p>
        </div>

        <div class="mt-10 grid gap-8 sm:grid-cols-2 lg:grid-cols-3">
            <div>
                <h2 class="text-sm font-semibold flex items-center gap-2"><span>🏠</span> Main</h2>
                <ul class="mt-3 space-y-2 text-xs">
                    <li><a href="/" class="text-base-content/60 hover:text-primary transition-colors">Home / Theme Demo</a><span class="ml-2 text-[10px] text-base-content/30">Welcome page with component showcase</span></li>
                    <li><a href="/docs" class="text-base-content/60 hover:text-primary transition-colors">Documentation</a><span class="ml-2 text-[10px] text-base-content/30">Design system docs with tokens & themes</span></li>
                    <li><a href="/playground" class="text-base-content/60 hover:text-primary transition-colors">Theme Playground</a><span class="ml-2 text-[10px] text-base-content/30">Browse 200+ themes, inspect variables</span></li>
                    <li><a href="/builder" class="text-base-content/60 hover:text-primary transition-colors">Theme Builder</a><span class="ml-2 text-[10px] text-base-content/30">Create custom themes with sliders</span></li>
                    <li><a href="/tables" class="text-base-content/60 hover:text-primary transition-colors">Data Tables</a><span class="ml-2 text-[10px] text-base-content/30">Interactive sortable tables with 48 rows</span></li>
                </ul>
            </div>
            <div>
                <h2 class="text-sm font-semibold flex items-center gap-2"><span>🧩</span> Features</h2>
                <ul class="mt-3 space-y-2 text-xs">
                    <li><a href="/components" class="text-base-content/60 hover:text-primary transition-colors">Component Library</a><span class="ml-2 text-[10px] text-base-content/30">20+ UI components with live demos</span></li>
                    <li><a href="/colors" class="text-base-content/60 hover:text-primary transition-colors">Color Explorer</a><span class="ml-2 text-[10px] text-base-content/30">Visualize colors, contrast & gradients</span></li>
                    <li><a href="/examples" class="text-base-content/60 hover:text-primary transition-colors">Example Pages</a><span class="ml-2 text-[10px] text-base-content/30">Gallery of page layout examples</span></li>
                    <li><a href="/sitemap" class="text-base-content/60 hover:text-primary transition-colors">Sitemap</a><span class="ml-2 text-[10px] text-base-content/30">You are here</span></li>
                </ul>
            </div>
            <div>
                <h2 class="text-sm font-semibold flex items-center gap-2"><span>📄</span> Pages</h2>
                <ul class="mt-3 space-y-2 text-xs">
                    <li><a href="/pricing" class="text-base-content/60 hover:text-primary transition-colors">Pricing</a><span class="ml-2 text-[10px] text-base-content/30">3-tier pricing with comparison table</span></li>
                    <li><a href="/faq" class="text-base-content/60 hover:text-primary transition-colors">FAQ</a><span class="ml-2 text-[10px] text-base-content/30">Searchable accordion FAQ</span></li>
                    <li><a href="/blog" class="text-base-content/60 hover:text-primary transition-colors">Blog</a><span class="ml-2 text-[10px] text-base-content/30">Articles with category filters</span></li>
                    <li><a href="/profile" class="text-base-content/60 hover:text-primary transition-colors">Profile</a><span class="ml-2 text-[10px] text-base-content/30">User profile with activity & settings</span></li>
                    <li><a href="/gallery" class="text-base-content/60 hover:text-primary transition-colors">Gallery</a><span class="ml-2 text-[10px] text-base-content/30">Masonry grid with lightbox preview</span></li>
                    <li><a href="/changelog" class="text-base-content/60 hover:text-primary transition-colors">Changelog</a><span class="ml-2 text-[10px] text-base-content/30">Version history timeline</span></li>
                </ul>
            </div>
            <div>
                <h2 class="text-sm font-semibold flex items-center gap-2"><span>🏥</span> Business</h2>
                <ul class="mt-3 space-y-2 text-xs">
                    <li><a href="/services" class="text-base-content/60 hover:text-primary transition-colors">Services</a><span class="ml-2 text-[10px] text-base-content/30">Healthcare service cards</span></li>
                    <li><a href="/doctors" class="text-base-content/60 hover:text-primary transition-colors">Doctors</a><span class="ml-2 text-[10px] text-base-content/30">Medical professionals directory</span></li>
                    <li><a href="/departments" class="text-base-content/60 hover:text-primary transition-colors">Departments</a><span class="ml-2 text-[10px] text-base-content/30">Department listing</span></li>
                    <li><a href="/contact" class="text-base-content/60 hover:text-primary transition-colors">Contact</a><span class="ml-2 text-[10px] text-base-content/30">Contact form & information</span></li>
                </ul>
            </div>
            <div>
                <h2 class="text-sm font-semibold flex items-center gap-2"><span>🔒</span> Admin</h2>
                <ul class="mt-3 space-y-2 text-xs">
                    <li><a href="/admin" class="text-base-content/60 hover:text-primary transition-colors">Dashboard</a><span class="ml-2 text-[10px] text-base-content/30">Admin dashboard with stats & charts</span></li>
                    <li><a href="/admin/analytics" class="text-base-content/60 hover:text-primary transition-colors">Analytics</a><span class="ml-2 text-[10px] text-base-content/30">Traffic & engagement metrics</span></li>
                    <li><a href="/admin/users" class="text-base-content/60 hover:text-primary transition-colors">Users</a><span class="ml-2 text-[10px] text-base-content/30">User management table</span></li>
                    <li><a href="/admin/settings" class="text-base-content/60 hover:text-primary transition-colors">Settings</a><span class="ml-2 text-[10px] text-base-content/30">App configuration</span></li>
                </ul>
            </div>
            <div>
                <h2 class="text-sm font-semibold flex items-center gap-2"><span>🔗</span> Quick Links</h2>
                <ul class="mt-3 space-y-2 text-xs">
                    <li><a href="https://tailwindcss.com" target="_blank" rel="noopener" class="text-base-content/60 hover:text-primary transition-colors">Tailwind CSS v4 Docs</a></li>
                    <li><a href="https://developer.mozilla.org/en-US/docs/Web/CSS/color_value/oklch" target="_blank" rel="noopener" class="text-base-content/60 hover:text-primary transition-colors">MDN: OKLCH Color</a></li>
                    <li><a href="https://github.com" target="_blank" rel="noopener" class="text-base-content/60 hover:text-primary transition-colors">GitHub Repository</a></li>
                </ul>
            </div>
        </div>

        <div class="mt-12 rounded-box border border-base-200 bg-base-100 p-5 shadow-sm">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium">Total Pages</p>
                    <p class="text-2xl font-bold text-primary">22</p>
                </div>
                <div>
                    <p class="text-sm font-medium">Public</p>
                    <p class="text-2xl font-bold">18</p>
                </div>
                <div>
                    <p class="text-sm font-medium">Admin</p>
                    <p class="text-2xl font-bold">4</p>
                </div>
                <div>
                    <p class="text-sm font-medium">Themes</p>
                    <p class="text-2xl font-bold">200+</p>
                </div>
            </div>
        </div>
    </main>

    <footer class="border-t border-base-200 bg-base-100/80">
        <div class="mx-auto max-w-5xl px-4 py-6 text-center text-xs text-base-content/30 sm:px-6">
            <p>Sitemap · Lis Design System · 22 pages · Built with Tailwind CSS v4</p>
        </div>
    </footer>
    @include('partials.toast')
</body>
</html>
