@php
// ===== CODE EXAMPLES (defined as PHP strings to avoid Blade processing) =====

$code_btn_vars = "<x-button variant=\"primary\">Primary</x-button>\n<x-button variant=\"secondary\">Secondary</x-button>\n<x-button variant=\"ghost\">Ghost</x-button>\n<x-button variant=\"outline\">Outline</x-button>\n<x-button variant=\"error\">Error</x-button>\n<x-button variant=\"link\">Link</x-button>\n<x-button variant=\"dash\">Dash</x-button>";

$code_btn_sizes = "<x-button size=\"xs\">X Small</x-button>\n<x-button size=\"sm\">Small</x-button>\n<x-button size=\"md\">Medium</x-button>\n<x-button size=\"lg\">Large</x-button>\n<x-button size=\"xl\">X Large</x-button>";

$code_btn_states = "<x-button loading>Loading</x-button>\n<x-button disabled>Disabled</x-button>\n<x-button block variant=\"primary\">Full Width</x-button>\n<x-button circle icon=\"→\" size=\"sm\"></x-button>\n<x-button icon=\"👋\" iconPosition=\"left\">Wave</x-button>\n<x-button variant=\"outline\" href=\"/page\">Link</x-button>";

$code_card = "{{-- Standard --}}\n<x-card title=\"Title\" description=\"...\" badge=\"New\" badgeColor=\"primary\">\n    <p>Content</p>\n</x-card>\n\n<x-card variant=\"compact\" title=\"...\" image=\"url\" />";

$code_badge_all = "<x-badge color=\"primary\">Primary</x-badge>\n<x-badge color=\"success\">Success</x-badge>\n<x-badge color=\"error\">Error</x-badge>\n<x-badge color=\"warning\">Warning</x-badge>";

$code_badge_vars = "<x-badge variant=\"solid\" color=\"primary\">Solid</x-badge>\n<x-badge variant=\"outline\" color=\"accent\">Outline</x-badge>\n<x-badge variant=\"dash\" color=\"warning\">Dash</x-badge>\n<x-badge color=\"success\" dot dotColor=\"success\">Online</x-badge>\n<x-badge size=\"xs\">Tiny</x-badge>";

$code_alert = "<x-alert type=\"info\" title=\"Information\" dismissible>\n    Your appointment is confirmed.\n</x-alert>\n<x-alert type=\"success\" title=\"Success\" dismissible>Done!</x-alert>\n<x-alert type=\"warning\" title=\"Warning\">Expiring soon</x-alert>\n<x-alert type=\"error\" title=\"Error\" dismissible>Failed</x-alert>\n<x-alert type=\"outline\" title=\"Note\">Custom message</x-alert>";

$code_modal = "<x-modal size=\"md\" title=\"Confirm\">\n    @slot('trigger')\n        <x-button>Open Modal</x-button>\n    @endslot\n    <p>Modal body content...</p>\n    @slot('footer')\n        <x-button variant=\"ghost\" @click=\"open = false\">Cancel</x-button>\n        <x-button @click=\"open = false\">Confirm</x-button>\n    @endslot\n</x-modal>";

$code_tab = "<x-tabs variant=\"underline\" :tabs=\"[\n    ['id' => 'tab1', 'label' => ' First', 'content' => '<p>Content 1</p>'],\n    ['id' => 'tab2', 'label' => ' Second', 'content' => '<p>Content 2</p>'],\n    ['id' => 'tab3', 'label' => ' Disabled', 'disabled' => true],\n]\" active=\"tab1\" />";

$code_accordion = "{{-- Single mode --}}\n<x-accordion :items=\"[\n    ['title' => 'FAQ 1', 'content' => '<p>Answer...</p>'],\n    ['title' => 'FAQ 2', 'content' => '<p>Answer...</p>', 'open' => true],\n]\" />\n\n<x-accordion :items=\"[...]\" :multiple=\"true\" />";

$code_input = "<x-input name=\"name\" label=\"Name\" placeholder=\"John\" />\n<x-input name=\"email\" type=\"email\" label=\"Email\" icon=\"📧\" />\n<x-input name=\"bio\" type=\"textarea\" label=\"Bio\" :rows=\"4\" />\n<x-input name=\"password\" type=\"password\" label=\"Password\" />\n<x-input name=\"error\" label=\"Error\" error=\"Required\" />\n<x-input name=\"agree\" type=\"checkbox\" label=\"I agree\" />\n<x-input name=\"wifi\" type=\"toggle\" label=\"Enable\" />\n<x-input name=\"file\" type=\"file\" label=\"Upload\" />";

$code_select = "<x-select name=\"dept\" label=\"Department\"\n    :options=\"['cardio' => 'Cardiology', 'neuro' => 'Neurology']\"\n    placeholder=\"Select...\" />\n\n<x-select name=\"dept\" label=\"Department\"\n    :options=\"" . '$departments' . "\"\n    error=\"Required\" />";

$code_dropdown = "<x-dropdown label=\"Actions\" :items=\"[\n    ['label' => 'Edit', 'icon' => '✏️'],\n    ['label' => 'Save', 'icon' => '💾'],\n    ['divider' => true],\n    ['label' => 'Delete', 'icon' => '🗑️', 'danger' => true],\n]\" />\n\n<x-dropdown label=\"Menu\" align=\"right\" :items=\"[...]\" />";

$code_avatar = "<x-avatar initials=\"JD\" size=\"lg\" />\n<x-avatar initials=\"AB\" size=\"lg\" status=\"online\" />\n<x-avatar src=\"https://...\" size=\"xl\" alt=\"User\" />\n<x-avatar initials=\"MD\" size=\"md\" />";

$code_progress = "<x-progress :value=\"75\" color=\"primary\" size=\"md\" />\n<x-progress :value=\"90\" color=\"success\" size=\"lg\" :showLabel=\"true\" />\n<x-progress :indeterminate=\"true\" color=\"info\" />\n<x-progress :value=\"30\" color=\"warning\" size=\"xs\" />";

$code_breadcrumb = "<x-breadcrumb :items=\"[\n    ['label' => 'Home', 'href' => '/'],\n    ['label' => 'Category', 'href' => '/cat'],\n    ['label' => 'Current', 'active' => true],\n]\" />";

$code_pagination = "<x-pagination :current=\"3\" :total=\"20\" :showPages=\"7\" />\n<x-pagination :current=\"1\" :total=\"5\" url=\"/page?p=\" />";

$code_stat = "<x-stat title=\"Total Patients\" value=\"2,847\" icon=\"👥\" />\n<x-stat title=\"Revenue\" value=\"$48K\" icon=\"💰\" color=\"success\" trend=\"12%\" :trendUp=\"true\" />\n<x-stat title=\"Cancellations\" value=\"23\" color=\"error\" trend=\"3%\" :trendUp=\"false\" />";

$code_spinner = "<x-spinner type=\"spinner\" size=\"md\" />\n<x-spinner type=\"dots\" size=\"md\" />\n<x-spinner type=\"ring\" size=\"md\" color=\"primary\" />\n<x-spinner type=\"ball\" size=\"md\" label=\"Loading\" />\n<x-spinner size=\"lg\" />";

$code_tooltip = "<x-tooltip text=\"Tooltip text\" position=\"top\">\n    <x-button>Hover me</x-button>\n</x-tooltip>\n<x-tooltip text=\"Error!\" position=\"top\" color=\"error\">\n    <span>Danger</span>\n</x-tooltip>";

$code_timeline = "<x-timeline :items=\"[\n    ['title' => 'Event 1', 'time' => 'Today',\n     'description' => 'Details here',\n     'badge' => 'New', 'badgeColor' => 'info'],\n    ['title' => 'Event 2', 'time' => 'Yesterday',\n     'description' => 'More details'],\n]\" />";

$code_steps = "<x-steps :steps=\"[\n    ['label' => 'Step 1', 'description' => 'Start'],\n    ['label' => 'Step 2', 'description' => 'Middle'],\n    ['label' => 'Step 3', 'description' => 'End'],\n]\" :current=\"2\" />\n\n<x-steps :steps=\"[...]\" :current=\"1\" :vertical=\"true\" />";

$code_icon = "<x-icon icon=\"🔥\" size=\"lg\" />\n<x-icon icon=\"❤️\" size=\"md\" class=\"text-error\" />\n<x-icon icon=\"🚀\" size=\"sm\" />\n{{-- SVG variant --}}\n<x-icon type=\"svg\" size=\"md\">\n    <path stroke-linecap=\"round\" stroke-linejoin=\"round\" stroke-width=\"2\" d=\"M5 13l4 4L19 7\" />\n</x-icon>";

$code_indicator = "<x-indicator position=\"top-end\" color=\"error\">\n    @slot('trigger')\n        <x-button size=\"sm\">Inbox</x-button>\n    @endslot\n    3\n</x-indicator>";

$code_kbd = "<x-kbd :keys=\"['Ctrl', 'C']\" />\n<x-kbd :keys=\"['⌘', 'K']\" />\n<x-kbd :keys=\"['Ctrl', 'Shift', 'S']\" />\n<x-kbd>Single key</x-kbd>";

$code_divider = "<x-divider />\n<x-divider position=\"center\">OR</x-divider>\n<x-divider position=\"start\">Section</x-divider>\n<x-divider position=\"end\">End</x-divider>";

$code_skeleton = "<x-skeleton variant=\"text\" :lines=\"4\" />\n<x-skeleton variant=\"card\" />\n<x-skeleton variant=\"avatar\" />\n<x-skeleton variant=\"circle\" width=\"3rem\" height=\"3rem\" />";

$code_rating = "<x-rating :value=\"3\" :max=\"5\" size=\"md\" />\n<x-rating :value=\"4\" :max=\"5\" size=\"lg\" />\n<x-rating :value=\"5\" :max=\"5\" :disabled=\"true\" />";

$code_swap = "<x-swap effect=\"rotate\">\n    <x-slot:off>☀️</x-slot:off>\n    <x-slot:on>🌙</x-slot:on>\n</x-swap>\n\n<x-swap effect=\"flip\">\n    <x-slot:off>OFF</x-slot:off>\n    <x-slot:on>ON</x-slot:on>\n</x-swap>";

$code_menu = "<x-menu :items=\"[\n    ['title' => 'Section'],\n    ['label' => 'Item 1', 'icon' => '📊', 'active' => true],\n    ['label' => 'Item 2', 'icon' => '📅'],\n    ['divider' => true],\n    ['label' => 'Settings', 'icon' => '⚙️'],\n]\" />\n\n<x-menu :items=\"[...]\" :compact=\"true\" />";

$code_mockup = "<x-mockup type=\"window\" title=\"My App\">\n    <p>Window content</p>\n</x-mockup>\n\n<x-mockup type=\"code\" title=\"app.js\">\n    <code>console.log(\"Hello\");</code>\n</x-mockup>\n\n<x-mockup type=\"phone\">\n    <div>Phone content</div>\n</x-mockup>";

$code_chat = "<x-chat position=\"start\" avatar=\"JD\" name=\"John\" time=\"10:32 AM\" message=\"Hello!\" />\n<x-chat position=\"end\" avatar=\"DS\" name=\"Dr. Smith\" time=\"10:33 AM\" message=\"Hi there!\" />";

$code_hero = "<x-hero image=\"/path/to/image.jpg\" :overlay=\"true\">\n    <h2 class=\"text-3xl font-bold\">Title</h2>\n    <p>Description text</p>\n    <x-button>Action</x-button>\n</x-hero>";

$code_carousel = "<x-carousel :items=\"[\n    ['image' => 'url', 'title' => 'Card 1', 'content' => 'Desc'],\n    ['image' => 'url', 'title' => 'Card 2', 'content' => 'Desc'],\n]\" width=\"75%\" />";

$code_drawer = "<x-drawer side=\"left\">\n    <x-slot:menu>\n        <div class=\"p-4\">\n            <x-menu :items=\"[...]\" />\n        </div>\n    </x-slot:menu>\n    <x-button @click=\"open = true\">Open</x-button>\n</x-drawer>";

$code_fileinput = "<x-file-input name=\"doc\" label=\"Upload\" accept=\".pdf,.doc\" />\n\n<x-file-input name=\"images\" label=\"Images\"\n    accept=\"image/*\" :multiple=\"true\" :preview=\"true\" />";

$code_range = "<x-range name=\"volume\" label=\"Volume\"\n    :min=\"0\" :max=\"100\" :value=\"50\"\n    color=\"primary\" :showValue=\"true\" />";

// ===== Side Card Actions (passed to card component as rendered HTML) =====
$sideCardActions = '<button class="btn btn-sm btn-outline">Action</button>';
@endphp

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
            <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@400;500&display=swap" rel="stylesheet">
    <title>Component Atlas — 34 Reusable Blade Components</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        .toast-enter { animation: slide-up-fade 0.3s ease forwards; }
        .toast-exit { animation: fade-out 0.2s ease forwards; }
        .demo-card { transition: all 0.2s cubic-bezier(0.34, 1.56, 0.64, 1); }
        .demo-card:active { transform: scale(0.97); }
        .section-link { transition: all 0.15s ease; border-left: 2px solid transparent; }
        .section-link.active { border-left-color: var(--color-primary); background: color-mix(in oklab, var(--color-primary) 8%, transparent); color: var(--color-primary); font-weight: 500; }
        .copy-btn .check { display: none; }
        .copy-btn.copied .default { display: none; }
        .copy-btn.copied .check { display: inline-flex !important; }
        .interactive-demo > * { transition: all 0.2s ease; }
        .interactive-demo.clicked > * { transform: scale(1.05); filter: brightness(1.1); }
        @keyframes slide-up-fade { from { opacity: 0; transform: translateY(1rem); } to { opacity: 1; transform: translateY(0); } }
        .scroll-sm::-webkit-scrollbar { width: 4px; height: 4px; }
        .scroll-sm::-webkit-scrollbar-track { background: transparent; }
        .scroll-sm::-webkit-scrollbar-thumb { background: var(--color-base-300); border-radius: 999px; }
    </style>
    @include('partials.font-preload')
</head>
<body class="bg-base-100 text-base-content font-sans scroll-sm"
      x-data="appState()"
      x-init="init()">

    {{-- ===== HEADER ===== --}}
    <header class="sticky top-0 z-50 border-b border-base-200/80 bg-base-100/80 backdrop-blur-lg">
        <div class="mx-auto flex max-w-7xl items-center justify-between px-4 py-2.5 sm:px-6">
            <div class="flex items-center gap-2.5">
                <a href="/" class="flex h-8 w-8 items-center justify-center rounded-field bg-gradient-to-br from-primary to-secondary text-xs font-bold text-white shadow-sm transition-transform hover:scale-105">L</a>
                <span class="text-sm font-semibold hidden sm:inline">Component Atlas</span>
                <span class="hidden rounded-selector bg-primary/10 px-2 py-0.5 text-[10px] font-medium text-primary sm:inline-block">v3.0</span>
            </div>
            <div class="relative flex-1 max-w-md mx-3">
                <input type="text" x-ref="search"
                       x-model="searchQuery"
                       @input="searchComponent(searchQuery)"
                       placeholder="Search 34 components..." aria-label="Search components"
                       class="w-full rounded-field border border-base-300 bg-base-100/50 px-3 py-1.5 pl-8 text-xs text-base-content outline-none transition-colors placeholder:text-base-content/30 focus:border-primary focus:ring-2 focus:ring-primary/20 backdrop-blur-sm">
                <svg class="absolute left-2.5 top-1/2 -translate-y-1/2 h-3 w-3 text-base-content/30" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                <span class="absolute right-2 top-1/2 -translate-y-1/2 hidden sm:flex items-center gap-0.5 rounded-field bg-base-200 px-1.5 py-0.5 text-[9px] text-base-content/30"><span class="text-[8px]">⌘</span>K</span>
                <div x-show="searchResults.length > 0" x-cloak
                     class="absolute top-full mt-1 left-0 right-0 z-50 rounded-box border border-base-200 bg-base-100 p-1.5 shadow-lg max-h-72 overflow-y-auto">
                    <template x-for="result in searchResults" :key="result.id">
                        <button @click="scrollTo(result.id)" class="flex w-full items-center gap-3 rounded-field px-3 py-2.5 text-xs transition-colors hover:bg-base-200" :class="activeSection === result.id ? 'bg-primary/5 text-primary' : 'text-base-content/70'">
                            <span class="flex h-6 w-6 items-center justify-center rounded-full bg-base-200 text-[10px]" x-text="result.icon"></span>
                            <div class="text-left"><span class="font-medium" x-text="result.name"></span><span class="text-base-content/40 ml-2" x-text="result.desc"></span></div>
                            <span class="ml-auto text-[9px] text-base-content/20">Go →</span>
                        </button>
                    </template>
                </div>
            </div>
            <div class="flex items-center gap-1.5">
                <button @click="document.getElementById('nav-sidebar').classList.toggle('-translate-x-full')" class="flex h-8 w-8 items-center justify-center rounded-field text-base-content/40 hover:bg-base-200 hover:text-base-content transition-colors lg:hidden">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
                </button>
                <button @click="toggleTheme()" class="flex h-8 w-8 items-center justify-center rounded-field text-base-content/40 hover:bg-base-200 hover:text-base-content transition-colors" aria-label="Toggle theme">
                    <svg x-show="isDark" x-cloak class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                    <svg x-show="!isDark" x-cloak class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"/></svg>
                </button>
            </div>
        </div>
    </header>

    {{-- ===== LAYOUT ===== --}}
    <div class="mx-auto flex max-w-7xl px-4 py-6 sm:px-6 lg:gap-8">

        {{-- ===== SIDEBAR ===== --}}
        <nav id="nav-sidebar"
             class="fixed left-0 top-14 z-40 h-[calc(100vh-3.5rem)] w-56 shrink-0 -translate-x-full border-r border-base-200 bg-base-100 px-2 py-4 transition-transform duration-300 lg:sticky lg:top-20 lg:h-[calc(100vh-5rem)] lg:translate-x-0 lg:border-r-0 overflow-y-auto scroll-sm">
            <div class="mb-3 px-3 text-[9px] font-semibold uppercase tracking-widest text-base-content/30">Components</div>
            <template x-for="(cat, ci) in categories" :key="ci">
                <div class="mb-3">
                    <div class="px-3 mb-1 text-[9px] font-semibold uppercase tracking-wider text-base-content/20" x-text="cat.name"></div>
                    <template x-for="comp in cat.items" :key="comp.id">
                        <button @click="scrollTo(comp.id)" class="section-link flex w-full items-center gap-2 rounded-field px-3 py-1.5 text-xs transition-all" :class="activeSection === comp.id ? 'active' : 'text-base-content/50 hover:text-base-content'">
                            <span x-text="comp.icon" class="text-[11px]"></span><span x-text="comp.name"></span>
                        </button>
                    </template>
                </div>
            </template>
        </nav>

        {{-- ===== MAIN CONTENT ===== --}}
        <div class="min-w-0 flex-1 lg:pl-0">

            {{-- Hero --}}
            <div class="mb-10 text-center" x-intersect="activeSection = 'hero'">
                <span class="inline-flex items-center gap-1.5 rounded-selector bg-gradient-to-r from-primary/10 to-secondary/10 px-3 py-1 text-xs font-medium text-primary border border-primary/10">Blade + Alpine.js + Tailwind</span>
                <h1 class="mt-4 text-4xl font-extrabold tracking-tight sm:text-5xl bg-gradient-to-r from-base-content to-base-content/60 bg-clip-text text-transparent">Component Atlas</h1>
                <p class="mt-3 max-w-2xl mx-auto text-sm text-base-content/50 leading-relaxed">
                    <strong class="text-base-content/80">34 reusable Blade components</strong> with Alpine.js interactivity and 200+ theme schemes.<br class="hidden sm:inline">
                    Each component is <strong class="text-base-content/80">clickable</strong> — tap to see effects, then copy the code.
                </p>
                <div class="mt-5 flex flex-wrap justify-center gap-2">
                    <span class="rounded-selector bg-base-200 px-2.5 py-1 text-[9px] font-medium text-base-content/50">🔘 x-button</span>
                    <span class="rounded-selector bg-base-200 px-2.5 py-1 text-[9px] font-medium text-base-content/50">🃏 x-card</span>
                    <span class="rounded-selector bg-base-200 px-2.5 py-1 text-[9px] font-medium text-base-content/50">🏷 x-badge</span>
                    <span class="rounded-selector bg-base-200 px-2.5 py-1 text-[9px] font-medium text-base-content/50">⚠ x-alert</span>
                    <span class="rounded-selector bg-base-200 px-2.5 py-1 text-[9px] font-medium text-base-content/50">💬 x-modal</span>
                    <span class="rounded-selector bg-base-200 px-2.5 py-1 text-[9px] font-medium text-base-content/50">📑 x-tabs</span>
                    <span class="rounded-selector bg-primary/10 px-2.5 py-1 text-[9px] font-medium text-primary">+28 more</span>
                </div>
            </div>

            {{-- BUTTONS --}}
            <section id="sec-buttons" class="mb-14 scroll-mt-24" x-intersect="activeSection = 'buttons'">
                <div class="flex items-center gap-2 mb-1">
                    <span class="rounded-selector bg-gradient-to-r from-primary/10 to-secondary/10 px-2 py-0.5 text-[10px] font-medium text-primary border border-primary/10">x-button</span>
                    <h2 class="text-xl font-bold">Buttons</h2>
                </div>
                <p class="text-xs text-base-content/40 mb-5">13 variants · 5 sizes · loading · disabled · icons · block · circle · square · link</p>
                <div class="rounded-box border border-base-200/80 bg-base-100 p-5 shadow-sm mb-4 demo-card hover:shadow-md transition-shadow">
                    <div class="flex items-center justify-between mb-3">
                        <h3 class="text-[11px] font-semibold text-base-content/50 uppercase tracking-wider">Variants</h3>
                        <button @click="toggleCode('btn-vars')" class="flex items-center gap-1 text-[10px] text-primary/60 hover:text-primary transition-colors"><span x-text="showCode['btn-vars'] ? 'Hide' : 'Show'"></span> Code</button>
                    </div>
                    <div class="flex flex-wrap gap-2 interactive-demo">
                        <x-button variant="primary">Primary</x-button>
                        <x-button variant="secondary">Secondary</x-button>
                        <x-button variant="accent">Accent</x-button>
                        <x-button variant="neutral">Neutral</x-button>
                        <x-button variant="info">Info</x-button>
                        <x-button variant="success">Success</x-button>
                        <x-button variant="warning">Warning</x-button>
                        <x-button variant="error">Error</x-button>
                        <x-button variant="ghost">Ghost</x-button>
                        <x-button variant="outline">Outline</x-button>
                        <x-button variant="link">Link</x-button>
                        <x-button variant="soft">Soft</x-button>
                        <x-button variant="dash">Dash</x-button>
                    </div>
                    <div x-show="showCode['btn-vars']" x-cloak x-collapse.duration.200ms class="mt-3">
                        @include('partials.codeblock', ['id' => 'btn-vars', 'code' => $code_btn_vars, 'lang' => 'blade'])
                    </div>
                </div>
                <div class="rounded-box border border-base-200/80 bg-base-100 p-5 shadow-sm mb-4 demo-card hover:shadow-md transition-shadow">
                    <div class="flex items-center justify-between mb-3">
                        <h3 class="text-[11px] font-semibold text-base-content/50 uppercase tracking-wider">Sizes</h3>
                        <button @click="toggleCode('btn-sizes')" class="flex items-center gap-1 text-[10px] text-primary/60 hover:text-primary transition-colors"><span x-text="showCode['btn-sizes'] ? 'Hide' : 'Show'"></span> Code</button>
                    </div>
                    <div class="flex flex-wrap items-end gap-2 interactive-demo">
                        <x-button size="xs">X Small</x-button>
                        <x-button size="sm">Small</x-button>
                        <x-button size="md">Medium</x-button>
                        <x-button size="lg">Large</x-button>
                        <x-button size="xl">X Large</x-button>
                    </div>
                    <div x-show="showCode['btn-sizes']" x-cloak x-collapse.duration.200ms class="mt-3">
                        @include('partials.codeblock', ['id' => 'btn-sizes', 'code' => $code_btn_sizes, 'lang' => 'blade'])
                    </div>
                </div>
                <div class="rounded-box border border-base-200/80 bg-base-100 p-5 shadow-sm mb-4 demo-card hover:shadow-md transition-shadow">
                    <div class="flex items-center justify-between mb-3">
                        <h3 class="text-[11px] font-semibold text-base-content/50 uppercase tracking-wider">States & Modifiers</h3>
                        <button @click="toggleCode('btn-states')" class="flex items-center gap-1 text-[10px] text-primary/60 hover:text-primary transition-colors"><span x-text="showCode['btn-states'] ? 'Hide' : 'Show'"></span> Code</button>
                    </div>
                    <div class="flex flex-wrap gap-2 interactive-demo">
                        <x-button loading>Loading</x-button>
                        <x-button disabled>Disabled</x-button>
                        <x-button block>Block</x-button>
                        <x-button circle icon="→" size="sm"></x-button>
                        <x-button square icon="⋮" size="sm"></x-button>
                        <x-button icon="👋" icon-position="left">Wave</x-button>
                        <x-button icon="→" icon-position="right" variant="accent">Next</x-button>
                        <x-button variant="outline" href="javascript:void(0)">Link</x-button>
                        <x-button variant="primary" icon="★" icon-position="left">Favorite</x-button>
                    </div>
                    <div x-show="showCode['btn-states']" x-cloak x-collapse.duration.200ms class="mt-3">
                        @include('partials.codeblock', ['id' => 'btn-states', 'code' => $code_btn_states, 'lang' => 'blade'])
                    </div>
                </div>
            </section>

            {{-- CARDS --}}
            <section id="sec-cards" class="mb-14 scroll-mt-24" x-intersect="activeSection = 'cards'">
                <div class="flex items-center gap-2 mb-1">
                    <span class="rounded-selector bg-gradient-to-r from-primary/10 to-secondary/10 px-2 py-0.5 text-[10px] font-medium text-primary border border-primary/10">x-card</span>
                    <h2 class="text-xl font-bold">Cards</h2>
                </div>
                <p class="text-xs text-base-content/40 mb-5">5 variants · image · badge · icon · actions · shadow levels</p>
                <div class="grid gap-4 sm:grid-cols-2 mb-2 interactive-demo">
                    <x-card title="Standard Card" description="The default card variant with normal padding and subtle shadow. Perfect for content sections." badge="New" badge-color="primary"><p class="text-xs text-base-content/60">Normal variant with badge and shadow.</p></x-card>
                    <x-card variant="compact" title="Compact Card" description="Less padding for dense layouts and dashboard widgets." image="https://picsum.photos/seed/card1/400/250" badge="Compact" badge-color="secondary" />
                    <x-card variant="bordered" title="Bordered Card" description="Emphasized borders instead of shadow. Great for settings panels." icon="⚙️" shadow="none"><p class="text-xs text-base-content/60">Bordered with icon header, no shadow.</p></x-card>
                    <x-card variant="side" title="Side Card" image="https://picsum.photos/seed/card2/200/200" description="Image beside content on desktop, stacked on mobile." badge="Side" badge-color="accent" :actions="$sideCardActions" />
                </div>
                <div class="flex justify-end mb-4"><button @click="toggleCode('card-code')" class="flex items-center gap-1 text-[10px] text-primary/60 hover:text-primary transition-colors"><span x-text="showCode['card-code'] ? 'Hide' : 'Show'"></span> Code</button></div>
                <div x-show="showCode['card-code']" x-cloak x-collapse.duration.200ms class="mb-2">@include('partials.codeblock', ['id' => 'card', 'code' => $code_card, 'lang' => 'blade'])</div>
            </section>

            {{-- BADGES --}}
            <section id="sec-badges" class="mb-14 scroll-mt-24" x-intersect="activeSection = 'badges'">
                <div class="flex items-center gap-2 mb-1"><span class="rounded-selector bg-gradient-to-r from-primary/10 to-secondary/10 px-2 py-0.5 text-[10px] font-medium text-primary border border-primary/10">x-badge</span><h2 class="text-xl font-bold">Badges</h2></div>
                <p class="text-xs text-base-content/40 mb-5">8 colors · 4 variants · 4 sizes · dot indicator</p>
                <div class="rounded-box border border-base-200/80 bg-base-100 p-5 shadow-sm mb-4 demo-card hover:shadow-md transition-shadow">
                    <div class="flex items-center justify-between mb-3"><h3 class="text-[11px] font-semibold text-base-content/50 uppercase tracking-wider">All Colors</h3><button @click="toggleCode('badge-all')" class="flex items-center gap-1 text-[10px] text-primary/60 hover:text-primary transition-colors"><span x-text="showCode['badge-all'] ? 'Hide' : 'Show'"></span> Code</button></div>
                    <div class="flex flex-wrap gap-1.5 interactive-demo">
                        <x-badge color="primary">Primary</x-badge><x-badge color="secondary">Secondary</x-badge><x-badge color="accent">Accent</x-badge><x-badge color="neutral">Neutral</x-badge>
                        <x-badge color="info">Info</x-badge><x-badge color="success">Success</x-badge><x-badge color="warning">Warning</x-badge><x-badge color="error">Error</x-badge>
                    </div>
                    <div x-show="showCode['badge-all']" x-cloak x-collapse.duration.200ms class="mt-3">@include('partials.codeblock', ['id' => 'badge-all', 'code' => $code_badge_all, 'lang' => 'blade'])</div>
                </div>
                <div class="rounded-box border border-base-200/80 bg-base-100 p-5 shadow-sm mb-4 demo-card hover:shadow-md transition-shadow">
                    <div class="flex items-center justify-between mb-3"><h3 class="text-[11px] font-semibold text-base-content/50 uppercase tracking-wider">Variants, Sizes & Dots</h3><button @click="toggleCode('badge-vars')" class="flex items-center gap-1 text-[10px] text-primary/60 hover:text-primary transition-colors"><span x-text="showCode['badge-vars'] ? 'Hide' : 'Show'"></span> Code</button></div>
                    <div class="space-y-3 interactive-demo">
                        <div class="flex flex-wrap gap-1.5 items-center"><span class="text-[9px] text-base-content/30 w-12">Solid</span><x-badge variant="solid" color="primary">Solid</x-badge><x-badge variant="solid" color="success">Live</x-badge><x-badge variant="solid" color="error">Error</x-badge></div>
                        <div class="flex flex-wrap gap-1.5 items-center"><span class="text-[9px] text-base-content/30 w-12">Dot</span><x-badge color="success" dot dot-color="success">Online</x-badge><x-badge color="warning" dot dot-color="warning">Away</x-badge><x-badge color="error" dot dot-color="error">Busy</x-badge></div>
                        <div class="flex flex-wrap gap-1.5 items-center"><span class="text-[9px] text-base-content/30 w-12">Sizes</span><x-badge size="xs">XS</x-badge><x-badge size="sm">SM</x-badge><x-badge size="md">MD</x-badge><x-badge size="lg">LG</x-badge></div>
                    </div>
                    <div x-show="showCode['badge-vars']" x-cloak x-collapse.duration.200ms class="mt-3">@include('partials.codeblock', ['id' => 'badge-vars', 'code' => $code_badge_vars, 'lang' => 'blade'])</div>
                </div>
            </section>

            {{-- ALERTS --}}
            <section id="sec-alerts" class="mb-14 scroll-mt-24" x-intersect="activeSection = 'alerts'">
                <div class="flex items-center gap-2 mb-1"><span class="rounded-selector bg-gradient-to-r from-primary/10 to-secondary/10 px-2 py-0.5 text-[10px] font-medium text-primary border border-primary/10">x-alert</span><h2 class="text-xl font-bold">Alerts</h2></div>
                <p class="text-xs text-base-content/40 mb-5">5 types · dismissible · optional title · custom icons</p>
                <div class="space-y-3 mb-2 interactive-demo">
                    <x-alert type="info" title="Appointment Confirmed" dismissible>Your appointment is confirmed for tomorrow at 10:00 AM.</x-alert>
                    <x-alert type="success" title="Payment Received" dismissible>Thank you! Your payment of $250 has been processed.</x-alert>
                    <x-alert type="warning" title="Expiring Soon" dismissible>Your prescription will expire in 7 days.</x-alert>
                    <x-alert type="error" title="Error" dismissible>Unable to process your request. Please try again.</x-alert>
                    <x-alert type="outline" title="Custom Message">This is an outlined alert with a custom message.</x-alert>
                </div>
                <div class="flex justify-end mb-4"><button @click="toggleCode('alert-code')" class="flex items-center gap-1 text-[10px] text-primary/60 hover:text-primary transition-colors"><span x-text="showCode['alert-code'] ? 'Hide' : 'Show'"></span> Code</button></div>
                <div x-show="showCode['alert-code']" x-cloak x-collapse.duration.200ms class="mb-2">@include('partials.codeblock', ['id' => 'alert', 'code' => $code_alert, 'lang' => 'blade'])</div>
            </section>

            {{-- MODALS --}}
            <section id="sec-modals" class="mb-14 scroll-mt-24" x-intersect="activeSection = 'modals'">
                <div class="flex items-center gap-2 mb-1"><span class="rounded-selector bg-gradient-to-r from-primary/10 to-secondary/10 px-2 py-0.5 text-[10px] font-medium text-primary border border-primary/10">x-modal</span><h2 class="text-xl font-bold">Modals</h2></div>
                <p class="text-xs text-base-content/40 mb-5">5 sizes · focus trap · escape to close · backdrop blur</p>
                <div class="flex flex-wrap gap-2 mb-2 interactive-demo">
                    <x-modal size="sm" title="Small Modal">@slot('trigger')<x-button variant="outline" size="sm">Small</x-button>@endslot<p class="text-xs text-base-content/70">Small modal with minimal content.</p>@slot('footer')<x-button size="sm" variant="ghost" @click="open = false">Cancel</x-button><x-button size="sm" @click="open = false">Confirm</x-button>@endslot</x-modal>
                    <x-modal size="lg" title="Appointment Form">@slot('trigger')<x-button variant="outline" size="sm">Large</x-button>@endslot<p class="text-xs text-base-content/70 mb-4">Large modal with form content.</p><div class="space-y-3"><x-input name="name" label="Full Name" placeholder="John Doe" /><x-input name="email" label="Email" placeholder="john@example.com" /><x-select name="dept" label="Department" placeholder="Select..." :options="['cardio' => 'Cardiology', 'neuro' => 'Neurology']" /></div>@slot('footer')<x-button size="sm" variant="ghost" @click="open = false">Cancel</x-button><x-button size="sm" @click="open = false">Submit</x-button>@endslot</x-modal>
                    <x-modal title="No Footer" size="sm">@slot('trigger')<x-button variant="soft" size="sm">No Footer</x-button>@endslot<p class="text-xs text-base-content/70">No footer — just title, close button, and body.</p></x-modal>
                </div>
                <div class="flex justify-end mb-4"><button @click="toggleCode('modal-code')" class="flex items-center gap-1 text-[10px] text-primary/60 hover:text-primary transition-colors"><span x-text="showCode['modal-code'] ? 'Hide' : 'Show'"></span> Code</button></div>
                <div x-show="showCode['modal-code']" x-cloak x-collapse.duration.200ms class="mb-2">@include('partials.codeblock', ['id' => 'modal', 'code' => $code_modal, 'lang' => 'blade'])</div>
            </section>

            {{-- TABS --}}
            <section id="sec-tabs" class="mb-14 scroll-mt-24" x-intersect="activeSection = 'tabs'">
                <div class="flex items-center gap-2 mb-1"><span class="rounded-selector bg-gradient-to-r from-primary/10 to-secondary/10 px-2 py-0.5 text-[10px] font-medium text-primary border border-primary/10">x-tabs</span><h2 class="text-xl font-bold">Tabs</h2></div>
                <p class="text-xs text-base-content/40 mb-5">4 variants · Alpine transitions · disabled tabs · icons</p>
                <div class="rounded-box border border-base-200/80 bg-base-100 p-5 shadow-sm mb-2 interactive-demo">
                    @php
                        $demoTabs = [
                            ['id' => 'details', 'label' => ' Details', 'content' => '<p class="text-xs text-base-content/70">Tab content for Details with smooth transitions.</p>'],
                            ['id' => 'settings', 'label' => ' Settings', 'content' => '<p class="text-xs text-base-content/70">Settings tab panel with fade animation.</p>'],
                            ['id' => 'disabled', 'label' => ' Disabled', 'disabled' => true, 'content' => ''],
                            ['id' => 'activity', 'label' => ' Activity', 'content' => '<p class="text-xs text-base-content/70">Activity and log content goes here.</p>'],
                        ];
                    @endphp
                    <x-tabs variant="underline" :tabs="$demoTabs" active="details" />
                </div>
                <div class="flex justify-end mb-4"><button @click="toggleCode('tab-code')" class="flex items-center gap-1 text-[10px] text-primary/60 hover:text-primary transition-colors"><span x-text="showCode['tab-code'] ? 'Hide' : 'Show'"></span> Code</button></div>
                <div x-show="showCode['tab-code']" x-cloak x-collapse.duration.200ms class="mb-2">@include('partials.codeblock', ['id' => 'tab', 'code' => $code_tab, 'lang' => 'blade'])</div>
            </section>

            {{-- ACCORDION --}}
            <section id="sec-accordions" class="mb-14 scroll-mt-24" x-intersect="activeSection = 'accordions'">
                <div class="flex items-center gap-2 mb-1"><span class="rounded-selector bg-gradient-to-r from-primary/10 to-secondary/10 px-2 py-0.5 text-[10px] font-medium text-primary border border-primary/10">x-accordion</span><h2 class="text-xl font-bold">Accordion</h2></div>
                <p class="text-xs text-base-content/40 mb-5">Single/multiple mode · x-collapse animation · bordered</p>
                <div class="grid gap-4 sm:grid-cols-2 mb-2 interactive-demo">
                    <div><h3 class="text-xs font-semibold text-base-content/50 mb-2">Single (default)</h3>
                        <x-accordion :items="[['title' => 'What is Component Atlas?', 'content' => '<p>34 reusable Blade components built with Laravel, Alpine.js, and Tailwind CSS v4.</p>'],['title' => 'How do I use components?', 'content' => '<p>Call <code>&lt;x-button&gt;</code>, <code>&lt;x-card&gt;</code> in any Blade view.</p>', 'open' => true],['title' => 'Can I customize styles?', 'content' => '<p>Yes! Each component accepts a <code>class</code> prop. Theme vars handle dark mode.</p>'],]" :multiple="false" /></div>
                    <div><h3 class="text-xs font-semibold text-base-content/50 mb-2">Multiple open</h3>
                        <x-accordion :items="[['title' => 'Item One', 'content' => '<p>Multiple items can be open simultaneously.</p>', 'id' => 1],['title' => 'Item Two', 'content' => '<p>Each item tracks its own open/close state.</p>', 'id' => 2],['title' => 'Item Three', 'content' => '<p>Try opening multiple items at once!</p>', 'id' => 3],]" :multiple="true" /></div>
                </div>
                <div class="flex justify-end mb-4"><button @click="toggleCode('accordion-code')" class="flex items-center gap-1 text-[10px] text-primary/60 hover:text-primary transition-colors"><span x-text="showCode['accordion-code'] ? 'Hide' : 'Show'"></span> Code</button></div>
                <div x-show="showCode['accordion-code']" x-cloak x-collapse.duration.200ms class="mb-2">@include('partials.codeblock', ['id' => 'accordion', 'code' => $code_accordion, 'lang' => 'blade'])</div>
            </section>

            {{-- INPUTS --}}
            <section id="sec-inputs" class="mb-14 scroll-mt-24" x-intersect="activeSection = 'inputs'">
                <div class="flex items-center gap-2 mb-1"><span class="rounded-selector bg-gradient-to-r from-primary/10 to-secondary/10 px-2 py-0.5 text-[10px] font-medium text-primary border border-primary/10">x-input</span><h2 class="text-xl font-bold">Inputs</h2></div>
                <p class="text-xs text-base-content/40 mb-5">12 types · labels · icons · error states · help text · file · toggle</p>
                <div class="grid gap-4 sm:grid-cols-2 mb-2 interactive-demo">
                    <x-input name="name" label="Full Name" placeholder="John Doe" icon="👤" />
                    <x-input name="email" type="email" label="Email" placeholder="john@example.com" icon="📧" />
                    <x-input name="password" type="password" label="Password" placeholder="••••••••" />
                    <x-input name="phone" type="tel" label="Phone" placeholder="+1 (555) 000-0000" icon="📞" />
                    <x-input name="bio" type="textarea" label="Bio" placeholder="Tell us about yourself..." :rows="3" />
                    <x-input name="error" label="With Error" placeholder="Bad value" error="This field is required" />
                    <div class="flex flex-col gap-3"><x-input name="agree" type="checkbox" label="I agree to terms" /><x-input name="wifi" type="toggle" label="Enable Wi-Fi" /><x-input name="notif" type="toggle" label="Push Notifications" checked /></div>
                    <div class="flex flex-col gap-3"><x-input name="opt1" type="radio" label="Option A" value="a" /><x-input name="opt1" type="radio" label="Option B" value="b" /></div>
                    <x-input name="search" type="search" placeholder="Search..." icon="🔍" /><x-input name="date" type="date" label="Appointment Date" /><x-input name="file" type="file" label="Upload Avatar" help="PNG, JPG up to 2MB" />
                </div>
                <div class="flex justify-end mb-4"><button @click="toggleCode('input-code')" class="flex items-center gap-1 text-[10px] text-primary/60 hover:text-primary transition-colors"><span x-text="showCode['input-code'] ? 'Hide' : 'Show'"></span> Code</button></div>
                <div x-show="showCode['input-code']" x-cloak x-collapse.duration.200ms class="mb-2">@include('partials.codeblock', ['id' => 'input', 'code' => $code_input, 'lang' => 'blade'])</div>
            </section>

            {{-- SELECT --}}
            <section id="sec-selects" class="mb-14 scroll-mt-24" x-intersect="activeSection = 'selects'">
                <div class="flex items-center gap-2 mb-1"><span class="rounded-selector bg-gradient-to-r from-primary/10 to-secondary/10 px-2 py-0.5 text-[10px] font-medium text-primary border border-primary/10">x-select</span><h2 class="text-xl font-bold">Select</h2></div>
                <p class="text-xs text-base-content/40 mb-5">Label · placeholder · options · error state</p>
                <div class="grid gap-4 sm:grid-cols-2 mb-2 interactive-demo">
                    <x-select name="department" label="Department" placeholder="Select..." :options="['cardio' => 'Cardiology', 'neuro' => 'Neurology', 'peds' => 'Pediatrics', 'ortho' => 'Orthopedics']" />
                    <x-select name="doctor" label="Doctor" placeholder="Choose..." :options="['1' => 'Dr. Smith', '2' => 'Dr. Johnson', '3' => 'Dr. Williams']" error="Please select" />
                </div>
                <div class="flex justify-end mb-4"><button @click="toggleCode('select-code')" class="flex items-center gap-1 text-[10px] text-primary/60 hover:text-primary transition-colors"><span x-text="showCode['select-code'] ? 'Hide' : 'Show'"></span> Code</button></div>
                <div x-show="showCode['select-code']" x-cloak x-collapse.duration.200ms class="mb-2">@include('partials.codeblock', ['id' => 'select', 'code' => $code_select, 'lang' => 'blade'])</div>
            </section>

            {{-- DROPDOWN --}}
            <section id="sec-dropdowns" class="mb-14 scroll-mt-24" x-intersect="activeSection = 'dropdowns'">
                <div class="flex items-center gap-2 mb-1"><span class="rounded-selector bg-gradient-to-r from-primary/10 to-secondary/10 px-2 py-0.5 text-[10px] font-medium text-primary border border-primary/10">x-dropdown</span><h2 class="text-xl font-bold">Dropdowns</h2></div>
                <p class="text-xs text-base-content/40 mb-5">Alpine.js · items array · dividers · danger · align</p>
                <div class="flex flex-wrap gap-3 mb-2 interactive-demo">
                    <x-dropdown label="Actions Menu" :items="[['label' => 'Edit', 'icon' => '✏️', 'href' => '#'],['label' => 'Duplicate', 'icon' => '📋', 'href' => '#'],['divider' => true],['label' => 'Settings', 'icon' => '⚙️', 'href' => '#'],['divider' => true],['label' => 'Delete', 'icon' => '🗑️', 'danger' => true, 'href' => '#'],]" />
                    <x-dropdown label="Right Align" align="right" :items="[['label' => 'Profile', 'icon' => '👤'],['label' => 'Account', 'icon' => '🔒', 'active' => true],['divider' => true],['label' => 'Logout', 'icon' => '🚪', 'danger' => true],]" />
                </div>
                <div class="flex justify-end mb-4"><button @click="toggleCode('dropdown-code')" class="flex items-center gap-1 text-[10px] text-primary/60 hover:text-primary transition-colors"><span x-text="showCode['dropdown-code'] ? 'Hide' : 'Show'"></span> Code</button></div>
                <div x-show="showCode['dropdown-code']" x-cloak x-collapse.duration.200ms class="mb-2">@include('partials.codeblock', ['id' => 'dropdown', 'code' => $code_dropdown, 'lang' => 'blade'])</div>
            </section>

            {{-- AVATARS --}}
            <section id="sec-avatars" class="mb-14 scroll-mt-24" x-intersect="activeSection = 'avatars'">
                <div class="flex items-center gap-2 mb-1"><span class="rounded-selector bg-gradient-to-r from-primary/10 to-secondary/10 px-2 py-0.5 text-[10px] font-medium text-primary border border-primary/10">x-avatar</span><h2 class="text-xl font-bold">Avatars</h2></div>
                <p class="text-xs text-base-content/40 mb-5">5 sizes · 4 status indicators · image or initials</p>
                <div class="rounded-box border border-base-200/80 bg-base-100 p-5 shadow-sm mb-4 demo-card hover:shadow-md transition-shadow">
                    <h3 class="text-[11px] font-semibold text-base-content/50 uppercase tracking-wider mb-3">Sizes</h3>
                    <div class="flex flex-wrap items-center gap-3 interactive-demo">
                        <x-avatar initials="XS" size="xs" /><x-avatar initials="SM" size="sm" /><x-avatar initials="MD" size="md" /><x-avatar initials="LG" size="lg" /><x-avatar initials="XL" size="xl" />
                    </div>
                </div>
                <div class="rounded-box border border-base-200/80 bg-base-100 p-5 shadow-sm mb-4 demo-card hover:shadow-md transition-shadow">
                    <div class="flex items-center justify-between mb-3"><h3 class="text-[11px] font-semibold text-base-content/50 uppercase tracking-wider">Status & Images</h3><button @click="toggleCode('avatar-code')" class="flex items-center gap-1 text-[10px] text-primary/60 hover:text-primary transition-colors"><span x-text="showCode['avatar-code'] ? 'Hide' : 'Show'"></span> Code</button></div>
                    <div class="flex flex-wrap items-center gap-4 interactive-demo">
                        <x-avatar initials="JD" size="lg" status="online" /><x-avatar initials="AB" size="lg" status="offline" /><x-avatar initials="CD" size="lg" status="away" /><x-avatar initials="EF" size="lg" status="busy" />
                        <x-avatar src="https://i.pravatar.cc/100?img=11" size="lg" alt="User" /><x-avatar src="https://i.pravatar.cc/100?img=5" size="lg" alt="User" />
                    </div>
                    <div x-show="showCode['avatar-code']" x-cloak x-collapse.duration.200ms class="mt-3">@include('partials.codeblock', ['id' => 'avatar', 'code' => $code_avatar, 'lang' => 'blade'])</div>
                </div>
            </section>

            {{-- PROGRESS --}}
            <section id="sec-progress" class="mb-14 scroll-mt-24" x-intersect="activeSection = 'progress'">
                <div class="flex items-center gap-2 mb-1"><span class="rounded-selector bg-gradient-to-r from-primary/10 to-secondary/10 px-2 py-0.5 text-[10px] font-medium text-primary border border-primary/10">x-progress</span><h2 class="text-xl font-bold">Progress Bars</h2></div>
                <p class="text-xs text-base-content/40 mb-5">8 colors · 5 sizes · indeterminate · percentage label</p>
                <div class="space-y-4 mb-2 interactive-demo">
                    <x-progress :value="75" color="primary" size="md" /><x-progress :value="45" color="secondary" size="sm" />
                    <x-progress :value="90" color="success" size="lg" :show-label="true" /><x-progress :value="30" color="warning" size="xs" />
                    <x-progress :value="60" color="error" size="md" /><x-progress :value="100" color="accent" size="xl" :show-label="true" />
                    <x-progress :indeterminate="true" color="info" size="md" />
                </div>
                <div class="flex justify-end mb-4"><button @click="toggleCode('progress-code')" class="flex items-center gap-1 text-[10px] text-primary/60 hover:text-primary transition-colors"><span x-text="showCode['progress-code'] ? 'Hide' : 'Show'"></span> Code</button></div>
                <div x-show="showCode['progress-code']" x-cloak x-collapse.duration.200ms class="mb-2">@include('partials.codeblock', ['id' => 'progress', 'code' => $code_progress, 'lang' => 'blade'])</div>
            </section>

            {{-- BREADCRUMB --}}
            <section id="sec-breadcrumbs" class="mb-14 scroll-mt-24" x-intersect="activeSection = 'breadcrumbs'">
                <div class="flex items-center gap-2 mb-1"><span class="rounded-selector bg-gradient-to-r from-primary/10 to-secondary/10 px-2 py-0.5 text-[10px] font-medium text-primary border border-primary/10">x-breadcrumb</span><h2 class="text-xl font-bold">Breadcrumbs</h2></div>
                <p class="text-xs text-base-content/40 mb-5">Home icon · active state · href</p>
                <div class="rounded-box border border-base-200/80 bg-base-100 p-5 shadow-sm mb-2 interactive-demo">
                    <x-breadcrumb :items="[['label' => 'Docs', 'href' => '#'],['label' => 'Components', 'href' => '#'],['label' => 'Input', 'active' => true],]" />
                </div>
                <div class="flex justify-end mb-4"><button @click="toggleCode('breadcrumb-code')" class="flex items-center gap-1 text-[10px] text-primary/60 hover:text-primary transition-colors"><span x-text="showCode['breadcrumb-code'] ? 'Hide' : 'Show'"></span> Code</button></div>
                <div x-show="showCode['breadcrumb-code']" x-cloak x-collapse.duration.200ms class="mb-2">@include('partials.codeblock', ['id' => 'breadcrumb', 'code' => $code_breadcrumb, 'lang' => 'blade'])</div>
            </section>

            {{-- PAGINATION --}}
            <section id="sec-pagination" class="mb-14 scroll-mt-24" x-intersect="activeSection = 'pagination'">
                <div class="flex items-center gap-2 mb-1"><span class="rounded-selector bg-gradient-to-r from-primary/10 to-secondary/10 px-2 py-0.5 text-[10px] font-medium text-primary border border-primary/10">x-pagination</span><h2 class="text-xl font-bold">Pagination</h2></div>
                <p class="text-xs text-base-content/40 mb-5">Smart page range · prev/next · ellipsis · disabled</p>
                <div class="rounded-box border border-base-200/80 bg-base-100 p-5 shadow-sm mb-2 interactive-demo">
                    <x-pagination :current="6" :total="12" :show-pages="7" />
                </div>
                <div class="flex justify-end mb-4"><button @click="toggleCode('pag-code')" class="flex items-center gap-1 text-[10px] text-primary/60 hover:text-primary transition-colors"><span x-text="showCode['pag-code'] ? 'Hide' : 'Show'"></span> Code</button></div>
                <div x-show="showCode['pag-code']" x-cloak x-collapse.duration.200ms class="mb-2">@include('partials.codeblock', ['id' => 'pag', 'code' => $code_pagination, 'lang' => 'blade'])</div>
            </section>

            {{-- STATS --}}
            <section id="sec-stats" class="mb-14 scroll-mt-24" x-intersect="activeSection = 'stats'">
                <div class="flex items-center gap-2 mb-1"><span class="rounded-selector bg-gradient-to-r from-primary/10 to-secondary/10 px-2 py-0.5 text-[10px] font-medium text-primary border border-primary/10">x-stat</span><h2 class="text-xl font-bold">Stats</h2></div>
                <p class="text-xs text-base-content/40 mb-5">Title · value · icon · trend up/down · 7 colors</p>
                <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4 mb-2 interactive-demo">
                    <x-stat title="Total Patients" value="2,847" icon="👥" color="primary" description="+12% this month" trend="12%" :trend-up="true" />
                    <x-stat title="Appointments" value="1,203" icon="📅" color="info" description="Today: 47" trend="8%" :trend-up="true" />
                    <x-stat title="Revenue" value="$48,290" icon="💰" color="success" description="+$3,200 vs last month" trend="7.2%" :trend-up="true" />
                    <x-stat title="Cancellations" value="23" icon="⚠️" color="error" description="Minimal impact" trend="3%" :trend-up="false" />
                </div>
                <div class="flex justify-end mb-4"><button @click="toggleCode('stat-code')" class="flex items-center gap-1 text-[10px] text-primary/60 hover:text-primary transition-colors"><span x-text="showCode['stat-code'] ? 'Hide' : 'Show'"></span> Code</button></div>
                <div x-show="showCode['stat-code']" x-cloak x-collapse.duration.200ms class="mb-2">@include('partials.codeblock', ['id' => 'stat', 'code' => $code_stat, 'lang' => 'blade'])</div>
            </section>

            {{-- SPINNERS --}}
            <section id="sec-spinners" class="mb-14 scroll-mt-24" x-intersect="activeSection = 'spinners'">
                <div class="flex items-center gap-2 mb-1"><span class="rounded-selector bg-gradient-to-r from-primary/10 to-secondary/10 px-2 py-0.5 text-[10px] font-medium text-primary border border-primary/10">x-spinner</span><h2 class="text-xl font-bold">Spinners</h2></div>
                <p class="text-xs text-base-content/40 mb-5">4 types · 5 sizes · color variants · label</p>
                <div class="rounded-box border border-base-200/80 bg-base-100 p-5 shadow-sm mb-4 demo-card hover:shadow-md transition-shadow">
                    <div class="flex items-center justify-between mb-3"><h3 class="text-[11px] font-semibold text-base-content/50 uppercase tracking-wider">Types & Sizes</h3><button @click="toggleCode('spin-code')" class="flex items-center gap-1 text-[10px] text-primary/60 hover:text-primary transition-colors"><span x-text="showCode['spin-code'] ? 'Hide' : 'Show'"></span> Code</button></div>
                    <div class="flex flex-wrap items-center gap-6 interactive-demo">
                        <x-spinner type="spinner" size="md" /><x-spinner type="dots" size="md" /><x-spinner type="ring" size="md" /><x-spinner type="ball" size="md" />
                        <x-spinner type="spinner" size="md" color="primary" /><x-spinner type="spinner" size="md" color="secondary" /><x-spinner type="spinner" size="md" color="accent" />
                    </div>
                    <div class="mt-4 flex flex-wrap items-end gap-4 interactive-demo">
                        <x-spinner type="spinner" size="xs" label="XS" /><x-spinner type="spinner" size="sm" label="SM" /><x-spinner type="spinner" size="md" label="MD" /><x-spinner type="spinner" size="lg" label="LG" /><x-spinner type="spinner" size="xl" label="XL" />
                    </div>
                    <div x-show="showCode['spin-code']" x-cloak x-collapse.duration.200ms class="mt-3">@include('partials.codeblock', ['id' => 'spinner', 'code' => $code_spinner, 'lang' => 'blade'])</div>
                </div>
            </section>

            {{-- TOOLTIPS --}}
            <section id="sec-tooltips" class="mb-14 scroll-mt-24" x-intersect="activeSection = 'tooltips'">
                <div class="flex items-center gap-2 mb-1"><span class="rounded-selector bg-gradient-to-r from-primary/10 to-secondary/10 px-2 py-0.5 text-[10px] font-medium text-primary border border-primary/10">x-tooltip</span><h2 class="text-xl font-bold">Tooltips</h2></div>
                <p class="text-xs text-base-content/40 mb-5">4 positions · 4 colors · CSS-only · hover reveal</p>
                <div class="rounded-box border border-base-200/80 bg-base-100 p-5 shadow-sm mb-2 interactive-demo">
                    <div class="flex flex-wrap items-center gap-4">
                        <x-tooltip text="Top tooltip" position="top"><x-button size="sm" variant="outline">Top</x-button></x-tooltip>
                        <x-tooltip text="Bottom tooltip" position="bottom"><x-button size="sm" variant="outline">Bottom</x-button></x-tooltip>
                        <x-tooltip text="Left tooltip" position="left"><x-button size="sm" variant="outline">Left</x-button></x-tooltip>
                        <x-tooltip text="Right tooltip" position="right"><x-button size="sm" variant="outline">Right</x-button></x-tooltip>
                        <x-tooltip text="Primary color" position="top" color="primary"><x-button size="sm" variant="outline">Primary</x-button></x-tooltip>
                        <x-tooltip text="Error!" position="top" color="error"><x-button size="sm" variant="outline">Error</x-button></x-tooltip>
                    </div>
                </div>
                <div class="flex justify-end mb-4"><button @click="toggleCode('tooltip-code')" class="flex items-center gap-1 text-[10px] text-primary/60 hover:text-primary transition-colors"><span x-text="showCode['tooltip-code'] ? 'Hide' : 'Show'"></span> Code</button></div>
                <div x-show="showCode['tooltip-code']" x-cloak x-collapse.duration.200ms class="mb-2">@include('partials.codeblock', ['id' => 'tooltip', 'code' => $code_tooltip, 'lang' => 'blade'])</div>
            </section>

            {{-- TIMELINE + STEPS + ICONS + EXTRA COMPONENTS --}}
            {{-- These sections follow the same pattern but less verbose --}}
            <section id="sec-timelines" class="mb-14 scroll-mt-24" x-intersect="activeSection = 'timelines'">
                <div class="flex items-center gap-2 mb-1"><span class="rounded-selector bg-gradient-to-r from-primary/10 to-secondary/10 px-2 py-0.5 text-[10px] font-medium text-primary border border-primary/10">x-timeline</span><h2 class="text-xl font-bold">Timeline</h2></div>
                <p class="text-xs text-base-content/40 mb-5">Items array · badges · color dots · descriptions · timestamps</p>
                <div class="rounded-box border border-base-200/80 bg-base-100 p-5 shadow-sm mb-2 interactive-demo">
                    <x-timeline :items="[['title' => 'Appointment Scheduled', 'time' => 'Today, 9AM', 'description' => 'Patient checkup booked.', 'badge' => 'New', 'badgeColor' => 'info'],['title' => 'Lab Results Received', 'time' => 'Yesterday, 2:30PM', 'description' => 'Blood work ready for review.', 'color' => '#22c55e', 'badge' => 'Complete', 'badgeColor' => 'success'],['title' => 'Prescription Renewed', 'time' => '2 days ago', 'description' => 'Renewed for patient.', 'color' => '#eab308', 'badge' => 'Pending', 'badgeColor' => 'warning'],]" />
                </div>
                <div class="flex justify-end mb-4"><button @click="toggleCode('tl-code')" class="flex items-center gap-1 text-[10px] text-primary/60 hover:text-primary transition-colors"><span x-text="showCode['tl-code'] ? 'Hide' : 'Show'"></span> Code</button></div>
                <div x-show="showCode['tl-code']" x-cloak x-collapse.duration.200ms class="mb-2">@include('partials.codeblock', ['id' => 'tl', 'code' => $code_timeline, 'lang' => 'blade'])</div>
            </section>

            <section id="sec-steps" class="mb-14 scroll-mt-24" x-intersect="activeSection = 'steps'">
                <div class="flex items-center gap-2 mb-1"><span class="rounded-selector bg-gradient-to-r from-primary/10 to-secondary/10 px-2 py-0.5 text-[10px] font-medium text-primary border border-primary/10">x-steps</span><h2 class="text-xl font-bold">Steps</h2></div>
                <p class="text-xs text-base-content/40 mb-5">Complete/current/upcoming · vertical/horizontal · labels</p>
                <div class="rounded-box border border-base-200/80 bg-base-100 p-5 shadow-sm mb-2 interactive-demo">
                    <x-steps :steps="[['label' => 'Check-in'],['label' => 'Vitals'],['label' => 'Consultation'],['label' => 'Billing'],['label' => 'Follow-up'],]" :current="3" />
                </div>
                <div class="flex justify-end mb-4"><button @click="toggleCode('steps-code')" class="flex items-center gap-1 text-[10px] text-primary/60 hover:text-primary transition-colors"><span x-text="showCode['steps-code'] ? 'Hide' : 'Show'"></span> Code</button></div>
                <div x-show="showCode['steps-code']" x-cloak x-collapse.duration.200ms class="mb-2">@include('partials.codeblock', ['id' => 'steps', 'code' => $code_steps, 'lang' => 'blade'])</div>
            </section>

            <section id="sec-icons" class="mb-14 scroll-mt-24" x-intersect="activeSection = 'icons'">
                <div class="flex items-center gap-2 mb-1"><span class="rounded-selector bg-gradient-to-r from-primary/10 to-secondary/10 px-2 py-0.5 text-[10px] font-medium text-primary border border-primary/10">x-icon</span><h2 class="text-xl font-bold">Icons</h2></div>
                <p class="text-xs text-base-content/40 mb-5">Emoji or SVG · 7 sizes · inline with text · color via Tailwind</p>
                <div class="rounded-box border border-base-200/80 bg-base-100 p-5 shadow-sm mb-2 interactive-demo">
                    <div class="flex flex-wrap items-center gap-4"><x-icon icon="🔥" size="xs" /><x-icon icon="🔥" size="sm" /><x-icon icon="🔥" size="md" /><x-icon icon="🔥" size="lg" /><x-icon icon="🔥" size="xl" /><x-icon icon="🔥" size="2xl" /><x-icon icon="🔥" size="3xl" /></div>
                    <div class="mt-4 flex flex-wrap items-center gap-4"><x-icon icon="❤️" size="md" class="text-error" /><x-icon icon="⭐" size="md" class="text-warning" /><x-icon icon="💎" size="md" class="text-primary" /><x-icon icon="🚀" size="md" class="text-accent" /></div>
                </div>
                <div class="flex justify-end mb-4"><button @click="toggleCode('icon-code')" class="flex items-center gap-1 text-[10px] text-primary/60 hover:text-primary transition-colors"><span x-text="showCode['icon-code'] ? 'Hide' : 'Show'"></span> Code</button></div>
                <div x-show="showCode['icon-code']" x-cloak x-collapse.duration.200ms class="mb-2">@include('partials.codeblock', ['id' => 'icon', 'code' => $code_icon, 'lang' => 'blade'])</div>
            </section>

            <section id="sec-indicators" class="mb-14 scroll-mt-24" x-intersect="activeSection = 'indicators'">
                <div class="flex items-center gap-2 mb-1"><span class="rounded-selector bg-gradient-to-r from-primary/10 to-secondary/10 px-2 py-0.5 text-[10px] font-medium text-primary border border-primary/10">x-indicator</span><h2 class="text-xl font-bold">Indicators</h2></div>
                <p class="text-xs text-base-content/40 mb-5">4 positions · badge colors · notification dot</p>
                <div class="flex flex-wrap items-center gap-6 mb-2 interactive-demo">
                    <x-indicator position="top-end" color="error">
                        @slot('trigger')
                            <x-button size="sm" variant="outline">3</x-button>
                        @endslot
                        Notifications
                    </x-indicator>
                    <x-indicator position="top-start" color="primary">
                        @slot('trigger')
                            <x-avatar initials="JD" size="md" />
                        @endslot
                    </x-indicator>
                    <x-indicator position="bottom-end" color="success">
                        @slot('trigger')
                            <x-button size="sm" variant="outline">✓</x-button>
                        @endslot
                        Verified
                    </x-indicator>
                </div>
                <div class="flex justify-end mb-4"><button @click="toggleCode('indicator-code')" class="flex items-center gap-1 text-[10px] text-primary/60 hover:text-primary transition-colors"><span x-text="showCode['indicator-code'] ? 'Hide' : 'Show'"></span> Code</button></div>
                <div x-show="showCode['indicator-code']" x-cloak x-collapse.duration.200ms class="mb-2">@include('partials.codeblock', ['id' => 'indicator', 'code' => $code_indicator, 'lang' => 'blade'])</div>
            </section>

            <section id="sec-kbds" class="mb-14 scroll-mt-24" x-intersect="activeSection = 'kbds'">
                <div class="flex items-center gap-2 mb-1"><span class="rounded-selector bg-gradient-to-r from-primary/10 to-secondary/10 px-2 py-0.5 text-[10px] font-medium text-primary border border-primary/10">x-kbd</span><h2 class="text-xl font-bold">KBD</h2></div>
                <p class="text-xs text-base-content/40 mb-5">Single keys · key combos · shortcut display</p>
                <div class="rounded-box border border-base-200/80 bg-base-100 p-5 shadow-sm mb-2 interactive-demo">
                    <div class="space-y-3">
                        <div class="flex flex-wrap gap-2 items-center"><span class="text-[10px] text-base-content/40 w-16">Single</span><x-kbd :keys="['Ctrl']" /><x-kbd :keys="['⌘']" /><x-kbd :keys="['Shift']" /><x-kbd :keys="['Alt']" /><x-kbd :keys="['Esc']" /></div>
                        <div class="flex flex-wrap gap-2 items-center"><span class="text-[10px] text-base-content/40 w-16">Combos</span><x-kbd :keys="['Ctrl', 'C']" /><x-kbd :keys="['⌘', 'K']" /><x-kbd :keys="['Ctrl', 'Shift', 'S']" /><x-kbd :keys="['⌘', 'Shift', 'P']" /></div>
                    </div>
                </div>
                <div class="flex justify-end mb-4"><button @click="toggleCode('kbd-code')" class="flex items-center gap-1 text-[10px] text-primary/60 hover:text-primary transition-colors"><span x-text="showCode['kbd-code'] ? 'Hide' : 'Show'"></span> Code</button></div>
                <div x-show="showCode['kbd-code']" x-cloak x-collapse.duration.200ms class="mb-2">@include('partials.codeblock', ['id' => 'kbd', 'code' => $code_kbd, 'lang' => 'blade'])</div>
            </section>

            <section id="sec-dividers" class="mb-14 scroll-mt-24" x-intersect="activeSection = 'dividers'">
                <div class="flex items-center gap-2 mb-1"><span class="rounded-selector bg-gradient-to-r from-primary/10 to-secondary/10 px-2 py-0.5 text-[10px] font-medium text-primary border border-primary/10">x-divider</span><h2 class="text-xl font-bold">Dividers</h2></div>
                <p class="text-xs text-base-content/40 mb-5">Center · start · end · optional text</p>
                <div class="rounded-box border border-base-200/80 bg-base-100 p-5 shadow-sm mb-2 interactive-demo">
                    <x-divider /><x-divider position="center">OR</x-divider><x-divider position="start">Continue</x-divider><x-divider position="end">End</x-divider>
                </div>
                <div class="flex justify-end mb-4"><button @click="toggleCode('divider-code')" class="flex items-center gap-1 text-[10px] text-primary/60 hover:text-primary transition-colors"><span x-text="showCode['divider-code'] ? 'Hide' : 'Show'"></span> Code</button></div>
                <div x-show="showCode['divider-code']" x-cloak x-collapse.duration.200ms class="mb-2">@include('partials.codeblock', ['id' => 'divider', 'code' => $code_divider, 'lang' => 'blade'])</div>
            </section>

            <section id="sec-skeletons" class="mb-14 scroll-mt-24" x-intersect="activeSection = 'skeletons'">
                <div class="flex items-center gap-2 mb-1"><span class="rounded-selector bg-gradient-to-r from-primary/10 to-secondary/10 px-2 py-0.5 text-[10px] font-medium text-primary border border-primary/10">x-skeleton</span><h2 class="text-xl font-bold">Skeletons</h2></div>
                <p class="text-xs text-base-content/40 mb-5">4 variants · multi-line · shimmer animation</p>
                <div class="grid gap-4 sm:grid-cols-3 mb-2 interactive-demo">
                    <div class="rounded-box border border-base-200/80 bg-base-100 p-4 shadow-sm"><h3 class="text-xs font-medium text-base-content/50 mb-3">Text</h3><x-skeleton variant="text" :lines="4" /></div>
                    <div class="rounded-box border border-base-200/80 bg-base-100 p-4 shadow-sm"><h3 class="text-xs font-medium text-base-content/50 mb-3">Card</h3><x-skeleton variant="card" /><div class="mt-3 space-y-2"><x-skeleton variant="text" /><x-skeleton variant="text" width="60%" /></div></div>
                    <div class="rounded-box border border-base-200/80 bg-base-100 p-4 shadow-sm"><h3 class="text-xs font-medium text-base-content/50 mb-3">Avatar</h3><div class="flex items-center gap-3"><x-skeleton variant="avatar" /><div class="space-y-2 flex-1"><x-skeleton variant="text" /><x-skeleton variant="text" width="60%" /></div></div></div>
                </div>
                <div class="flex justify-end mb-4"><button @click="toggleCode('skel-code')" class="flex items-center gap-1 text-[10px] text-primary/60 hover:text-primary transition-colors"><span x-text="showCode['skel-code'] ? 'Hide' : 'Show'"></span> Code</button></div>
                <div x-show="showCode['skel-code']" x-cloak x-collapse.duration.200ms class="mb-2">@include('partials.codeblock', ['id' => 'skel', 'code' => $code_skeleton, 'lang' => 'blade'])</div>
            </section>

            <section id="sec-ratings" class="mb-14 scroll-mt-24" x-intersect="activeSection = 'ratings'">
                <div class="flex items-center gap-2 mb-1"><span class="rounded-selector bg-gradient-to-r from-primary/10 to-secondary/10 px-2 py-0.5 text-[10px] font-medium text-primary border border-primary/10">x-rating</span><h2 class="text-xl font-bold">Ratings</h2></div>
                <p class="text-xs text-base-content/40 mb-5">Stars · 5 sizes · disabled · custom max</p>
                <div class="rounded-box border border-base-200/80 bg-base-100 p-5 shadow-sm mb-2 interactive-demo">
                    <div class="space-y-4">
                        <div class="flex flex-wrap items-center gap-3"><span class="text-[10px] text-base-content/30 w-10">Sizes</span><x-rating :value="3" :max="5" size="xs" /><x-rating :value="3" :max="5" size="sm" /><x-rating :value="3" :max="5" size="md" /><x-rating :value="3" :max="5" size="lg" /><x-rating :value="3" :max="5" size="xl" /></div>
                        <div class="flex flex-wrap items-center gap-3"><span class="text-[10px] text-base-content/30 w-10">States</span><x-rating :value="4" :max="5" size="md" /><x-rating :value="2" :max="5" size="md" /><x-rating :value="5" :max="5" size="md" :disabled="true" /><span class="text-[10px] text-base-content/30">(disabled)</span></div>
                    </div>
                </div>
                <div class="flex justify-end mb-4"><button @click="toggleCode('rating-code')" class="flex items-center gap-1 text-[10px] text-primary/60 hover:text-primary transition-colors"><span x-text="showCode['rating-code'] ? 'Hide' : 'Show'"></span> Code</button></div>
                <div x-show="showCode['rating-code']" x-cloak x-collapse.duration.200ms class="mb-2">@include('partials.codeblock', ['id' => 'rating', 'code' => $code_rating, 'lang' => 'blade'])</div>
            </section>

            <section id="sec-swaps" class="mb-14 scroll-mt-24" x-intersect="activeSection = 'swaps'">
                <div class="flex items-center gap-2 mb-1"><span class="rounded-selector bg-gradient-to-r from-primary/10 to-secondary/10 px-2 py-0.5 text-[10px] font-medium text-primary border border-primary/10">x-swap</span><h2 class="text-xl font-bold">Swaps</h2></div>
                <p class="text-xs text-base-content/40 mb-5">Rotate / flip · checkbox toggle · animated transitions</p>
                <div class="flex flex-wrap items-center gap-6 mb-2 interactive-demo">
                    <x-swap effect="rotate"><x-slot:off><span class="flex h-12 w-12 items-center justify-center rounded-field bg-base-200 text-lg">☀️</span></x-slot:off><x-slot:on><span class="flex h-12 w-12 items-center justify-center rounded-field bg-base-200 text-lg">🌙</span></x-slot:on></x-swap>
                    <x-swap effect="flip"><x-slot:off><span class="flex h-12 w-12 items-center justify-center rounded-field bg-base-200 text-lg">👍</span></x-slot:off><x-slot:on><span class="flex h-12 w-12 items-center justify-center rounded-field bg-base-200 text-lg">❤️</span></x-slot:on></x-swap>
                    <x-swap effect="rotate" :checked="true"><x-slot:off><span class="flex h-12 w-12 items-center justify-center rounded-field bg-base-200 text-lg">🔒</span></x-slot:off><x-slot:on><span class="flex h-12 w-12 items-center justify-center rounded-field bg-base-200 text-lg">🔓</span></x-slot:on></x-swap>
                </div>
                <div class="flex justify-end mb-4"><button @click="toggleCode('swap-code')" class="flex items-center gap-1 text-[10px] text-primary/60 hover:text-primary transition-colors"><span x-text="showCode['swap-code'] ? 'Hide' : 'Show'"></span> Code</button></div>
                <div x-show="showCode['swap-code']" x-cloak x-collapse.duration.200ms class="mb-2">@include('partials.codeblock', ['id' => 'swap', 'code' => $code_swap, 'lang' => 'blade'])</div>
            </section>

            <section id="sec-menus" class="mb-14 scroll-mt-24" x-intersect="activeSection = 'menus'">
                <div class="flex items-center gap-2 mb-1"><span class="rounded-selector bg-gradient-to-r from-primary/10 to-secondary/10 px-2 py-0.5 text-[10px] font-medium text-primary border border-primary/10">x-menu</span><h2 class="text-xl font-bold">Menus</h2></div>
                <p class="text-xs text-base-content/40 mb-5">Vertical/horizontal · sections · dividers · active/disabled</p>
                <div class="grid gap-4 sm:grid-cols-2 mb-2 interactive-demo">
                    <x-menu :items="[['title' => 'Navigation'],['label' => 'Dashboard', 'icon' => '📊', 'active' => true],['label' => 'Appointments', 'icon' => '📅'],['label' => 'Patients', 'icon' => '👥'],['divider' => true],['label' => 'Settings', 'icon' => '⚙️'],]" />
                    <x-menu :items="[['label' => 'Profile', 'icon' => '👤'],['label' => 'Billing', 'icon' => '💰'],['label' => 'Disabled', 'icon' => '🚫', 'disabled' => true],]" :compact="true" />
                </div>
                <div class="flex justify-end mb-4"><button @click="toggleCode('menu-code')" class="flex items-center gap-1 text-[10px] text-primary/60 hover:text-primary transition-colors"><span x-text="showCode['menu-code'] ? 'Hide' : 'Show'"></span> Code</button></div>
                <div x-show="showCode['menu-code']" x-cloak x-collapse.duration.200ms class="mb-2">@include('partials.codeblock', ['id' => 'menu', 'code' => $code_menu, 'lang' => 'blade'])</div>
            </section>

            {{-- MOCKUP + CHAT + HERO + CAROUSEL + DRAWER + FILE-INPUT + RANGE --}}
            <section id="sec-mockups" class="mb-14 scroll-mt-24" x-intersect="activeSection = 'mockups'">
                <div class="flex items-center gap-2 mb-1"><span class="rounded-selector bg-gradient-to-r from-primary/10 to-secondary/10 px-2 py-0.5 text-[10px] font-medium text-primary border border-primary/10">x-mockup</span><h2 class="text-xl font-bold">Mockups</h2></div>
                <p class="text-xs text-base-content/40 mb-5">Window · code · phone frames · title · traffic-light dots</p>
                <div class="grid gap-4 sm:grid-cols-3 mb-2 interactive-demo">
                    <x-mockup type="window" title="my-app"><div class="text-xs text-base-content/70"><p>Welcome to the app!</p></div></x-mockup>
                    <x-mockup type="code" title="app.js"><code class="text-[10px] text-base-content/60">function hello() {<br>&nbsp;&nbsp;console.log("Hi!");<br>}</code></x-mockup>
                    <x-mockup type="phone"><div class="flex flex-col items-center justify-center h-40 text-center text-xs text-base-content/60"><span class="text-2xl mb-2">📱</span>Phone mockup</div></x-mockup>
                </div>
                <div class="flex justify-end mb-4"><button @click="toggleCode('mockup-code')" class="flex items-center gap-1 text-[10px] text-primary/60 hover:text-primary transition-colors"><span x-text="showCode['mockup-code'] ? 'Hide' : 'Show'"></span> Code</button></div>
                <div x-show="showCode['mockup-code']" x-cloak x-collapse.duration.200ms class="mb-2">@include('partials.codeblock', ['id' => 'mockup', 'code' => $code_mockup, 'lang' => 'blade'])</div>
            </section>

            <section id="sec-chats" class="mb-14 scroll-mt-24" x-intersect="activeSection = 'chats'">
                <div class="flex items-center gap-2 mb-1"><span class="rounded-selector bg-gradient-to-r from-primary/10 to-secondary/10 px-2 py-0.5 text-[10px] font-medium text-primary border border-primary/10">x-chat</span><h2 class="text-xl font-bold">Chat</h2></div>
                <p class="text-xs text-base-content/40 mb-5">Start/end · avatar · name · time · bubble styling</p>
                <div class="rounded-box border border-base-200/80 bg-base-100 p-5 shadow-sm mb-2 interactive-demo">
                    <x-chat position="start" avatar="JD" name="John" time="10:32AM" message="Hi! I have a question about my lab results." />
                    <x-chat position="end" avatar="DS" name="Dr. Smith" time="10:33AM" message="Of course, what would you like to know?" />
                    <x-chat position="start" avatar="JD" name="John" time="10:35AM" message="Are my cholesterol levels concerning?" />
                    <x-chat position="end" avatar="DS" name="Dr. Smith" time="10:36AM" message="Slightly elevated but normal. Let's monitor it." />
                </div>
                <div class="flex justify-end mb-4"><button @click="toggleCode('chat-code')" class="flex items-center gap-1 text-[10px] text-primary/60 hover:text-primary transition-colors"><span x-text="showCode['chat-code'] ? 'Hide' : 'Show'"></span> Code</button></div>
                <div x-show="showCode['chat-code']" x-cloak x-collapse.duration.200ms class="mb-2">@include('partials.codeblock', ['id' => 'chat', 'code' => $code_chat, 'lang' => 'blade'])</div>
            </section>

            <section id="sec-heros" class="mb-14 scroll-mt-24" x-intersect="activeSection = 'heros'">
                <div class="flex items-center gap-2 mb-1"><span class="rounded-selector bg-gradient-to-r from-primary/10 to-secondary/10 px-2 py-0.5 text-[10px] font-medium text-primary border border-primary/10">x-hero</span><h2 class="text-xl font-bold">Hero Sections</h2></div>
                <p class="text-xs text-base-content/40 mb-5">Image background · overlay · centered content</p>
                <div class="rounded-box overflow-hidden border border-base-200/80 shadow-sm mb-2 interactive-demo">
                    <x-hero image="https://picsum.photos/seed/hero/1200/400" :overlay="true">
                        <h2 class="text-3xl font-bold text-white drop-shadow-lg">Welcome to the Future</h2>
                        <p class="mt-2 text-sm text-white/80 max-w-lg mx-auto">Build stunning interfaces with 34 Blade components.</p>
                        <div class="mt-4 flex gap-3 justify-center"><x-button variant="primary">Get Started</x-button><x-button variant="outline" class="!border-white/50 !text-white hover:!bg-white/10">Learn More</x-button></div>
                    </x-hero>
                </div>
                <div class="flex justify-end mb-4"><button @click="toggleCode('hero-code')" class="flex items-center gap-1 text-[10px] text-primary/60 hover:text-primary transition-colors"><span x-text="showCode['hero-code'] ? 'Hide' : 'Show'"></span> Code</button></div>
                <div x-show="showCode['hero-code']" x-cloak x-collapse.duration.200ms class="mb-2">@include('partials.codeblock', ['id' => 'hero', 'code' => $code_hero, 'lang' => 'blade'])</div>
            </section>

            <section id="sec-carousels" class="mb-14 scroll-mt-24" x-intersect="activeSection = 'carousels'">
                <div class="flex items-center gap-2 mb-1"><span class="rounded-selector bg-gradient-to-r from-primary/10 to-secondary/10 px-2 py-0.5 text-[10px] font-medium text-primary border border-primary/10">x-carousel</span><h2 class="text-xl font-bold">Carousels</h2></div>
                <p class="text-xs text-base-content/40 mb-5">Horizontal scroll · snap · image cards</p>
                <div class="rounded-box border border-base-200/80 bg-base-100 shadow-sm mb-2 interactive-demo">
                    <x-carousel :items="[['image' => 'https://picsum.photos/seed/car1/400/250', 'title' => 'Cardiology', 'content' => 'Advanced heart care.'],['image' => 'https://picsum.photos/seed/car2/400/250', 'title' => 'Neurology', 'content' => 'Brain health services.'],['image' => 'https://picsum.photos/seed/car3/400/250', 'title' => 'Pediatrics', 'content' => 'Care for all ages.'],['image' => 'https://picsum.photos/seed/car4/400/250', 'title' => 'Orthopedics', 'content' => 'Sports medicine.'],]" width="75%" />
                </div>
                <div class="flex justify-end mb-4"><button @click="toggleCode('carousel-code')" class="flex items-center gap-1 text-[10px] text-primary/60 hover:text-primary transition-colors"><span x-text="showCode['carousel-code'] ? 'Hide' : 'Show'"></span> Code</button></div>
                <div x-show="showCode['carousel-code']" x-cloak x-collapse.duration.200ms class="mb-2">@include('partials.codeblock', ['id' => 'carousel', 'code' => $code_carousel, 'lang' => 'blade'])</div>
            </section>

            <section id="sec-drawers" class="mb-14 scroll-mt-24" x-intersect="activeSection = 'drawers'">
                <div class="flex items-center gap-2 mb-1"><span class="rounded-selector bg-gradient-to-r from-primary/10 to-secondary/10 px-2 py-0.5 text-[10px] font-medium text-primary border border-primary/10">x-drawer</span><h2 class="text-xl font-bold">Drawers</h2></div>
                <p class="text-xs text-base-content/40 mb-5">Left/right · backdrop overlay · x-transition</p>
                <div class="mb-2 interactive-demo">
                    <x-drawer side="left">
                        <x-slot:menu><div class="p-4"><h3 class="font-semibold text-sm mb-3">Navigation</h3><x-menu :items="[['label' => 'Dashboard', 'icon' => '📊'],['label' => 'Profile', 'icon' => '👤'],['label' => 'Settings', 'icon' => '⚙️'],]" /></div></x-slot:menu>
                        <div class="rounded-box border border-base-200/80 bg-base-100 p-5 shadow-sm text-center"><p class="text-sm text-base-content/60 mb-3">Click to open the drawer</p><x-button @click="open = true" size="sm">Open Drawer</x-button></div>
                    </x-drawer>
                </div>
                <div class="flex justify-end mb-4"><button @click="toggleCode('drawer-code')" class="flex items-center gap-1 text-[10px] text-primary/60 hover:text-primary transition-colors"><span x-text="showCode['drawer-code'] ? 'Hide' : 'Show'"></span> Code</button></div>
                <div x-show="showCode['drawer-code']" x-cloak x-collapse.duration.200ms class="mb-2">@include('partials.codeblock', ['id' => 'drawer', 'code' => $code_drawer, 'lang' => 'blade'])</div>
            </section>

            <section id="sec-file-inputs" class="mb-14 scroll-mt-24" x-intersect="activeSection = 'file-inputs'">
                <div class="flex items-center gap-2 mb-1"><span class="rounded-selector bg-gradient-to-r from-primary/10 to-secondary/10 px-2 py-0.5 text-[10px] font-medium text-primary border border-primary/10">x-file-input</span><h2 class="text-xl font-bold">File Input</h2></div>
                <p class="text-xs text-base-content/40 mb-5">Drag-drop preview · accept · multiple · help text</p>
                <div class="grid gap-4 sm:grid-cols-2 mb-2 interactive-demo">
                    <div class="rounded-box border border-base-200/80 bg-base-100 p-5 shadow-sm"><x-file-input name="doc" label="Upload Document" accept=".pdf,.doc,.docx" help="PDF or Word up to 10MB" /></div>
                    <div class="rounded-box border border-base-200/80 bg-base-100 p-5 shadow-sm"><x-file-input name="images" label="Upload Images" accept="image/*" :multiple="true" :preview="true" help="PNG, JPG up to 5MB" /></div>
                </div>
                <div class="flex justify-end mb-4"><button @click="toggleCode('file-code')" class="flex items-center gap-1 text-[10px] text-primary/60 hover:text-primary transition-colors"><span x-text="showCode['file-code'] ? 'Hide' : 'Show'"></span> Code</button></div>
                <div x-show="showCode['file-code']" x-cloak x-collapse.duration.200ms class="mb-2">@include('partials.codeblock', ['id' => 'file', 'code' => $code_fileinput, 'lang' => 'blade'])</div>
            </section>

            <section id="sec-ranges" class="mb-14 scroll-mt-24" x-intersect="activeSection = 'ranges'">
                <div class="flex items-center gap-2 mb-1"><span class="rounded-selector bg-gradient-to-r from-primary/10 to-secondary/10 px-2 py-0.5 text-[10px] font-medium text-primary border border-primary/10">x-range</span><h2 class="text-xl font-bold">Range Slider</h2></div>
                <p class="text-xs text-base-content/40 mb-5">4 colors · step · live value display · label</p>
                <div class="space-y-5 mb-2 interactive-demo">
                    <x-range name="vol" label="Volume" :min="0" :max="100" :value="65" color="primary" :show-value="true" />
                    <x-range name="brightness" label="Brightness" :min="0" :max="100" :value="80" color="secondary" :show-value="true" />
                    <x-range name="opacity" label="Opacity" :min="0" :max="100" :value="50" color="accent" :show-value="true" />
                    <x-range name="risk" label="Risk Level" :min="0" :max="100" :value="25" color="error" :show-value="true" />
                </div>
                <div class="flex justify-end mb-4"><button @click="toggleCode('range-code')" class="flex items-center gap-1 text-[10px] text-primary/60 hover:text-primary transition-colors"><span x-text="showCode['range-code'] ? 'Hide' : 'Show'"></span> Code</button></div>
                <div x-show="showCode['range-code']" x-cloak x-collapse.duration.200ms class="mb-2">@include('partials.codeblock', ['id' => 'range', 'code' => $code_range, 'lang' => 'blade'])</div>
            </section>

            {{-- FOOTER --}}
            <footer class="mt-16 border-t border-base-200 pt-8 pb-6 text-center">
                <div class="flex flex-wrap justify-center gap-4 text-xs text-base-content/40">
                    <span>🧩 <strong class="text-base-content/60">34</strong> Components</span>
                    <span>⚡ Alpine.js</span>
                    <span>🎨 <strong class="text-base-content/60">200+</strong> Themes</span>
                    <span>📦 Laravel + Tailwind v4</span>
                </div>
                <p class="mt-3 text-xs text-base-content/30">Click any component to see effects. Copy code from any snippet.</p>
                <p class="mt-1 text-xs text-base-content/20">Built with ❤️ using the Lis Component System</p>
            </footer>
        </div>
    </div>

    {{-- BACK TO TOP --}}
    <button x-data="{ visible: false }"
            x-init="window.addEventListener('scroll', () => { visible = window.scrollY > 600 })"
            x-show="visible" x-cloak
            x-transition:enter="transition ease-out duration-200"
            x-transition:enter-start="opacity-0 scale-75"
            x-transition:enter-end="opacity-100 scale-100"
            x-transition:leave="transition ease-in duration-150"
            x-transition:leave-start="opacity-100 scale-100"
            x-transition:leave-end="opacity-0 scale-75"
            @click="window.scrollTo({ top: 0, behavior: 'smooth' })"
            class="fixed bottom-6 right-6 z-40 flex h-10 w-10 items-center justify-center rounded-full bg-primary text-primary-content shadow-lg transition-all hover:scale-110 hover:shadow-xl"
            aria-label="Back to top">
        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 15l7-7 7 7"/></svg>
    </button>

    {{-- TOAST CONTAINER --}}
    <div x-data="toastManager()" x-init="init()"
         class="fixed bottom-6 left-1/2 -translate-x-1/2 z-50 flex flex-col items-center gap-2 pointer-events-none">
        <template x-for="(toast, i) in toasts" :key="toast.id">
            <div x-show="toast.visible"
                 x-transition:enter="transition ease-out duration-300"
                 x-transition:enter-start="opacity-0 translate-y-4 scale-95"
                 x-transition:enter-end="opacity-100 translate-y-0 scale-100"
                 x-transition:leave="transition ease-in duration-200"
                 x-transition:leave-start="opacity-100 translate-y-0 scale-100"
                 x-transition:leave-end="opacity-0 translate-y-4 scale-95"
                 class="pointer-events-auto flex items-center gap-2 rounded-selector px-4 py-2.5 text-xs font-medium shadow-lg backdrop-blur-sm"
                 :class="toast.type === 'success' ? 'bg-success text-success-content' : toast.type === 'error' ? 'bg-error text-error-content' : 'bg-neutral text-neutral-content'">
                <span x-text="toast.icon"></span><span x-text="toast.message"></span>
            </div>
        </template>
    </div>

    {{-- ALPINE INIT SCRIPT --}}
    <script>
    document.addEventListener('alpine:init', () => {
        Alpine.data('toastManager', () => ({
            toasts: [],
            init() {
                window.showToast = (message, type = 'success', icon = '✓') => {
                    const id = Date.now() + Math.random();
                    this.toasts.push({ id, message, type, icon, visible: true });
                    setTimeout(() => {
                        const t = this.toasts.find(t => t.id === id);
                        if (t) { t.visible = false; }
                        setTimeout(() => { this.toasts = this.toasts.filter(t => t.id !== id); }, 300);
                    }, 2500);
                };
            }
        }));
    });

    function appState() {
        return {
            activeSection: 'hero', showCode: {}, searchQuery: '', searchResults: [],
            isDark: document.documentElement.classList.contains('dark'),
            categories: [
                { name: 'Core UI', items: [
                    { id: 'buttons', name: 'Buttons', icon: '🔘' }, { id: 'cards', name: 'Cards', icon: '🃏' },
                    { id: 'badges', name: 'Badges', icon: '🏷' }, { id: 'alerts', name: 'Alerts', icon: '⚠' },
                    { id: 'modals', name: 'Modals', icon: '💬' }, { id: 'tabs', name: 'Tabs', icon: '📑' },
                    { id: 'accordions', name: 'Accordion', icon: '🔽' },
                ]},
                { name: 'Forms', items: [
                    { id: 'inputs', name: 'Inputs', icon: '📝' }, { id: 'selects', name: 'Select', icon: '📋' },
                    { id: 'dropdowns', name: 'Dropdowns', icon: '📂' }, { id: 'file-inputs', name: 'File Input', icon: '📁' },
                    { id: 'ranges', name: 'Range', icon: '🎚' },
                ]},
                { name: 'Data', items: [
                    { id: 'avatars', name: 'Avatars', icon: '👤' }, { id: 'progress', name: 'Progress', icon: '📊' },
                    { id: 'stats', name: 'Stats', icon: '📈' }, { id: 'pagination', name: 'Pagination', icon: '📄' },
                    { id: 'breadcrumbs', name: 'Breadcrumb', icon: '🔗' }, { id: 'timelines', name: 'Timeline', icon: '📅' },
                    { id: 'steps', name: 'Steps', icon: '👣' }, { id: 'menus', name: 'Menus', icon: '📋' },
                ]},
                { name: 'Feedback', items: [
                    { id: 'spinners', name: 'Spinners', icon: '⏳' }, { id: 'tooltips', name: 'Tooltips', icon: '💡' },
                    { id: 'skeletons', name: 'Skeletons', icon: '💀' }, { id: 'ratings', name: 'Ratings', icon: '⭐' },
                    { id: 'indicators', name: 'Indicators', icon: '🔔' },
                ]},
                { name: 'Display', items: [
                    { id: 'icons', name: 'Icons', icon: '🎯' }, { id: 'kbds', name: 'KBD', icon: '⌨' },
                    { id: 'dividers', name: 'Dividers', icon: '➖' }, { id: 'swaps', name: 'Swaps', icon: '🔄' },
                    { id: 'mockups', name: 'Mockups', icon: '🖥' }, { id: 'chats', name: 'Chats', icon: '💬' },
                    { id: 'heros', name: 'Hero', icon: '🦸' }, { id: 'carousels', name: 'Carousel', icon: '🎠' },
                    { id: 'drawers', name: 'Drawers', icon: '🗄' },
                ]},
            ],
            componentsList: [
                { id: 'buttons', name: 'Button', desc: '13 variants, 5 sizes, loading, icons' },
                { id: 'cards', name: 'Card', desc: '5 variants, image, badge, actions' },
                { id: 'badges', name: 'Badge', desc: '8 colors, 4 variants, 4 sizes' },
                { id: 'alerts', name: 'Alert', desc: '5 types, dismissible, icons' },
                { id: 'modals', name: 'Modal', desc: '5 sizes, focus trap, transitions' },
                { id: 'tabs', name: 'Tabs', desc: '4 variants, Alpine transitions' },
                { id: 'accordions', name: 'Accordion', desc: 'Single/multiple, x-collapse' },
                { id: 'inputs', name: 'Input', desc: '12 types, labels, error states' },
                { id: 'selects', name: 'Select', desc: 'Label, placeholder, error' },
                { id: 'dropdowns', name: 'Dropdown', desc: 'Items, dividers, danger' },
                { id: 'avatars', name: 'Avatar', desc: '5 sizes, 4 statuses, initials' },
                { id: 'progress', name: 'Progress', desc: '8 colors, 5 sizes, indeterminate' },
                { id: 'breadcrumbs', name: 'Breadcrumb', desc: 'Active, href, home icon' },
                { id: 'pagination', name: 'Pagination', desc: 'Page range, prev/next' },
                { id: 'stats', name: 'Stat', desc: 'Trend up/down, 7 colors' },
                { id: 'spinners', name: 'Spinner', desc: '4 types, 5 sizes, colors' },
                { id: 'tooltips', name: 'Tooltip', desc: '4 positions, 4 colors' },
                { id: 'timelines', name: 'Timeline', desc: 'Items, badges, color dots' },
                { id: 'steps', name: 'Steps', desc: 'Complete/current/upcoming' },
                { id: 'icons', name: 'Icon', desc: 'Emoji/SVG, 7 sizes' },
                { id: 'indicators', name: 'Indicator', desc: '4 positions, badges' },
                { id: 'kbds', name: 'Kbd', desc: 'Keys, combos, shortcuts' },
                { id: 'dividers', name: 'Divider', desc: 'Center/start/end' },
                { id: 'skeletons', name: 'Skeleton', desc: '4 variants, shimmer' },
                { id: 'ratings', name: 'Rating', desc: 'Stars, 5 sizes, disabled' },
                { id: 'swaps', name: 'Swap', desc: 'Rotate/flip, toggle' },
                { id: 'menus', name: 'Menu', desc: 'Vertical/horizontal, sections' },
                { id: 'mockups', name: 'Mockup', desc: 'Window/code/phone frames' },
                { id: 'chats', name: 'Chat', desc: 'Start/end, avatar, time' },
                { id: 'heros', name: 'Hero', desc: 'Image, overlay, centered' },
                { id: 'carousels', name: 'Carousel', desc: 'Scroll, snap, image cards' },
                { id: 'drawers', name: 'Drawer', desc: 'Left/right, backdrop' },
                { id: 'file-inputs', name: 'File Input', desc: 'Drag/drop, preview' },
                { id: 'ranges', name: 'Range', desc: 'Colors, steps, live value' },
            ],
            toggleCode(id) { this.showCode[id] = !this.showCode[id]; },
            searchComponent(query) {
                if (!query) { this.searchResults = []; return; }
                const q = query.toLowerCase();
                this.searchResults = this.componentsList.filter(c =>
                    c.name.toLowerCase().includes(q) || c.desc.toLowerCase().includes(q) || c.id.includes(q));
            },
            scrollTo(id) {
                this.activeSection = id; this.searchQuery = ''; this.searchResults = [];
                const el = document.getElementById('sec-' + id);
                if (el) el.scrollIntoView({ behavior: 'smooth', block: 'start' });
                const s = document.getElementById('nav-sidebar');
                if (window.innerWidth < 1024) s.classList.add('-translate-x-full');
            },
            toggleTheme() {
                const html = document.documentElement;
                this.isDark = !this.isDark;
                if (this.isDark) html.classList.add('dark'); else html.classList.remove('dark');
                localStorage.setItem('theme', this.isDark ? 'dark' : 'light');
            },
            init() {
                const observer = new IntersectionObserver((entries) => {
                    entries.forEach(entry => {
                        if (entry.isIntersecting) {
                            this.activeSection = entry.target.id.replace('sec-', '');
                        }
                    });
                }, { rootMargin: '-80px 0px -60% 0px', threshold: 0 });
                document.querySelectorAll('section[id^="sec-"]').forEach(el => observer.observe(el));
                document.addEventListener('keydown', (e) => {
                    if ((e.metaKey || e.ctrlKey) && e.key === 'k') {
                        e.preventDefault();
                        document.querySelector('[x-ref="search"]')?.focus();
                    }
                });
            }
        };
    }

    window.copyToClipboard = async (text, id) => {
        try {
            await navigator.clipboard.writeText(text);
            const btn = document.querySelector(`[data-copy-btn="${id}"]`);
            if (btn) { btn.classList.add('copied'); setTimeout(() => btn.classList.remove('copied'), 2000); }
            if (window.showToast) window.showToast('Copied to clipboard!', 'success', '✓');
        } catch {
            if (window.showToast) window.showToast('Failed to copy', 'error', '✕');
        }
    };
    </script>

    @include('partials.toast')
</body>
</html>