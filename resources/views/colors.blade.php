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
    <title>Color Explorer — Lis Design System</title>
    @vite(['resources/css/app.css','resources/js/app.js'])
    <style>
        .color-swatch { transition: transform 0.2s, box-shadow 0.2s; }
        .color-swatch:hover { transform: scale(1.05); box-shadow: 0 4px 12px rgba(0,0,0,0.15); }
        .toast { animation: t-in 0.3s ease, t-out 0.3s ease 1.7s forwards; }
        @keyframes t-in { from { opacity: 0; transform: translateY(8px); } to { opacity: 1; transform: translateY(0); } }
        @keyframes t-out { from { opacity: 1; } to { opacity: 0; } }
        .theme-preview { transition: all 0.3s ease; }
        .theme-preview:hover { transform: translateY(-2px); box-shadow: 0 8px 24px rgba(0,0,0,0.12); }
    </style>
</head>
<body class="bg-base-100 text-base-content font-sans antialiased">
    <div id="toast" class="toast fixed bottom-6 left-1/2 z-[999] -translate-x-1/2 rounded-selector bg-neutral px-5 py-2.5 text-xs font-medium text-neutral-content shadow-dropdown" style="display:none"></div>

    <header class="sticky top-0 z-40 border-b border-base-200 bg-base-100/90 backdrop-blur">
        <div class="mx-auto flex max-w-7xl items-center justify-between px-4 py-3 sm:px-6">
            <div class="flex items-center gap-3">
                <a href="/" class="flex h-8 w-8 items-center justify-center rounded-field bg-primary text-xs font-bold text-primary-content">L</a>
                <span class="text-sm font-semibold">Color Explorer</span>
                <span class="hidden text-xs text-base-content/40 sm:inline">· Visualize · Compare · Copy</span>
            </div>
            <div class="flex items-center gap-2">
                <select id="theme-select" onchange="applyTheme(this.value)" class="rounded-field border border-base-300 bg-base-100 px-3 py-1.5 text-xs text-base-content outline-none">
                    <optgroup label="Hand-crafted">
                        <option value="">Default (Light)</option>
                        <option value="dark">Dark</option>
                        <option value="sepia">Sepia</option>
                        <option value="hospital">Hospital</option>
                        <option value="midnight">Midnight</option>
                        <option value="tokyo">Tokyo Night</option>
                    </optgroup>
                </select>
                <a href="/components" class="rounded-field px-3 py-1.5 text-xs text-base-content/50 transition-colors hover:bg-base-200 hover:text-base-content">Components</a>
                <a href="/playground" class="rounded-field px-3 py-1.5 text-xs text-base-content/50 transition-colors hover:bg-base-200 hover:text-base-content">Playground</a>
                <button onclick="var d=document.documentElement;d.classList.toggle('dark');localStorage.setItem('theme-class',d.className);" class="rounded-field px-2 py-1 text-xs transition-colors hover:bg-base-200">🌙</button>
            </div>
        </div>
    </header>

    <main class="mx-auto max-w-7xl px-4 py-8 sm:px-6 sm:py-12">
        <div class="mb-8">
            <span class="inline-flex items-center gap-1.5 rounded-selector bg-primary/10 px-3 py-1 text-xs font-medium text-primary">Color Explorer</span>
            <h1 class="mt-3 text-3xl font-bold tracking-tight sm:text-4xl">🎨 Color Explorer</h1>
            <p class="mt-2 max-w-2xl text-sm text-base-content/60">
                Visualize all semantic colors, base layers, and utility classes in the current theme.
                Switch themes above to see how colors adapt. Click any color to copy its OKLCH value.
            </p>
        </div>

        {{-- Semantic Colors --}}
        <section class="mb-12">
            <h2 class="text-lg font-semibold">🎯 Semantic Colors</h2>
            <p class="mt-1 text-xs text-base-content/50">The 8 core theme colors — <code class="rounded bg-base-200 px-1 py-0.5 text-[10px]">primary</code>, <code class="rounded bg-base-200 px-1 py-0.5 text-[10px]">secondary</code>, <code class="rounded bg-base-200 px-1 py-0.5 text-[10px]">accent</code>, <code class="rounded bg-base-200 px-1 py-0.5 text-[10px]">neutral</code>, <code class="rounded bg-base-200 px-1 py-0.5 text-[10px]">info</code>, <code class="rounded bg-base-200 px-1 py-0.5 text-[10px]">success</code>, <code class="rounded bg-base-200 px-1 py-0.5 text-[10px]">warning</code>, <code class="rounded bg-base-200 px-1 py-0.5 text-[10px]">error</code></p>
            <div class="mt-4 grid gap-4 sm:grid-cols-2 lg:grid-cols-4" id="semantic-colors"></div>
        </section>

        {{-- Base Layers --}}
        <section class="mb-12">
            <h2 class="text-lg font-semibold">📐 Base Layers</h2>
            <p class="mt-1 text-xs text-base-content/50">Background surface layers — <code class="rounded bg-base-200 px-1 py-0.5 text-[10px]">base-100</code>, <code class="rounded bg-base-200 px-1 py-0.5 text-[10px]">base-200</code>, <code class="rounded bg-base-200 px-1 py-0.5 text-[10px]">base-300</code>, <code class="rounded bg-base-200 px-1 py-0.5 text-[10px]">base-content</code></p>
            <div class="mt-4 grid gap-4 sm:grid-cols-4" id="base-layers"></div>
        </section>

        {{-- Color Scale Preview --}}
        <section class="mb-12">
            <h2 class="text-lg font-semibold">📊 Color Scale Preview</h2>
            <p class="mt-1 text-xs text-base-content/50">See how each color looks at different opacity levels — solid, 80%, 50%, 30%, 10%</p>
            <div class="mt-4 space-y-3" id="color-scales"></div>
        </section>

        {{-- Contrast Checker --}}
        <section class="mb-12">
            <h2 class="text-lg font-semibold">👁 Contrast Checker</h2>
            <p class="mt-1 text-xs text-base-content/50">Verify that foreground colors are readable against their backgrounds</p>
            <div class="mt-4 grid gap-4 sm:grid-cols-2 lg:grid-cols-4" id="contrast-grid"></div>
        </section>

        {{-- Gradient Showcase --}}
        <section class="mb-12">
            <h2 class="text-lg font-semibold">🌈 Gradients</h2>
            <p class="mt-1 text-xs text-base-content/50">Pre-built gradient combinations using theme colors</p>
            <div class="mt-4 grid gap-3 sm:grid-cols-2 lg:grid-cols-3">
                <div class="h-20 rounded-box bg-gradient-to-r from-primary to-secondary flex items-center justify-center"><span class="text-xs font-medium text-white drop-shadow-sm">Primary → Secondary</span></div>
                <div class="h-20 rounded-box bg-gradient-to-r from-secondary to-accent flex items-center justify-center"><span class="text-xs font-medium text-white drop-shadow-sm">Secondary → Accent</span></div>
                <div class="h-20 rounded-box bg-gradient-to-r from-accent to-primary flex items-center justify-center"><span class="text-xs font-medium text-white drop-shadow-sm">Accent → Primary</span></div>
                <div class="h-20 rounded-box bg-gradient-to-r from-info to-success flex items-center justify-center"><span class="text-xs font-medium text-white drop-shadow-sm">Info → Success</span></div>
                <div class="h-20 rounded-box bg-gradient-to-r from-warning to-error flex items-center justify-center"><span class="text-xs font-medium text-white drop-shadow-sm">Warning → Error</span></div>
                <div class="h-20 rounded-box bg-gradient-to-t from-primary/50 to-transparent flex items-center justify-center"><span class="text-xs font-medium text-base-content">Primary fade</span></div>
            </div>
        </section>

        {{-- Theme Quick Preview --}}
        <section>
            <h2 class="text-lg font-semibold">🎪 Theme Quick Previews</h2>
            <p class="mt-1 text-xs text-base-content/50">Hover any theme card to preview it, or click to apply</p>
            <div class="mt-4 grid gap-4 sm:grid-cols-2 lg:grid-cols-4" id="theme-previews"></div>
        </section>
    </main>

    <footer class="border-t border-base-200 bg-base-100/80">
        <div class="mx-auto max-w-7xl px-4 py-6 text-center text-xs text-base-content/30 sm:px-6">
            <p>Color Explorer · Lis Design System · OKLCH Color Space · Built with Tailwind CSS v4</p>
        </div>
    </footer>

    <script>
        var THEMES = [
            {name:'Default',cls:''},
            {name:'Dark',cls:'dark'},
            {name:'Sepia',cls:'sepia'},
            {name:'Hospital',cls:'hospital'},
            {name:'Midnight',cls:'midnight'},
            {name:'Tokyo Night',cls:'tokyo'},
            {name:'Corporate Blue',cls:'corporate-blue'},
            {name:'Healthcare Blue',cls:'healthcare-blue'},
            {name:'Forest Pine',cls:'forest-pine'},
            {name:'Ocean Deep',cls:'ocean-deep'},
            {name:'Sunset Warm',cls:'sunset-warm'},
            {name:'Creative Purple',cls:'creative-purple'},
            {name:'Tech Indigo',cls:'tech-indigo'},
            {name:'Premium Gold',cls:'premium-gold'},
            {name:'Minimal Clean',cls:'minimal-clean'},
            {name:'Retro Vintage',cls:'retro-vintage'},
            {name:'Glass Morph',cls:'glass-morph'},
            {name:'Neon Glow',cls:'neon-glow'},
            {name:'Carbon Fiber',cls:'carbon-fiber'},
            {name:'Gradient Sunset',cls:'gradient-sunset'},
            {name:'Bamboo',cls:'bamboo'},
            {name:'Rose Gold',cls:'rose-gold'},
            {name:'Lavender',cls:'lavender'},
            {name:'Sky Blue',cls:'sky'},
            {name:'Zen Garden',cls:'zen-garden'},
            {name:'Cherry Blossom',cls:'cherry-blossom'},
            {name:'Sakura Blush',cls:'sakura-blush'},
            {name:'Coral Reef',cls:'coral-reef'}
        ];

        var COLORS = [
            {name:'primary',label:'Primary'},
            {name:'secondary',label:'Secondary'},
            {name:'accent',label:'Accent'},
            {name:'neutral',label:'Neutral'},
            {name:'info',label:'Info'},
            {name:'success',label:'Success'},
            {name:'warning',label:'Warning'},
            {name:'error',label:'Error'}
        ];

        var BASES = [
            {name:'base-100',label:'Base 100',usage:'Page background'},
            {name:'base-200',label:'Base 200',usage:'Card / surface'},
            {name:'base-300',label:'Base 300',usage:'Border / muted'},
            {name:'base-content',label:'Base Content',usage:'Text color'}
        ];

        function getVar(name) {
            return getComputedStyle(document.documentElement).getPropertyValue('--color-'+name).trim();
        }

        function buildSemanticColors() {
            var container = document.getElementById('semantic-colors');
            container.innerHTML = '';
            COLORS.forEach(function(c) {
                var val = getVar(c.name);
                var div = document.createElement('div');
                div.className = 'color-swatch rounded-box border border-base-200 bg-base-100 p-4 shadow-sm cursor-pointer';
                div.innerHTML = '<div class="h-20 rounded-md" style="background:var(--color-'+c.name+')"></div>'
                    + '<p class="mt-2 text-xs font-medium">bg-'+c.name+'</p>'
                    + '<p class="text-[10px] text-base-content/40 font-mono">'+val+'</p>'
                    + '<p class="text-[10px] text-base-content/30">→ <code class="rounded bg-base-200 px-1 py-0.5">text-'+c.name+'</code> <code class="rounded bg-base-200 px-1 py-0.5">border-'+c.name+'</code></p>';
                div.addEventListener('click', function() {
                    navigator.clipboard.writeText('var(--color-'+c.name+')').then(function() {
                        toast('Copied --color-'+c.name+': '+val);
                    });
                });
                container.appendChild(div);
            });
        }

        function buildBaseLayers() {
            var container = document.getElementById('base-layers');
            container.innerHTML = '';
            BASES.forEach(function(b) {
                var div = document.createElement('div');
                div.className = 'rounded-box border border-base-200 p-6 text-center';
                div.style.background = 'var(--color-'+b.name+')';
                div.style.color = 'var(--color-base-content)';
                div.innerHTML = '<span class="text-xs font-medium">'+b.label+'</span><p class="text-[10px] text-base-content/40">'+b.usage+'</p>';
                container.appendChild(div);
            });
        }

        function buildColorScales() {
            var container = document.getElementById('color-scales');
            container.innerHTML = '';
            COLORS.forEach(function(c) {
                var div = document.createElement('div');
                div.className = 'rounded-box border border-base-200 bg-base-100 p-3 shadow-sm';
                var html = '<div class="flex items-center gap-2 mb-2"><span class="text-xs font-medium capitalize">'+c.label+'</span><span class="text-[10px] text-base-content/40 font-mono">'+getVar(c.name)+'</span></div>';
                html += '<div class="flex gap-1">';
                var opacities = ['','/80','/50','/30','/10'];
                opacities.forEach(function(op) {
                    html += '<div class="h-8 flex-1 rounded-sm" style="background:var(--color-'+c.name+op+')" title="bg-'+c.name+op+'"></div>';
                });
                html += '</div><div class="flex gap-1 mt-1 text-[9px] text-base-content/30"><span>Solid</span><span>80%</span><span>50%</span><span>30%</span><span>10%</span></div>';
                div.innerHTML = html;
                container.appendChild(div);
            });
        }

        function buildContrast() {
            var container = document.getElementById('contrast-grid');
            container.innerHTML = '';
            COLORS.forEach(function(c) {
                var div = document.createElement('div');
                div.className = 'rounded-box p-4 text-center';
                div.style.background = 'var(--color-'+c.name+')';
                div.style.color = 'var(--color-'+c.name+'-content)';
                div.innerHTML = '<p class="text-sm font-bold">Aa</p><p class="text-[10px] mt-1">bg-'+c.name+'</p><p class="text-[10px]">text-'+c.name+'-content</p>';
                container.appendChild(div);
            });
        }

        function buildThemePreviews() {
            var container = document.getElementById('theme-previews');
            container.innerHTML = '';
            THEMES.forEach(function(t) {
                var div = document.createElement('div');
                div.className = 'theme-preview rounded-box border border-base-200 bg-base-100 p-4 shadow-sm cursor-pointer';
                div.innerHTML = '<div class="flex gap-1 mb-3"><div class="h-6 flex-1 rounded-sm" style="background:var(--color-primary)"></div><div class="h-6 flex-1 rounded-sm" style="background:var(--color-secondary)"></div><div class="h-6 flex-1 rounded-sm" style="background:var(--color-accent)"></div><div class="h-6 flex-1 rounded-sm" style="background:var(--color-neutral)"></div></div>'
                    + '<p class="text-xs font-medium">'+t.name+'</p>'
                    + '<p class="text-[10px] text-base-content/40">click to apply</p>';
                div.addEventListener('click', function() { applyTheme(t.cls); toast('Applied: '+t.name); });
                container.appendChild(div);
            });
        }

        function applyTheme(cls) {
            var html = document.documentElement;
            html.className = cls || '';
            var isDark = localStorage.getItem('theme-class') && localStorage.getItem('theme-class').includes('dark');
            if(isDark && !cls.includes('dark')) html.classList.add('dark');
            localStorage.setItem('theme-class', html.className);
            document.getElementById('theme-select').value = cls;
            refreshAll();
        }

        function refreshAll() {
            buildSemanticColors();
            buildBaseLayers();
            buildColorScales();
            buildContrast();
        }

        function toast(msg) {
            var t = document.getElementById('toast');
            t.textContent = msg;
            t.style.display = 'block';
            t.className = 'toast fixed bottom-6 left-1/2 z-[999] -translate-x-1/2 rounded-selector bg-neutral px-5 py-2.5 text-xs font-medium text-neutral-content shadow-dropdown';
            setTimeout(function(){t.style.display='none';},2000);
        }

        // ─── Populate theme select ───
        (function() {
            var sel = document.getElementById('theme-select');
            var optgroup = sel.querySelector('optgroup[label="Hand-crafted"]');
            THEMES.forEach(function(t) {
                if(t.cls === '' || t.cls === 'dark' || t.cls === 'sepia' || t.cls === 'hospital' || t.cls === 'midnight' || t.cls === 'tokyo') return;
                var opt = document.createElement('option');
                opt.value = t.cls;
                opt.textContent = t.name;
                optgroup.parentNode.appendChild(opt);
            });
        })();

        document.addEventListener('DOMContentLoaded', function() {
            buildThemePreviews();
            refreshAll();
        });
    </script>
    @include('partials.toast')
</body>
</html>
