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
    <title>Gallery — Lis Design System</title>
    @vite(['resources/css/app.css','resources/js/app.js'])
    <style>
        .gallery-item { transition: transform 0.3s, box-shadow 0.3s; cursor: pointer; overflow: hidden; }
        .gallery-item:hover { transform: scale(1.03); box-shadow: 0 8px 24px rgba(0,0,0,0.12); }
        .gallery-item img { transition: transform 0.3s; }
        .gallery-item:hover img { transform: scale(1.1); }
        .lightbox { display: none; }
        .lightbox.open { display: flex; }
    </style>
</head>
<body class="bg-base-100 text-base-content font-sans antialiased">
    <header class="sticky top-0 z-40 border-b border-base-200 bg-base-100/90 backdrop-blur">
        <div class="mx-auto flex max-w-7xl items-center justify-between px-4 py-3 sm:px-6">
            <div class="flex items-center gap-3">
                <a href="/" class="flex h-8 w-8 items-center justify-center rounded-field bg-primary text-xs font-bold text-primary-content">L</a>
                <span class="text-sm font-semibold">Gallery</span>
            </div>
            <div class="flex items-center gap-2">
                <a href="/profile" class="rounded-field px-3 py-1.5 text-xs text-base-content/50 transition-colors hover:bg-base-200 hover:text-base-content">Profile</a>
                <a href="/blog" class="rounded-field px-3 py-1.5 text-xs text-base-content/50 transition-colors hover:bg-base-200 hover:text-base-content">Blog</a>
                <button onclick="var d=document.documentElement;d.classList.toggle('dark');localStorage.setItem('theme-class',d.className);" class="rounded-field px-2 py-1 text-xs transition-colors hover:bg-base-200">🌙</button>
            </div>
        </div>
    </header>

    <main class="mx-auto max-w-7xl px-4 py-8 sm:px-6 sm:py-12">
        <div class="text-center">
            <span class="inline-flex items-center gap-1.5 rounded-selector bg-primary/10 px-3 py-1 text-xs font-medium text-primary">Gallery</span>
            <h1 class="mt-4 text-3xl font-bold tracking-tight sm:text-4xl">🖼 Photo <span class="text-primary">Gallery</span></h1>
            <p class="mx-auto mt-3 max-w-lg text-sm text-base-content/60">A responsive gallery grid with category filters and lightbox preview.</p>
            <div class="mt-6 flex flex-wrap justify-center gap-2">
                <span class="rounded-selector bg-primary/10 px-3 py-1 text-xs font-medium text-primary cursor-pointer" onclick="filterGallery('all',this)">All</span>
                <span class="rounded-selector bg-base-200 px-3 py-1 text-xs font-medium text-base-content/60 cursor-pointer hover:bg-base-300" onclick="filterGallery('nature',this)">🌿 Nature</span>
                <span class="rounded-selector bg-base-200 px-3 py-1 text-xs font-medium text-base-content/60 cursor-pointer hover:bg-base-300" onclick="filterGallery('city',this)">🏙 City</span>
                <span class="rounded-selector bg-base-200 px-3 py-1 text-xs font-medium text-base-content/60 cursor-pointer hover:bg-base-300" onclick="filterGallery('abstract',this)">🎨 Abstract</span>
                <span class="rounded-selector bg-base-200 px-3 py-1 text-xs font-medium text-base-content/60 cursor-pointer hover:bg-base-300" onclick="filterGallery('tech',this)">💻 Tech</span>
            </div>
        </div>

        <div class="mt-8 columns-1 gap-4 sm:columns-2 lg:columns-3 xl:columns-4" id="gallery-grid">
            <div class="gallery-item rounded-box border border-base-200 bg-base-100 mb-4 break-inside-avoid shadow-sm" data-category="nature" onclick="openLightbox(0)">
                <div class="h-48 bg-gradient-to-br from-green/30 to-emerald/30 flex items-center justify-center text-4xl">🌲</div>
                <div class="p-3"><p class="text-xs font-medium">Forest Trail</p><p class="text-[10px] text-base-content/40">Nature · 1200×800</p></div>
            </div>
            <div class="gallery-item rounded-box border border-base-200 bg-base-100 mb-4 break-inside-avoid shadow-sm" data-category="city" onclick="openLightbox(1)">
                <div class="h-64 bg-gradient-to-br from-blue/30 to-indigo/30 flex items-center justify-center text-4xl">🌆</div>
                <div class="p-3"><p class="text-xs font-medium">City Skyline</p><p class="text-[10px] text-base-content/40">City · 800×1200</p></div>
            </div>
            <div class="gallery-item rounded-box border border-base-200 bg-base-100 mb-4 break-inside-avoid shadow-sm" data-category="abstract" onclick="openLightbox(2)">
                <div class="h-56 bg-gradient-to-br from-purple/30 to-pink/30 flex items-center justify-center text-4xl">🌀</div>
                <div class="p-3"><p class="text-xs font-medium">Color Swirl</p><p class="text-[10px] text-base-content/40">Abstract · 1000×1000</p></div>
            </div>
            <div class="gallery-item rounded-box border border-base-200 bg-base-100 mb-4 break-inside-avoid shadow-sm" data-category="tech" onclick="openLightbox(3)">
                <div class="h-52 bg-gradient-to-br from-cyan/30 to-blue/30 flex items-center justify-center text-4xl">💻</div>
                <div class="p-3"><p class="text-xs font-medium">Workspace Setup</p><p class="text-[10px] text-base-content/40">Tech · 1200×900</p></div>
            </div>
            <div class="gallery-item rounded-box border border-base-200 bg-base-100 mb-4 break-inside-avoid shadow-sm" data-category="nature" onclick="openLightbox(4)">
                <div class="h-60 bg-gradient-to-br from-yellow/30 to-orange/30 flex items-center justify-center text-4xl">🌅</div>
                <div class="p-3"><p class="text-xs font-medium">Sunset Horizon</p><p class="text-[10px] text-base-content/40">Nature · 900×1200</p></div>
            </div>
            <div class="gallery-item rounded-box border border-base-200 bg-base-100 mb-4 break-inside-avoid shadow-sm" data-category="city" onclick="openLightbox(5)">
                <div class="h-48 bg-gradient-to-br from-slate/30 to-stone/30 flex items-center justify-center text-4xl">🏗</div>
                <div class="p-3"><p class="text-xs font-medium">Urban Architecture</p><p class="text-[10px] text-base-content/40">City · 1200×800</p></div>
            </div>
            <div class="gallery-item rounded-box border border-base-200 bg-base-100 mb-4 break-inside-avoid shadow-sm" data-category="abstract" onclick="openLightbox(6)">
                <div class="h-72 bg-gradient-to-br from-red/30 to-orange/30 flex items-center justify-center text-4xl">🎨</div>
                <div class="p-3"><p class="text-xs font-medium">Fluid Art</p><p class="text-[10px] text-base-content/40">Abstract · 800×1400</p></div>
            </div>
            <div class="gallery-item rounded-box border border-base-200 bg-base-100 mb-4 break-inside-avoid shadow-sm" data-category="tech" onclick="openLightbox(7)">
                <div class="h-56 bg-gradient-to-br from-teal/30 to-green/30 flex items-center justify-center text-4xl">⚡</div>
                <div class="p-3"><p class="text-xs font-medium">Data Center</p><p class="text-[10px] text-base-content/40">Tech · 1000×1000</p></div>
            </div>
            <div class="gallery-item rounded-box border border-base-200 bg-base-100 mb-4 break-inside-avoid shadow-sm" data-category="nature" onclick="openLightbox(8)">
                <div class="h-52 bg-gradient-to-br from-sky/30 to-blue/30 flex items-center justify-center text-4xl">🏔</div>
                <div class="p-3"><p class="text-xs font-medium">Mountain Peak</p><p class="text-[10px] text-base-content/40">Nature · 1200×900</p></div>
            </div>
            <div class="gallery-item rounded-box border border-base-200 bg-base-100 mb-4 break-inside-avoid shadow-sm" data-category="city" onclick="openLightbox(9)">
                <div class="h-64 bg-gradient-to-br from-amber/30 to-yellow/30 flex items-center justify-center text-4xl">🌃</div>
                <div class="p-3"><p class="text-xs font-medium">Night Lights</p><p class="text-[10px] text-base-content/40">City · 800×1200</p></div>
            </div>
        </div>

        {{-- Lightbox --}}
        <div id="lightbox" class="lightbox fixed inset-0 z-50 items-center justify-center bg-base-300/80 backdrop-blur-md" onclick="closeLightbox(event)">
            <button class="absolute right-6 top-6 text-2xl text-base-content/60 hover:text-base-content z-10">&times;</button>
            <div class="mx-4 max-w-3xl w-full rounded-box border border-base-200 bg-base-100 p-6 shadow-modal" onclick="event.stopPropagation()">
                <div id="lightbox-content" class="h-80 rounded-box bg-gradient-to-br from-primary/20 to-secondary/20 flex items-center justify-center text-6xl"></div>
                <div class="mt-4">
                    <p id="lightbox-title" class="font-semibold"></p>
                    <p id="lightbox-meta" class="text-xs text-base-content/50 mt-1"></p>
                </div>
                <div class="mt-4 flex justify-between">
                    <button onclick="prevImage()" class="rounded-field border border-base-300 bg-base-100 px-4 py-2 text-xs font-medium text-base-content hover:bg-base-200">← Previous</button>
                    <button onclick="nextImage()" class="rounded-field bg-primary px-4 py-2 text-xs font-medium text-primary-content hover:bg-primary/80">Next →</button>
                </div>
            </div>
        </div>
    </main>

    <footer class="border-t border-base-200 bg-base-100/80">
        <div class="mx-auto max-w-7xl px-4 py-6 text-center text-xs text-base-content/30 sm:px-6">
            <p>Gallery Page · Lis Design System · 10 items · Built with Tailwind CSS v4</p>
        </div>
    </footer>

    <script>
        var items = [
            {title:'Forest Trail',cat:'nature',meta:'Nature · 1200×800',emoji:'🌲',grad:'from-green/30 to-emerald/30'},
            {title:'City Skyline',cat:'city',meta:'City · 800×1200',emoji:'🌆',grad:'from-blue/30 to-indigo/30'},
            {title:'Color Swirl',cat:'abstract',meta:'Abstract · 1000×1000',emoji:'🌀',grad:'from-purple/30 to-pink/30'},
            {title:'Workspace Setup',cat:'tech',meta:'Tech · 1200×900',emoji:'💻',grad:'from-cyan/30 to-blue/30'},
            {title:'Sunset Horizon',cat:'nature',meta:'Nature · 900×1200',emoji:'🌅',grad:'from-yellow/30 to-orange/30'},
            {title:'Urban Architecture',cat:'city',meta:'City · 1200×800',emoji:'🏗',grad:'from-slate/30 to-stone/30'},
            {title:'Fluid Art',cat:'abstract',meta:'Abstract · 800×1400',emoji:'🎨',grad:'from-red/30 to-orange/30'},
            {title:'Data Center',cat:'tech',meta:'Tech · 1000×1000',emoji:'⚡',grad:'from-teal/30 to-green/30'},
            {title:'Mountain Peak',cat:'nature',meta:'Nature · 1200×900',emoji:'🏔',grad:'from-sky/30 to-blue/30'},
            {title:'Night Lights',cat:'city',meta:'City · 800×1200',emoji:'🌃',grad:'from-amber/30 to-yellow/30'}
        ];
        var current = 0;

        function filterGallery(cat, btn) {
            document.querySelectorAll('[class*="rounded-selector"][class*="cursor-pointer"]').forEach(function(t){
                if(t.onclick) { t.classList.remove('bg-primary/10','text-primary'); t.classList.add('bg-base-200','text-base-content/60'); }
            });
            if(btn) { btn.classList.remove('bg-base-200','text-base-content/60'); btn.classList.add('bg-primary/10','text-primary'); }
            document.querySelectorAll('#gallery-grid > div').forEach(function(el,i){
                if(cat === 'all') el.style.display = '';
                else el.style.display = items[i].cat === cat ? '' : 'none';
            });
        }

        function openLightbox(i) {
            current = i;
            var item = items[i];
            document.getElementById('lightbox-content').className = 'h-80 rounded-box bg-gradient-to-br '+item.grad+' flex items-center justify-center text-6xl';
            document.getElementById('lightbox-content').textContent = item.emoji;
            document.getElementById('lightbox-title').textContent = item.title;
            document.getElementById('lightbox-meta').textContent = item.meta;
            document.getElementById('lightbox').classList.add('open');
        }

        function closeLightbox(e) {
            if(e.target === document.getElementById('lightbox') || e.target.closest('button')?.textContent === '×') {
                document.getElementById('lightbox').classList.remove('open');
            }
        }

        function prevImage() { if(current > 0) openLightbox(current - 1); }
        function nextImage() { if(current < items.length - 1) openLightbox(current + 1); }

        document.addEventListener('keydown', function(e) {
            if(!document.getElementById('lightbox').classList.contains('open')) return;
            if(e.key === 'Escape') document.getElementById('lightbox').classList.remove('open');
            if(e.key === 'ArrowLeft') prevImage();
            if(e.key === 'ArrowRight') nextImage();
        });
    </script>
    @include('partials.toast')
</body>
</html>
