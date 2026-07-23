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
    <title>Analytics — Admin</title>
    @vite(['resources/css/app.css','resources/js/app.js'])
</head>
<body class="bg-base-100 text-base-content font-sans antialiased">
    <div class="flex min-h-screen">
        <aside class="hidden w-60 shrink-0 border-r border-base-200 bg-base-100 lg:block">
            <div class="flex items-center gap-3 border-b border-base-200 px-5 py-4">
                <span class="flex h-8 w-8 items-center justify-center rounded-field bg-primary text-xs font-bold text-primary-content">L</span>
                <span class="text-sm font-semibold">Admin</span>
            </div>
            <nav class="p-3 space-y-1 text-xs">
                <a href="/admin" class="flex items-center gap-2 rounded-field px-3 py-2 text-base-content/60 transition-colors hover:bg-base-200 hover:text-base-content">📊 Dashboard</a>
                <a href="/admin/analytics" class="flex items-center gap-2 rounded-field px-3 py-2 text-base-content bg-primary/10 text-primary font-medium">📈 Analytics</a>
                <a href="/admin/users" class="flex items-center gap-2 rounded-field px-3 py-2 text-base-content/60 transition-colors hover:bg-base-200 hover:text-base-content">👥 Users</a>
                <a href="/admin/settings" class="flex items-center gap-2 rounded-field px-3 py-2 text-base-content/60 transition-colors hover:bg-base-200 hover:text-base-content">⚙ Settings</a>
                <hr class="my-2 border-base-200">
                <a href="/" class="flex items-center gap-2 rounded-field px-3 py-2 text-base-content/40 transition-colors hover:bg-base-200 hover:text-base-content">🏠 Back to Site</a>
            </nav>
        </aside>
        <div class="flex-1 min-w-0">
            <header class="sticky top-0 z-30 border-b border-base-200 bg-base-100/90 backdrop-blur">
                <div class="flex items-center justify-between px-4 py-3 sm:px-6">
                    <h1 class="text-sm font-semibold">Analytics</h1>
                    <div class="flex items-center gap-3">
                        <select class="rounded-field border border-base-300 bg-base-100 px-3 py-1.5 text-xs text-base-content outline-none"><option>Last 7 days</option><option>Last 30 days</option><option selected>Last 90 days</option><option>This year</option></select>
                        <button onclick="var d=document.documentElement;d.classList.toggle('dark');localStorage.setItem('theme-class',d.className);" class="rounded-field px-2 py-1 text-xs transition-colors hover:bg-base-200">🌙</button>
                    </div>
                </div>
            </header>
            <main class="p-4 sm:p-6 space-y-6">
                <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
                    <div class="rounded-box border border-base-200 bg-base-100 p-4 shadow-sm"><p class="text-xs text-base-content/50">Page Views</p><p class="text-2xl font-bold mt-1">284.7K</p><p class="text-xs text-success mt-1">↑ 12.3%</p></div>
                    <div class="rounded-box border border-base-200 bg-base-100 p-4 shadow-sm"><p class="text-xs text-base-content/50">Unique Visitors</p><p class="text-2xl font-bold mt-1">142.3K</p><p class="text-xs text-success mt-1">↑ 8.7%</p></div>
                    <div class="rounded-box border border-base-200 bg-base-100 p-4 shadow-sm"><p class="text-xs text-base-content/50">Bounce Rate</p><p class="text-2xl font-bold mt-1">32.5%</p><p class="text-xs text-success mt-1">↓ 2.1%</p></div>
                    <div class="rounded-box border border-base-200 bg-base-100 p-4 shadow-sm"><p class="text-xs text-base-content/50">Avg. Session</p><p class="text-2xl font-bold mt-1">4m 32s</p><p class="text-xs text-success mt-1">↑ 5.4%</p></div>
                </div>
                <div class="grid gap-6 lg:grid-cols-2">
                    <div class="rounded-box border border-base-200 bg-base-100 p-5 shadow-sm"><h3 class="text-sm font-semibold">📈 Engagement Over Time</h3><div class="mt-4 flex items-end gap-1 h-32"><div class="flex-1 bg-primary/30 rounded-t-sm" style="height:40%"></div><div class="flex-1 bg-primary/50 rounded-t-sm" style="height:55%"></div><div class="flex-1 bg-primary/70 rounded-t-sm" style="height:70%"></div><div class="flex-1 bg-primary rounded-t-sm" style="height:85%"></div><div class="flex-1 bg-primary/80 rounded-t-sm" style="height:75%"></div><div class="flex-1 bg-primary/60 rounded-t-sm" style="height:65%"></div><div class="flex-1 bg-primary/40 rounded-t-sm" style="height:50%"></div></div></div>
                    <div class="rounded-box border border-base-200 bg-base-100 p-5 shadow-sm"><h3 class="text-sm font-semibold">🌎 Top Countries</h3><div class="mt-3 space-y-2 text-xs"><div class="flex items-center justify-between"><span>🇺🇸 United States</span><span class="font-medium">42.5%</span></div><div class="flex items-center justify-between"><span>🇬🇧 United Kingdom</span><span class="font-medium">18.3%</span></div><div class="flex items-center justify-between"><span>🇨🇦 Canada</span><span class="font-medium">12.7%</span></div><div class="flex items-center justify-between"><span>🇦🇺 Australia</span><span class="font-medium">8.9%</span></div><div class="flex items-center justify-between"><span>🇩🇪 Germany</span><span class="font-medium">6.1%</span></div></div></div>
                </div>
                <div class="rounded-box border border-base-200 bg-base-100 p-5 shadow-sm"><h3 class="text-sm font-semibold">📄 Top Pages</h3><div class="mt-3 overflow-x-auto"><table class="w-full text-xs"><thead><tr class="border-b border-base-200 text-left text-base-content/50"><th class="pb-2 font-medium">Page</th><th class="pb-2 font-medium">Views</th><th class="pb-2 font-medium">Unique</th><th class="pb-2 font-medium">Bounce</th></tr></thead><tbody class="divide-y divide-base-200"><tr><td class="py-2.5">/</td><td class="py-2.5">45,230</td><td class="py-2.5">32,100</td><td class="py-2.5">28%</td></tr><tr><td class="py-2.5">/pricing</td><td class="py-2.5">28,450</td><td class="py-2.5">18,900</td><td class="py-2.5">35%</td></tr><tr><td class="py-2.5">/docs</td><td class="py-2.5">22,100</td><td class="py-2.5">15,400</td><td class="py-2.5">22%</td></tr><tr><td class="py-2.5">/blog</td><td class="py-2.5">18,750</td><td class="py-2.5">12,800</td><td class="py-2.5">41%</td></tr></tbody></table></div></div>
            </main>
        </div>
    </div>
    @include('partials.toast')
</body>
</html>
