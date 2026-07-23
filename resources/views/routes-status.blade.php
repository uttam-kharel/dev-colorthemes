<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <script>
        (function() {
            var stored = localStorage.getItem('theme-class');
            if (stored && stored !== 'light') {
                stored.split(' ').forEach(function(c) { document.documentElement.classList.add(c); });
            } else if (window.matchMedia('(prefers-color-scheme: dark)').matches) {
                document.documentElement.classList.add('dark');
            }
        })();
    </script>

    <link rel="preconnect" href="https://fonts.googleapis.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

    <title>Route Status — {{ $routeCount }} Routes</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-base-100 text-base-content font-sans">

    {{-- Header --}}
    <header class="sticky top-0 z-50 border-b border-base-200/80 bg-base-100/80 backdrop-blur-lg">
        <div class="mx-auto flex max-w-6xl items-center justify-between px-4 py-3 sm:px-6">
            <div class="flex items-center gap-3">
                <a href="/" class="flex h-8 w-8 items-center justify-center rounded-field bg-primary text-xs font-bold text-primary-content">L</a>
                <span class="text-sm font-semibold hidden sm:inline">Route Status</span>
            </div>
            <div class="flex items-center gap-2">
                <a href="/" class="text-xs text-base-content/50 hover:text-base-content transition-colors">Home</a>
                <a href="/docs" class="text-xs text-base-content/50 hover:text-base-content transition-colors">Docs</a>
                <button id="theme-toggle"
                        class="flex h-8 w-8 items-center justify-center rounded-field bg-base-200 text-base-content/60 transition-colors hover:bg-base-300"
                        aria-label="Toggle dark mode">
                    <svg class="hidden dark:block h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z"/>
                    </svg>
                    <svg class="block dark:hidden h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"/>
                    </svg>
                </button>
            </div>
        </div>
    </header>

    <main class="mx-auto max-w-6xl px-4 py-8 sm:px-6">

        {{-- Hero --}}
        <div class="text-center mb-8">
            <span class="inline-flex items-center gap-1.5 rounded-selector bg-primary/10 px-3 py-1 text-xs font-medium text-primary">
                {{ $cacheEnabled ? '🗄 Cached' : '🧊 Live' }}
            </span>
            <h1 class="mt-3 text-3xl font-bold tracking-tight sm:text-4xl">Route Status Dashboard</h1>
            <p class="mt-2 max-w-lg mx-auto text-sm text-base-content/60">
                <strong class="text-base-content">{{ $routeCount }} registered routes</strong> across the application.
                All routes use controller array syntax, enabling full route caching.
            </p>
        </div>

        {{-- Stats cards --}}
        <div class="grid gap-4 sm:grid-cols-3 mb-8">
            <div class="rounded-box border border-base-200 bg-base-100 p-4 shadow-sm text-center">
                <p class="text-3xl font-bold text-primary">{{ $routeCount }}</p>
                <p class="text-xs text-base-content/50 mt-1">Registered Routes</p>
            </div>
            <div class="rounded-box border border-base-200 bg-base-100 p-4 shadow-sm text-center">
                <p class="text-3xl font-bold {{ $cacheEnabled ? 'text-success' : 'text-warning' }}">{{ $cacheEnabled ? '✓' : '✗' }}</p>
                <p class="text-xs text-base-content/50 mt-1">Route Cache {{ $cacheEnabled ? 'Enabled' : 'Disabled' }}</p>
            </div>
            <div class="rounded-box border border-base-200 bg-base-100 p-4 shadow-sm text-center">
                <p class="text-3xl font-bold text-success">{{ $testPassed }}/{{ $testCount }}</p>
                <p class="text-xs text-base-content/50 mt-1">PHPUnit Tests Passing</p>
            </div>
        </div>

        {{-- Cache status alert --}}
        @if($cacheEnabled)
            <div class="rounded-box border border-success/20 bg-success/5 p-3 mb-6 flex items-center gap-2 text-xs text-success">
                <span>🗄</span>
                <span><strong>Route cache is active.</strong> Routes are loaded from <code class="rounded bg-success/10 px-1 py-0.5">bootstrap/cache/routes-v7.php</code> for maximum performance. Run <code class="rounded bg-success/10 px-1 py-0.5">php artisan route:clear</code> to clear.</span>
            </div>
        @else
            <div class="rounded-box border border-warning/20 bg-warning/5 p-3 mb-6 flex items-center gap-2 text-xs text-warning">
                <span>⚠</span>
                <span><strong>Route cache is disabled.</strong> Run <code class="rounded bg-warning/10 px-1 py-0.5">php artisan route:cache</code> to enable for better performance.</span>
            </div>
        @endif

        {{-- Routes Table --}}
        <div class="rounded-box border border-base-200 bg-base-100 shadow-sm overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-xs">
                    <thead>
                        <tr class="bg-base-200 text-left text-base-content/50">
                            <th class="px-4 py-3 font-medium">Method</th>
                            <th class="px-4 py-3 font-medium">URI</th>
                            <th class="px-4 py-3 font-medium">Name</th>
                            <th class="px-4 py-3 font-medium hidden md:table-cell">Action</th>
                            <th class="px-4 py-3 font-medium hidden lg:table-cell">Middleware</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-base-200">
                        @foreach($routes as $route)
                            <tr class="hover:bg-base-200/50 transition-colors">
                                <td class="px-4 py-2.5">
                                    <span class="rounded-selector px-2 py-0.5 text-[10px] font-mono font-medium
                                        {{ $route['method'] === 'GET|HEAD' ? 'bg-primary/10 text-primary' : 'bg-secondary/10 text-secondary' }}">
                                        {{ $route['method'] === 'GET|HEAD' ? 'GET' : $route['method'] }}
                                    </span>
                                </td>
                                <td class="px-4 py-2.5">
                                    <code class="text-[11px] font-mono text-base-content/80">{{ $route['uri'] }}</code>
                                </td>
                                <td class="px-4 py-2.5">
                                    @if($route['name'] !== '—')
                                        <code class="rounded bg-base-200 px-1.5 py-0.5 text-[10px] font-mono text-base-content/70">{{ $route['name'] }}</code>
                                    @else
                                        <span class="text-base-content/30">—</span>
                                    @endif
                                </td>
                                <td class="px-4 py-2.5 hidden md:table-cell">
                                    <span class="text-[10px] text-base-content/50 font-mono">{{ $route['action'] }}</span>
                                </td>
                                <td class="px-4 py-2.5 hidden lg:table-cell">
                                    <span class="text-[10px] text-base-content/40">{{ $route['middleware'] }}</span>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Test Info Section --}}
        <div class="mt-8 rounded-box border border-base-200 bg-base-100 p-5 shadow-sm">
            <h2 class="text-base font-semibold flex items-center gap-2">
                <span>🧪 Test Suite</span>
                <span class="rounded-selector bg-success/10 px-2 py-0.5 text-[10px] font-medium text-success">{{ $testPassed }}/{{ $testCount }} passing</span>
            </h2>
            <p class="mt-1 text-xs text-base-content/60">
                The <code class="rounded bg-base-200 px-1.5 py-0.5">RouteTest</code> suite covers all {{ $routeCount }} GET routes,
                asserting each returns HTTP 200. It uses <code class="rounded bg-base-200 px-1.5 py-0.5">RefreshDatabase</code>
                for clean test state, <code class="rounded bg-base-200 px-1.5 py-0.5">SESSION_DRIVER=array</code> for
                stateless sessions, and runs in <code class="rounded bg-base-200 px-1.5 py-0.5">:memory:</code> SQLite.
            </p>
            <div class="mt-3 flex flex-wrap gap-2">
                <code class="rounded bg-base-200 px-2 py-1 text-[10px] font-mono">php artisan test --filter RouteTest</code>
                <code class="rounded bg-base-200 px-2 py-1 text-[10px] font-mono">php artisan route:cache</code>
                <code class="rounded bg-base-200 px-2 py-1 text-[10px] font-mono">php artisan route:list</code>
            </div>
        </div>

        {{-- Footer --}}
        <footer class="mt-12 border-t border-base-200 pt-6 pb-8 text-center text-xs text-base-content/40">
            <p>All {{ $routeCount }} routes use controller array syntax — 0 closures remaining.</p>
        </footer>

    </main>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            var toggle = document.getElementById('theme-toggle');
            if (toggle) {
                toggle.addEventListener('click', function() {
                    var html = document.documentElement;
                    var isDark = html.classList.toggle('dark');
                    var existing = localStorage.getItem('theme-class') || '';
                    var classes = existing.split(' ').filter(function(c) { return c && c !== 'dark'; });
                    if (isDark) classes.push('dark');
                    localStorage.setItem('theme-class', classes.join(' '));
                });
            }
        });
    </script>

    @include('partials.toast')
</body>
</html>
