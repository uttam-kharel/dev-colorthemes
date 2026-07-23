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
    <title>Settings — Admin</title>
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
                <a href="/admin/users" class="flex items-center gap-2 rounded-field px-3 py-2 text-base-content/60 transition-colors hover:bg-base-200 hover:text-base-content">👥 Users</a>
                <a href="/admin/settings" class="flex items-center gap-2 rounded-field px-3 py-2 text-base-content bg-primary/10 text-primary font-medium">⚙ Settings</a>
                <hr class="my-2 border-base-200">
                <a href="/" class="flex items-center gap-2 rounded-field px-3 py-2 text-base-content/40 transition-colors hover:bg-base-200 hover:text-base-content">🏠 Back to Site</a>
            </nav>
        </aside>
        <div class="flex-1 min-w-0">
            <header class="sticky top-0 z-30 border-b border-base-200 bg-base-100/90 backdrop-blur">
                <div class="flex items-center justify-between px-4 py-3 sm:px-6">
                    <h1 class="text-sm font-semibold">Settings</h1>
                    <div class="flex items-center gap-2">
                        <button class="rounded-field bg-primary px-4 py-2 text-xs font-medium text-primary-content hover:bg-primary/80">💾 Save Changes</button>
                        <button onclick="var d=document.documentElement;d.classList.toggle('dark');localStorage.setItem('theme-class',d.className);" class="rounded-field px-2 py-1 text-xs transition-colors hover:bg-base-200">🌙</button>
                    </div>
                </div>
            </header>
            <main class="p-4 sm:p-6 space-y-6 max-w-4xl">
                <div class="rounded-box border border-base-200 bg-base-100 p-5 shadow-sm">
                    <h3 class="text-sm font-semibold">🏢 General</h3>
                    <div class="mt-4 space-y-4">
                        <div class="grid gap-4 sm:grid-cols-2">
                            <div><label class="text-xs font-medium text-base-content/70">Site Name</label><input type="text" value="Lis Design System" class="mt-1 w-full rounded-field border border-base-300 bg-base-100 px-4 py-2.5 text-sm text-base-content outline-none focus:border-primary focus:ring-2 focus:ring-primary/20"></div>
                            <div><label class="text-xs font-medium text-base-content/70">Site URL</label><input type="text" value="https://lis.test" class="mt-1 w-full rounded-field border border-base-300 bg-base-100 px-4 py-2.5 text-sm text-base-content outline-none focus:border-primary focus:ring-2 focus:ring-primary/20"></div>
                        </div>
                        <div><label class="text-xs font-medium text-base-content/70">Site Description</label><textarea rows="2" class="mt-1 w-full rounded-field border border-base-300 bg-base-100 px-4 py-2.5 text-sm text-base-content outline-none focus:border-primary focus:ring-2 focus:ring-primary/20">A production-ready Tailwind CSS v4 theme system with 200+ themes.</textarea></div>
                    </div>
                </div>
                <div class="rounded-box border border-base-200 bg-base-100 p-5 shadow-sm">
                    <h3 class="text-sm font-semibold">🔐 Security</h3>
                    <div class="mt-4 space-y-4">
                        <div class="flex items-center justify-between"><span class="text-sm text-base-content/70">Two-Factor Authentication</span><label class="relative cursor-pointer"><input type="checkbox" class="peer sr-only"><div class="h-6 w-11 rounded-full bg-base-300 transition-colors peer-checked:bg-primary"></div><div class="absolute left-0.5 top-0.5 h-5 w-5 rounded-full bg-white shadow-sm transition-transform peer-checked:translate-x-5"></div></label></div>
                        <div class="flex items-center justify-between"><span class="text-sm text-base-content/70">Auto-logout after inactivity</span><label class="relative cursor-pointer"><input type="checkbox" checked class="peer sr-only"><div class="h-6 w-11 rounded-full bg-base-300 transition-colors peer-checked:bg-primary"></div><div class="absolute left-0.5 top-0.5 h-5 w-5 rounded-full bg-white shadow-sm transition-transform peer-checked:translate-x-5"></div></label></div>
                        <div><label class="text-xs font-medium text-base-content/70">Session Timeout (minutes)</label><input type="number" value="60" class="mt-1 w-32 rounded-field border border-base-300 bg-base-100 px-4 py-2.5 text-sm text-base-content outline-none focus:border-primary focus:ring-2 focus:ring-primary/20"></div>
                    </div>
                </div>
                <div class="rounded-box border border-base-200 bg-base-100 p-5 shadow-sm">
                    <h3 class="text-sm font-semibold">📧 Email & Notifications</h3>
                    <div class="mt-4 space-y-4">
                        <div><label class="text-xs font-medium text-base-content/70">SMTP Host</label><input type="text" value="smtp.example.com" class="mt-1 w-full rounded-field border border-base-300 bg-base-100 px-4 py-2.5 text-sm text-base-content outline-none focus:border-primary focus:ring-2 focus:ring-primary/20"></div>
                        <div class="grid gap-4 sm:grid-cols-2"><div><label class="text-xs font-medium text-base-content/70">SMTP Port</label><input type="number" value="587" class="mt-1 w-full rounded-field border border-base-300 bg-base-100 px-4 py-2.5 text-sm text-base-content outline-none focus:border-primary focus:ring-2 focus:ring-primary/20"></div><div><label class="text-xs font-medium text-base-content/70">From Address</label><input type="email" value="noreply@example.com" class="mt-1 w-full rounded-field border border-base-300 bg-base-100 px-4 py-2.5 text-sm text-base-content outline-none focus:border-primary focus:ring-2 focus:ring-primary/20"></div></div>
                        <div class="flex items-center justify-between"><span class="text-sm text-base-content/70">Send welcome emails</span><label class="relative cursor-pointer"><input type="checkbox" checked class="peer sr-only"><div class="h-6 w-11 rounded-full bg-base-300 transition-colors peer-checked:bg-primary"></div><div class="absolute left-0.5 top-0.5 h-5 w-5 rounded-full bg-white shadow-sm transition-transform peer-checked:translate-x-5"></div></label></div>
                    </div>
                </div>
            </main>
        </div>
    </div>
    @include('partials.toast')
</body>
</html>
