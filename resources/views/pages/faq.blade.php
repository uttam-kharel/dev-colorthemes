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
    <title>FAQ — Lis Design System</title>
    @vite(['resources/css/app.css','resources/js/app.js'])
    <style>
        .faq-answer { max-height: 0; overflow: hidden; transition: max-height 0.3s ease; }
        .faq-answer.open { max-height: 300px; }
        .faq-icon { transition: transform 0.3s; }
        .faq-item.open .faq-icon { transform: rotate(180deg); }
    </style>
</head>
<body class="bg-base-100 text-base-content font-sans antialiased">
    <header class="sticky top-0 z-40 border-b border-base-200 bg-base-100/90 backdrop-blur">
        <div class="mx-auto flex max-w-4xl items-center justify-between px-4 py-3 sm:px-6">
            <div class="flex items-center gap-3">
                <a href="/" class="flex h-8 w-8 items-center justify-center rounded-field bg-primary text-xs font-bold text-primary-content">L</a>
                <span class="text-sm font-semibold">FAQ</span>
            </div>
            <div class="flex items-center gap-2">
                <a href="/pricing" class="rounded-field px-3 py-1.5 text-xs text-base-content/50 transition-colors hover:bg-base-200 hover:text-base-content">Pricing</a>
                <a href="/contact" class="rounded-field px-3 py-1.5 text-xs text-base-content/50 transition-colors hover:bg-base-200 hover:text-base-content">Contact</a>
                <button onclick="var d=document.documentElement;d.classList.toggle('dark');localStorage.setItem('theme-class',d.className);" class="rounded-field px-2 py-1 text-xs transition-colors hover:bg-base-200">🌙</button>
            </div>
        </div>
    </header>

    <main class="mx-auto max-w-4xl px-4 py-12 sm:px-6 sm:py-16">
        <div class="text-center">
            <span class="inline-flex items-center gap-1.5 rounded-selector bg-primary/10 px-3 py-1 text-xs font-medium text-primary">FAQ</span>
            <h1 class="mt-4 text-3xl font-bold tracking-tight sm:text-4xl">Frequently Asked <span class="text-primary">Questions</span></h1>
            <p class="mx-auto mt-3 max-w-lg text-sm text-base-content/60">Everything you need to know about the Lis Design System. Can't find what you're looking for? <a href="/contact" class="text-primary hover:underline">Contact us</a>.</p>
            <div class="relative mx-auto mt-6 max-w-md">
                <span class="absolute left-4 top-1/2 -translate-y-1/2 text-xs text-base-content/30">🔍</span>
                <input type="text" id="faq-search" placeholder="Search FAQ..." class="w-full rounded-field border border-base-300 bg-base-100 py-3 pl-10 pr-4 text-sm text-base-content outline-none transition-colors placeholder:text-base-content/30 focus:border-primary focus:ring-2 focus:ring-primary/20" oninput="filterFAQ(this.value)">
            </div>
        </div>

        <div class="mt-10 space-y-10" id="faq-container">
            {{-- Getting Started --}}
            <section class="faq-category">
                <h2 class="flex items-center gap-2 text-sm font-semibold text-base-content"><span>🚀</span> Getting Started</h2>
                <div class="mt-4 divide-y divide-base-200 rounded-box border border-base-200 bg-base-100 faq-list">
                    <div class="faq-item"><button onclick="toggleFAQ(this)" class="flex w-full items-center justify-between px-5 py-4 text-left text-sm font-medium transition-colors hover:bg-base-200/50"><span>What is the Lis Design System?</span><span class="faq-icon text-base-content/30 text-xs">▼</span></button><div class="faq-answer"><div class="px-5 pb-4 text-xs text-base-content/70 leading-relaxed">The Lis Design System is a comprehensive UI framework built on Tailwind CSS v4. It features 200+ themes using OKLCH color space, reusable components, design tokens, and automatic dark mode support. Every theme is accessible and WCAG-compliant.</div></div></div>
                    <div class="faq-item"><button onclick="toggleFAQ(this)" class="flex w-full items-center justify-between px-5 py-4 text-left text-sm font-medium transition-colors hover:bg-base-200/50"><span>How do I install it?</span><span class="faq-icon text-base-content/30 text-xs">▼</span></button><div class="faq-answer"><div class="px-5 pb-4 text-xs text-base-content/70 leading-relaxed">Clone the repository, run <code class="rounded bg-base-200 px-1 py-0.5">composer install</code> and <code class="rounded bg-base-200 px-1 py-0.5">npm install</code>, then <code class="rounded bg-base-200 px-1 py-0.5">npm run dev</code> to start the Vite development server. The design system is already configured and ready to use.</div></div></div>
                    <div class="faq-item"><button onclick="toggleFAQ(this)" class="flex w-full items-center justify-between px-5 py-4 text-left text-sm font-medium transition-colors hover:bg-base-200/50"><span>Can I use it with my existing project?</span><span class="faq-icon text-base-content/30 text-xs">▼</span></button><div class="faq-answer"><div class="px-5 pb-4 text-xs text-base-content/70 leading-relaxed">Yes! The theme system is self-contained in <code class="rounded bg-base-200 px-1 py-0.5">resources/css/</code>. Copy the <code class="rounded bg-base-200 px-1 py-0.5">themes/</code> and <code class="rounded bg-base-200 px-1 py-0.5">tokens/</code> directories into your project, import them in your CSS entry point, and you're ready to go.</div></div></div>
                </div>
            </section>

            {{-- Themes --}}
            <section class="faq-category">
                <h2 class="flex items-center gap-2 text-sm font-semibold text-base-content"><span>🎨</span> Themes & Customization</h2>
                <div class="mt-4 divide-y divide-base-200 rounded-box border border-base-200 bg-base-100 faq-list">
                    <div class="faq-item"><button onclick="toggleFAQ(this)" class="flex w-full items-center justify-between px-5 py-4 text-left text-sm font-medium transition-colors hover:bg-base-200/50"><span>How many themes are available?</span><span class="faq-icon text-base-content/30 text-xs">▼</span></button><div class="faq-answer"><div class="px-5 pb-4 text-xs text-base-content/70 leading-relaxed">200+ themes total — 5 hand-crafted themes (Dark, Sepia, Hospital, Midnight, Tokyo), 100 generated spectrum themes, 71 curated professional themes, and 23 Webflow-inspired picks. Each theme has automatic dark mode support.</div></div></div>
                    <div class="faq-item"><button onclick="toggleFAQ(this)" class="flex w-full items-center justify-between px-5 py-4 text-left text-sm font-medium transition-colors hover:bg-base-200/50"><span>How do I create a custom theme?</span><span class="faq-icon text-base-content/30 text-xs">▼</span></button><div class="faq-answer"><div class="px-5 pb-4 text-xs text-base-content/70 leading-relaxed">Use the <a href="/builder" class="text-primary hover:underline">Theme Builder</a> page. Adjust OKLCH sliders for each semantic color, preview in real-time, and export as ready-to-use CSS. Or write CSS manually using <code class="rounded bg-base-200 px-1 py-0.5">oklch()</code> values.</div></div></div>
                    <div class="faq-item"><button onclick="toggleFAQ(this)" class="flex w-full items-center justify-between px-5 py-4 text-left text-sm font-medium transition-colors hover:bg-base-200/50"><span>Does it support dark mode?</span><span class="faq-icon text-base-content/30 text-xs">▼</span></button><div class="faq-answer"><div class="px-5 pb-4 text-xs text-base-content/70 leading-relaxed">Absolutely. Every theme includes a dark mode variant. Just add the <code class="rounded bg-base-200 px-1 py-0.5">.dark</code> class to your HTML element and all components automatically switch to dark mode.</div></div></div>
                </div>
            </section>

            {{-- Components --}}
            <section class="faq-category">
                <h2 class="flex items-center gap-2 text-sm font-semibold text-base-content"><span>🧩</span> Components</h2>
                <div class="mt-4 divide-y divide-base-200 rounded-box border border-base-200 bg-base-100 faq-list">
                    <div class="faq-item"><button onclick="toggleFAQ(this)" class="flex w-full items-center justify-between px-5 py-4 text-left text-sm font-medium transition-colors hover:bg-base-200/50"><span>What components are included?</span><span class="faq-icon text-base-content/30 text-xs">▼</span></button><div class="faq-answer"><div class="px-5 pb-4 text-xs text-base-content/70 leading-relaxed">The library includes: Alerts, Buttons (with states & sizes), Badges, Cards (multiple variants), Modals, Tabs, Accordion, Tooltips, Forms (inputs, selects, toggles), Avatars (with status), Progress bars, Stat Cards, Timeline, Skeleton loading, Steppers, and File Upload. Check the <a href="/components" class="text-primary hover:underline">Components</a> page for live demos.</div></div></div>
                    <div class="faq-item"><button onclick="toggleFAQ(this)" class="flex w-full items-center justify-between px-5 py-4 text-left text-sm font-medium transition-colors hover:bg-base-200/50"><span>Are components accessible?</span><span class="faq-icon text-base-content/30 text-xs">▼</span></button><div class="faq-answer"><div class="px-5 pb-4 text-xs text-base-content/70 leading-relaxed">Yes. All components follow WCAG 2.1 guidelines. We use semantic HTML, proper ARIA attributes, keyboard navigation support, and sufficient color contrast ratios (4.5:1 for normal text, 3:1 for large text).</div></div></div>
                </div>
            </section>

            {{-- Technical --}}
            <section class="faq-category">
                <h2 class="flex items-center gap-2 text-sm font-semibold text-base-content"><span>⚙</span> Technical</h2>
                <div class="mt-4 divide-y divide-base-200 rounded-box border border-base-200 bg-base-100 faq-list">
                    <div class="faq-item"><button onclick="toggleFAQ(this)" class="flex w-full items-center justify-between px-5 py-4 text-left text-sm font-medium transition-colors hover:bg-base-200/50"><span>What is OKLCH?</span><span class="faq-icon text-base-content/30 text-xs">▼</span></button><div class="faq-answer"><div class="px-5 pb-4 text-xs text-base-content/70 leading-relaxed">OKLCH is a perceptually uniform color space that produces more consistent and accessible color palettes than HSL or RGB. It stands for Lightness, Chroma (saturation), and Hue. The <code class="rounded bg-base-200 px-1 py-0.5">oklch()</code> CSS function is supported by all modern browsers.</div></div></div>
                    <div class="faq-item"><button onclick="toggleFAQ(this)" class="flex w-full items-center justify-between px-5 py-4 text-left text-sm font-medium transition-colors hover:bg-base-200/50"><span>Can I use it without Laravel?</span><span class="faq-icon text-base-content/30 text-xs">▼</span></button><div class="faq-answer"><div class="px-5 pb-4 text-xs text-base-content/70 leading-relaxed">Yes! The CSS is framework-agnostic. Copy the <code class="rounded bg-base-200 px-1 py-0.5">resources/css/</code> directory to any project — React, Vue, plain HTML, WordPress, or any other setup that supports Tailwind CSS v4.</div></div></div>
                </div>
            </section>
        </div>
    </main>

    <footer class="border-t border-base-200 bg-base-100/80">
        <div class="mx-auto max-w-4xl px-4 py-6 text-center text-xs text-base-content/30 sm:px-6">
            <p>FAQ Page · Lis Design System · 4 categories · Built with Tailwind CSS v4</p>
        </div>
    </footer>

    <script>
        function toggleFAQ(btn) {
            var item = btn.closest('.faq-item');
            var answer = item.querySelector('.faq-answer');
            var isOpen = answer.classList.contains('open');
            document.querySelectorAll('.faq-answer.open').forEach(function(a){a.classList.remove('open');});
            document.querySelectorAll('.faq-item.open').forEach(function(i){i.classList.remove('open');});
            if(!isOpen) { answer.classList.add('open'); item.classList.add('open'); }
        }

        function filterFAQ(query) {
            var q = query.toLowerCase().trim();
            document.querySelectorAll('.faq-category').forEach(function(cat) {
                var visible = false;
                cat.querySelectorAll('.faq-item').forEach(function(item) {
                    var text = item.textContent.toLowerCase();
                    var match = !q || text.indexOf(q) > -1;
                    item.style.display = match ? '' : 'none';
                    if(match) visible = true;
                });
                cat.style.display = visible ? '' : 'none';
            });
        }
    </script>
    @include('partials.toast')
</body>
</html>
