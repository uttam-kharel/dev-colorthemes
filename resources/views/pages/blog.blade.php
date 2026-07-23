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
    <title>Blog — Lis Design System</title>
    @vite(['resources/css/app.css','resources/js/app.js'])
    <style>
        .blog-card { transition: transform 0.2s, box-shadow 0.2s; }
        .blog-card:hover { transform: translateY(-2px); box-shadow: 0 8px 24px rgba(0,0,0,0.08); }
    </style>
</head>
<body class="bg-base-100 text-base-content font-sans antialiased">
    <header class="sticky top-0 z-40 border-b border-base-200 bg-base-100/90 backdrop-blur">
        <div class="mx-auto flex max-w-6xl items-center justify-between px-4 py-3 sm:px-6">
            <div class="flex items-center gap-3">
                <a href="/" class="flex h-8 w-8 items-center justify-center rounded-field bg-primary text-xs font-bold text-primary-content">L</a>
                <span class="text-sm font-semibold">Blog</span>
            </div>
            <div class="flex items-center gap-2">
                <a href="/pricing" class="rounded-field px-3 py-1.5 text-xs text-base-content/50 transition-colors hover:bg-base-200 hover:text-base-content">Pricing</a>
                <a href="/components" class="rounded-field px-3 py-1.5 text-xs text-base-content/50 transition-colors hover:bg-base-200 hover:text-base-content">Components</a>
                <button onclick="var d=document.documentElement;d.classList.toggle('dark');localStorage.setItem('theme-class',d.className);" class="rounded-field px-2 py-1 text-xs transition-colors hover:bg-base-200">🌙</button>
            </div>
        </div>
    </header>

    <main class="mx-auto max-w-6xl px-4 py-8 sm:px-6 sm:py-12">
        <div class="text-center">
            <span class="inline-flex items-center gap-1.5 rounded-selector bg-primary/10 px-3 py-1 text-xs font-medium text-primary">Blog</span>
            <h1 class="mt-4 text-3xl font-bold tracking-tight sm:text-4xl">Latest <span class="text-primary">Articles</span></h1>
            <p class="mx-auto mt-3 max-w-lg text-sm text-base-content/60">Insights on design systems, theming, and frontend development.</p>
            <div class="mt-6 flex flex-wrap justify-center gap-2">
                <span class="rounded-selector bg-primary/10 px-3 py-1 text-xs font-medium text-primary cursor-pointer hover:bg-primary/20" onclick="filterBlog('all')">All</span>
                <span class="rounded-selector bg-base-200 px-3 py-1 text-xs font-medium text-base-content/60 cursor-pointer hover:bg-base-300" onclick="filterBlog('design')">Design</span>
                <span class="rounded-selector bg-base-200 px-3 py-1 text-xs font-medium text-base-content/60 cursor-pointer hover:bg-base-300" onclick="filterBlog('development')">Development</span>
                <span class="rounded-selector bg-base-200 px-3 py-1 text-xs font-medium text-base-content/60 cursor-pointer hover:bg-base-300" onclick="filterBlog('themes')">Themes</span>
                <span class="rounded-selector bg-base-200 px-3 py-1 text-xs font-medium text-base-content/60 cursor-pointer hover:bg-base-300" onclick="filterBlog('tutorial')">Tutorial</span>
            </div>
        </div>

        <div class="mt-10 grid gap-6 sm:grid-cols-2 lg:grid-cols-3" id="blog-grid">
            <article class="blog-card rounded-box border border-base-200 bg-base-100 shadow-sm" data-category="design">
                <div class="h-44 rounded-t-box bg-gradient-to-br from-primary/20 to-secondary/20 flex items-center justify-center text-3xl">🎨</div>
                <div class="p-5">
                    <div class="flex items-center gap-2"><span class="rounded-selector bg-primary/10 px-2 py-0.5 text-[10px] text-primary">Design</span><span class="text-[10px] text-base-content/30">Dec 12, 2025</span></div>
                    <h3 class="mt-3 font-semibold">The Power of OKLCH Color Space</h3>
                    <p class="mt-2 text-xs text-base-content/60 leading-relaxed">Why OKLCH is superior to HSL for creating perceptually uniform and accessible color systems.</p>
                    <div class="mt-4 flex items-center gap-3 text-[10px] text-base-content/40"><span>👤 Sarah Chen</span><span>📖 5 min read</span></div>
                </div>
            </article>
            <article class="blog-card rounded-box border border-base-200 bg-base-100 shadow-sm" data-category="themes">
                <div class="h-44 rounded-t-box bg-gradient-to-br from-secondary/20 to-accent/20 flex items-center justify-center text-3xl">🌓</div>
                <div class="p-5">
                    <div class="flex items-center gap-2"><span class="rounded-selector bg-base-200 px-2 py-0.5 text-[10px] text-base-content/70">Themes</span><span class="text-[10px] text-base-content/30">Dec 10, 2025</span></div>
                    <h3 class="mt-3 font-semibold">Building a 200-Theme System</h3>
                    <p class="mt-2 text-xs text-base-content/60 leading-relaxed">How we designed and generated 200 themes with automatic dark mode support using CSS custom properties.</p>
                    <div class="mt-4 flex items-center gap-3 text-[10px] text-base-content/40"><span>👤 Marcus Johnson</span><span>📖 8 min read</span></div>
                </div>
            </article>
            <article class="blog-card rounded-box border border-base-200 bg-base-100 shadow-sm" data-category="tutorial">
                <div class="h-44 rounded-t-box bg-gradient-to-br from-accent/20 to-primary/20 flex items-center justify-center text-3xl">📝</div>
                <div class="p-5">
                    <div class="flex items-center gap-2"><span class="rounded-selector bg-base-200 px-2 py-0.5 text-[10px] text-base-content/70">Tutorial</span><span class="text-[10px] text-base-content/30">Dec 8, 2025</span></div>
                    <h3 class="mt-3 font-semibold">Creating Your First Custom Theme</h3>
                    <p class="mt-2 text-xs text-base-content/60 leading-relaxed">Step-by-step guide to creating, testing, and exporting a custom theme using the Theme Builder.</p>
                    <div class="mt-4 flex items-center gap-3 text-[10px] text-base-content/40"><span>👤 Alex Rivera</span><span>📖 6 min read</span></div>
                </div>
            </article>
            <article class="blog-card rounded-box border border-base-200 bg-base-100 shadow-sm" data-category="development">
                <div class="h-44 rounded-t-box bg-gradient-to-br from-info/20 to-primary/20 flex items-center justify-center text-3xl">⚡</div>
                <div class="p-5">
                    <div class="flex items-center gap-2"><span class="rounded-selector bg-base-200 px-2 py-0.5 text-[10px] text-base-content/70">Development</span><span class="text-[10px] text-base-content/30">Dec 5, 2025</span></div>
                    <h3 class="mt-3 font-semibold">Tailwind CSS v4: What's New</h3>
                    <p class="mt-2 text-xs text-base-content/60 leading-relaxed">Exploring the new features in Tailwind v4 including CSS-first configuration and the @theme directive.</p>
                    <div class="mt-4 flex items-center gap-3 text-[10px] text-base-content/40"><span>👤 Priya Patel</span><span>📖 7 min read</span></div>
                </div>
            </article>
            <article class="blog-card rounded-box border border-base-200 bg-base-100 shadow-sm" data-category="design">
                <div class="h-44 rounded-t-box bg-gradient-to-br from-success/20 to-info/20 flex items-center justify-center text-3xl">♿</div>
                <div class="p-5">
                    <div class="flex items-center gap-2"><span class="rounded-selector bg-base-200 px-2 py-0.5 text-[10px] text-base-content/70">Design</span><span class="text-[10px] text-base-content/30">Dec 3, 2025</span></div>
                    <h3 class="mt-3 font-semibold">Accessible Color Systems with OKLCH</h3>
                    <p class="mt-2 text-xs text-base-content/60 leading-relaxed">How to maintain WCAG-compliant contrast ratios while building a flexible theme system.</p>
                    <div class="mt-4 flex items-center gap-3 text-[10px] text-base-content/40"><span>👤 Sarah Chen</span><span>📖 4 min read</span></div>
                </div>
            </article>
            <article class="blog-card rounded-box border border-base-200 bg-base-100 shadow-sm" data-category="themes">
                <div class="h-44 rounded-t-box bg-gradient-to-br from-warning/20 to-accent/20 flex items-center justify-center text-3xl">🎯</div>
                <div class="p-5">
                    <div class="flex items-center gap-2"><span class="rounded-selector bg-base-200 px-2 py-0.5 text-[10px] text-base-content/70">Themes</span><span class="text-[10px] text-base-content/30">Nov 30, 2025</span></div>
                    <h3 class="mt-3 font-semibold">Theme Generation at Scale</h3>
                    <p class="mt-2 text-xs text-base-content/60 leading-relaxed">The technical process behind generating 100 spectrum themes and 70 professional themes programmatically.</p>
                    <div class="mt-4 flex items-center gap-3 text-[10px] text-base-content/40"><span>👤 Marcus Johnson</span><span>📖 10 min read</span></div>
                </div>
            </article>
        </div>

        {{-- Newsletter --}}
        <div class="mt-12 rounded-box border border-base-200 bg-base-100 p-8 text-center shadow-card">
            <h2 class="font-semibold">📬 Stay Updated</h2>
            <p class="mt-2 text-sm text-base-content/60">Get the latest articles and theme updates delivered to your inbox.</p>
            <div class="mx-auto mt-4 flex max-w-md gap-2">
                <input type="email" placeholder="your@email.com" class="flex-1 rounded-field border border-base-300 bg-base-100 px-4 py-2.5 text-sm text-base-content outline-none transition-colors placeholder:text-base-content/30 focus:border-primary focus:ring-2 focus:ring-primary/20">
                <button class="rounded-field bg-primary px-5 py-2.5 text-sm font-medium text-primary-content hover:bg-primary/80 shrink-0">Subscribe</button>
            </div>
        </div>
    </main>

    <footer class="border-t border-base-200 bg-base-100/80">
        <div class="mx-auto max-w-6xl px-4 py-6 text-center text-xs text-base-content/30 sm:px-6">
            <p>Blog Page · Lis Design System · 6 articles · Built with Tailwind CSS v4</p>
        </div>
    </footer>

    <script>
        function filterBlog(category) {
            document.querySelectorAll('[class*="rounded-selector"]').forEach(function(tag){
                tag.classList.remove('bg-primary/10', 'text-primary');
                tag.classList.add('bg-base-200', 'text-base-content/60');
            });
            if(event && event.target) {
                event.target.classList.remove('bg-base-200','text-base-content/60');
                event.target.classList.add('bg-primary/10','text-primary');
            }
            document.querySelectorAll('#blog-grid article').forEach(function(article) {
                if(category === 'all') article.style.display = '';
                else article.style.display = article.dataset.category === category ? '' : 'none';
            });
        }
    </script>
    @include('partials.toast')
</body>
</html>
