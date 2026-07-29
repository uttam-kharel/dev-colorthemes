<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script>
        (function(){ var s = localStorage.getItem('theme'); if (s === 'dark' || (!s && window.matchMedia('(prefers-color-scheme: dark)').matches)) document.documentElement.classList.add('dark'); })();
    </script>
    <title>Layout Components — Complete Package Demo</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @include('partials.font-preload')
</head>
<body class="bg-base-100 text-base-content font-sans">

    {{-- NAV --}}
    <header class="sticky top-0 z-50 border-b border-base-200/80 bg-base-100/80 backdrop-blur-lg">
        <div class="mx-auto flex max-w-7xl items-center justify-between px-4 py-3 sm:px-6">
            <div class="flex items-center gap-3">
                <a href="/" class="flex h-8 w-8 items-center justify-center rounded-field bg-gradient-to-br from-primary to-secondary text-xs font-bold text-white shadow-sm">L</a>
                <span class="text-sm font-semibold hidden sm:inline">Layout Components</span>
                <span class="hidden rounded-selector bg-primary/10 px-2 py-0.5 text-[9px] font-medium text-primary sm:inline-block">30 Components</span>
            </div>
            <div class="flex items-center gap-2 sm:gap-3">
                <a href="/layouts" class="text-xs text-base-content/50 hover:text-base-content">Patterns</a>
                <a href="/guide" class="text-xs text-base-content/50 hover:text-base-content">Guide</a>
                <button onclick="var d=document.documentElement;d.classList.toggle('dark');localStorage.setItem('theme',d.classList.contains('dark')?'dark':'light')"
                    class="flex h-8 w-8 items-center justify-center rounded-field text-base-content/40 hover:bg-base-200 hover:text-base-content transition-colors">
                    <svg class="block dark:hidden h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"/></svg>
                    <svg class="hidden dark:block h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                </button>
            </div>
        </div>
    </header>

    {{-- HERO --}}
    <section class="relative overflow-hidden border-b border-base-200/80">
        <div class="mx-auto max-w-6xl px-4 py-16 sm:px-6 text-center">
            <span class="inline-flex items-center gap-1.5 rounded-selector bg-primary/10 px-3 py-1 text-xs font-medium text-primary border border-primary/10">Blade Components Package</span>
            <h1 class="mt-6 text-4xl font-extrabold tracking-tight sm:text-5xl bg-gradient-to-r from-base-content via-primary to-secondary bg-clip-text text-transparent">
                Layout Components Package
            </h1>
            <p class="mx-auto mt-4 max-w-3xl text-base text-base-content/50 leading-relaxed">
                <strong class="text-base-content">30 reusable Blade layout components</strong> with Alpine.js interactivity.
                Each component is a complete, production-ready layout shell you can drop into any Laravel project.
                Usage: <code class="rounded bg-base-200 px-1.5 py-0.5 text-xs text-primary">&lt;x-layouts.sidebar&gt;</code>
            </p>
            <div class="mt-6 flex flex-wrap justify-center gap-2 text-[10px]">
                <span class="rounded-field bg-primary/10 text-primary px-2.5 py-1">📦 Drop-in components</span>
                <span class="rounded-field bg-secondary/10 text-secondary px-2.5 py-1">⚡ Alpine.js ready</span>
                <span class="rounded-field bg-accent/10 text-accent px-2.5 py-1">🎨 Theme-aware</span>
                <span class="rounded-field bg-success/10 text-success px-2.5 py-1">📱 Responsive</span>
            </div>
        </div>
    </section>

    <div class="mx-auto max-w-6xl px-4 py-8 sm:px-6 sm:py-12">

        <p class="text-xs text-base-content/40 mb-8">Below are all 30 layout components with live previews and usage examples.</p>

        {{-- COMPONENT LIST --}}
        <div class="grid gap-6">

            @php
            $components = [
                ['id' => 'hero-centered', 'name' => 'Hero / Centered', 'tag' => 'layouts.hero-centered', 'badge' => 'Essential', 'icon' => '🎯', 'desc' => 'Full-width hero with centered content for landing pages.'],
                ['id' => 'holy-grail', 'name' => 'Holy Grail', 'tag' => 'layouts.holy-grail', 'badge' => 'Essential', 'icon' => '🏛', 'desc' => 'Header + sidebar + main + aside + footer.'],
                ['id' => 'sidebar', 'name' => 'Sidebar + Content', 'tag' => 'layouts.sidebar', 'badge' => 'Essential', 'icon' => '📂', 'desc' => 'Fixed sidebar with fluid content area.'],
                ['id' => 'dashboard', 'name' => 'Dashboard', 'tag' => 'layouts.dashboard', 'badge' => 'Popular', 'icon' => '📊', 'desc' => 'Sidebar + stats + charts. Full Alpine toggle.'],
                ['id' => 'card-grid', 'name' => 'Card Grid', 'tag' => 'layouts.card-grid', 'badge' => 'Essential', 'icon' => '🔲', 'desc' => 'Auto-fill responsive card grid.'],
                ['id' => 'split-screen', 'name' => 'Split Screen', 'tag' => 'layouts.split-screen', 'badge' => 'Essential', 'icon' => '↔️', 'desc' => '50/50 or custom ratio split layout.'],
                ['id' => 'magazine', 'name' => 'Magazine', 'tag' => 'layouts.magazine', 'badge' => '', 'icon' => '📰', 'desc' => 'Featured hero + side articles grid.'],
                ['id' => 'asymmetric', 'name' => 'Asymmetric Grid', 'tag' => 'layouts.asymmetric', 'badge' => '', 'icon' => '🎨', 'desc' => 'Uneven column spans for visual interest.'],
                ['id' => 'fullscreen-hero', 'name' => 'Fullscreen Hero', 'tag' => 'layouts.fullscreen-hero', 'badge' => '', 'icon' => '🖥', 'desc' => 'Full-viewport hero with overlay.'],
                ['id' => 'staggered', 'name' => 'Staggered / Masonry', 'tag' => 'layouts.staggered', 'badge' => '', 'icon' => '🔀', 'desc' => 'Alternating height grid items.'],
                ['id' => 'multi-row', 'name' => 'Multi-Row Z-Pattern', 'tag' => 'layouts.multi-row', 'badge' => '', 'icon' => '📑', 'desc' => 'Alternating text-image feature rows.'],
                ['id' => 'pricing', 'name' => 'Pricing Table', 'tag' => 'layouts.pricing', 'badge' => 'Popular', 'icon' => '🏪', 'desc' => 'Pricing cards with yearly/monthly toggle.'],
                ['id' => 'chat', 'name' => 'Chat / Messaging', 'tag' => 'layouts.chat', 'badge' => '', 'icon' => '💬', 'desc' => 'Contact list + conversation layout.'],
                ['id' => 'settings', 'name' => 'Settings Panel', 'tag' => 'layouts.settings', 'badge' => '', 'icon' => '⚙️', 'desc' => 'Settings nav + content with tab switching.'],
                ['id' => 'auth', 'name' => 'Auth / Login', 'tag' => 'layouts.auth', 'badge' => 'Essential', 'icon' => '🔐', 'desc' => 'Centered auth card with logo slot.'],
                ['id' => 'kanban', 'name' => 'Kanban Board', 'tag' => 'layouts.kanban', 'badge' => 'New', 'icon' => '📋', 'desc' => 'Drag & drop board with Alpine.js.'],
                ['id' => 'team', 'name' => 'Team Grid', 'tag' => 'layouts.team', 'badge' => '', 'icon' => '👥', 'desc' => 'Profile card grid with auto-fit.'],
                ['id' => 'form', 'name' => 'Form Layout', 'tag' => 'layouts.form', 'badge' => '', 'icon' => '📝', 'desc' => 'Vertical or inline form layout.'],
                ['id' => 'article', 'name' => 'Article / Blog', 'tag' => 'layouts.article', 'badge' => '', 'icon' => '📄', 'desc' => 'Constrained-width article with typography.'],
                ['id' => 'search', 'name' => 'Search Results', 'tag' => 'layouts.search', 'badge' => '', 'icon' => '🔍', 'desc' => 'Search bar + filters + results list.'],
                ['id' => 'contact', 'name' => 'Contact / Support', 'tag' => 'layouts.contact', 'badge' => '', 'icon' => '📞', 'desc' => 'Split form + info layout.'],
                ['id' => 'analytics', 'name' => 'Analytics', 'tag' => 'layouts.analytics', 'badge' => '', 'icon' => '📊', 'desc' => 'KPI cards + chart + period filter.'],
                ['id' => 'gallery', 'name' => 'Gallery / Portfolio', 'tag' => 'layouts.gallery', 'badge' => '', 'icon' => '🎬', 'desc' => 'Image grid with Alpine lightbox.'],
                ['id' => 'table', 'name' => 'Data Table', 'tag' => 'layouts.table', 'badge' => '', 'icon' => '📋', 'desc' => 'Sortable table with Alpine.js.'],
                ['id' => 'media', 'name' => 'Media Object', 'tag' => 'layouts.media', 'badge' => '', 'icon' => '🧩', 'desc' => 'Classic image + content pairing.'],
                ['id' => 'sticky', 'name' => 'Sticky / Scroll', 'tag' => 'layouts.sticky', 'badge' => '', 'icon' => '📌', 'desc' => 'Sticky positioned wrapper.'],
                ['id' => 'carousel', 'name' => 'Carousel', 'tag' => 'layouts.carousel', 'badge' => '', 'icon' => '🎠', 'desc' => 'CSS scroll snap carousel with dots.'],
                ['id' => 'wizard', 'name' => 'Wizard / Stepper', 'tag' => 'layouts.wizard', 'badge' => 'New', 'icon' => '🧭', 'desc' => 'Multi-step form with progress stepper.'],
                ['id' => 'error-404', 'name' => '404 Error Page', 'tag' => 'layouts.error-404', 'badge' => '', 'icon' => '❌', 'desc' => 'Centered 404 page with icon.'],
                ['id' => 'skeleton', 'name' => 'Skeleton Loading', 'tag' => 'layouts.skeleton', 'badge' => '', 'icon' => '🏗', 'desc' => 'Loading skeleton with 5 variants.'],
            ];
            @endphp

            @foreach($components as $comp)
            <section id="{{ $comp['id'] }}" class="rounded-xl border border-base-200/80 bg-base-100 p-5 shadow-sm scroll-mt-24">
                <div class="flex items-start justify-between mb-3">
                    <div class="flex items-center gap-2">
                        <span class="text-lg">{{ $comp['icon'] }}</span>
                        <h2 class="text-sm font-bold">{{ $comp['name'] }}</h2>
                        @if($comp['badge'])
                            <span class="rounded-selector {{ $comp['badge'] === 'Essential' ? 'bg-success/10 text-success' : ($comp['badge'] === 'Popular' ? 'bg-warning/10 text-warning' : 'bg-info/10 text-info') }} px-1.5 py-0.5 text-[9px] font-medium">{{ $comp['badge'] }}</span>
                        @endif
                    </div>
                    <code class="rounded bg-base-200 px-1.5 py-0.5 text-[10px] font-mono text-primary">&lt;x-{{ $comp['tag'] }}&gt;</code>
                </div>
                <p class="text-xs text-base-content/50 mb-3">{{ $comp['desc'] }}</p>

                {{-- Live Demo --}}
                <div class="rounded-lg border border-base-200 overflow-hidden mb-3">
                    @if($comp['id'] === 'hero-centered')
                        <x-layouts.hero-centered title="Welcome to Your Project" description="A production-ready Blade component. Fully customizable with Alpine.js." badge="⚡ Reusable Component" primary-cta="Get Started" secondary-cta="Learn More" class="min-h-[14rem]" />
                    @elseif($comp['id'] === 'holy-grail')
                        <x-layouts.holy-grail class="min-h-[16rem]">
                            <x-slot:header><span class="text-xs">🏛 Holy Grail Demo</span></x-slot:header>
                            <x-slot:sidebar>
                                <div class="text-[10px] space-y-1"><div class="font-semibold text-secondary-content/70 mb-1">NAV</div><div class="hover:bg-secondary-content/10 px-2 py-0.5 rounded">📊 Overview</div><div class="hover:bg-secondary-content/10 px-2 py-0.5 rounded">👥 Users</div><div class="hover:bg-secondary-content/10 px-2 py-0.5 rounded">⚙️ Settings</div></div>
                            </x-slot:sidebar>
                            <div class="text-xs text-base-content/60 p-2">Main Content — this fills remaining space automatically.</div>
                            <x-slot:aside><div class="text-[10px] text-center">📌 Ad<br>📰 News</div></x-slot:aside>
                            <x-slot:footer><span class="text-xs opacity-70">Footer — &copy; 2026</span></x-slot:footer>
                        </x-layouts.holy-grail>
                    @elseif($comp['id'] === 'sidebar')
                        <x-layouts.sidebar class="min-h-[14rem]" sidebar-width="12rem">
                            <x-slot:header><span class="text-xs font-semibold">📂 Sidebar Demo</span></x-slot:header>
                            <x-slot:sidebar>
                                <div class="text-[10px] space-y-1"><div class="font-semibold mb-2">📁 Project</div><div class="px-2 py-1 rounded bg-primary/10 text-primary font-medium">📄 index.php</div><div class="px-2 py-1 rounded">📄 style.css</div><div class="px-2 py-1 rounded">📁 components/</div></div>
                            </x-slot:sidebar>
                            <div class="text-xs text-base-content/60">Main content area. Click the hamburger in the header to toggle sidebar.</div>
                        </x-layouts.sidebar>
                    @elseif($comp['id'] === 'dashboard')
                        <x-layouts.dashboard class="min-h-[18rem]">
                            <x-slot:header>📊 Dashboard</x-slot:header>
                            <x-slot:sidebar>
                                <div class="text-[10px] space-y-1"><div class="bg-primary/10 px-2 py-1 rounded text-primary font-medium">📊 Overview</div><div class="px-2 py-1 rounded opacity-60">👥 Users</div><div class="px-2 py-1 rounded opacity-60">💰 Revenue</div></div>
                            </x-slot:sidebar>
                            <x-slot:stats>
                                <div class="rounded-field bg-base-100 border border-base-200 p-3 text-center"><div class="text-lg font-bold text-primary">2,847</div><div class="text-[9px] text-base-content/40">Patients</div></div>
                                <div class="rounded-field bg-base-100 border border-base-200 p-3 text-center"><div class="text-lg font-bold text-secondary">1,203</div><div class="text-[9px] text-base-content/40">Appts</div></div>
                                <div class="rounded-field bg-base-100 border border-base-200 p-3 text-center"><div class="text-lg font-bold text-success">$48K</div><div class="text-[9px] text-base-content/40">Revenue</div></div>
                                <div class="rounded-field bg-base-100 border border-base-200 p-3 text-center"><div class="text-lg font-bold text-error">23</div><div class="text-[9px] text-base-content/40">Cancels</div></div>
                            </x-slot:stats>
                            <x-slot:charts>
                                <div class="h-20 rounded-lg bg-gradient-to-r from-primary/10 to-secondary/10 flex items-center justify-center text-[10px] text-base-content/30">📈 Chart Area</div>
                                <div class="h-20 rounded-lg bg-gradient-to-r from-success/10 to-primary/10 flex items-center justify-center text-[10px] text-base-content/30">📊 Chart Area</div>
                            </x-slot:charts>
                            <div class="text-[10px] text-base-content/40">Scroll down for recent activity...</div>
                        </x-layouts.dashboard>
                    @elseif($comp['id'] === 'card-grid')
                        <x-layouts.card-grid class="p-3" min-width="10rem">
                            @for($i = 1; $i <= 4; $i++)
                                <div class="rounded-field border border-base-200 bg-base-100 p-4 text-center hover:shadow-md transition-all"><div class="h-8 w-8 rounded bg-primary/10 mx-auto"></div><div class="mt-2 text-xs font-medium">Card {{ $i }}</div><div class="text-[9px] text-base-content/40">Description</div></div>
                            @endfor
                        </x-layouts.card-grid>
                    @elseif($comp['id'] === 'split-screen')
                        <x-layouts.split-screen ratio="1fr 1fr" class="min-h-[10rem]">
                            <x-slot:left><div class="text-center"><span class="text-xl">📝</span><h4 class="text-xs font-bold mt-1">Content</h4></div></x-slot:left>
                            <x-slot:right><div class="text-center"><span class="text-xl">🖼</span><h4 class="text-xs font-bold mt-1">Visual</h4></div></x-slot:right>
                        </x-layouts.split-screen>
                    @elseif($comp['id'] === 'magazine')
                        <x-layouts.magazine class="p-3">
                            <x-slot:featured>
                                <div class="rounded-lg bg-gradient-to-br from-primary/5 to-secondary/5 border border-base-200 p-4 min-h-[8rem]"><span class="rounded-selector bg-primary/10 px-2 py-0.5 text-[9px] text-primary">Featured</span><h4 class="text-xs font-bold mt-2">Main Article</h4><p class="text-[9px] text-base-content/40">Description</p></div>
                            </x-slot:featured>
                            <x-slot:side>
                                <div class="rounded-lg bg-base-100 border border-base-200 p-3"><span class="text-[10px] font-medium">Side Article</span></div>
                                <div class="rounded-lg bg-base-100 border border-base-200 p-3"><span class="text-[10px] font-medium">Side Article</span></div>
                            </x-slot:side>
                            <x-slot:bottom>
                                <div class="rounded-lg bg-base-100 border border-base-200 p-3 text-center text-[10px]">Card</div>
                                <div class="rounded-lg bg-base-100 border border-base-200 p-3 text-center text-[10px]">Card</div>
                                <div class="rounded-lg bg-base-100 border border-base-200 p-3 text-center text-[10px]">Card</div>
                                <div class="rounded-lg bg-base-100 border border-base-200 p-3 text-center text-[10px]">Card</div>
                            </x-slot:bottom>
                        </x-layouts.magazine>
                    @elseif($comp['id'] === 'pricing')
                        <x-layouts.pricing billing="monthly" class="p-3">
                            <x-slot:toggle/>
                            <div class="rounded-xl border border-base-200 bg-base-100 p-4 text-center"><span class="text-[10px] font-semibold uppercase">Starter</span><div class="mt-2"><span class="text-2xl font-extrabold">$19</span><span class="text-xs text-base-content/40">/mo</span></div></div>
                            <div class="rounded-xl border-2 border-primary bg-base-100 p-4 text-center scale-105 shadow-lg"><span class="text-[10px] font-semibold uppercase">Pro</span><span class="rounded-selector bg-primary text-primary-content text-[8px] px-2 py-0.5 ml-2">Popular</span><div class="mt-2"><span class="text-2xl font-extrabold text-primary">$49</span><span class="text-xs text-base-content/40">/mo</span></div></div>
                            <div class="rounded-xl border border-base-200 bg-base-100 p-4 text-center"><span class="text-[10px] font-semibold uppercase">Enterprise</span><div class="mt-2"><span class="text-2xl font-extrabold">$99</span><span class="text-xs text-base-content/40">/mo</span></div></div>
                        </x-layouts.pricing>
                    @elseif($comp['id'] === 'chat')
                        <x-layouts.chat class="min-h-[14rem]">
                            <x-slot:contacts>
                                <div class="rounded bg-primary/10 p-2 text-[10px] font-medium">👤 Alice</div>
                                <div class="rounded p-2 text-[10px] text-base-content/50">👤 Bob</div>
                                <div class="rounded p-2 text-[10px] text-base-content/50">👤 Carol</div>
                            </x-slot:contacts>
                            <x-slot:header>👤 Alice <span class="text-base-content/40 font-normal">— Online</span></x-slot:header>
                            <x-slot:messages>
                                <div class="flex justify-start"><span class="rounded-xl rounded-bl-sm bg-base-200 px-3 py-1.5 text-[10px] max-w-[70%]">Hey! How's it going?</span></div>
                                <div class="flex justify-end"><span class="rounded-xl rounded-br-sm bg-primary/20 px-3 py-1.5 text-[10px] max-w-[70%]">Great! Almost done.</span></div>
                                <div class="flex justify-start"><span class="rounded-xl rounded-bl-sm bg-base-200 px-3 py-1.5 text-[10px] max-w-[70%]">Can you share the preview?</span></div>
                                <div class="flex justify-end"><span class="rounded-xl rounded-br-sm bg-primary/20 px-3 py-1.5 text-[10px] max-w-[70%]">Sure, sending now! 🚀</span></div>
                            </x-slot:messages>
                            <x-slot:input>
                                <div class="flex gap-2"><span class="flex-1 rounded-field bg-base-200 px-3 py-1.5 text-[9px] text-base-content/30">Type a message...</span><span class="rounded-field bg-primary px-3 py-1.5 text-[9px] text-primary-content">Send</span></div>
                            </x-slot:input>
                        </x-layouts.chat>
                    @elseif($comp['id'] === 'settings')
                        <x-layouts.settings class="min-h-[14rem]" active-tab="profile">
                            <x-slot:nav>
                                <div class="rounded bg-primary/10 px-3 py-1.5 text-[10px] font-medium text-primary">👤 Profile</div>
                                <div class="rounded px-3 py-1.5 text-[10px] text-base-content/50">🔒 Security</div>
                                <div class="rounded px-3 py-1.5 text-[10px] text-base-content/50">🔔 Notifications</div>
                                <div class="rounded px-3 py-1.5 text-[10px] text-base-content/50">🎨 Appearance</div>
                            </x-slot:nav>
                            <div class="space-y-3"><div><span class="text-[10px] font-medium text-base-content/60">Profile Settings</span><p class="text-[9px] text-base-content/40">Manage your profile information</p></div><div class="space-y-2"><div class="rounded-field bg-base-200 h-7 w-64"></div><div class="rounded-field bg-base-200 h-7 w-80"></div></div></div>
                        </x-layouts.settings>
                    @elseif($comp['id'] === 'auth')
                        <x-layouts.auth logo="🔐" title="Welcome Back" description="Sign in to your account" class="min-h-[20rem]">
                            <div class="space-y-3"><div class="rounded-field border border-base-300 h-8 w-full"></div><div class="rounded-field border border-base-300 h-8 w-full"></div><div class="rounded-field bg-primary py-2.5 text-[10px] font-medium text-primary-content text-center">Sign In</div></div>
                        </x-layouts.auth>
                    @elseif($comp['id'] === 'kanban')
                        <x-layouts.kanban board-class="min-h-[10rem]"
                            :columns="[
                                ['title' => 'To Do', 'items' => [['title' => 'Design layout', 'description' => 'Due tomorrow'], ['title' => 'Write docs', 'description' => 'Due Friday']]],
                                ['title' => 'In Progress', 'items' => [['title' => 'Build components', 'description' => '65% done']]],
                                ['title' => 'Done', 'items' => [['title' => 'Setup repo', 'description' => 'Completed'], ['title' => 'Config Vite', 'description' => 'Completed']]],
                            ]" />
                    @elseif($comp['id'] === 'team')
                        <x-layouts.team class="p-2">
                            <div class="rounded-xl border border-base-200 bg-base-100 p-4 text-center hover:shadow-md transition-all"><div class="w-10 h-10 rounded-full bg-primary/20 mx-auto flex items-center justify-center text-primary font-bold text-sm">AS</div><h4 class="text-xs font-semibold mt-2">Alice Smith</h4><p class="text-[9px] text-base-content/40">CEO</p></div>
                            <div class="rounded-xl border border-base-200 bg-base-100 p-4 text-center hover:shadow-md transition-all"><div class="w-10 h-10 rounded-full bg-secondary/20 mx-auto flex items-center justify-center text-secondary font-bold text-sm">BJ</div><h4 class="text-xs font-semibold mt-2">Bob Johnson</h4><p class="text-[9px] text-base-content/40">CTO</p></div>
                            <div class="rounded-xl border border-base-200 bg-base-100 p-4 text-center hover:shadow-md transition-all"><div class="w-10 h-10 rounded-full bg-accent/20 mx-auto flex items-center justify-center text-accent font-bold text-sm">CD</div><h4 class="text-xs font-semibold mt-2">Carol Davis</h4><p class="text-[9px] text-base-content/40">Design Lead</p></div>
                            <div class="rounded-xl border border-base-200 bg-base-100 p-4 text-center hover:shadow-md transition-all"><div class="w-10 h-10 rounded-full bg-success/20 mx-auto flex items-center justify-center text-success font-bold text-sm">DW</div><h4 class="text-xs font-semibold mt-2">Dr. Wilson</h4><p class="text-[9px] text-base-content/40">Medical Dir.</p></div>
                        </x-layouts.team>
                    @elseif($comp['id'] === 'form')
                        <x-layouts.form class="p-4">
                            <div class="space-y-2"><div class="rounded-field border border-base-300 h-8 w-full max-w-md"></div><div class="rounded-field border border-base-300 h-8 w-full max-w-md"></div><div class="rounded-field bg-primary py-1.5 text-[10px] text-primary-content text-center max-w-[6rem]">Submit</div></div>
                        </x-layouts.form>
                    @elseif($comp['id'] === 'article')
                        <x-layouts.article title="How to Master CSS Layouts" meta="📅 March 2026 · 8 min read">
                            <p>CSS Grid and Flexbox have transformed the way we build layouts. This guide covers the core concepts you need to know.</p>
                            <p>Start with <strong class="text-base-content">display: grid</strong> for 2D layouts and <strong class="text-base-content">display: flex</strong> for 1D alignment.</p>
                        </x-layouts.article>
                    @elseif($comp['id'] === 'search')
                        <x-layouts.search placeholder="Search components..." class="p-3">
                            <x-slot:filters><div class="flex gap-2 text-[9px]"><span class="rounded-selector bg-primary/10 px-2 py-0.5 text-primary">All</span><span class="rounded-selector bg-base-200 px-2 py-0.5">Docs</span><span class="rounded-selector bg-base-200 px-2 py-0.5">Components</span></div></x-slot:filters>
                            <div class="rounded-lg border border-base-200 p-3"><span class="text-xs font-medium text-primary">Getting Started</span><p class="text-[9px] text-base-content/40">Learn how to set up the system.</p></div>
                            <div class="rounded-lg border border-base-200 p-3"><span class="text-xs font-medium text-primary">Button Component</span><p class="text-[9px] text-base-content/40">All button props reference.</p></div>
                            <div class="rounded-lg border border-base-200 p-3"><span class="text-xs font-medium text-primary">Theme System</span><p class="text-[9px] text-base-content/40">Customize and create themes.</p></div>
                        </x-layouts.search>
                    @elseif($comp['id'] === 'contact')
                        <x-layouts.contact form-title="📧 Send a Message" info-title="📍 Contact Info" class="min-h-[12rem]">
                            <x-slot:form><div class="space-y-2"><div class="rounded-field border border-base-300 h-7 w-full"></div><div class="rounded-field border border-base-300 h-7 w-full"></div><div class="rounded-field border border-base-300 h-12 w-full"></div><div class="rounded-field bg-primary py-1.5 text-[9px] text-primary-content text-center">Send Message</div></div></x-slot:form>
                            <x-slot:info><div class="space-y-2 text-[9px] text-base-content/50"><div>📧 hello@example.com</div><div>📞 +1 (555) 000-0000</div><div>📍 123 Main St</div></div></x-slot:info>
                        </x-layouts.contact>
                    @elseif($comp['id'] === 'analytics')
                        <x-layouts.analytics title="📈 Analytics" period="Last 30 days" class="p-3">
                            <x-slot:kpis>
                                <div class="rounded-lg border border-base-200 p-2.5 bg-base-100"><span class="text-[8px] text-base-content/40">Visitors</span><div class="text-sm font-bold text-primary">24.5K</div></div>
                                <div class="rounded-lg border border-base-200 p-2.5 bg-base-100"><span class="text-[8px] text-base-content/40">Views</span><div class="text-sm font-bold text-secondary">89.2K</div></div>
                                <div class="rounded-lg border border-base-200 p-2.5 bg-base-100"><span class="text-[8px] text-base-content/40">Bounce</span><div class="text-sm font-bold text-warning">32.1%</div></div>
                                <div class="rounded-lg border border-base-200 p-2.5 bg-base-100"><span class="text-[8px] text-base-content/40">Session</span><div class="text-sm font-bold text-success">4m 32s</div></div>
                            </x-slot:kpis>
                            <x-slot:chart><div class="h-16 rounded-lg bg-gradient-to-r from-primary/5 to-accent/5 flex items-center justify-center text-[9px] text-base-content/30">📊 Chart Component</div></x-slot:chart>
                        </x-layouts.analytics>
                    @elseif($comp['id'] === 'gallery')
                        <x-layouts.gallery class="p-2">
                            @for($i = 1; $i <= 4; $i++)
                                <div class="rounded-lg overflow-hidden aspect-square bg-gradient-to-br from-primary/15 to-primary/5 flex items-center justify-center text-[10px] text-primary cursor-pointer hover:ring-2 hover:ring-primary/30 transition-all">Project {{ $i }}</div>
                            @endfor
                        </x-layouts.gallery>
                    @elseif($comp['id'] === 'table')
                        <x-layouts.table :headers="[['label' => 'Name', 'key' => 'name'], ['label' => 'Role', 'key' => 'role'], ['label' => 'Status', 'key' => 'status']]" class="p-2">
                            <tr class="border-t border-base-200 hover:bg-base-100/50"><td class="px-4 py-2 font-medium">Sarah Chen</td><td class="px-4 py-2 text-base-content/50">Cardiologist</td><td class="px-4 py-2"><span class="rounded-selector bg-success/10 text-success px-2 py-0.5">Active</span></td></tr>
                            <tr class="border-t border-base-200 hover:bg-base-100/50"><td class="px-4 py-2 font-medium">Bob Johnson</td><td class="px-4 py-2 text-base-content/50">Neurologist</td><td class="px-4 py-2"><span class="rounded-selector bg-warning/10 text-warning px-2 py-0.5">On Leave</span></td></tr>
                        </x-layouts.table>
                    @elseif($comp['id'] === 'media')
                        <x-layouts.media class="p-3">
                            <x-slot:media><div class="w-8 h-8 rounded-full bg-primary/20 flex items-center justify-center text-primary font-bold text-sm">AS</div></x-slot:media>
                            <div><span class="text-xs font-medium">Alice Smith</span><span class="text-[9px] text-base-content/30 ml-2">2 hours ago</span><p class="text-[10px] text-base-content/50">Just finished the new layout! 🎉</p></div>
                        </x-layouts.media>
                    @elseif($comp['id'] === 'sticky')
                        <x-layouts.sticky offset="0" z-index="10" class="rounded bg-primary/10 p-2 text-[10px] text-primary font-medium text-center">📌 Sticky Header — Scroll to see effect</x-layouts.sticky>
                    @elseif($comp['id'] === 'carousel')
                        <x-layouts.carousel class="p-2" item-width="16rem">
                            <div class="shrink-0 w-48 rounded-lg bg-gradient-to-br from-primary/10 to-primary/5 border border-primary/20 p-4 min-h-[6rem] flex flex-col justify-center snap-center"><span class="text-lg">🎯</span><span class="text-xs font-bold">Slide 1</span></div>
                            <div class="shrink-0 w-48 rounded-lg bg-gradient-to-br from-secondary/10 to-secondary/5 border border-secondary/20 p-4 min-h-[6rem] flex flex-col justify-center snap-center"><span class="text-lg">🏛</span><span class="text-xs font-bold">Slide 2</span></div>
                            <div class="shrink-0 w-48 rounded-lg bg-gradient-to-br from-accent/10 to-accent/5 border border-accent/20 p-4 min-h-[6rem] flex flex-col justify-center snap-center"><span class="text-lg">📊</span><span class="text-xs font-bold">Slide 3</span></div>
                            <x-slot:dots/>
                        </x-layouts.carousel>
                    @elseif($comp['id'] === 'wizard')
                        <x-layouts.wizard :steps="[['label' => 'Account'], ['label' => 'Profile'], ['label' => 'Confirm']]" :current-step="2" class="p-3">
                            <p class="text-xs text-base-content/60">Step 2: Complete your profile information.</p>
                            <div class="space-y-2 mt-3"><div class="rounded-field border border-base-300 h-7 w-full max-w-sm"></div><div class="rounded-field border border-base-300 h-7 w-full max-w-sm"></div></div>
                        </x-layouts.wizard>
                    @elseif($comp['id'] === 'error-404')
                        <x-layouts.error-404 icon="🔮" title="Page Not Found" message="This page doesn't exist or has been moved." action-text="🏠 Go Home" action-url="#" class="min-h-[14rem]" />
                    @elseif($comp['id'] === 'skeleton')
                        <x-layouts.skeleton variant="dashboard" class="p-3" />
                    @elseif($comp['id'] === 'asymmetric')
                        <x-layouts.asymmetric class="p-2" columns="4">
                            <div class="col-span-2 row-span-2 rounded-lg bg-gradient-to-br from-primary/10 to-primary/5 border border-primary/20 p-4 flex items-center justify-center text-primary text-xs font-medium min-h-[6rem]">Wide + Tall</div>
                            <div class="rounded-lg bg-gradient-to-br from-secondary/10 to-secondary/5 border border-secondary/20 p-4 flex items-center justify-center text-secondary text-xs">Small</div>
                            <div class="rounded-lg bg-gradient-to-br from-accent/10 to-accent/5 border border-accent/20 p-4 flex items-center justify-center text-accent text-xs">Small</div>
                            <div class="rounded-lg bg-gradient-to-br from-success/10 to-success/5 border border-success/20 p-4 flex items-center justify-center text-success text-xs">Small</div>
                            <div class="col-span-3 rounded-lg bg-gradient-to-br from-warning/10 to-warning/5 border border-warning/20 p-4 flex items-center justify-center text-warning text-xs">Wide</div>
                            <div class="rounded-lg bg-gradient-to-br from-info/10 to-info/5 border border-info/20 p-4 flex items-center justify-center text-info text-xs">Side</div>
                        </x-layouts.asymmetric>
                    @elseif($comp['id'] === 'staggered')
                        <x-layouts.staggered class="p-2" columns="3">
                            <div class="rounded-lg bg-gradient-to-br from-primary/10 to-primary/5 border border-primary/20 flex items-center justify-center text-xs font-medium text-primary" style="grid-row: span 2;">Tall</div>
                            <div class="rounded-lg bg-gradient-to-br from-secondary/10 to-secondary/5 border border-secondary/20 flex items-center justify-center text-xs font-medium text-secondary">Short</div>
                            <div class="rounded-lg bg-gradient-to-br from-accent/10 to-accent/5 border border-accent/20 flex items-center justify-center text-xs font-medium text-accent" style="grid-row: span 3;">X Tall</div>
                            <div class="rounded-lg bg-gradient-to-br from-success/10 to-success/5 border border-success/20 flex items-center justify-center text-xs font-medium text-success">Short</div>
                            <div class="rounded-lg bg-gradient-to-br from-warning/10 to-warning/5 border border-warning/20 flex items-center justify-center text-xs font-medium text-warning" style="grid-row: span 2;">Tall</div>
                            <div class="rounded-lg bg-gradient-to-br from-info/10 to-info/5 border border-info/20 flex items-center justify-center text-xs font-medium text-info">Short</div>
                        </x-layouts.staggered>
                    @elseif($comp['id'] === 'fullscreen-hero')
                        <x-layouts.fullscreen-hero class="min-h-[14rem]" overlay-class="bg-gradient-to-t from-base-100/40 to-transparent">
                            <x-slot:background><div class="w-full h-full bg-gradient-to-br from-primary/30 via-secondary/20 to-accent/30"></div></x-slot:background>
                            <h3 class="text-lg font-extrabold">Fullscreen Hero</h3>
                            <p class="text-xs text-base-content/70 mt-1">Content over background with overlay</p>
                        </x-layouts.fullscreen-hero>
                    @elseif($comp['id'] === 'multi-row')
                        <x-layouts.multi-row class="p-2">
                            <div class="grid grid-cols-2"><div class="p-4"><span class="text-[10px] font-bold text-primary">01</span><h4 class="text-xs font-semibold mt-1">Feature One</h4></div><div class="p-4 bg-gradient-to-l from-primary/[0.05] flex items-center justify-center text-xl">🎯</div></div>
                            <div class="grid grid-cols-2"><div class="p-4 bg-gradient-to-r from-secondary/[0.05] flex items-center justify-center text-xl">⚡</div><div class="p-4"><span class="text-[10px] font-bold text-secondary">02</span><h4 class="text-xs font-semibold mt-1">Feature Two</h4></div></div>
                        </x-layouts.multi-row>
                    @endif
                </div>

                {{-- Code snippet --}}
                <details class="group">
                    <summary class="cursor-pointer text-[10px] text-primary/60 hover:text-primary transition-colors flex items-center gap-1">
                        <svg class="w-2.5 h-2.5 transition-transform group-open:rotate-90" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                        View Usage
                    </summary>
                    <div class="mt-2 rounded-lg bg-base-200/50 p-3 overflow-x-auto">
                        <pre class="text-[10px] leading-relaxed text-base-content/70"><code>&lt;x-{{ $comp['tag'] }}
    @if($comp['id'] === 'hero-centered')title="Your Title" description="Your description"
    primary-cta="Get Started" secondary-cta="Learn More"@elseif($comp['id'] === 'pricing'):billing="'monthly'"@elseif($comp['id'] === 'kanban'):columns="[['title' => 'To Do', 'items' => []]]"@elseif($comp['id'] === 'sidebar')sidebar-width="16rem"@elseif($comp['id'] === 'split-screen')ratio="1fr 1fr"@elseif($comp['id'] === 'skeleton')variant="card"
    :count="3"@elseif($comp['id'] === 'wizard'):steps="[['label' => 'Step 1'], ['label' => 'Step 2']]"
    :current-step="1"@elseif($comp['id'] === 'auth')logo="🔐"
    title="Welcome" description="Sign in"@elseif($comp['id'] === 'dashboard')@endif
&gt;
    @if(in_array($comp['id'], ['sidebar', 'dashboard', 'holy-grail', 'magazine', 'chat', 'settings', 'contact', 'search', 'analytics', 'gallery', 'carousel', 'media']))&lt;x-slot:{{ ['sidebar'=>'sidebar', 'dashboard'=>'header', 'holy-grail'=>'header', 'magazine'=>'featured', 'chat'=>'contacts', 'settings'=>'nav', 'contact'=>'form', 'search'=>'filters', 'analytics'=>'kpis', 'gallery'=>'', 'carousel'=>'', 'media'=>'media'][$comp['id']] }}&gt;
    Your content here
&lt;/x-slot:{{ ['sidebar'=>'sidebar', 'dashboard'=>'header', 'holy-grail'=>'header', 'magazine'=>'featured', 'chat'=>'contacts', 'settings'=>'nav', 'contact'=>'form', 'search'=>'filters', 'analytics'=>'kpis', 'gallery'=>'', 'carousel'=>'', 'media'=>'media'][$comp['id']] }}&gt;@endif
    Main content
&lt;/x-{{ $comp['tag'] }}&gt;</code></pre>
                    </div>
                </details>
            </section>
            @endforeach

        </div>

        {{-- CTA --}}
        <div class="mt-12 rounded-xl border border-primary/20 bg-primary/[0.02] p-8 text-center">
            <span class="text-3xl">🎯</span>
            <h3 class="mt-3 text-lg font-bold">Ready to Use These Layouts?</h3>
            <p class="mt-1 text-sm text-base-content/50 max-w-lg mx-auto">All 30 layout components are ready to use in any Blade view. Just call <code class="rounded bg-base-200 px-1.5 py-0.5 text-xs text-primary">&lt;x-layouts.{name}&gt;</code></p>
            <div class="mt-5 flex flex-wrap justify-center gap-3">
                <a href="/layouts" class="rounded-field bg-primary px-5 py-2.5 text-xs font-medium text-primary-content hover:bg-primary/80 transition-all">View Layout Patterns →</a>
                <a href="/guide" class="rounded-field border border-base-300 px-5 py-2.5 text-xs font-medium text-base-content/70 hover:bg-base-200 transition-all">Read the Guide</a>
            </div>
        </div>

    </div>

</body>
</html>
