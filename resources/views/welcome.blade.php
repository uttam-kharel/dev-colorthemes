<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    {{-- Dark mode flash prevention --}}
    <script>
        (function() {
            var stored = localStorage.getItem('theme');
            if (stored === 'dark' || (!stored && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
                document.documentElement.classList.add('dark');
            }
        })();
    </script>

    <link rel="preconnect" href="https://fonts.googleapis.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

    <title>Theme Demo — Lis Light & Lis Dark</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-base-100 text-base-content font-sans">

    {{-- Header with theme switcher --}}
    <header class="sticky top-0 z-50 border-b border-base-200/80 bg-base-100/80 backdrop-blur-lg">
        <div class="mx-auto flex max-w-5xl items-center justify-between px-4 py-4 sm:px-6">
            <span class="font-semibold">🎨 Lis Theme Demo</span>
            <div class="flex items-center gap-3">
                <a href="/playground" class="hidden text-xs text-base-content/50 underline-offset-2 hover:text-base-content hover:underline sm:inline">Playground</a>
                <a href="/docs" class="hidden text-xs text-base-content/50 underline-offset-2 hover:text-base-content hover:underline lg:inline">Docs</a>
                <span class="hidden text-xs text-base-content/60 sm:inline">Toggle theme:</span>
                <button id="theme-toggle"
                    class="flex h-9 w-9 items-center justify-center rounded-field bg-base-200 text-base-content transition-colors hover:bg-base-300"
                    aria-label="Toggle dark mode">
                    {{-- Sun icon (shown in dark mode) --}}
                    <svg class="hidden dark:block h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z"/>
                    </svg>
                    {{-- Moon icon (shown in light mode) --}}
                    <svg class="block dark:hidden h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"/>
                    </svg>
                </button>
            </div>
        </div>
    </header>

    <main class="mx-auto max-w-5xl px-4 py-12 sm:px-6 sm:py-20">

        {{-- Hero --}}
        <section class="text-center">
            <span class="inline-flex items-center gap-2 rounded-selector bg-primary/10 px-4 py-1.5 text-xs font-medium text-primary">Theme Demo</span>
            <h1 class="mt-4 text-4xl font-bold tracking-tight sm:text-5xl">Lis Light &<br><span class="text-primary">Lis Dark</span></h1>
            <p class="mx-auto mt-4 max-w-lg text-base text-base-content/70">A minimal Tailwind v4 theme system with DaisyUI-style variables. Toggle the theme above to see both modes.</p>
        </section>

        {{-- Color Palette Demo --}}
        <section class="mt-16">
            <h2 class="font-semibold">🎨 Color Palette</h2>
            <p class="mt-1 text-sm text-base-content/60">These utility classes come from <code class="rounded bg-base-200 px-1.5 py-0.5 text-xs">lis-light.css</code></p>

            <div class="mt-6 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">

                <div class="rounded-box border border-base-200 bg-base-100 p-4 shadow-sm">
                    <div class="h-16 rounded-md bg-primary"></div>
                    <p class="mt-2 text-xs font-medium">bg-primary</p>
                    <p class="text-xs text-base-content/50">oklch(62% 0.20 48)</p>
                </div>

                <div class="rounded-box border border-base-200 bg-base-100 p-4 shadow-sm">
                    <div class="h-16 rounded-md bg-secondary"></div>
                    <p class="mt-2 text-xs font-medium">bg-secondary</p>
                    <p class="text-xs text-base-content/50">oklch(52% 0.19 275)</p>
                </div>

                <div class="rounded-box border border-base-200 bg-base-100 p-4 shadow-sm">
                    <div class="h-16 rounded-md bg-accent"></div>
                    <p class="mt-2 text-xs font-medium">bg-accent</p>
                    <p class="text-xs text-base-content/50">oklch(58% 0.16 178)</p>
                </div>

                <div class="rounded-box border border-base-200 bg-base-100 p-4 shadow-sm">
                    <div class="h-16 rounded-md bg-neutral"></div>
                    <p class="mt-2 text-xs font-medium">bg-neutral</p>
                    <p class="text-xs text-base-content/50">oklch(38% 0.025 258)</p>
                </div>

                <div class="rounded-box border border-base-200 bg-base-100 p-4 shadow-sm">
                    <div class="h-16 rounded-md bg-info"></div>
                    <p class="mt-2 text-xs font-medium">bg-info</p>
                    <p class="text-xs text-base-content/50">oklch(55% 0.17 258)</p>
                </div>

                <div class="rounded-box border border-base-200 bg-base-100 p-4 shadow-sm">
                    <div class="h-16 rounded-md bg-success"></div>
                    <p class="mt-2 text-xs font-medium">bg-success</p>
                    <p class="text-xs text-base-content/50">oklch(52% 0.16 162)</p>
                </div>

                <div class="rounded-box border border-base-200 bg-base-100 p-4 shadow-sm">
                    <div class="h-16 rounded-md bg-warning"></div>
                    <p class="mt-2 text-xs font-medium">bg-warning</p>
                    <p class="text-xs text-base-content/50">oklch(68% 0.17 76)</p>
                </div>

                <div class="rounded-box border border-base-200 bg-base-100 p-4 shadow-sm">
                    <div class="h-16 rounded-md bg-error"></div>
                    <p class="mt-2 text-xs font-medium">bg-error</p>
                    <p class="text-xs text-base-content/50">oklch(56% 0.22 22)</p>
                </div>

            </div>
        </section>

        {{-- Base Layers Demo --}}
        <section class="mt-16">
            <h2 class="font-semibold">📐 Base Layers</h2>
            <p class="mt-1 text-sm text-base-content/60">The background layers — <code class="rounded bg-base-200 px-1.5 py-0.5 text-xs">base-100</code>, <code class="rounded bg-base-200 px-1.5 py-0.5 text-xs">base-200</code>, <code class="rounded bg-base-200 px-1.5 py-0.5 text-xs">base-300</code></p>

            <div class="mt-6 grid gap-4 sm:grid-cols-3">                    <div class="rounded-box border border-base-200 bg-base-100 p-6 text-center">
                        <span class="text-xs font-medium text-base-content">base-100</span>
                        <p class="text-xs text-base-content/50">Page background</p>
                    </div>
                    <div class="rounded-box border border-base-200 bg-base-200 p-6 text-center">
                        <span class="text-xs font-medium text-base-content">base-200</span>
                        <p class="text-xs text-base-content/50">Card / surface</p>
                    </div>
                    <div class="rounded-box border border-base-200 bg-base-300 p-6 text-center">
                        <span class="text-xs font-medium text-base-content">base-300</span>
                        <p class="text-xs text-base-content/50">Border / muted</p>
                    </div>
            </div>
        </section>

        {{-- Cards & Components --}}
        <section class="mt-16">
            <h2 class="font-semibold">🧩 Components</h2>
            <p class="mt-1 text-sm text-base-content/60">Built with <code class="rounded bg-base-200 px-1.5 py-0.5 text-xs">bg-base-100</code>, <code class="rounded bg-base-200 px-1.5 py-0.5 text-xs">rounded-box</code>, <code class="rounded bg-base-200 px-1.5 py-0.5 text-xs">shadow-sm</code> & theme colors</p>

            <div class="mt-6 grid gap-6 sm:grid-cols-2">

                {{-- Card --}}
                <div class="rounded-box border border-base-200 bg-base-100 p-6 shadow-sm">
                    <div class="flex h-12 w-12 items-center justify-center rounded-field bg-primary text-primary-content text-lg font-bold">SI</div>
                    <h3 class="mt-4 font-semibold">Shubham International</h3>
                    <p class="mt-2 text-sm text-base-content/70">Dedicated to providing world-class healthcare with compassion, integrity, and excellence.</p>
                    <div class="mt-4 flex gap-3">
                        <span class="rounded-selector bg-primary/10 px-3 py-1 text-xs font-medium text-primary">Cardiology</span>
                        <span class="rounded-selector bg-secondary/10 px-3 py-1 text-xs font-medium text-secondary">Neurology</span>
                    </div>
                </div>

                {{-- Alert variants --}}
                <div class="space-y-3">
                    <div class="rounded-box border border-info/20 bg-info/10 p-4 text-sm text-info">
                        <span class="font-medium">ℹ Info:</span> Your appointment is confirmed for tomorrow.
                    </div>
                    <div class="rounded-box border border-success/20 bg-success/10 p-4 text-sm text-success">
                        <span class="font-medium">✓ Success:</span> Payment received. Thank you!
                    </div>
                    <div class="rounded-box border border-warning/20 bg-warning/10 p-4 text-sm text-warning">
                        <span class="font-medium">⚠ Warning:</span> Your prescription expires in 7 days.
                    </div>
                    <div class="rounded-box border border-error/20 bg-error/10 p-4 text-sm text-error">
                        <span class="font-medium">✕ Error:</span> Unable to process your request.
                    </div>
                </div>

            </div>
        </section>

        {{-- Buttons Demo --}}
        <section class="mt-16">
            <h2 class="font-semibold">🔘 Buttons</h2>
            <p class="mt-1 text-sm text-base-content/60">Styled with <code class="rounded bg-base-200 px-1.5 py-0.5 text-xs">rounded-field</code>, <code class="rounded bg-base-200 px-1.5 py-0.5 text-xs">font-medium</code> & theme colors</p>

            <div class="mt-6 flex flex-wrap gap-3">
                <button class="rounded-field bg-primary px-5 py-2.5 text-sm font-medium text-primary-content transition-all hover:bg-primary/80">Primary</button>
                <button class="rounded-field bg-secondary px-5 py-2.5 text-sm font-medium text-secondary-content transition-all hover:bg-secondary/80">Secondary</button>
                <button class="rounded-field bg-accent px-5 py-2.5 text-sm font-medium text-accent-content transition-all hover:bg-accent/80">Accent</button>
                <button class="rounded-field bg-neutral px-5 py-2.5 text-sm font-medium text-neutral-content transition-all hover:bg-neutral/80">Neutral</button>
                <button class="rounded-field border border-base-300 bg-base-100 px-5 py-2.5 text-sm font-medium text-base-content transition-all hover:bg-base-200">Outline</button>
                <button class="rounded-field bg-error px-5 py-2.5 text-sm font-medium text-error-content transition-all hover:bg-error/80">Delete</button>
            </div>
        </section>

        {{-- Forms --}}
        <section class="mt-16">
            <h2 class="font-semibold">📝 Form Elements</h2>
            <p class="mt-1 text-sm text-base-content/60">Every form element uses <code class="rounded bg-base-200 px-1.5 py-0.5 text-xs">rounded-field</code>, <code class="rounded bg-base-200 px-1.5 py-0.5 text-xs">border</code>, and <code class="rounded bg-base-200 px-1.5 py-0.5 text-xs">bg-base-100</code> with <code class="rounded bg-base-200 px-1.5 py-0.5 text-xs">focus:border-primary</code></p>

            <div class="mt-6 grid gap-6 sm:grid-cols-2">

                <div class="rounded-box border border-base-200 bg-base-100 p-5 shadow-sm">
                    <label class="block text-xs font-medium text-base-content/70">Text Input</label>
                    <input type="text" placeholder="Enter your name" class="mt-1.5 block w-full rounded-field border border-base-300 bg-base-100 px-4 py-2.5 text-sm text-base-content placeholder-base-content/40 transition-colors focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/20">
                </div>

                <div class="rounded-box border border-base-200 bg-base-100 p-5 shadow-sm">
                    <label class="block text-xs font-medium text-base-content/70">Select Dropdown</label>
                    <select class="mt-1.5 block w-full rounded-field border border-base-300 bg-base-100 px-4 py-2.5 text-sm text-base-content transition-colors focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/20">
                        <option value="">Select department</option>
                        <option value="cardiology">Cardiology</option>
                        <option value="neurology">Neurology</option>
                        <option value="pediatrics">Pediatrics</option>
                    </select>
                </div>

                <div class="rounded-box border border-base-200 bg-base-100 p-5 shadow-sm">
                    <label class="block text-xs font-medium text-base-content/70">Textarea</label>
                    <textarea rows="3" placeholder="Enter your message..." class="mt-1.5 block w-full rounded-field border border-base-300 bg-base-100 px-4 py-2.5 text-sm text-base-content placeholder-base-content/40 transition-colors focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/20"></textarea>
                </div>

                <div class="rounded-box border border-base-200 bg-base-100 p-5 shadow-sm">
                    <label class="block text-xs font-medium text-base-content/70">Checkboxes</label>
                    <div class="mt-3 space-y-2.5">
                        <label class="flex items-center gap-3 cursor-pointer group">
                            <input type="checkbox" checked class="h-4 w-4 rounded border-base-300 bg-base-100 accent-primary transition-colors">
                            <span class="text-sm text-base-content/80 group-hover:text-base-content">Email notifications</span>
                        </label>
                        <label class="flex items-center gap-3 cursor-pointer group">
                            <input type="checkbox" class="h-4 w-4 rounded border-base-300 bg-base-100 accent-primary transition-colors">
                            <span class="text-sm text-base-content/80 group-hover:text-base-content">SMS alerts</span>
                        </label>
                        <label class="flex items-center gap-3 cursor-pointer group">
                            <input type="checkbox" class="h-4 w-4 rounded border-base-300 bg-base-100 accent-primary transition-colors">
                            <span class="text-sm text-base-content/80 group-hover:text-base-content">Push notifications</span>
                        </label>
                    </div>
                </div>

                <div class="rounded-box border border-base-200 bg-base-100 p-5 shadow-sm">
                    <label class="block text-xs font-medium text-base-content/70">Radio Buttons</label>
                    <div class="mt-3 space-y-2.5">
                        <label class="flex items-center gap-3 cursor-pointer group">
                            <input type="radio" name="radio-demo" checked class="h-4 w-4 border-base-300 bg-base-100 accent-primary transition-colors">
                            <span class="text-sm text-base-content/80 group-hover:text-base-content">Option A</span>
                        </label>
                        <label class="flex items-center gap-3 cursor-pointer group">
                            <input type="radio" name="radio-demo" class="h-4 w-4 border-base-300 bg-base-100 accent-primary transition-colors">
                            <span class="text-sm text-base-content/80 group-hover:text-base-content">Option B</span>
                        </label>
                    </div>
                </div>

                <div class="rounded-box border border-base-200 bg-base-100 p-5 shadow-sm">
                    <label class="block text-xs font-medium text-base-content/70">Toggle Switch</label>
                    <div class="mt-3 space-y-3">
                        <label class="flex items-center gap-3 cursor-pointer">
                            <div class="relative">
                                <input type="checkbox" class="peer sr-only">
                                <div class="h-6 w-11 rounded-full bg-base-300 transition-colors peer-checked:bg-primary"></div>
                                <div class="absolute left-0.5 top-0.5 h-5 w-5 rounded-full bg-white shadow-sm transition-transform peer-checked:translate-x-5"></div>
                            </div>
                            <span class="text-sm text-base-content/80">Wi-Fi</span>
                        </label>
                        <label class="flex items-center gap-3 cursor-pointer">
                            <div class="relative">
                                <input type="checkbox" checked class="peer sr-only">
                                <div class="h-6 w-11 rounded-full bg-base-300 transition-colors peer-checked:bg-primary"></div>
                                <div class="absolute left-0.5 top-0.5 h-5 w-5 rounded-full bg-white shadow-sm transition-transform peer-checked:translate-x-5"></div>
                            </div>
                            <span class="text-sm text-base-content/80">Bluetooth</span>
                        </label>
                    </div>
                </div>

            </div>
        </section>

        {{-- Typography --}}
        <section class="mt-16">
            <h2 class="font-semibold">🔤 Typography</h2>
            <p class="mt-1 text-sm text-base-content/60">Poppins via Google Fonts — <code class="rounded bg-base-200 px-1.5 py-0.5 text-xs">font-sans</code></p>
            <div class="mt-6 space-y-2">
                <p class="text-4xl font-bold">Heading XL</p>
                <p class="text-2xl font-semibold">Heading Large</p>
                <p class="text-xl font-medium">Heading Medium</p>
                <p class="text-lg">Heading Small</p>
                <p class="text-base text-base-content/70">Body text. The quick brown fox jumps over the lazy dog. This is how paragraph text looks across your theme in both light and dark modes.</p>
                <p class="text-sm text-base-content/50">Small / muted text. Additional details and captions.</p>
            </div>
        </section>

        {{-- Footer --}}
        <footer class="mt-20 border-t border-base-200 pt-8 text-center text-sm text-base-content/50">
            <p>Built with ❤️ using Tailwind CSS v4 & custom Lis themes</p>
        </footer>

    </main>

    {{-- Dark mode toggle script --}}
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            var toggle = document.getElementById('theme-toggle');
            if (toggle) {
                toggle.addEventListener('click', function() {
                    var html = document.documentElement;
                    var isDark = html.classList.toggle('dark');
                    localStorage.setItem('theme', isDark ? 'dark' : 'light');
                });
            }
        });
    </script>

    @include('partials.toast')
</body>
</html>
