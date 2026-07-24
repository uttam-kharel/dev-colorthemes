<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script>
        (function(){
            var s = localStorage.getItem('theme-class') || localStorage.getItem('theme');
            if (s) {
                s.split(' ').forEach(function(c) { document.documentElement.classList.add(c); });
            } else if (window.matchMedia('(prefers-color-scheme: dark)').matches) {
                document.documentElement.classList.add('dark');
            }
        })();
    </script>
    <link rel="preconnect" href="https://fonts.googleapis.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <title>Color Palette Explorer — 200 Themes</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        .theme-card { transition: all 0.2s cubic-bezier(0.34, 1.56, 0.64, 1); cursor: pointer; }
        .theme-card:hover { transform: translateY(-2px) scale(1.02); }
        .theme-card.active { outline: 2px solid var(--color-primary); outline-offset: 2px; }
        .color-swatch { transition: all 0.2s ease; }
        .color-swatch:hover { transform: scale(1.15); z-index: 1; }
    </style>
</head>
<body class="bg-base-100 text-base-content font-sans" x-data="paletteApp()" x-init="init()">

    {{-- HEADER --}}
    <header class="sticky top-0 z-40 border-b border-base-200 bg-base-100/90 backdrop-blur">
        <div class="mx-auto flex max-w-7xl items-center justify-between px-4 py-3 sm:px-6">
            <div class="flex items-center gap-3">
                <a href="/" class="flex h-8 w-8 items-center justify-center rounded-field bg-primary text-xs font-bold text-primary-content">L</a>
                <span class="text-sm font-semibold hidden sm:inline">Color Explorer</span>
                <span class="hidden rounded-selector bg-primary/10 px-2 py-0.5 text-[9px] font-medium text-primary sm:inline-block">200 themes</span>
            </div>
            <div class="flex items-center gap-3">
                <a href="/docs" class="text-xs text-base-content/50 hover:text-base-content">Docs</a>
                <button onclick="var d=document.documentElement;d.classList.toggle('dark');localStorage.setItem('theme',d.classList.contains('dark')?'dark':'light')"
                    class="flex h-8 w-8 items-center justify-center rounded-field bg-base-200 text-base-content hover:bg-base-300" aria-label="Toggle dark mode">
                    <svg class="block dark:hidden h-3.5 w-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"/></svg>
                    <svg class="hidden dark:block h-3.5 w-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                </button>
            </div>
        </div>
    </header>

    <div class="mx-auto max-w-7xl px-4 py-6 sm:px-6">
        <div class="mb-8">
            <h1 class="text-3xl font-bold tracking-tight">🎨 Color Palette Explorer</h1>
            <p class="mt-2 text-sm text-base-content/60">Browse all 200+ themes. Click any theme to preview it live on this page.</p>
        </div>

        {{-- CATEGORY FILTER --}}
        <div class="flex flex-wrap gap-1.5 mb-6">
            <button @click="filter = 'all'" class="rounded-selector px-3 py-1.5 text-xs font-medium transition-all" :class="filter === 'all' ? 'bg-primary text-primary-content' : 'bg-base-200 text-base-content/60 hover:bg-base-300'">All</button>
            <template x-for="cat in categories" :key="cat">
                <button @click="filter = cat" class="rounded-selector px-3 py-1.5 text-xs font-medium transition-all" :class="filter === cat ? 'bg-primary text-primary-content' : 'bg-base-200 text-base-content/60 hover:bg-base-300'" x-text="cat"></button>
            </template>
        </div>

        {{-- SEARCH --}}
        <div class="relative mb-6 max-w-md">
            <input type="text" x-model="search" placeholder="Search themes..." class="w-full rounded-field border border-base-300 bg-base-100 px-3 py-2 pl-8 text-xs text-base-content placeholder-base-content/40 focus:border-primary focus:ring-2 focus:ring-primary/20 outline-none transition-all">
            <svg class="absolute left-2.5 top-1/2 -translate-y-1/2 h-3.5 w-3.5 text-base-content/30" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
        </div>

        {{-- PREVIEW BAR --}}
        <div x-show="previewTheme" x-cloak x-transition class="rounded-box border border-base-200 bg-base-100 p-4 shadow-sm mb-6 flex items-center gap-4">
            <div class="flex-1">
                <span class="text-xs font-semibold" x-text="previewTheme"></span>
                <span class="text-[10px] text-base-content/50 ml-2">Preview active — click another theme to switch</span>
            </div>
            <button @click="copyThemeClass(previewTheme)" class="rounded-field bg-primary px-3 py-1.5 text-[10px] font-medium text-primary-content hover:bg-primary/80 transition-all" x-text="copied ? 'Copied!' : 'Copy class'"></button>
            <button @click="previewTheme = null" class="text-xs text-base-content/40 hover:text-base-content transition-colors">✕</button>
        </div>

        {{-- THEME GRID --}}
        <div class="grid gap-3 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 xl:grid-cols-5">
            <template x-for="theme in filteredThemes" :key="theme.class">
                <div class="theme-card rounded-box border border-base-200 bg-base-100 p-3 shadow-sm"
                     :class="previewTheme === theme.class ? 'active' : ''"
                     @click="applyTheme(theme.class)">
                    <div class="flex items-start justify-between mb-2">
                        <span class="text-xs font-medium text-base-content truncate" x-text="theme.name"></span>
                        <span class="text-[9px] text-base-content/30 shrink-0 ml-1" x-text="theme.class"></span>
                    </div>
                    <div class="flex gap-0.5 rounded-field overflow-hidden h-6">
                        <div class="flex-1 color-swatch" :style="'background: var(--color-primary)'" :title="'primary: ' + theme.primary"></div>
                        <div class="flex-1 color-swatch" :style="'background: var(--color-secondary)'" :title="'secondary: ' + theme.secondary"></div>
                        <div class="flex-1 color-swatch" :style="'background: var(--color-accent)'" :title="'accent: ' + theme.accent"></div>
                        <div class="flex-1 color-swatch" :style="'background: var(--color-base-100)'" :title="'base-100: ' + theme.base100"></div>
                        <div class="flex-1 color-swatch" :style="'background: var(--color-base-200)'" :title="'base-200: ' + theme.base200"></div>
                        <div class="flex-1 color-swatch" :style="'background: var(--color-base-300)'" :title="'base-300: ' + theme.base300"></div>
                    </div>
                    <div class="mt-1.5 flex gap-0.5 rounded-field overflow-hidden h-1.5">
                        <div class="flex-1 rounded-l-field" :style="'background: var(--color-info)'"></div>
                        <div class="flex-1" :style="'background: var(--color-success)'"></div>
                        <div class="flex-1" :style="'background: var(--color-warning)'"></div>
                        <div class="flex-1 rounded-r-field" :style="'background: var(--color-error)'"></div>
                    </div>
                    <p class="mt-1 text-[9px] text-base-content/40 truncate" x-text="theme.category"></p>
                </div>
            </template>
        </div>

        <p x-show="filteredThemes.length === 0" class="text-center py-12 text-sm text-base-content/40">No themes match your search. Try a different term.</p>

        {{-- CODE GENERATOR --}}
        <div class="mt-10 rounded-box border border-base-200 bg-base-100 p-5 shadow-sm">
            <h3 class="text-sm font-semibold mb-2">📋 Usage</h3>
            <p class="text-xs text-base-content/60 mb-3">Add any theme class to the <code class="rounded bg-base-200 px-1 py-0.5 text-[10px]">&lt;html&gt;</code> element. Add <code class="rounded bg-base-200 px-1 py-0.5 text-[10px]">dark</code> for dark mode:</p>
            <pre class="overflow-x-auto rounded-lg bg-base-200/50 p-3 text-[10px] leading-relaxed text-base-content/70" x-text="'&lt;html class=&quot;' + (previewTheme || 'hospital') + '&quot;&gt;     ← Light mode\n&lt;html class=&quot;' + (previewTheme || 'hospital') + ' dark&quot;&gt; ← Dark mode'"></pre>
            <button @click="copyThemeClass('')" class="mt-3 rounded-field bg-base-200 px-3 py-1.5 text-[10px] font-medium text-base-content/70 hover:bg-base-300 transition-all">{{-- Reset button --}}</button>
        </div>
    </div>

    <script>
        function paletteApp() {
            return {
                search: '',
                filter: 'all',
                previewTheme: null,
                copied: false,
                categories: ['Hand-crafted', 'Corporate', 'Healthcare', 'Tech', 'Nature', 'Luxury', 'Education', 'Creative', 'Travel', 'Food', 'Sports', 'Specialty', 'Webflow', 'Spectrum'],
                themes: [
                    { name: 'Hospital', class: 'hospital', category: 'Hand-crafted', primary: '#2563eb' },
                    { name: 'Midnight', class: 'midnight', category: 'Hand-crafted', primary: '#7c3aed' },
                    { name: 'Sepia', class: 'sepia', category: 'Hand-crafted', primary: '#d97706' },
                    { name: 'Tokyo', class: 'tokyo', category: 'Hand-crafted', primary: '#e91e63' },
                    { name: 'Corporate Blue', class: 'corporate-blue', category: 'Corporate', primary: '#2563eb' },
                    { name: 'Banking Gold', class: 'banking-gold', category: 'Corporate', primary: '#d97706' },
                    { name: 'Trust Navy', class: 'trust-navy', category: 'Corporate', primary: '#1e3a5f' },
                    { name: 'Healthcare Blue', class: 'healthcare-blue', category: 'Healthcare', primary: '#0284c7' },
                    { name: 'Calm Mint', class: 'calm-mint', category: 'Healthcare', primary: '#0d9488' },
                    { name: 'Healing Sage', class: 'healing-sage', category: 'Healthcare', primary: '#4d7c6b' },
                    { name: 'Tech Indigo', class: 'tech-indigo', category: 'Tech', primary: '#4f46e5' },
                    { name: 'Cyber Blue', class: 'cyber-blue', category: 'Tech', primary: '#06b6d4' },
                    { name: 'AI Magenta', class: 'ai-magenta', category: 'Tech', primary: '#d946ef' },
                    { name: 'Forest Pine', class: 'forest-pine', category: 'Nature', primary: '#059669' },
                    { name: 'Ocean Deep', class: 'ocean-deep', category: 'Nature', primary: '#0284c7' },
                    { name: 'Desert Sand', class: 'desert-sand', category: 'Nature', primary: '#d97706' },
                    { name: 'Premium Gold', class: 'premium-gold', category: 'Luxury', primary: '#f59e0b' },
                    { name: 'Royal Plum', class: 'royal-plum', category: 'Luxury', primary: '#7c3aed' },
                    { name: 'Midnight Sapphire', class: 'midnight-sapphire', category: 'Luxury', primary: '#312e81' },
                    { name: 'Academic Blue', class: 'academic-blue', category: 'Education', primary: '#3b82f6' },
                    { name: 'Learning Green', class: 'learning-green', category: 'Education', primary: '#22c55e' },
                    { name: 'Creative Purple', class: 'creative-purple', category: 'Creative', primary: '#a855f7' },
                    { name: 'Studio Amber', class: 'studio-amber', category: 'Creative', primary: '#f59e0b' },
                    { name: 'Coastal Blue', class: 'coastal-blue', category: 'Travel', primary: '#0ea5e9' },
                    { name: 'Sunset Warm', class: 'sunset-warm', category: 'Travel', primary: '#f97316' },
                    { name: 'Restaurant Red', class: 'restaurant-red', category: 'Food', primary: '#dc2626' },
                    { name: 'Cafe Brown', class: 'cafe-brown', category: 'Food', primary: '#92400e' },
                    { name: 'Sport Red', class: 'sport-red', category: 'Sports', primary: '#ef4444' },
                    { name: 'Energy Orange', class: 'energy-orange', category: 'Sports', primary: '#f97316' },
                    { name: 'Zen Calm', class: 'zen-calm', category: 'Specialty', primary: '#84cc16' },
                    { name: 'Retro Vintage', class: 'retro-vintage', category: 'Specialty', primary: '#b45309' },
                    { name: 'Aurora Mist', class: 'aurora-mist', category: 'Specialty', primary: '#a78bfa' },
                    { name: 'Pastel Blush', class: 'pastel-blush', category: 'Webflow', primary: '#f472b6' },
                    { name: 'Cherry Bridal', class: 'cherry-bridal', category: 'Webflow', primary: '#e11d48' },
                    { name: 'Mossy Forest', class: 'mossy-forest', category: 'Webflow', primary: '#65a30d' },
                    { name: 'Red', class: 'red', category: 'Spectrum', primary: '#ef4444' },
                    { name: 'Orange', class: 'orange', category: 'Spectrum', primary: '#f97316' },
                    { name: 'Yellow', class: 'yellow', category: 'Spectrum', primary: '#eab308' },
                ],
                get filteredThemes() {
                    let items = this.filter === 'all' ? this.themes : this.themes.filter(t => t.category === this.filter);
                    if (this.search) {
                        const q = this.search.toLowerCase();
                        items = items.filter(t => t.name.toLowerCase().includes(q) || t.class.toLowerCase().includes(q));
                    }
                    return items;
                },
                init() {
                    // Restore theme from localStorage
                    this.previewTheme = localStorage.getItem('preview-theme') || null;
                },
                applyTheme(themeClass) {
                    this.previewTheme = themeClass;
                    localStorage.setItem('preview-theme', themeClass);
                    // Apply to html element preserving dark mode
                    var d = document.documentElement;
                    d.className = themeClass + (d.classList.contains('dark') ? ' dark' : '');
                    this.copied = false;
                },
                copyThemeClass(themeClass) {
                    var text = themeClass ? '<html class="' + themeClass + '">' : '<html class="hospital">';
                    navigator.clipboard.writeText(text).then(() => {
                        this.copied = true;
                        setTimeout(() => this.copied = false, 2000);
                    });
                }
            }
        }
    </script>
</body>
</html>
