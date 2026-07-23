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
    <title>Users — Admin</title>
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
                <a href="/admin/analytics" class="flex items-center gap-2 rounded-field px-3 py-2 text-base-content/60 transition-colors hover:bg-base-200 hover:text-base-content">📈 Analytics</a>
                <a href="/admin/users" class="flex items-center gap-2 rounded-field px-3 py-2 text-base-content bg-primary/10 text-primary font-medium">👥 Users</a>
                <a href="/admin/settings" class="flex items-center gap-2 rounded-field px-3 py-2 text-base-content/60 transition-colors hover:bg-base-200 hover:text-base-content">⚙ Settings</a>
                <hr class="my-2 border-base-200">
                <a href="/" class="flex items-center gap-2 rounded-field px-3 py-2 text-base-content/40 transition-colors hover:bg-base-200 hover:text-base-content">🏠 Back to Site</a>
            </nav>
        </aside>
        <div class="flex-1 min-w-0">
            <header class="sticky top-0 z-30 border-b border-base-200 bg-base-100/90 backdrop-blur">
                <div class="flex items-center justify-between px-4 py-3 sm:px-6">
                    <h1 class="text-sm font-semibold">Users</h1>
                    <div class="flex items-center gap-2">
                        <button class="rounded-field bg-primary px-4 py-2 text-xs font-medium text-primary-content hover:bg-primary/80">➕ Add User</button>
                        <button onclick="var d=document.documentElement;d.classList.toggle('dark');localStorage.setItem('theme-class',d.className);" class="rounded-field px-2 py-1 text-xs transition-colors hover:bg-base-200">🌙</button>
                    </div>
                </div>
            </header>
            <main class="p-4 sm:p-6">
                <div class="flex flex-wrap items-center justify-between gap-3 mb-6">
                    <div class="relative flex-1 min-w-[200px] max-w-md"><span class="absolute left-3 top-1/2 -translate-y-1/2 text-xs text-base-content/30">🔍</span><input type="text" placeholder="Search users..." class="w-full rounded-field border border-base-300 bg-base-100 py-2.5 pl-9 pr-4 text-xs text-base-content outline-none transition-colors placeholder:text-base-content/30 focus:border-primary focus:ring-2 focus:ring-primary/20"></div>
                    <div class="flex items-center gap-2">
                        <select class="rounded-field border border-base-300 bg-base-100 px-3 py-2.5 text-xs text-base-content outline-none"><option>All Roles</option><option>Admin</option><option>Editor</option><option>Viewer</option></select>
                        <select class="rounded-field border border-base-300 bg-base-100 px-3 py-2.5 text-xs text-base-content outline-none"><option>All Status</option><option>Active</option><option>Pending</option><option>Inactive</option></select>
                    </div>
                </div>
                <div class="overflow-x-auto rounded-box border border-base-200 shadow-sm">
                    <table class="w-full text-xs">
                        <thead><tr class="border-b border-base-200 bg-base-200/50 text-left"><th class="w-8 px-4 py-3"><input type="checkbox" class="h-4 w-4 rounded border-base-300 text-primary"></th><th class="px-4 py-3 font-medium text-base-content/70">User</th><th class="px-4 py-3 font-medium text-base-content/70">Role</th><th class="px-4 py-3 font-medium text-base-content/70">Status</th><th class="px-4 py-3 font-medium text-base-content/70">Joined</th><th class="w-20 px-4 py-3 text-right font-medium text-base-content/70">Actions</th></tr></thead>
                        <tbody class="divide-y divide-base-200">
                            <tr class="hover:bg-base-200/20"><td class="px-4 py-3"><input type="checkbox" class="h-4 w-4 rounded border-base-300 text-primary"></td><td class="px-4 py-3"><div class="flex items-center gap-2"><div class="flex h-7 w-7 items-center justify-center rounded-full bg-primary/10 text-[9px] font-bold text-primary">JD</div><div><span class="font-medium">Jane Doe</span><span class="text-base-content/30 ml-1">jane@example.com</span></div></div></td><td class="px-4 py-3"><span class="rounded-selector bg-primary/10 px-2 py-0.5 text-[10px] text-primary">Admin</span></td><td class="px-4 py-3"><span class="inline-flex items-center gap-1 text-[10px]"><span class="h-1.5 w-1.5 rounded-full bg-success"></span>Active</span></td><td class="px-4 py-3 text-base-content/40">Dec 1, 2025</td><td class="px-4 py-3 text-right"><button class="rounded-field px-2 py-1 text-[10px] text-base-content/40 transition-colors hover:bg-base-200 hover:text-base-content">✏️</button></td></tr>
                            <tr class="hover:bg-base-200/20"><td class="px-4 py-3"><input type="checkbox" class="h-4 w-4 rounded border-base-300 text-primary"></td><td class="px-4 py-3"><div class="flex items-center gap-2"><div class="flex h-7 w-7 items-center justify-center rounded-full bg-secondary/10 text-[9px] font-bold text-secondary">MS</div><div><span class="font-medium">Mike Smith</span><span class="text-base-content/30 ml-1">mike@example.com</span></div></div></td><td class="px-4 py-3"><span class="rounded-selector bg-secondary/10 px-2 py-0.5 text-[10px] text-secondary">Editor</span></td><td class="px-4 py-3"><span class="inline-flex items-center gap-1 text-[10px]"><span class="h-1.5 w-1.5 rounded-full bg-warning"></span>Pending</span></td><td class="px-4 py-3 text-base-content/40">Dec 5, 2025</td><td class="px-4 py-3 text-right"><button class="rounded-field px-2 py-1 text-[10px] text-base-content/40 transition-colors hover:bg-base-200 hover:text-base-content">✏️</button></td></tr>
                            <tr class="hover:bg-base-200/20"><td class="px-4 py-3"><input type="checkbox" class="h-4 w-4 rounded border-base-300 text-primary"></td><td class="px-4 py-3"><div class="flex items-center gap-2"><div class="flex h-7 w-7 items-center justify-center rounded-full bg-accent/10 text-[9px] font-bold text-accent">SK</div><div><span class="font-medium">Sarah Kim</span><span class="text-base-content/30 ml-1">sarah@example.com</span></div></div></td><td class="px-4 py-3"><span class="rounded-selector bg-warning/10 px-2 py-0.5 text-[10px] text-warning">Viewer</span></td><td class="px-4 py-3"><span class="inline-flex items-center gap-1 text-[10px]"><span class="h-1.5 w-1.5 rounded-full bg-success"></span>Active</span></td><td class="px-4 py-3 text-base-content/40">Dec 8, 2025</td><td class="px-4 py-3 text-right"><button class="rounded-field px-2 py-1 text-[10px] text-base-content/40 transition-colors hover:bg-base-200 hover:text-base-content">✏️</button></td></tr>
                            <tr class="hover:bg-base-200/20"><td class="px-4 py-3"><input type="checkbox" class="h-4 w-4 rounded border-base-300 text-primary"></td><td class="px-4 py-3"><div class="flex items-center gap-2"><div class="flex h-7 w-7 items-center justify-center rounded-full bg-error/10 text-[9px] font-bold text-error">AC</div><div><span class="font-medium">Alex Chen</span><span class="text-base-content/30 ml-1">alex@example.com</span></div></div></td><td class="px-4 py-3"><span class="rounded-selector bg-neutral/10 px-2 py-0.5 text-[10px] text-neutral">Manager</span></td><td class="px-4 py-3"><span class="inline-flex items-center gap-1 text-[10px]"><span class="h-1.5 w-1.5 rounded-full bg-error/50"></span>Inactive</span></td><td class="px-4 py-3 text-base-content/40">Nov 15, 2025</td><td class="px-4 py-3 text-right"><button class="rounded-field px-2 py-1 text-[10px] text-base-content/40 transition-colors hover:bg-base-200 hover:text-base-content">✏️</button></td></tr>
                        </tbody>
                    </table>
                </div>
                <div class="mt-4 flex items-center justify-between text-xs text-base-content/40">
                    <span>Showing 4 of 128 users</span>
                    <div class="flex gap-1">
                        <button class="rounded-field px-2.5 py-1.5 text-base-content/50 hover:bg-base-200">‹ Prev</button>
                        <button class="rounded-field px-3 py-1.5 bg-primary/10 text-primary font-medium">1</button>
                        <button class="rounded-field px-3 py-1.5 text-base-content/50 hover:bg-base-200">2</button>
                        <button class="rounded-field px-3 py-1.5 text-base-content/50 hover:bg-base-200">3</button>
                        <span class="px-1 text-base-content/20">…</span>
                        <button class="rounded-field px-3 py-1.5 text-base-content/50 hover:bg-base-200">12</button>
                        <button class="rounded-field px-2.5 py-1.5 text-base-content/50 hover:bg-base-200">Next ›</button>
                    </div>
                </div>
            </main>
        </div>
    </div>
    @include('partials.toast')
</body>
</html>
