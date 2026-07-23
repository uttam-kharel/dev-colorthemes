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
    <title>Admin Dashboard — Lis Design System</title>
    @vite(['resources/css/app.css','resources/js/app.js'])
    <style>
        .nav-link.active { background: var(--color-primary); color: var(--color-primary-content); }
    </style>
</head>
<body class="bg-base-100 text-base-content font-sans antialiased">
    <div class="flex min-h-screen">
        {{-- Sidebar --}}
        <aside class="hidden w-60 shrink-0 border-r border-base-200 bg-base-100 lg:block">
            <div class="flex items-center gap-3 border-b border-base-200 px-5 py-4">
                <span class="flex h-8 w-8 items-center justify-center rounded-field bg-primary text-xs font-bold text-primary-content">L</span>
                <span class="text-sm font-semibold">Admin</span>
            </div>
            <nav class="p-3 space-y-1 text-xs">
                <a href="/admin" class="nav-link active flex items-center gap-2 rounded-field px-3 py-2 font-medium text-primary-content bg-primary">📊 Dashboard</a>
                <a href="/admin/analytics" class="nav-link flex items-center gap-2 rounded-field px-3 py-2 text-base-content/60 transition-colors hover:bg-base-200 hover:text-base-content">📈 Analytics</a>
                <a href="/admin/users" class="nav-link flex items-center gap-2 rounded-field px-3 py-2 text-base-content/60 transition-colors hover:bg-base-200 hover:text-base-content">👥 Users</a>
                <a href="/admin/settings" class="nav-link flex items-center gap-2 rounded-field px-3 py-2 text-base-content/60 transition-colors hover:bg-base-200 hover:text-base-content">⚙ Settings</a>
                <hr class="my-2 border-base-200">
                <a href="/" class="flex items-center gap-2 rounded-field px-3 py-2 text-base-content/40 transition-colors hover:bg-base-200 hover:text-base-content">🏠 Back to Site</a>
            </nav>
        </aside>

        {{-- Main --}}
        <div class="flex-1 min-w-0">
            <header class="sticky top-0 z-30 border-b border-base-200 bg-base-100/90 backdrop-blur">
                <div class="flex items-center justify-between px-4 py-3 sm:px-6">
                    <h1 class="text-sm font-semibold">Dashboard</h1>
                    <div class="flex items-center gap-3">
                        <span class="text-xs text-base-content/40">Last updated: 2 min ago</span>
                        <button onclick="var d=document.documentElement;d.classList.toggle('dark');localStorage.setItem('theme-class',d.className);" class="rounded-field px-2 py-1 text-xs transition-colors hover:bg-base-200">🌙</button>
                        <div class="flex h-8 w-8 items-center justify-center rounded-full bg-primary text-xs font-bold text-primary-content">AD</div>
                    </div>
                </div>
            </header>

            <main class="p-4 sm:p-6">
                {{-- Stats --}}
                <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
                    <div class="rounded-box border border-base-200 bg-base-100 p-4 shadow-sm"><div class="flex items-center justify-between"><span class="text-xs text-base-content/50">Total Revenue</span><span class="text-lg">💰</span></div><p class="mt-2 text-2xl font-bold">$48,250</p><p class="mt-1 text-xs text-success">↑ 12.5% from last month</p></div>
                    <div class="rounded-box border border-base-200 bg-base-100 p-4 shadow-sm"><div class="flex items-center justify-between"><span class="text-xs text-base-content/50">Active Users</span><span class="text-lg">👥</span></div><p class="mt-2 text-2xl font-bold">2,847</p><p class="mt-1 text-xs text-success">↑ 8.2% this week</p></div>
                    <div class="rounded-box border border-base-200 bg-base-100 p-4 shadow-sm"><div class="flex items-center justify-between"><span class="text-xs text-base-content/50">Orders</span><span class="text-lg">📦</span></div><p class="mt-2 text-2xl font-bold">1,423</p><p class="mt-1 text-xs text-warning">↓ 3.1% from yesterday</p></div>
                    <div class="rounded-box border border-base-200 bg-base-100 p-4 shadow-sm"><div class="flex items-center justify-between"><span class="text-xs text-base-content/50">Conversion</span><span class="text-lg">📈</span></div><p class="mt-2 text-2xl font-bold">3.24%</p><p class="mt-1 text-xs text-success">↑ 0.8% improvement</p></div>
                </div>

                {{-- Charts Row --}}
                <div class="mt-6 grid gap-6 lg:grid-cols-2">
                    <div class="rounded-box border border-base-200 bg-base-100 p-5 shadow-sm"><h3 class="font-semibold text-sm">📊 Revenue Overview</h3><div class="mt-4 flex items-end gap-2 h-40"><div class="flex-1 flex flex-col items-center gap-1"><div class="w-full rounded-t-sm bg-primary/80" style="height:60%"></div><span class="text-[10px] text-base-content/40">Mon</span></div><div class="flex-1 flex flex-col items-center gap-1"><div class="w-full rounded-t-sm bg-primary/80" style="height:40%"></div><span class="text-[10px] text-base-content/40">Tue</span></div><div class="flex-1 flex flex-col items-center gap-1"><div class="w-full rounded-t-sm bg-primary/80" style="height:75%"></div><span class="text-[10px] text-base-content/40">Wed</span></div><div class="flex-1 flex flex-col items-center gap-1"><div class="w-full rounded-t-sm bg-primary/80" style="height:55%"></div><span class="text-[10px] text-base-content/40">Thu</span></div><div class="flex-1 flex flex-col items-center gap-1"><div class="w-full rounded-t-sm bg-primary/80" style="height:85%"></div><span class="text-[10px] text-base-content/40">Fri</span></div><div class="flex-1 flex flex-col items-center gap-1"><div class="w-full rounded-t-sm bg-primary/80" style="height:70%"></div><span class="text-[10px] text-base-content/40">Sat</span></div><div class="flex-1 flex flex-col items-center gap-1"><div class="w-full rounded-t-sm bg-primary/80" style="height:45%"></div><span class="text-[10px] text-base-content/40">Sun</span></div></div></div>
                    <div class="rounded-box border border-base-200 bg-base-100 p-5 shadow-sm"><h3 class="font-semibold text-sm">🌍 Traffic Sources</h3><div class="mt-4 space-y-3"><div><div class="flex items-center justify-between text-xs"><span>Organic Search</span><span>45%</span></div><div class="mt-1 h-2 rounded-full bg-base-200"><div class="h-full w-[45%] rounded-full bg-primary"></div></div></div><div><div class="flex items-center justify-between text-xs"><span>Direct</span><span>25%</span></div><div class="mt-1 h-2 rounded-full bg-base-200"><div class="h-full w-1/4 rounded-full bg-secondary"></div></div></div><div><div class="flex items-center justify-between text-xs"><span>Social</span><span>18%</span></div><div class="mt-1 h-2 rounded-full bg-base-200"><div class="h-full w-[18%] rounded-full bg-accent"></div></div></div><div><div class="flex items-center justify-between text-xs"><span>Referral</span><span>12%</span></div><div class="mt-1 h-2 rounded-full bg-base-200"><div class="h-full w-[12%] rounded-full bg-info"></div></div></div></div></div>
                </div>

                {{-- Recent Orders & Users --}}
                <div class="mt-6 grid gap-6 lg:grid-cols-2">
                    <div class="rounded-box border border-base-200 bg-base-100 shadow-sm">
                        <div class="flex items-center justify-between border-b border-base-200 px-5 py-3"><h3 class="text-sm font-semibold">📋 Recent Orders</h3><a href="#" class="text-[10px] text-primary hover:underline">View All</a></div>
                        <div class="divide-y divide-base-200 text-xs">
                            <div class="flex items-center justify-between px-5 py-3"><div><span class="font-medium">#1234</span><span class="text-base-content/40 ml-2">Alice Chen</span></div><span class="rounded-selector bg-success/10 px-2 py-0.5 text-success">Completed</span><span class="text-base-content/40">$129</span></div>
                            <div class="flex items-center justify-between px-5 py-3"><div><span class="font-medium">#1235</span><span class="text-base-content/40 ml-2">Bob Smith</span></div><span class="rounded-selector bg-warning/10 px-2 py-0.5 text-warning">Pending</span><span class="text-base-content/40">$49</span></div>
                            <div class="flex items-center justify-between px-5 py-3"><div><span class="font-medium">#1236</span><span class="text-base-content/40 ml-2">Carol Davis</span></div><span class="rounded-selector bg-success/10 px-2 py-0.5 text-success">Completed</span><span class="text-base-content/40">$299</span></div>
                            <div class="flex items-center justify-between px-5 py-3"><div><span class="font-medium">#1237</span><span class="text-base-content/40 ml-2">David Lee</span></div><span class="rounded-selector bg-error/10 px-2 py-0.5 text-error">Cancelled</span><span class="text-base-content/40">$79</span></div>
                        </div>
                    </div>
                    <div class="rounded-box border border-base-200 bg-base-100 shadow-sm">
                        <div class="flex items-center justify-between border-b border-base-200 px-5 py-3"><h3 class="text-sm font-semibold">👥 New Users</h3><a href="/admin/users" class="text-[10px] text-primary hover:underline">Manage</a></div>
                        <div class="divide-y divide-base-200 text-xs">
                            <div class="flex items-center gap-3 px-5 py-3"><div class="flex h-7 w-7 items-center justify-center rounded-full bg-primary/10 text-[9px] font-bold text-primary">JD</div><div><p class="font-medium">Jane Doe</p><p class="text-base-content/40">jane@example.com</p></div><span class="ml-auto text-success">Active</span></div>
                            <div class="flex items-center gap-3 px-5 py-3"><div class="flex h-7 w-7 items-center justify-center rounded-full bg-secondary/10 text-[9px] font-bold text-secondary">MS</div><div><p class="font-medium">Mike Smith</p><p class="text-base-content/40">mike@example.com</p></div><span class="ml-auto text-warning">Pending</span></div>
                            <div class="flex items-center gap-3 px-5 py-3"><div class="flex h-7 w-7 items-center justify-center rounded-full bg-accent/10 text-[9px] font-bold text-accent">SK</div><div><p class="font-medium">Sarah Kim</p><p class="text-base-content/40">sarah@example.com</p></div><span class="ml-auto text-success">Active</span></div>
                        </div>
                    </div>
                </div>

                {{-- Quick Actions --}}
                <div class="mt-6 rounded-box border border-base-200 bg-base-100 p-5 shadow-sm">
                    <h3 class="text-sm font-semibold">⚡ Quick Actions</h3>
                    <div class="mt-3 flex flex-wrap gap-2">
                        <button class="rounded-field bg-primary px-4 py-2 text-xs font-medium text-primary-content hover:bg-primary/80">➕ New Project</button>
                        <button class="rounded-field border border-base-300 bg-base-100 px-4 py-2 text-xs font-medium text-base-content hover:bg-base-200">📥 Import Data</button>
                        <button class="rounded-field border border-base-300 bg-base-100 px-4 py-2 text-xs font-medium text-base-content hover:bg-base-200">📊 Generate Report</button>
                        <button class="rounded-field border border-base-300 bg-base-100 px-4 py-2 text-xs font-medium text-base-content hover:bg-base-200">👥 Invite Users</button>
                    </div>
                </div>
            </main>
        </div>
    </div>
    @include('partials.toast')
</body>
</html>
